@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Track My Tickets — {{ config('app.name', 'sutra') }}</title>
    <link rel="icon" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
    <x-public-theme />
</head>
<body class="pub-canvas min-h-[100dvh] antialiased">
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
            <a href="{{ route('events.index') }}" class="text-xs sm:text-sm font-medium text-slate-300 hover:text-white transition">
                &larr; Exhibitions
            </a>
        </div>
    </header>

    <main class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-8">
        <section class="glass-surface-3d rounded-3xl sm:rounded-[2.25rem] p-6 sm:p-11 space-y-7 hero-animate">
            <div class="space-y-3">
                <span class="glass-recessed inline-flex px-3.5 py-1 rounded-full text-xs font-medium"
                      style="color: {{ $accentBright }};">
                    Guest Pass Lookup
                </span>
                <h1 class="section-gigantic text-white">Track Tickets</h1>
                <p class="body-readable">
                    Find your purchased passes using your Order Code + Phone Number, or your Email + Phone Number.
                </p>
            </div>

            <form method="POST" action="{{ route('tickets.track.lookup') }}" class="space-y-5">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="order_code" class="block text-xs font-medium text-slate-300 mb-1.5">
                            Order Code <span class="text-slate-500">(or leave blank to search by email)</span>
                        </label>
                        <input id="order_code" name="order_code" type="text"
                               value="{{ old('order_code', $input['order_code'] ?? '') }}"
                               placeholder="e.g. ORD-AB12CD34"
                               class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white uppercase">
                        @error('order_code') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-medium text-slate-300 mb-1.5">
                            Email Address <span class="text-slate-500">(if searching without Order Code)</span>
                        </label>
                        <input id="email" name="email" type="email"
                               value="{{ old('email', $input['email'] ?? '') }}"
                               placeholder="you@example.com"
                               class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white">
                        @error('email') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="phone" class="block text-xs font-medium text-slate-300 mb-1.5">Phone Number *</label>
                        <input id="phone" name="phone" type="text" required
                               value="{{ old('phone', $input['phone'] ?? '') }}"
                               placeholder="Phone number used during booking"
                               class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white">
                        @error('phone') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                @error('lookup')
                    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-400/25 text-xs text-rose-200">
                        {{ $message }}
                    </div>
                @enderror

                <button type="submit"
                        class="glass-emboss-btn w-full py-3.5 rounded-full text-sm font-semibold text-white cursor-pointer">
                    Find My Tickets
                </button>
            </form>
        </section>

        @if (isset($orders))
            <section class="space-y-4">
                <h2 class="text-lg font-light text-white px-1">Matching Orders ({{ $orders->count() }})</h2>
                @if ($orders->isEmpty())
                    <div class="glass-surface-3d rounded-3xl p-6 text-sm text-slate-400">
                        No matching ticket orders were found for those details. Please double-check your phone number and order code or email.
                    </div>
                @else
                    <div class="grid gap-4">
                        @foreach ($orders as $order)
                            <div class="glass-surface-3d rounded-3xl p-6 flex flex-wrap items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2.5">
                                        <span class="font-mono-code text-sm font-semibold text-white">{{ $order->order_code }}</span>
                                        <span class="glass-recessed px-2.5 py-0.5 rounded-full text-[11px] font-medium"
                                              style="color: {{ $order->status === 'verified' ? '#6ee7b7' : ($order->status === 'rejected' ? '#fca5a5' : '#fcd34d') }};">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                    <div class="text-sm text-slate-200">{{ $order->event?->title ?? 'Exhibition' }}</div>
                                    <div class="text-xs text-slate-400">{{ $order->quantity }}x {{ $order->ticketType?->name ?? 'Pass' }} &middot; {{ $order->created_at?->diffForHumans() }}</div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2.5">
                                    <a href="{{ route('ticket-orders.show', $order->order_code) }}"
                                       class="glass-emboss-pill px-4 py-2 rounded-full text-xs font-medium text-white">
                                        View Order
                                    </a>
                                    @if ($order->tickets->isNotEmpty())
                                        <a href="{{ route('ticket-orders.pdf', $order->order_code) }}"
                                           class="glass-emboss-btn px-4 py-2 rounded-full text-xs font-semibold text-white">
                                            Download PDF
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <section id="recent-device-orders" class="hidden space-y-4">
            <h2 class="text-lg font-light text-white px-1">Recent Orders on This Device</h2>
            <div id="recent-device-orders-list" class="grid gap-3 sm:grid-cols-2"></div>
        </section>
    </main>

    <script>
        (function () {
            try {
                const raw = localStorage.getItem('sutra_recent_ticket_orders');
                const items = raw ? JSON.parse(raw) : [];
                if (!Array.isArray(items) || items.length === 0) return;

                const section = document.getElementById('recent-device-orders');
                const list = document.getElementById('recent-device-orders-list');
                if (!section || !list) return;

                items.forEach((item) => {
                    if (!item || !item.order_code || !item.url) return;
                    const card = document.createElement('a');
                    card.href = item.url;
                    card.className = 'glass-surface-3d rounded-2xl p-4 flex items-center justify-between gap-3 hover:border-white/25 transition';

                    const left = document.createElement('div');
                    left.className = 'min-w-0';

                    const code = document.createElement('div');
                    code.className = 'font-mono-code text-sm font-semibold text-white';
                    code.textContent = item.order_code;

                    const title = document.createElement('div');
                    title.className = 'text-xs text-slate-400 truncate mt-0.5';
                    title.textContent = item.event_title || 'Exhibition Order';

                    left.appendChild(code);
                    left.appendChild(title);

                    const badge = document.createElement('span');
                    badge.className = 'glass-recessed px-2.5 py-1 rounded-full text-[11px] font-medium text-cyan-300 shrink-0';
                    badge.textContent = 'Open →';

                    card.appendChild(left);
                    card.appendChild(badge);
                    list.appendChild(card);
                });

                if (list.children.length > 0) {
                    section.classList.remove('hidden');
                }
            } catch (_) {
                // Ignore storage access errors
            }
        })();
    </script>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
