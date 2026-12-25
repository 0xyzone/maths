<?php

namespace App\Filament\Pages;

use App\Models\Event;
use App\Models\Ticket;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;

class TicketScanner extends Page
{
    use HasPageShield;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQrCode;

    protected static string|\UnitEnum|null $navigationGroup = 'Exhibitions';

    protected static ?string $navigationLabel = 'Ticket Scanner';

    protected static ?string $slug = 'ticket-scanner';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.pages.ticket-scanner';

    public string $manualCode = '';

    public ?int $selectedEventId = null;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $lastScan = null;

    public function verifyScan(string $rawCode): void
    {
        $code = trim($rawCode);
        if ($code === '') {
            return;
        }

        $result = DB::transaction(function () use ($code): array {
            $ticket = Ticket::query()
                ->where('qr_token', $code)
                ->orWhere('ticket_code', strtoupper($code))
                ->lockForUpdate()
                ->with(['event', 'ticketType', 'checkedInBy'])
                ->first();

            if (! $ticket instanceof Ticket) {
                return [
                    'state' => 'invalid',
                    'headline' => 'INVALID TICKET',
                    'message' => "No ticket matched '{$code}'.",
                    'code' => $code,
                ];
            }

            if ($this->selectedEventId && (int) $ticket->event_id !== (int) $this->selectedEventId) {
                return [
                    'state' => 'invalid',
                    'headline' => 'WRONG EVENT',
                    'message' => "Ticket {$ticket->ticket_code} belongs to {$ticket->event?->title}.",
                    'code' => $ticket->ticket_code,
                    'holder' => $ticket->holder_name,
                    'tier' => $ticket->ticketType?->name,
                    'event' => $ticket->event?->title,
                ];
            }

            if ($ticket->status === Ticket::STATUS_CANCELLED) {
                return [
                    'state' => 'invalid',
                    'headline' => 'TICKET CANCELLED',
                    'message' => "Ticket {$ticket->ticket_code} has been cancelled.",
                    'code' => $ticket->ticket_code,
                    'holder' => $ticket->holder_name,
                    'tier' => $ticket->ticketType?->name,
                    'event' => $ticket->event?->title,
                ];
            }

            if ($ticket->status === Ticket::STATUS_USED) {
                $when = $ticket->checked_in_at?->format('M j, Y g:i:s A') ?? 'earlier';
                $who = $ticket->checkedInBy?->name ?? 'Gate Staff';

                return [
                    'state' => 'used',
                    'headline' => 'ALREADY CHECKED IN',
                    'message' => "Used on {$when} by {$who}.",
                    'code' => $ticket->ticket_code,
                    'holder' => $ticket->holder_name,
                    'tier' => $ticket->ticketType?->name,
                    'event' => $ticket->event?->title,
                ];
            }

            $ticket->update([
                'status' => Ticket::STATUS_USED,
                'checked_in_at' => now(),
                'checked_in_by' => auth('web')->id(),
            ]);

            return [
                'state' => 'valid',
                'headline' => 'VALID ENTRY — CHECKED IN',
                'message' => "Welcome, {$ticket->holder_name}!",
                'code' => $ticket->ticket_code,
                'holder' => $ticket->holder_name,
                'tier' => $ticket->ticketType?->name,
                'event' => $ticket->event?->title,
            ];
        });

        $this->lastScan = $result;
        $this->manualCode = '';
        $this->dispatch('ticket-scan-feedback', state: $result['state']);
    }

    public function submitManualCode(): void
    {
        $this->verifyScan($this->manualCode);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $events = Event::query()->orderByDesc('starts_at')->get(['id', 'title']);

        $baseQuery = Ticket::query()
            ->when($this->selectedEventId, fn ($q) => $q->where('event_id', $this->selectedEventId));

        $totalIssued = (clone $baseQuery)->whereIn('status', [Ticket::STATUS_VALID, Ticket::STATUS_USED])->count();
        $checkedIn = (clone $baseQuery)->where('status', Ticket::STATUS_USED)->count();

        $recentScans = (clone $baseQuery)
            ->where('status', Ticket::STATUS_USED)
            ->with(['event', 'ticketType', 'checkedInBy'])
            ->latest('checked_in_at')
            ->limit(8)
            ->get();

        return [
            'events' => $events,
            'totalIssued' => $totalIssued,
            'checkedIn' => $checkedIn,
            'recentScans' => $recentScans,
        ];
    }
}
