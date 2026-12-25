@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.14)' : 'rgba(100, 116, 139, 0.16)';
    $accentGlow = $isProd ? 'rgba(6, 182, 212, 0.3)' : 'rgba(100, 116, 139, 0.28)';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In — {{ config('app.name', 'maths') }}</title>
    <link rel="icon" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
</head>
<body class="min-h-screen flex flex-col bg-[#03060d] text-slate-100 antialiased"
      style="background-image: radial-gradient(ellipse 70% 50% at 80% 0%, {{ $accentSoft }}, transparent 60%), radial-gradient(ellipse 55% 45% at 15% 95%, rgba(132, 204, 22, 0.08), transparent 60%), radial-gradient(rgba(148, 163, 184, 0.08) 1px, transparent 1px); background-size: 100% 100%, 100% 100%, 26px 26px;">

    <header class="border-b border-white/10 bg-[#070b16]/70 backdrop-blur-xl">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="hover:opacity-90 transition">
                <x-brand-logo />
            </a>
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ url('/school/register') }}" class="px-3.5 py-1.5 rounded-full border border-white/15 bg-white/5 hover:bg-white/10 text-slate-200 transition text-xs font-medium">
                    Register School
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-md rounded-3xl border border-white/10 bg-[#090e1c]/80 backdrop-blur-2xl p-8 shadow-2xl"
             style="box-shadow: 0 28px 70px -18px rgba(0, 0, 0, 0.75), inset 0 1px 0 rgba(255, 255, 255, 0.08);">
            <div class="mb-6 flex justify-center">
                <x-brand-logo size="lg" :show-version="false" />
            </div>
            <div class="mb-7">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-widest mb-3"
                      style="background: {{ $accentSoft }}; border: 1px solid {{ $accentGlow }}; color: {{ $isProd ? '#67e8f9' : '#cbd5e1' }};">
                    <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $accent }};"></span>
                    Unified Portal Access
                </span>
                <h1 class="text-3xl font-light tracking-tight text-white">Sign in</h1>
                <p class="mt-1.5 text-sm text-slate-400">
                    Sign in with your administrator or school email to open your workspace.
                </p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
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
                        class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 transition"
                        style="--tw-ring-color: {{ $accentGlow }};"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 transition"
                        style="--tw-ring-color: {{ $accentGlow }};"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-white/20 bg-slate-900 text-cyan-500 focus:ring-0">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ url('/school/register') }}" class="hover:text-white transition">
                        New school? Register
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl py-2.5 px-4 text-sm font-semibold text-white transition hover:brightness-110 active:scale-[0.99] cursor-pointer"
                    style="background: {{ $accent }}; box-shadow: 0 10px 24px -8px {{ $accentGlow }};"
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
