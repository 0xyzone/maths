@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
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
    <div class="scroll-progress-bar" aria-hidden="true"></div>
    <div class="ambient-stage" aria-hidden="true">
        <div class="ambient-orb ambient-orb--one"></div>
        <div class="ambient-orb ambient-orb--two"></div>
        <div class="ambient-orb ambient-orb--three"></div>
    </div>

    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="shrink-0"><x-brand-logo /></a>
            <div class="flex items-center gap-3 text-xs sm:text-sm font-medium">
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white transition">&larr; All Exhibitions</a>
                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                    <a href="{{ route('events.checkout', $event) }}" class="glass-emboss-btn px-4 py-2 rounded-full text-white font-semibold">
                        Get Tickets
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-16 lg:py-20 space-y-16 sm:space-y-24">
        <section class="glass-surface-3d rounded-3xl sm:rounded-[2.25rem] p-6 sm:p-12">
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-8">
                <div class="max-w-3xl space-y-5">
                    <span class="hero-animate glass-recessed inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-medium"
                          style="color: {{ $accentBright }};">
                        {{ ucfirst($event->status) }} Exhibition
                    </span>
                    <h1 class="hero-animate hero-gigantic text-white">{{ $event->title }}</h1>
                    @if ($event->theme)
                        <p class="hero-animate body-readable text-slate-200">{{ $event->theme }}</p>
                    @endif
                    @if ($event->description)
                        <p class="hero-animate body-readable max-w-xl">{{ $event->description }}</p>
                    @endif

                    <div class="hero-animate glass-recessed rounded-2xl p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <span class="block text-xs font-medium text-slate-400">Where</span>
                            <strong class="meta-readable text-white font-medium">{{ $event->venue ?? 'Venue to be announced' }}</strong>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-slate-400">Starts</span>
                            <strong class="meta-readable text-white font-medium">{{ $event->starts_at?->format('M j, Y · g:i A') ?? 'TBA' }}</strong>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-slate-400">Ends</span>
                            <strong class="meta-readable text-white font-medium">{{ $event->ends_at?->format('M j, Y · g:i A') ?? 'TBA' }}</strong>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-slate-400">School Exhibitor Fee</span>
                            <strong class="meta-readable text-white font-medium">{{ $event->formattedFeeLabel() }}</strong>
                        </div>
                    </div>
                </div>

                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                    <div class="hero-animate w-full lg:w-auto">
                        <a href="{{ route('events.checkout', $event) }}"
                           class="glass-emboss-btn w-full lg:w-auto px-6 py-3.5 rounded-full text-sm font-semibold text-white inline-flex items-center justify-center gap-2">
                            <span>Book Entry Passes</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        @if ($event->ticketTypes->isNotEmpty())
            <section class="space-y-8">
                <div class="space-y-2 scroll-title">
                    <p class="meta-readable">Entry Options</p>
                    <h2 class="section-gigantic text-white">Ticket <span style="color: {{ $accentBright }};">passes</span></h2>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($event->ticketTypes as $tier)
                        <div class="glass-surface-3d glass-tilt rounded-3xl p-6 sm:p-7 flex flex-col justify-between gap-5 motion-reveal">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xl font-extralight text-white">{{ $tier->name }}</h3>
                                    <span class="glass-recessed px-3 py-1 rounded-full text-xs font-semibold" style="color: {{ $accentBright }};">
                                        {{ $tier->formattedPrice($event) }}
                                    </span>
                                </div>
                                @if ($tier->description)
                                    <p class="body-readable mt-3">{{ $tier->description }}</p>
                                @endif
                            </div>
                            <div class="meta-readable pt-3 border-t border-white/10">
                                @if ($tier->availableQuantity($event->getKey()) !== null)
                                    {{ $tier->availableQuantity($event->getKey()) }} pass(es) remaining
                                @else
                                    Available at standard capacity
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($event->sessions->isNotEmpty())
            <section class="space-y-8">
                <div class="space-y-2 scroll-title">
                    <p class="meta-readable">Lineup &amp; Timings</p>
                    <h2 class="section-gigantic text-white">Schedule &amp; <span style="color: {{ $accentBright }};">demonstrations</span></h2>
                </div>
                <div class="grid gap-4">
                    @foreach ($event->sessions as $session)
                        <div class="glass-surface-3d rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 motion-reveal">
                            <div>
                                <div class="text-base font-medium text-white">{{ $session->title }}</div>
                                <div class="meta-readable mt-1">
                                    {{ ucwords(str_replace('_', ' ', $session->session_type)) }}
                                    @if ($session->speaker_name) &middot; {{ $session->speaker_name }} @endif
                                </div>
                            </div>
                            <div class="glass-recessed px-4 py-2.5 rounded-xl meta-readable sm:text-right">
                                <div class="font-medium text-white">{{ $session->zone_or_hall ?? 'Main Hall' }}</div>
                                <div>{{ $session->starts_at?->format('M j, g:i A') ?? 'TBA' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($event->exhibitors->isNotEmpty())
            <section class="space-y-8">
                <div class="space-y-2 scroll-title">
                    <p class="meta-readable">Participating Schools</p>
                    <h2 class="section-gigantic text-white">Confirmed <span style="color: {{ $accentBright }};">exhibitors</span></h2>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($event->exhibitors as $exhibitor)
                        <div class="glass-surface-3d glass-tilt rounded-2xl p-6 flex items-start gap-4 motion-reveal">
                            @if ($exhibitor->school?->logo)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($exhibitor->school->logo) }}"
                                     alt="{{ $exhibitor->school->name }}"
                                     class="w-12 h-12 object-contain shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="text-base font-medium text-white truncate">{{ $exhibitor->school?->name }}</div>
                                <div class="meta-readable mt-0.5">{{ $exhibitor->exhibit_title ?? 'Maths Exhibition Booth' }}</div>
                                <div class="meta-readable mt-1.5">
                                    Booth: <strong class="text-slate-200">{{ $exhibitor->booth_number ?? 'TBA' }}</strong>
                                    &middot; {{ $exhibitor->students->count() }} {{ \Illuminate\Support\Str::plural('student', $exhibitor->students->count()) }}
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
