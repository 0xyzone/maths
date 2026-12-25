@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentHover = $isProd ? '#0891b2' : '#475569';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.12)' : 'rgba(100, 116, 139, 0.12)';
    $latestVersion = \App\Services\ChangelogService::latestVersion();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'maths') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}">
    <x-vite-hot-reload />
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }
        .surface {
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.22);
        }
        .muted { color: #475569; }
        @media (prefers-color-scheme: dark) {
            body { background: #090d16; color: #f1f5f9; }
            .surface { background: #0f172a; border-color: rgba(148, 163, 184, 0.18); }
            .muted { color: #94a3b8; }
        }
    </style>
</head>
<body>
    <header style="border-bottom: 1px solid rgba(148, 163, 184, 0.18);">
        <div style="max-width: 64rem; margin: 0 auto; padding: 1rem 1.5rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
            <a href="{{ url('/') }}" style="text-decoration: none; color: inherit;">
                <x-brand-logo />
            </a>
            <nav style="display: flex; align-items: center; gap: 0.85rem; font-size: 0.875rem; font-weight: 500;">
                <x-reverb-status-indicator />
                <a href="{{ url('/changelog') }}" style="color: inherit; text-decoration: none; opacity: 0.82;">Changelog</a>
                <a href="{{ url('/login') }}" style="padding: 0.45rem 0.95rem; border-radius: 0.5rem; background: {{ $accent }}; color: #ffffff; text-decoration: none; font-weight: 600;">
                    Sign In
                </a>
            </nav>
        </div>
    </header>

    <main style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 3rem 1.5rem;">
        <div class="surface" style="max-width: 44rem; width: 100%; border-radius: 1.25rem; padding: 2.5rem; box-shadow: 0 20px 45px -15px rgba(15, 23, 42, 0.12);">
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background: {{ $accentSoft }}; color: {{ $accent }}; margin-bottom: 1.25rem;">
                <span style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background: {{ $accent }};"></span>
                <span>Welcome</span>
            </div>

            <h1 style="margin: 0 0 0.75rem; font-size: clamp(1.85rem, 4vw, 2.5rem); font-weight: 700; letter-spacing: -0.03em; line-height: 1.15;">
                maths
            </h1>
            <p class="muted" style="margin: 0 0 2rem; font-size: 1rem; line-height: 1.65;">
                Running on <code style="font-size: 0.88em;">{{ request()->getSchemeAndHttpHost() }}</code> at version
                <strong>{{ $latestVersion }}</strong>. Click the version pill in the header at any time to inspect the release timeline from <code style="font-size: 0.88em;">changelog.md</code>.
            </p>

            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                <a href="{{ url('/events') }}" style="display: inline-flex; align-items: center; padding: 0.65rem 1.2rem; border-radius: 0.6rem; background: {{ $accent }}; color: #ffffff; text-decoration: none; font-size: 0.9rem; font-weight: 600;">
                    Explore Exhibitions &amp; Tickets &rarr;
                </a>
                <a href="{{ url('/school/register') }}" class="surface" style="display: inline-flex; align-items: center; padding: 0.65rem 1.2rem; border-radius: 0.6rem; color: inherit; text-decoration: none; font-size: 0.9rem; font-weight: 600;">
                    Register School
                </a>
                <a href="{{ url('/login') }}" class="surface" style="display: inline-flex; align-items: center; padding: 0.65rem 1.2rem; border-radius: 0.6rem; color: inherit; text-decoration: none; font-size: 0.9rem; font-weight: 600;">
                    Sign In
                </a>
                <button
                    type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-version-timeline'))"
                    class="surface"
                    style="display: inline-flex; align-items: center; padding: 0.65rem 1.2rem; border-radius: 0.6rem; color: inherit; cursor: pointer; font-size: 0.9rem; font-weight: 600;"
                >
                    View Version Timeline
                </button>
            </div>
        </div>
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
