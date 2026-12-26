@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order {{ $order->order_code }} — {{ config('app.name', 'maths') }}</title>
    <link rel="icon" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
    <x-public-theme />
</head>
<body class="pub-canvas min-h-screen antialiased">
    <div class="scroll-progress-bar" aria-hidden="true"></div>
    <div class="ambient-stage" aria-hidden="true">
        <div class="ambient-orb ambient-orb--one"></div>
        <div class="ambient-orb ambient-orb--two"></div>
        <div class="ambient-orb ambient-orb--three"></div>
        <div class="ambient-logo-float">
            <div class="ambient-logo-cursor">
                <x-brand-logo size="hero" :mark-only="true" />
            </div>
        </div>
    </div>

    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="shrink-0"><x-brand-logo /></a>
            <div class="flex items-center gap-4 text-xs sm:text-sm font-medium">
                <a href="{{ route('tickets.track') }}" class="text-slate-300 hover:text-white transition">
                    Track Tickets
                </a>
                <a href="{{ route('events.show', $order->event) }}" class="text-slate-300 hover:text-white transition">
                    &larr; Back to Event
                </a>
            </div>
        </div>
    </header>

    <main class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-8">
        <section class="glass-surface-3d rounded-3xl sm:rounded-[2.25rem] p-6 sm:p-11 hero-animate">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="meta-readable">Your Ticket Order</div>
                    <h1 class="section-gigantic text-white mt-1">{{ $order->order_code }}</h1>
                    <p class="body-readable mt-2">
                        {{ $order->event->title }} &middot; {{ $order->quantity }}x {{ $order->ticketType->name }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="glass-recessed px-3.5 py-1 rounded-full text-xs font-medium"
                          style="color: {{ $order->status === 'verified' ? '#6ee7b7' : ($order->status === 'rejected' ? '#fca5a5' : '#fcd34d') }};">
                        {{ ucfirst($order->status) }}
                    </span>

                    @if ($order->tickets->isNotEmpty())
                        <a href="{{ route('ticket-orders.pdf', $order->order_code) }}"
                           class="glass-emboss-btn px-4 py-2 rounded-full text-xs font-semibold text-white">
                            Download All Tickets (PDF)
                        </a>
                        <a href="{{ route('ticket-orders.print', $order->order_code) }}" target="_blank"
                           class="glass-emboss-pill px-4 py-2 rounded-full text-xs font-semibold text-white">
                            Print All Thermal Tickets
                        </a>
                    @endif
                </div>
            </div>

            @if ($order->status === 'pending')
                <div class="mt-5 p-4 rounded-2xl bg-amber-500/10 border border-amber-400/25 text-sm text-amber-200">
                    Your payment proof (Ref: <strong>{{ $order->reference_number }}</strong>) has been received and is waiting for team review. Refresh this page once confirmed to view and print your QR passes.
                </div>
            @elseif ($order->status === 'rejected')
                <div class="mt-5 p-4 rounded-2xl bg-rose-500/10 border border-rose-400/25 text-sm text-rose-200">
                    Order could not be confirmed: {{ $order->rejection_reason ?? 'Payment could not be verified.' }}
                </div>
            @endif
        </section>

        @if ($order->tickets->isNotEmpty())
            <section class="grid gap-5 sm:grid-cols-2">
                @foreach ($order->tickets as $ticket)
                    <div class="glass-surface-3d glass-tilt rounded-3xl p-7 flex flex-col items-center text-center gap-5 motion-reveal">
                        <div class="w-full flex items-center justify-between text-xs text-slate-400">
                            <span class="font-medium text-slate-200">{{ $ticket->ticketType->name }}</span>
                            <span class="glass-recessed px-2.5 py-0.5 rounded-full text-slate-200 uppercase text-[10px]">{{ $ticket->status }}</span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-white shadow-xl">
                            {!! $ticket->qrSvg(160) !!}
                        </div>

                        <div>
                            <div class="font-mono-code text-base font-medium tracking-widest text-white">{{ $ticket->ticket_code }}</div>
                            <div class="text-sm text-slate-300 mt-0.5">{{ $ticket->holder_name }}</div>
                        </div>

                        <div class="flex flex-col gap-2 w-full">
                            <a href="{{ route('tickets.pdf', $ticket->ticket_code) }}"
                               class="glass-emboss-btn w-full py-2.5 rounded-xl text-xs font-semibold text-white text-center">
                                Download PDF Pass
                            </a>
                            <div class="flex gap-2.5 w-full">
                                <a href="{{ route('tickets.print', ['ticketCode' => $ticket->ticket_code, 'width' => '80']) }}" target="_blank"
                                   class="glass-emboss-pill flex-1 py-2 rounded-xl text-xs font-medium text-white">
                                    Print 80mm
                                </a>
                                <a href="{{ route('tickets.print', ['ticketCode' => $ticket->ticket_code, 'width' => '58']) }}" target="_blank"
                                   class="glass-emboss-pill flex-1 py-2 rounded-xl text-xs font-medium text-white">
                                    Print 58mm
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </section>
        @endif
    </main>

    <script>
        (function () {
            const orderCode = @json($order->order_code);
            const currentStatus = @json($order->status);
            const eventTitle = @json($order->event?->title ?? 'Exhibition');
            const orderUrl = @json(route('ticket-orders.show', $order->order_code));

            try {
                const key = 'sutra_recent_ticket_orders';
                const existing = JSON.parse(localStorage.getItem(key) || '[]');
                const filtered = Array.isArray(existing)
                    ? existing.filter((item) => item && item.order_code !== orderCode)
                    : [];
                filtered.unshift({
                    order_code: orderCode,
                    event_title: eventTitle,
                    status: currentStatus,
                    url: orderUrl,
                    updated_at: Date.now(),
                });
                localStorage.setItem(key, JSON.stringify(filtered.slice(0, 10)));
            } catch (_) {
                // Ignore storage quota/privacy errors
            }

            function subscribeOrderStatus() {
                if (!window.Echo) return false;
                window.Echo.channel(`ticket-order.${orderCode}`)
                    .listen('.TicketOrderUpdated', (payload) => {
                        if (payload && payload.status && payload.status !== currentStatus) {
                            window.location.reload();
                        }
                    });
                return true;
            }

            if (currentStatus === 'pending' && !subscribeOrderStatus()) {
                let tries = 0;
                const timer = setInterval(() => {
                    tries++;
                    if (subscribeOrderStatus() || tries >= 25) {
                        clearInterval(timer);
                    }
                }, 400);
            }
        })();
    </script>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
