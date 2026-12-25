@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In — {{ config('app.name', 'sutra') }}</title>
    <link rel="icon" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
    <x-public-theme />
</head>
<body class="pub-canvas min-h-screen flex flex-col antialiased">
    <div class="ambient-stage" aria-hidden="true">
        <div class="ambient-orb ambient-orb--one"></div>
        <div class="ambient-orb ambient-orb--two"></div>
        <div class="ambient-orb ambient-orb--three"></div>
        <div class="ambient-logo-float">
            <x-brand-logo size="hero" :mark-only="true" />
        </div>
    </div>

    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="hover:opacity-90 transition shrink-0">
                <x-brand-logo />
            </a>
            <div class="flex items-center gap-3 text-xs sm:text-sm font-medium">
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white transition hidden sm:inline">Exhibitions</a>
                <a href="{{ url('/school/register') }}" class="glass-emboss-pill px-4 py-2 rounded-full text-slate-100">
                    Register School
                </a>
            </div>
        </div>
    </header>

    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-10 sm:p-6">
        <div class="glass-surface-3d w-full max-w-md rounded-3xl sm:rounded-[2.25rem] p-7 sm:p-10 hero-animate">
            <div class="mb-7 space-y-3">
                <span class="glass-recessed inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-medium"
                      style="color: {{ $accentBright }};">
                    <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $accent }};"></span>
                    Unified Portal Access
                </span>
                <h1 class="section-gigantic text-white">Sign in</h1>
                <p class="body-readable">
                    Sign in with your administrator or school email to open your workspace.
                </p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-medium text-slate-300 mb-1.5">
                        Email Address
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="you@example.edu"
                        class="ds-input w-full rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-slate-300 mb-1.5">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="ds-input w-full rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-white/20 bg-slate-900 text-cyan-500">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ url('/school/register') }}" class="hover:text-white transition">
                        New school? Register
                    </a>
                </div>

                <button
                    type="submit"
                    class="glass-emboss-btn w-full rounded-full px-5 py-3.5 text-sm font-semibold text-white cursor-pointer"
                >
                    Sign In
                </button>
            </form>
        </div>
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
