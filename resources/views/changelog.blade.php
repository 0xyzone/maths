@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentBright = $isProd ? '#67e8f9' : '#cbd5e1';
    $releases = \App\Services\ChangelogService::releases();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Changelog — {{ config('app.name', 'maths') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
    <x-public-theme />
</head>
<body class="pub-canvas min-h-screen antialiased">
    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}">
                <x-brand-logo />
            </a>
            <nav class="flex items-center gap-3 text-xs font-semibold">
                <x-reverb-status-indicator />
                <a href="{{ url('/') }}" class="text-slate-300 hover:text-white transition">Home</a>
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white transition">Exhibitions</a>
                <a href="{{ url('/login') }}" class="glass-emboss-btn px-4 py-2 rounded-full text-white">Sign In</a>
            </nav>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-12 space-y-10">
        <div class="motion-reveal" style="--stagger: 0;">
            <span class="glass-recessed inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-widest mb-4"
                  style="color: {{ $accentBright }};">
                Release History
            </span>
            <h1 class="hero-gigantic text-white">Version<br>Timeline</h1>
            <p class="mt-4 text-sm text-slate-400">
                Live release history parsed directly from <code class="text-slate-200">changelog.md</code>.
            </p>
        </div>

        <div class="glass-surface-3d rounded-3xl p-6 sm:p-9 space-y-7 motion-reveal" style="--stagger: 1;">
            @foreach ($releases as $release)
                <article class="relative pl-6 border-l border-white/15 space-y-2">
                    <span class="absolute -left-[5px] top-1.5 w-2.5 h-2.5 rounded-full" style="background: {{ $accent }};"></span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="text-lg font-medium text-white">v{{ $release['version'] }}</span>
                        @if (! empty($release['type']))
                            <span class="glass-recessed px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider" style="color: {{ $accentBright }};">
                                {{ $release['type'] }}
                            </span>
                        @endif
                        @if (! empty($release['date']))
                            <span class="text-xs text-slate-400">{{ $release['date'] }}</span>
                        @endif
                    </div>

                    @if (! empty($release['items']))
                        <ul class="space-y-1.5 text-sm text-slate-300 list-disc list-inside">
                            @foreach ($release['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @endforeach
        </div>
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
