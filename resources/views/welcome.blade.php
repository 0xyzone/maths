@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentBright = $isProd ? '#67e8f9' : '#cbd5e1';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.14)' : 'rgba(100, 116, 139, 0.16)';
    $latestVersion = \App\Services\ChangelogService::latestVersion();

    $hasEventsTable = \Illuminate\Support\Facades\Schema::hasTable('events');

    $featuredEvents = $hasEventsTable
        ? \App\Models\Event::query()
            ->whereIn('status', [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING, \App\Models\Event::STATUS_COMPLETED])
            ->withCount(['exhibitors', 'sessions'])
            ->with(['ticketTypes' => fn ($q) => $q->where('is_active', true)->orderBy('price')])
            ->orderByRaw("CASE WHEN status = 'ongoing' THEN 0 WHEN status = 'open' THEN 1 ELSE 2 END")
            ->orderBy('starts_at')
            ->limit(4)
            ->get()
        : collect();

    $openEventsCount = $hasEventsTable
        ? \App\Models\Event::query()
            ->whereIn('status', [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING])
            ->count()
        : 0;
    $exhibitorsCount = \Illuminate\Support\Facades\Schema::hasTable('event_exhibitors')
        ? \App\Models\EventExhibitor::query()->count()
        : 0;
    $sessionsCount = \Illuminate\Support\Facades\Schema::hasTable('event_sessions')
        ? \App\Models\EventSession::query()->count()
        : 0;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'maths') }} — Maths Exhibitions</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
    <x-public-theme />
</head>
<body class="pub-canvas min-h-screen flex flex-col antialiased">
    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="text-decoration-none">
                <x-brand-logo />
            </a>
            <nav class="flex items-center gap-3 sm:gap-5 text-xs font-semibold">
                <x-reverb-status-indicator />
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white transition hidden sm:inline">Exhibitions</a>
                <a href="{{ url('/changelog') }}" class="text-slate-300 hover:text-white transition hidden sm:inline">Changelog</a>
                <a href="{{ url('/school/register') }}" class="glass-emboss-pill px-4 py-2 rounded-full text-slate-100 hidden md:inline-flex items-center">
                    Register School
                </a>
                <a href="{{ url('/login') }}" class="glass-emboss-btn px-4 py-2 rounded-full text-white inline-flex items-center">
                    Sign In
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-6 py-12 sm:py-16 space-y-14">
        <section class="glass-surface-3d rounded-[2rem] p-8 sm:p-12 motion-reveal" style="--stagger: 0;">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <span class="glass-recessed inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-[11px] font-semibold uppercase tracking-widest"
                      style="color: {{ $accentBright }};">
                    <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $accent }};"></span>
                    Mathematics Exhibition Platform &middot; {{ $latestVersion }}
                </span>

                <button
                    type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-version-timeline'))"
                    class="glass-emboss-pill px-3.5 py-1.5 rounded-full text-[11px] font-medium text-slate-300 cursor-pointer">
                    Release Timeline &rarr;
                </button>
            </div>

            <h1 class="hero-gigantic text-white max-w-4xl">
                Maths<br>Exhibitions
            </h1>

            <p class="mt-6 text-base sm:text-lg text-slate-300/90 font-light max-w-2xl leading-relaxed">
                Where schools, students, and mathematicians showcase live mathematical models, interactive demonstrations, and keynotes — with unified exhibitor management and instant QR visitor ticketing.
            </p>

            <div class="mt-8 grid grid-cols-3 gap-3 sm:gap-4 max-w-xl">
                <div class="glass-recessed rounded-2xl p-4">
                    <div class="text-2xl sm:text-3xl font-extralight text-white tabular-nums">{{ $openEventsCount }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-slate-400 mt-1">Active Events</div>
                </div>
                <div class="glass-recessed rounded-2xl p-4">
                    <div class="text-2xl sm:text-3xl font-extralight text-white tabular-nums">{{ $exhibitorsCount }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-slate-400 mt-1">Exhibitor Booths</div>
                </div>
                <div class="glass-recessed rounded-2xl p-4">
                    <div class="text-2xl sm:text-3xl font-extralight text-white tabular-nums">{{ $sessionsCount }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-slate-400 mt-1">Live Sessions</div>
                </div>
            </div>

            <div class="mt-9 flex flex-wrap items-center gap-3.5">
                <a href="{{ route('events.index') }}" class="glass-emboss-btn px-6 py-3 rounded-full text-sm font-semibold text-white inline-flex items-center gap-2">
                    Explore Exhibitions &amp; Tickets &rarr;
                </a>
                <a href="{{ url('/school/register') }}" class="glass-emboss-pill px-6 py-3 rounded-full text-sm font-semibold text-slate-100 inline-flex items-center">
                    Register School
                </a>
                <a href="{{ url('/login') }}" class="glass-emboss-pill px-5 py-3 rounded-full text-sm font-medium text-slate-300 inline-flex items-center">
                    Sign In
                </a>
            </div>
        </section>

        <section class="space-y-6">
            <div class="flex flex-wrap items-end justify-between gap-4 motion-reveal" style="--stagger: 1;">
                <div>
                    <div class="text-xs uppercase tracking-widest text-slate-400 mb-2">Live &amp; Upcoming</div>
                    <h2 class="section-gigantic text-white">Featured Exhibitions</h2>
                </div>
                <a href="{{ route('events.index') }}" class="glass-emboss-pill px-4 py-2 rounded-full text-xs font-semibold text-slate-200">
                    View All Exhibitions &rarr;
                </a>
            </div>

            @if ($featuredEvents->isEmpty())
                <div class="glass-surface-3d rounded-3xl p-12 text-center text-slate-400 motion-reveal" style="--stagger: 2;">
                    No exhibitions are currently published. Check back soon or sign in to create the first event.
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ($featuredEvents as $idx => $event)
                        <article class="glass-surface-3d glass-tilt rounded-3xl p-7 flex flex-col justify-between gap-6 motion-reveal" style="--stagger: {{ $idx + 2 }};">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="glass-recessed px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider"
                                          style="color: {{ $accentBright }};">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                    <span class="text-xs text-slate-400">
                                        {{ $event->exhibitors_count }} Exhibitors &middot; {{ $event->sessions_count }} Sessions
                                    </span>
                                </div>

                                <div>
                                    <h3 class="text-2xl sm:text-3xl font-extralight text-white tracking-tight">{{ $event->title }}</h3>
                                    @if ($event->theme)
                                        <p class="text-sm text-slate-300 mt-1">{{ $event->theme }}</p>
                                    @endif
                                    @if ($event->description)
                                        <p class="text-xs text-slate-400 mt-2 line-clamp-2 leading-relaxed">{{ $event->description }}</p>
                                    @endif
                                </div>

                                <div class="glass-recessed rounded-2xl p-4 grid gap-2 sm:grid-cols-2 text-xs text-slate-400">
                                    <div>
                                        <span class="block text-[10px] uppercase tracking-wider text-slate-500">Venue</span>
                                        <span class="text-slate-200 font-medium">{{ $event->venue ?? 'TBA' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] uppercase tracking-wider text-slate-500">Schedule</span>
                                        <span class="text-slate-200 font-medium">{{ $event->starts_at?->format('M j, Y g:i A') ?? 'TBA' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] uppercase tracking-wider text-slate-500">Exhibitor Fee</span>
                                        <span class="text-slate-200 font-medium">{{ $event->formattedFeeLabel() }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] uppercase tracking-wider text-slate-500">Ticket Passes</span>
                                        <span class="text-slate-200 font-medium">
                                            {{ $event->ticketTypes->isNotEmpty() ? $event->ticketTypes->count().' package(s)' : 'TBA' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-3 pt-2">
                                <a href="{{ route('events.show', $event) }}"
                                   class="glass-emboss-pill px-4 py-2 rounded-full text-xs font-semibold text-white">
                                    View Details &amp; Schedule
                                </a>
                                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                                    <a href="{{ route('events.checkout', $event) }}"
                                       class="glass-emboss-btn px-4 py-2 rounded-full text-xs font-semibold text-white">
                                        Get Tickets &rarr;
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
