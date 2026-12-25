@php
    $isProd = app()->environment('production');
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
    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/events') }}"><x-brand-logo /></a>
            <a href="{{ route('events.show', $order->event) }}" class="text-xs font-semibold text-slate-300 hover:text-white transition">
                &larr; Back to Event
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-12 space-y-8">
        <section class="glass-surface-3d rounded-[2rem] p-8 motion-reveal" style="--stagger: 0;">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="text-xs uppercase tracking-widest text-slate-400">Ticket Order</div>
                    <h1 class="section-gigantic text-white mt-1">{{ $order->order_code }}</h1>
                    <p class="text-sm text-slate-400 mt-1.5">
                        {{ $order->event->title }} &middot; {{ $order->quantity }}x {{ $order->ticketType->name }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="glass-recessed px-3.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider"
                          style="color: {{ $order->status === 'verified' ? '#6ee7b7' : ($order->status === 'rejected' ? '#fca5a5' : '#fcd34d') }};">
                        {{ ucfirst($order->status) }}
                    </span>

                    @if ($order->tickets->isNotEmpty())
                        <a href="{{ route('ticket-orders.print', $order->order_code) }}" target="_blank"
                           class="glass-emboss-btn px-4 py-2 rounded-full text-xs font-semibold text-white">
                            Print All Thermal Tickets
                        </a>
                    @endif
                </div>
            </div>

            @if ($order->status === 'pending')
                <div class="mt-5 p-4 rounded-2xl bg-amber-500/10 border border-amber-400/25 text-sm text-amber-200">
                    Your payment proof (Ref: <strong>{{ $order->reference_number }}</strong>) has been received and is awaiting administrator verification. Refresh this page once approved to view &amp; print your QR tickets.
                </div>
            @elseif ($order->status === 'rejected')
                <div class="mt-5 p-4 rounded-2xl bg-rose-500/10 border border-rose-400/25 text-sm text-rose-200">
                    Order rejected: {{ $order->rejection_reason ?? 'Payment could not be verified.' }}
                </div>
            @endif
        </section>

        @if ($order->tickets->isNotEmpty())
            <section class="grid gap-5 sm:grid-cols-2">
                @foreach ($order->tickets as $idx => $ticket)
                    <div class="glass-surface-3d glass-tilt rounded-3xl p-6 flex flex-col items-center text-center gap-4 motion-reveal" style="--stagger: {{ $idx + 1 }};">
                        <div class="w-full flex items-center justify-between text-xs text-slate-400">
                            <span class="font-semibold uppercase tracking-wider text-slate-200">{{ $ticket->ticketType->name }}</span>
                            <span class="glass-recessed px-2.5 py-0.5 rounded-full text-slate-200 uppercase">{{ $ticket->status }}</span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-white shadow-xl">
                            {!! $ticket->qrSvg(160) !!}
                        </div>

                        <div>
                            <div class="font-mono text-base font-bold tracking-widest text-white">{{ $ticket->ticket_code }}</div>
                            <div class="text-sm text-slate-300 mt-0.5">{{ $ticket->holder_name }}</div>
                        </div>

                        <div class="flex gap-2.5 w-full">
                            <a href="{{ route('tickets.print', ['ticketCode' => $ticket->ticket_code, 'width' => '80']) }}" target="_blank"
                               class="glass-emboss-pill flex-1 py-2 rounded-xl text-xs font-semibold text-white">
                                Print 80mm
                            </a>
                            <a href="{{ route('tickets.print', ['ticketCode' => $ticket->ticket_code, 'width' => '58']) }}" target="_blank"
                               class="glass-emboss-pill flex-1 py-2 rounded-xl text-xs font-semibold text-white">
                                Print 58mm
                            </a>
                        </div>
                    </div>
                @endforeach
            </section>
        @endif
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
