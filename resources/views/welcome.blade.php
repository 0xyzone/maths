@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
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

    $statusLabels = [
        \App\Models\Event::STATUS_OPEN => 'Open',
        \App\Models\Event::STATUS_ONGOING => 'Happening Now',
        \App\Models\Event::STATUS_COMPLETED => 'Past Exhibition',
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'maths') }} — Interactive Maths Exhibitions</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
    <x-public-theme />
</head>
<body class="pub-canvas min-h-screen flex flex-col antialiased">
    <div class="scroll-progress-bar" aria-hidden="true"></div>
    <div class="ambient-stage" aria-hidden="true">
        <div class="ambient-orb ambient-orb--one"></div>
        <div class="ambient-orb ambient-orb--two"></div>
        <div class="ambient-orb ambient-orb--three"></div>
    </div>

    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}">
                <x-brand-logo />
            </a>
            <nav class="flex items-center gap-3 sm:gap-5 text-xs font-medium">
                <x-reverb-status-indicator />
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white transition hidden sm:inline">Exhibitions</a>
                <a href="#how-it-works" class="text-slate-300 hover:text-white transition hidden md:inline">How It Works</a>
                <a href="{{ url('/school/register') }}" class="glass-emboss-pill px-4 py-2 rounded-full text-slate-100 hidden sm:inline-flex items-center">
                    Register School
                </a>
                <a href="{{ url('/login') }}" class="glass-emboss-btn px-4 py-2 rounded-full text-white font-semibold inline-flex items-center">
                    Sign In
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-6 py-14 sm:py-20 space-y-24">
        {{-- Editorial Hero --}}
        <section class="glass-surface-3d rounded-[2.25rem] p-8 sm:p-14 lg:p-16">
            <div class="max-w-3xl space-y-7">
                <div class="hero-animate inline-flex items-center gap-2.5 glass-recessed px-4 py-1.5 rounded-full text-xs text-slate-300">
                    <span class="w-2 h-2 rounded-full" style="background: {{ $accent }};"></span>
                    <span>Live Maths Exhibitions &amp; Student Showcases</span>
                </div>

                <h1 class="hero-animate hero-gigantic text-white">
                    See mathematics<br>
                    <span class="font-editorial" style="color: {{ $accentBright }};">come alive.</span>
                </h1>

                <p class="hero-animate text-base sm:text-lg font-light text-slate-300/90 leading-relaxed max-w-2xl">
                    Walk through hands-on school booths, watch live demonstrations by mathematicians, and book your entry pass in seconds — built for curious visitors, families, and schools.
                </p>

                <div class="hero-animate flex flex-wrap items-center gap-3.5 pt-1">
                    <a href="{{ route('events.index') }}"
                       class="glass-emboss-btn px-7 py-3.5 rounded-full text-sm font-semibold text-white inline-flex items-center gap-2">
                        <span>Browse Exhibitions</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="{{ url('/school/register') }}"
                       class="glass-emboss-pill px-6 py-3.5 rounded-full text-sm font-medium text-slate-100 inline-flex items-center">
                        Register a School
                    </a>
                </div>
            </div>
        </section>

        {{-- Featured Exhibitions --}}
        <section class="space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4 motion-reveal">
                <div class="space-y-2">
                    <p class="text-xs font-medium text-slate-400">Upcoming &amp; Active Events</p>
                    <h2 class="section-gigantic text-white">
                        Choose an <span class="font-editorial" style="color: {{ $accentBright }};">exhibition</span>
                    </h2>
                </div>
                <a href="{{ route('events.index') }}" class="glass-emboss-pill px-4 py-2 rounded-full text-xs font-medium text-slate-200 inline-flex items-center gap-1.5">
                    <span>See all events</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            @if ($featuredEvents->isEmpty())
                <div class="glass-surface-3d rounded-3xl p-12 text-center space-y-3 motion-reveal">
                    <p class="text-base text-slate-200 font-light">New exhibition dates are being announced soon.</p>
                    <p class="text-xs text-slate-400">Schools can register ahead of time to reserve an exhibitor spot.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ($featuredEvents as $event)
                        @php
                            $lowestTier = $event->ticketTypes->sortBy(fn ($t) => $t->effectivePrice($event))->first();
                        @endphp
                        <article class="glass-surface-3d glass-tilt rounded-3xl p-7 sm:p-8 flex flex-col justify-between gap-7 motion-reveal">
                            <div class="space-y-5">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="glass-recessed px-3 py-1 rounded-full text-[11px] font-medium"
                                          style="color: {{ $accentBright }};">
                                        {{ $statusLabels[$event->status] ?? ucfirst($event->status) }}
                                    </span>
                                    <span class="text-xs text-slate-400">
                                        {{ $event->exhibitors_count }} {{ \Illuminate\Support\Str::plural('School', $event->exhibitors_count) }}
                                        &middot;
                                        {{ $event->sessions_count }} {{ \Illuminate\Support\Str::plural('Session', $event->sessions_count) }}
                                    </span>
                                </div>

                                <div class="space-y-2">
                                    <h3 class="text-2xl sm:text-3xl font-light text-white tracking-tight">{{ $event->title }}</h3>
                                    @if ($event->theme)
                                        <p class="text-sm text-slate-300 font-light">{{ $event->theme }}</p>
                                    @endif
                                    @if ($event->description)
                                        <p class="text-xs text-slate-400 leading-relaxed line-clamp-2">{{ $event->description }}</p>
                                    @endif
                                </div>

                                <div class="glass-recessed rounded-2xl p-4 grid gap-3 sm:grid-cols-2 text-xs">
                                    <div>
                                        <span class="block text-[11px] text-slate-500">Where</span>
                                        <span class="text-slate-200 font-medium">{{ $event->venue ?? 'Venue to be announced' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-slate-500">When</span>
                                        <span class="text-slate-200 font-medium">{{ $event->starts_at?->format('M j, Y · g:i A') ?? 'Date to be announced' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-slate-500">Visitor Passes</span>
                                        <span class="text-slate-200 font-medium">
                                            @if ($lowestTier)
                                                From {{ $lowestTier->formattedPrice($event) }}
                                            @else
                                                Opening soon
                                            @endif
                                        </span>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-slate-500">School Exhibitor Fee</span>
                                        <span class="text-slate-200 font-medium">{{ $event->formattedFeeLabel() }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                <a href="{{ route('events.show', $event) }}"
                                   class="glass-emboss-pill px-5 py-2.5 rounded-full text-xs font-medium text-white">
                                    Explore Event
                                </a>
                                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                                    <a href="{{ route('events.checkout', $event) }}"
                                       class="glass-emboss-btn px-5 py-2.5 rounded-full text-xs font-semibold text-white">
                                        Get Passes
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Simple Human Guide --}}
        <section id="how-it-works" class="space-y-8">
            <div class="space-y-2 motion-reveal">
                <p class="text-xs font-medium text-slate-400">Simple from start to finish</p>
                <h2 class="section-gigantic text-white">
                    Built for <span class="font-editorial" style="color: {{ $accentBright }};">visitors &amp; schools</span>
                </h2>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="glass-surface-3d rounded-3xl p-8 space-y-6 motion-reveal">
                    <div class="flex items-center gap-3">
                        <div class="glass-recessed w-10 h-10 rounded-2xl flex items-center justify-center" style="color: {{ $accentBright }};">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-light text-white">For Visitors</h3>
                    </div>
                    <ol class="space-y-4 text-sm text-slate-300 font-light">
                        <li class="flex gap-3">
                            <span class="font-mono-code text-xs text-slate-500 pt-0.5">01</span>
                            <span>Pick an exhibition and review the schedule, speakers, and school booths.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-mono-code text-xs text-slate-500 pt-0.5">02</span>
                            <span>Choose your ticket package and pay via QR or bank transfer (free passes issue immediately).</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-mono-code text-xs text-slate-500 pt-0.5">03</span>
                            <span>Save or print your QR entry pass and scan it quickly at the venue gate.</span>
                        </li>
                    </ol>
                </div>

                <div class="glass-surface-3d rounded-3xl p-8 space-y-6 motion-reveal">
                    <div class="flex items-center gap-3">
                        <div class="glass-recessed w-10 h-10 rounded-2xl flex items-center justify-center" style="color: {{ $accentBright }};">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-light text-white">For Schools</h3>
                    </div>
                    <ol class="space-y-4 text-sm text-slate-300 font-light">
                        <li class="flex gap-3">
                            <span class="font-mono-code text-xs text-slate-500 pt-0.5">01</span>
                            <span>Register your school account and add the students presenting at your booth.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-mono-code text-xs text-slate-500 pt-0.5">02</span>
                            <span>Apply to an open exhibition and upload your payment receipt in the school portal.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-mono-code text-xs text-slate-500 pt-0.5">03</span>
                            <span>Receive booth confirmation and live updates directly in your school dashboard.</span>
                        </li>
                    </ol>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-white/10 bg-[#050811]/70 backdrop-blur-xl">
        <div class="max-w-6xl mx-auto px-6 py-7 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-400">
            <div class="flex items-center gap-3">
                <span>{{ config('app.name', 'maths') }}</span>
                <span>&middot;</span>
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-version-timeline'))" class="hover:text-white transition cursor-pointer">
                    {{ $latestVersion }}
                </button>
            </div>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('events.index') }}" class="hover:text-white transition">Exhibitions</a>
                <a href="{{ url('/school/register') }}" class="hover:text-white transition">Register School</a>
                <a href="{{ url('/changelog') }}" class="hover:text-white transition">Release Notes</a>
                <a href="{{ url('/login') }}" class="hover:text-white transition">Sign In</a>
            </div>
        </div>
    </footer>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
