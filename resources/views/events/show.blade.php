@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#67e8f9' : '#cbd5e1';
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }} — {{ config('app.name', 'maths') }}</title>
    <link rel="icon" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
    <x-public-theme />
</head>
<body class="pub-canvas min-h-screen antialiased">
    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/events') }}"><x-brand-logo /></a>
            <div class="flex items-center gap-3 text-xs font-semibold">
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white transition">&larr; All Events</a>
                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                    <a href="{{ route('events.checkout', $event) }}" class="glass-emboss-btn px-4 py-2 rounded-full text-white">
                        Get Tickets
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12 space-y-12">
        <section class="glass-surface-3d rounded-[2rem] p-8 sm:p-11 motion-reveal" style="--stagger: 0;">
            <div class="flex flex-wrap items-start justify-between gap-8">
                <div class="max-w-3xl space-y-4">
                    <span class="glass-recessed inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-widest"
                          style="color: {{ $accentBright }};">
                        {{ ucfirst($event->status) }} Exhibition
                    </span>
                    <h1 class="hero-gigantic text-white">{{ $event->title }}</h1>
                    @if ($event->theme)
                        <p class="text-lg font-light text-slate-200">{{ $event->theme }}</p>
                    @endif
                    @if ($event->description)
                        <p class="text-sm text-slate-400 leading-relaxed max-w-2xl">{{ $event->description }}</p>
                    @endif

                    <div class="glass-recessed rounded-2xl p-4 sm:p-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4 text-xs text-slate-300">
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-slate-500">Venue</span>
                            <strong class="text-white font-medium">{{ $event->venue ?? 'TBA' }}</strong>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-slate-500">Starts</span>
                            <strong class="text-white font-medium">{{ $event->starts_at?->format('M j, Y g:i A') ?? 'TBA' }}</strong>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-slate-500">Ends</span>
                            <strong class="text-white font-medium">{{ $event->ends_at?->format('M j, Y g:i A') ?? 'TBA' }}</strong>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-slate-500">Exhibitor Fee</span>
                            <strong class="text-white font-medium">{{ $event->formattedFeeLabel() }}</strong>
                        </div>
                    </div>
                </div>

                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                    <a href="{{ route('events.checkout', $event) }}"
                       class="glass-emboss-btn px-6 py-3.5 rounded-full text-sm font-semibold text-white">
                        Book Entry Tickets &rarr;
                    </a>
                @endif
            </div>
        </section>

        @if ($event->ticketTypes->isNotEmpty())
            <section class="space-y-5 motion-reveal" style="--stagger: 1;">
                <h2 class="section-gigantic text-white">Ticket Packages</h2>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($event->ticketTypes as $tier)
                        <div class="glass-surface-3d glass-tilt rounded-3xl p-6 flex flex-col justify-between gap-4">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xl font-light text-white">{{ $tier->name }}</h3>
                                    <span class="glass-recessed px-3 py-1 rounded-full text-xs font-semibold" style="color: {{ $accentBright }};">
                                        {{ $tier->formattedPrice($event) }}
                                    </span>
                                </div>
                                @if ($tier->description)
                                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">{{ $tier->description }}</p>
                                @endif
                            </div>
                            <div class="text-xs text-slate-400 pt-3 border-t border-white/10">
                                @if ($tier->availableQuantity($event->getKey()) !== null)
                                    {{ $tier->availableQuantity($event->getKey()) }} pass(es) remaining
                                @else
                                    Open availability
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($event->sessions->isNotEmpty())
            <section class="space-y-5 motion-reveal" style="--stagger: 2;">
                <h2 class="section-gigantic text-white">Schedule &amp; Demonstrations</h2>
                <div class="grid gap-3.5">
                    @foreach ($event->sessions as $session)
                        <div class="glass-surface-3d rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <div class="text-sm font-semibold text-white">{{ $session->title }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">
                                    {{ ucwords(str_replace('_', ' ', $session->session_type)) }}
                                    @if ($session->speaker_name) &middot; {{ $session->speaker_name }} @endif
                                </div>
                            </div>
                            <div class="glass-recessed px-4 py-2 rounded-xl text-xs text-slate-300 text-right">
                                <div class="font-medium text-white">{{ $session->zone_or_hall ?? 'Main Hall' }}</div>
                                <div class="text-slate-400">{{ $session->starts_at?->format('M j, g:i A') ?? 'TBA' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($event->exhibitors->isNotEmpty())
            <section class="space-y-5 motion-reveal" style="--stagger: 3;">
                <h2 class="section-gigantic text-white">Confirmed Exhibitor Schools</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($event->exhibitors as $exhibitor)
                        <div class="glass-surface-3d glass-tilt rounded-2xl p-5 flex items-start gap-4">
                            @if ($exhibitor->school?->logo)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($exhibitor->school->logo) }}"
                                     alt="{{ $exhibitor->school->name }}"
                                     class="w-12 h-12 object-contain shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-white truncate">{{ $exhibitor->school?->name }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $exhibitor->exhibit_title ?? 'Maths Exhibition Booth' }}</div>
                                <div class="text-[11px] text-slate-400 mt-1.5">
                                    Booth: <strong class="text-slate-200">{{ $exhibitor->booth_number ?? 'TBA' }}</strong>
                                    &middot; {{ $exhibitor->students->count() }} student(s)
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
