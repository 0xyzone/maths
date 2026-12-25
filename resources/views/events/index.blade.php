@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.14)' : 'rgba(100, 116, 139, 0.16)';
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
</head>
<body class="min-h-screen bg-[#03060d] text-slate-100 antialiased"
      style="background-image: radial-gradient(ellipse 75% 45% at 80% 0%, {{ $accentSoft }}, transparent 60%);">

    <header class="border-b border-white/10 bg-[#070b16]/75 backdrop-blur-xl">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}"><x-brand-logo /></a>
            <nav class="flex items-center gap-4 text-xs font-semibold">
                <a href="{{ url('/login') }}" class="px-4 py-2 rounded-full text-white" style="background: {{ $accent }};">
                    Sign In
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12 space-y-10">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-widest mb-3"
                  style="background: {{ $accentSoft }}; color: {{ $isProd ? '#67e8f9' : '#cbd5e1' }};">
                Maths Exhibitions
            </span>
            <h1 class="text-4xl sm:text-5xl font-extralight tracking-tight text-white">Upcoming &amp; Active Exhibitions</h1>
            <p class="mt-2 text-sm text-slate-400 max-w-2xl">
                Explore live mathematics demonstrations, pro-mathematician keynotes, and school exhibitor booths—and book your entry tickets online.
            </p>
        </div>

        @if ($events->isEmpty())
            <div class="rounded-3xl border border-white/10 bg-[#090e1c]/75 p-12 text-center text-slate-400">
                No exhibitions are currently published. Check back soon!
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($events as $event)
                    <article class="rounded-3xl border border-white/10 bg-[#090e1c]/80 backdrop-blur-2xl p-7 flex flex-col justify-between gap-6">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider"
                                      style="background: {{ $accentSoft }}; color: {{ $isProd ? '#67e8f9' : '#cbd5e1' }};">
                                    {{ ucfirst($event->status) }}
                                </span>
                                <span class="text-xs text-slate-400">
                                    {{ $event->exhibitors_count }} Exhibitors &middot; {{ $event->sessions_count }} Sessions
                                </span>
                            </div>

                            <h2 class="text-2xl font-light text-white tracking-tight">{{ $event->title }}</h2>
                            @if ($event->theme)
                                <p class="text-sm text-slate-400 mt-1">{{ $event->theme }}</p>
                            @endif

                            <div class="mt-4 space-y-1 text-xs text-slate-400">
                                <div>Venue: <span class="text-slate-200">{{ $event->venue ?? 'TBA' }}</span></div>
                                <div>Starts: <span class="text-slate-200">{{ $event->starts_at?->format('M j, Y g:i A') ?? 'TBA' }}</span></div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3 pt-4 border-t border-white/10">
                            <a href="{{ route('events.show', $event) }}"
                               class="px-4 py-2 rounded-full border border-white/15 bg-white/5 hover:bg-white/10 text-xs font-semibold text-white transition">
                                View Details &amp; Schedule
                            </a>
                            @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                                <a href="{{ route('events.checkout', $event) }}"
                                   class="px-4 py-2 rounded-full text-xs font-semibold text-white transition hover:brightness-110"
                                   style="background: {{ $accent }};">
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
