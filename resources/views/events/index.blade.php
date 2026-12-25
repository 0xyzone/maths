@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#67e8f9' : '#cbd5e1';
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
    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}"><x-brand-logo /></a>
            <nav class="flex items-center gap-3 sm:gap-4 text-xs font-semibold">
                <x-reverb-status-indicator />
                <a href="{{ url('/') }}" class="text-slate-300 hover:text-white transition hidden sm:inline">Home</a>
                <a href="{{ url('/school/register') }}" class="glass-emboss-pill px-4 py-2 rounded-full text-slate-100 hidden sm:inline-flex">
                    Register School
                </a>
                <a href="{{ url('/login') }}" class="glass-emboss-btn px-4 py-2 rounded-full text-white">
                    Sign In
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12 space-y-10">
        <div class="motion-reveal" style="--stagger: 0;">
            <span class="glass-recessed inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-widest mb-4"
                  style="color: {{ $accentBright }};">
                Maths Exhibitions
            </span>
            <h1 class="hero-gigantic text-white">Upcoming &amp; Active<br>Exhibitions</h1>
            <p class="mt-4 text-sm sm:text-base font-light text-slate-300/90 max-w-2xl">
                Explore live mathematics demonstrations, pro-mathematician keynotes, and school exhibitor booths — and book your entry tickets online.
            </p>
        </div>

        @if ($events->isEmpty())
            <div class="glass-surface-3d rounded-3xl p-12 text-center text-slate-400 motion-reveal" style="--stagger: 1;">
                No exhibitions are currently published. Check back soon!
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($events as $idx => $event)
                    <article class="glass-surface-3d glass-tilt rounded-3xl p-7 flex flex-col justify-between gap-6 motion-reveal" style="--stagger: {{ $idx + 1 }};">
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
                                <h2 class="text-2xl sm:text-3xl font-extralight text-white tracking-tight">{{ $event->title }}</h2>
                                @if ($event->theme)
                                    <p class="text-sm text-slate-300 mt-1">{{ $event->theme }}</p>
                                @endif
                                @if ($event->description)
                                    <p class="text-xs text-slate-400 mt-2 line-clamp-2 leading-relaxed">{{ $event->description }}</p>
                                @endif
                            </div>

                            <div class="glass-recessed rounded-2xl p-4 grid gap-2.5 sm:grid-cols-2 text-xs text-slate-400">
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">Venue</span>
                                    <span class="text-slate-200 font-medium">{{ $event->venue ?? 'TBA' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">Starts</span>
                                    <span class="text-slate-200 font-medium">{{ $event->starts_at?->format('M j, Y g:i A') ?? 'TBA' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">Exhibitor Fee</span>
                                    <span class="text-slate-200 font-medium">{{ $event->formattedFeeLabel() }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">Registration Deadline</span>
                                    <span class="text-slate-200 font-medium">{{ $event->registration_deadline?->format('M j, Y g:i A') ?? 'Open' }}</span>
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
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
