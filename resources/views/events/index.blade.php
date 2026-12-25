@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
    $statusLabels = [
        \App\Models\Event::STATUS_OPEN => 'Open',
        \App\Models\Event::STATUS_ONGOING => 'Happening Now',
        \App\Models\Event::STATUS_COMPLETED => 'Past Exhibition',
    ];
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Maths Exhibitions — {{ config('app.name', 'maths') }}</title>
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
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}"><x-brand-logo /></a>
            <nav class="flex items-center gap-4 sm:gap-6 text-xs font-medium">
                <x-reverb-status-indicator />
                <a href="{{ url('/') }}" class="text-slate-300 hover:text-white transition hidden sm:inline">Home</a>
                <a href="{{ url('/school/register') }}" class="glass-emboss-pill px-4 py-2 rounded-full text-slate-100 hidden sm:inline-flex">
                    Register School
                </a>
                <a href="{{ url('/login') }}" class="glass-emboss-btn px-4 py-2 rounded-full text-white font-semibold">
                    Sign In
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-16 sm:py-24 space-y-16">
        <div class="scroll-hero-stage space-y-5 max-w-4xl">
            <span class="hero-animate glass-recessed inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-medium"
                  style="color: {{ $accentBright }};">
                Maths Exhibitions
            </span>
            <h1 class="hero-animate scroll-hero-title hero-gigantic text-white">
                Upcoming &amp; active<br>
                <span style="color: {{ $accentBright }};">exhibitions</span>
            </h1>
            <p class="hero-animate body-minimal max-w-md">
                Browse live mathematics demonstrations, speaker sessions, and school booths — and book your visitor passes online.
            </p>
        </div>

        @if ($events->isEmpty())
            <div class="glass-surface-3d rounded-3xl p-12 text-center body-minimal motion-reveal">
                No exhibitions are currently published. Check back soon.
            </div>
        @else
            <div class="grid gap-8 md:grid-cols-2">
                @foreach ($events as $event)
                    @php
                        $lowestTier = $event->ticketTypes->sortBy(fn ($t) => $t->effectivePrice($event))->first();
                    @endphp
                    <article class="glass-surface-3d glass-tilt rounded-3xl p-8 sm:p-9 flex flex-col justify-between gap-8 motion-reveal">
                        <div class="space-y-6">
                            <div class="flex items-center justify-between gap-3">
                                <span class="glass-recessed px-3 py-1 rounded-full text-[11px] font-medium"
                                      style="color: {{ $accentBright }};">
                                    {{ $statusLabels[$event->status] ?? ucfirst($event->status) }}
                                </span>
                                <span class="meta-minimal">
                                    {{ $event->exhibitors_count }} {{ \Illuminate\Support\Str::plural('School', $event->exhibitors_count) }}
                                    &middot;
                                    {{ $event->sessions_count }} {{ \Illuminate\Support\Str::plural('Session', $event->sessions_count) }}
                                </span>
                            </div>

                            <div class="space-y-2.5">
                                <h2 class="card-title-thin text-white">{{ $event->title }}</h2>
                                @if ($event->theme)
                                    <p class="meta-minimal text-slate-300">{{ $event->theme }}</p>
                                @endif
                                @if ($event->description)
                                    <p class="body-minimal line-clamp-2">{{ $event->description }}</p>
                                @endif
                            </div>

                            <div class="glass-recessed rounded-2xl p-4 grid gap-3.5 sm:grid-cols-2">
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">Where</span>
                                    <span class="meta-minimal text-slate-200 font-medium">{{ $event->venue ?? 'Venue to be announced' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">When</span>
                                    <span class="meta-minimal text-slate-200 font-medium">{{ $event->starts_at?->format('M j, Y · g:i A') ?? 'TBA' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">Visitor Passes</span>
                                    <span class="meta-minimal text-slate-200 font-medium">
                                        @if ($lowestTier)
                                            From {{ $lowestTier->formattedPrice($event) }}
                                        @else
                                            Opening soon
                                        @endif
                                    </span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">School Registration</span>
                                    <span class="meta-minimal text-slate-200 font-medium">{{ $event->registration_deadline?->format('M j, Y') ?? 'Open' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('events.show', $event) }}"
                               class="glass-emboss-pill px-5 py-2.5 rounded-full text-xs font-medium text-white">
                                View Details &amp; Schedule
                            </a>
                            @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                                <a href="{{ route('events.checkout', $event) }}"
                                   class="glass-emboss-btn px-5 py-2.5 rounded-full text-xs font-semibold text-white">
                                    Get Tickets
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
