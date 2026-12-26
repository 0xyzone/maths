<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\TicketOrder;
use App\Models\TicketType;
use App\Notifications\TicketOrderStatusNotification;
use App\Services\PanelNotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PublicEventsController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->whereIn('status', [Event::STATUS_OPEN, Event::STATUS_ONGOING, Event::STATUS_COMPLETED])
            ->withCount(['exhibitors', 'sessions'])
            ->with(['ticketTypes' => fn ($q) => $q->where('is_active', true)->orderBy('price')])
            ->orderBy('starts_at')
            ->get();

        return view('events.index', ['events' => $events]);
    }

    public function show(Event $event): View
    {
        abort_if(in_array($event->status, [Event::STATUS_DRAFT, Event::STATUS_CANCELLED], true), 404);

        $event->load([
            'sessions',
            'exhibitors.school',
            'exhibitors.students',
            'ticketTypes' => fn ($q) => $q->where('is_active', true)->orderBy('price'),
            'liveStreams' => fn ($q) => $q->where('is_live', true)->orderBy('sort_order')->orderBy('id'),
            'mediaItems' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order')->orderByDesc('id'),
        ]);

        return view('events.show', ['event' => $event]);
    }

    public function mediaFeed(Event $event): JsonResponse
    {
        abort_if(in_array($event->status, [Event::STATUS_DRAFT, Event::STATUS_CANCELLED], true), 404);

        $event->load([
            'liveStreams' => fn ($q) => $q->where('is_live', true)->orderBy('sort_order')->orderBy('id'),
            'mediaItems' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order')->orderByDesc('id'),
        ]);

        return response()->json([
            'streamsHtml' => view('events.partials.live-streams', ['event' => $event])->render(),
            'galleryHtml' => view('events.partials.gallery', ['event' => $event])->render(),
            'streamsCount' => $event->liveStreams->count(),
            'mediaCount' => $event->mediaItems->count(),
        ]);
    }

    public function checkout(Event $event): View
    {
        abort_if(! in_array($event->status, [Event::STATUS_OPEN, Event::STATUS_ONGOING], true), 404);

        $event->load([
            'ticketTypes' => fn ($q) => $q->where('is_active', true)->orderBy('price'),
            'paymentMethods' => fn ($q) => $q->where('is_active', true)->orderBy('name'),
        ]);

        return view('events.checkout', ['event' => $event]);
    }

    public function purchase(Request $request, Event $event): RedirectResponse
    {
        abort_if(! in_array($event->status, [Event::STATUS_OPEN, Event::STATUS_ONGOING], true), 404);

        if (filled($request->input('website_url'))) {
            throw ValidationException::withMessages([
                'buyer_name' => 'Submission blocked. Please try again.',
            ]);
        }

        $loadedAt = (int) $request->input('form_loaded_at', 0);
        if ($loadedAt <= 0 || (now()->timestamp - $loadedAt) < 3) {
            throw ValidationException::withMessages([
                'buyer_name' => 'Please take a moment to review your details before submitting.',
            ]);
        }

        $ipKey = 'ticket-purchase:ip:'.$request->ip();
        if (RateLimiter::tooManyAttempts($ipKey, 5)) {
            $seconds = RateLimiter::availableIn($ipKey);

            throw ValidationException::withMessages([
                'quantity' => "Too many ticket requests. Please wait {$seconds} seconds before trying again.",
            ]);
        }
        RateLimiter::hit($ipKey, 600);

        $validated = $request->validate([
            'ticket_type_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'buyer_name' => ['required', 'string', 'max:255'],
            'buyer_email' => ['nullable', 'email', 'max:255'],
            'buyer_phone' => ['required', 'string', 'max:50'],
            'holder_names' => ['nullable', 'array'],
            'holder_names.*' => ['nullable', 'string', 'max:255'],
            'payment_method_id' => ['nullable', 'integer'],
            'payment_method' => ['nullable', 'string', 'max:30'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'receipt' => ['nullable', 'image', 'max:8192'],
        ]);

        $pendingForPhone = TicketOrder::query()
            ->where('event_id', $event->getKey())
            ->where('status', TicketOrder::STATUS_PENDING)
            ->where('buyer_phone', $validated['buyer_phone'])
            ->where('created_at', '>=', now()->subMinutes(15))
            ->count();

        if ($pendingForPhone >= 3) {
            throw ValidationException::withMessages([
                'buyer_phone' => 'You already have pending ticket orders awaiting verification. Please wait before submitting another.',
            ]);
        }

        /** @var TicketType $previewTier */
        $previewTier = $event->ticketTypes()->whereKey($validated['ticket_type_id'])->firstOrFail();
        $quantity = (int) $validated['quantity'];
        $unitPrice = $previewTier->effectivePrice($event);
        $totalAmount = round($unitPrice * $quantity, 2);
        $isFree = $totalAmount <= 0;

        $selectedMethod = null;
        if (! $isFree && filled($validated['payment_method_id'] ?? null)) {
            $selectedMethod = $event->paymentMethods()
                ->where('is_active', true)
                ->whereKey($validated['payment_method_id'])
                ->first();
        }

        if (! $isFree) {
            $request->validate([
                'reference_number' => ['required', 'string', 'max:255'],
                'receipt' => ['required', 'image', 'max:8192'],
            ]);
        }

        $receiptPath = $request->hasFile('receipt')
            ? $request->file('receipt')->store('ticket-receipts', 'public')
            : null;

        try {
            $order = DB::transaction(function () use ($event, $validated, $selectedMethod, $quantity, $receiptPath): TicketOrder {
                TicketType::query()->whereKey($validated['ticket_type_id'])->lockForUpdate()->first();
                DB::table('event_ticket_type')
                    ->where('event_id', $event->getKey())
                    ->where('ticket_type_id', $validated['ticket_type_id'])
                    ->lockForUpdate()
                    ->first();

                /** @var TicketType $ticketType */
                $ticketType = $event->ticketTypes()->whereKey($validated['ticket_type_id'])->firstOrFail();

                if (! $ticketType->isOnSale($event->getKey())) {
                    throw ValidationException::withMessages([
                        'ticket_type_id' => 'This ticket tier is not currently available for sale.',
                    ]);
                }

                $available = $ticketType->availableQuantity($event->getKey());
                if ($available !== null && $quantity > $available) {
                    throw ValidationException::withMessages([
                        'quantity' => "Only {$available} ticket(s) remaining for {$ticketType->name}.",
                    ]);
                }

                $unitPrice = $ticketType->effectivePrice($event);
                $totalAmount = round($unitPrice * $quantity, 2);
                $isFree = $totalAmount <= 0;

                $order = TicketOrder::create([
                    'event_id' => $event->getKey(),
                    'ticket_type_id' => $ticketType->getKey(),
                    'payment_method_id' => $selectedMethod?->getKey(),
                    'buyer_name' => $validated['buyer_name'],
                    'buyer_email' => $validated['buyer_email'] ?? null,
                    'buyer_phone' => $validated['buyer_phone'],
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_amount' => $totalAmount,
                    'payment_method' => $isFree ? 'free' : ($selectedMethod?->type ?? ($validated['payment_method'] ?? 'bank_transfer')),
                    'reference_number' => $validated['reference_number'] ?? null,
                    'receipt_path' => $receiptPath,
                    'status' => $isFree ? TicketOrder::STATUS_VERIFIED : TicketOrder::STATUS_PENDING,
                    'verified_at' => $isFree ? now() : null,
                ]);

                if ($isFree) {
                    $order->issueTickets($validated['holder_names'] ?? []);
                }

                return $order;
            });
        } catch (\Throwable $e) {
            if ($receiptPath) {
                Storage::disk('public')->delete($receiptPath);
            }

            throw $e;
        }

        if (! $isFree) {
            $ticketType = $order->ticketType;
            PanelNotificationService::notifyPortalAdmins(
                title: 'New Ticket Order Submitted',
                body: "{$order->buyer_name} ordered {$order->quantity}x {$ticketType->name} for {$event->title} ({$ticketType->currency} ".number_format($totalAmount, 0).').',
                status: 'warning',
                url: url("/portal/events/{$event->getKey()}/edit"),
                icon: 'heroicon-o-ticket',
            );
        }

        TicketOrderStatusNotification::sendSafely($order);

        return redirect()->route('ticket-orders.show', ['orderCode' => $order->order_code]);
    }

    public function showOrder(string $orderCode): View
    {
        $order = TicketOrder::query()
            ->where('order_code', $orderCode)
            ->with(['event', 'ticketType', 'tickets', 'paymentMethod'])
            ->firstOrFail();

        return view('tickets.order', ['order' => $order]);
    }

    public function printTicket(Request $request, string $ticketCode): View
    {
        $ticket = Ticket::query()
            ->where('ticket_code', $ticketCode)
            ->with(['event', 'ticketType', 'order'])
            ->firstOrFail();

        $width = $request->query('width') === '58' ? '58' : '80';

        return view('tickets.thermal-print', [
            'tickets' => collect([$ticket]),
            'width' => $width,
        ]);
    }

    public function printOrder(Request $request, string $orderCode): View
    {
        $order = TicketOrder::query()
            ->where('order_code', $orderCode)
            ->with(['tickets.event', 'tickets.ticketType', 'tickets.order'])
            ->firstOrFail();

        abort_if($order->tickets->isEmpty(), 404);

        $width = $request->query('width') === '58' ? '58' : '80';

        return view('tickets.thermal-print', [
            'tickets' => $order->tickets,
            'width' => $width,
        ]);
    }

    public function downloadTicketPdf(string $ticketCode): Response
    {
        $ticket = Ticket::query()
            ->where('ticket_code', $ticketCode)
            ->with(['event', 'ticketType', 'order'])
            ->firstOrFail();

        return Pdf::loadView('tickets.pdf', [
            'tickets' => collect([$ticket]),
            'title' => "Ticket {$ticket->ticket_code}",
        ])
            ->setPaper('a5', 'portrait')
            ->download("ticket-{$ticket->ticket_code}.pdf");
    }

    public function downloadOrderPdf(string $orderCode): Response
    {
        $order = TicketOrder::query()
            ->where('order_code', $orderCode)
            ->with(['tickets.event', 'tickets.ticketType', 'tickets.order'])
            ->firstOrFail();

        abort_if($order->tickets->isEmpty(), 404);

        return Pdf::loadView('tickets.pdf', [
            'tickets' => $order->tickets,
            'title' => "Order {$order->order_code} Tickets",
        ])
            ->setPaper('a5', 'portrait')
            ->download("tickets-{$order->order_code}.pdf");
    }

    public function trackForm(): View
    {
        return view('tickets.track');
    }

    public function trackLookup(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'order_code' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
        ]);

        $orderCode = strtoupper(trim((string) ($validated['order_code'] ?? '')));
        $email = strtolower(trim((string) ($validated['email'] ?? '')));
        $phoneRaw = trim((string) $validated['phone']);
        $phoneDigits = preg_replace('/\D+/', '', $phoneRaw) ?? '';

        if ($orderCode === '' && $email === '') {
            return back()
                ->withInput()
                ->withErrors(['lookup' => 'Enter either your Order Code or Email Address along with your Phone Number.']);
        }

        $candidates = TicketOrder::query()
            ->with(['event', 'ticketType', 'tickets'])
            ->when($orderCode !== '', fn ($q) => $q->where('order_code', $orderCode))
            ->when($orderCode === '' && $email !== '', fn ($q) => $q->whereRaw('LOWER(buyer_email) = ?', [$email]))
            ->latest()
            ->limit(25)
            ->get();

        $matches = $candidates->filter(function (TicketOrder $order) use ($phoneRaw, $phoneDigits): bool {
            $orderPhone = trim((string) $order->buyer_phone);
            if ($orderPhone === $phoneRaw) {
                return true;
            }

            $orderDigits = preg_replace('/\D+/', '', $orderPhone) ?? '';

            return $phoneDigits !== '' && $orderDigits !== '' && $orderDigits === $phoneDigits;
        })->values();

        if ($orderCode !== '' && $matches->count() === 1) {
            return redirect()->route('ticket-orders.show', ['orderCode' => $matches->first()->order_code]);
        }

        return view('tickets.track', [
            'orders' => $matches,
            'input' => $validated,
        ]);
    }
}
