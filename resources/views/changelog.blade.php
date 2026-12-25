@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
    $releases = \App\Services\ChangelogService::releases();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Version Timeline — {{ config('app.name', 'sutra') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}">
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
            <a href="{{ url('/') }}" class="shrink-0">
                <x-brand-logo />
            </a>
            <nav class="flex items-center gap-3 sm:gap-5 text-xs sm:text-sm font-medium">
                <x-reverb-status-indicator />
                <a href="{{ url('/') }}" class="text-slate-300 hover:text-white transition hidden sm:inline">Home</a>
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white transition">Exhibitions</a>
                <a href="{{ url('/login') }}" class="glass-emboss-btn px-4 py-2 rounded-full text-white font-semibold">Sign In</a>
            </nav>
        </div>
    </header>

    <main class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-12">
        <div class="space-y-4">
            <span class="hero-animate glass-recessed inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-medium"
                  style="color: {{ $accentBright }};">
                Release History
            </span>
            <h1 class="hero-animate hero-gigantic text-white">
                Version <span style="color: {{ $accentBright }};">timeline</span>
            </h1>
            <p class="hero-animate body-readable">
                What is new across every release of sutra.
            </p>
        </div>

        <div class="glass-surface-3d rounded-3xl sm:rounded-[2rem] p-6 sm:p-10 space-y-8 motion-reveal">
            @foreach ($releases as $release)
                <article class="relative pl-6 border-l border-white/15 space-y-3">
                    <span class="absolute -left-[5px] top-1.5 w-2.5 h-2.5 rounded-full" style="background: {{ $accent }};"></span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="font-mono-code text-base sm:text-lg font-medium text-white">{{ $release['version'] }}</span>
                        @if (! empty($release['type_label']))
                            <span class="glass-recessed px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wider" style="color: {{ $accentBright }};">
                                {{ $release['type_label'] }}
                            </span>
                        @endif
                        @if (! empty($release['date']))
                            <span class="meta-readable">{{ $release['date'] }}</span>
                        @endif
                    </div>

                    @if (! empty($release['sections']))
                        <div class="space-y-2.5">
                            @foreach ($release['sections'] as $section => $items)
                                <div>
                                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">{{ $section }}</div>
                                    <ul class="space-y-1.5 body-readable list-disc list-inside">
                                        @foreach ($items as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
