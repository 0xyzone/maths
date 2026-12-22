@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.12)' : 'rgba(100, 116, 139, 0.14)';
    $releases = \App\Services\ChangelogService::releases();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Changelog — {{ config('app.name', 'maths') }}</title>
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
            -webkit-font-smoothing: antialiased;
        }
        @media (prefers-color-scheme: dark) {
            body { background: #090d16; color: #f1f5f9; }
            .card { background: #0f172a !important; border-color: rgba(148, 163, 184, 0.18) !important; }
            .muted { color: #94a3b8 !important; }
            .item-list { color: #cbd5e1 !important; }
        }
    </style>
</head>
<body>
    <header style="border-bottom: 1px solid rgba(148, 163, 184, 0.2); backdrop-filter: blur(10px);">
        <div style="max-width: 56rem; margin: 0 auto; padding: 1rem 1.5rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
            <a href="{{ url('/') }}" style="text-decoration: none; color: inherit;">
                <x-brand-logo />
            </a>
            <nav style="display: flex; align-items: center; gap: 0.85rem; font-size: 0.875rem; font-weight: 500;">
                <x-reverb-status-indicator />
                <a href="{{ url('/') }}" style="color: inherit; text-decoration: none; opacity: 0.8;">Home</a>
                <a href="{{ url('/portal') }}" style="padding: 0.4rem 0.85rem; border-radius: 0.5rem; background: {{ $accent }}; color: #ffffff; text-decoration: none; font-weight: 600;">Portal</a>
            </nav>
        </div>
    </header>

    <main style="max-width: 56rem; margin: 0 auto; padding: 2.5rem 1.5rem 4rem;">
        <div style="margin-bottom: 2rem;">
            <span style="display: inline-block; padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; background: {{ $accentSoft }}; color: {{ $accent }}; margin-bottom: 0.75rem;">
                Release History
            </span>
            <h1 style="margin: 0 0 0.4rem; font-size: 1.875rem; font-weight: 700; letter-spacing: -0.025em;">
                Version Timeline
            </h1>
            <p class="muted" style="margin: 0; font-size: 0.95rem; color: #475569;">
                Live timeline parsed directly from <code style="font-size: 0.85em;">changelog.md</code>.
            </p>
        </div>

        <div class="card" style="background: #ffffff; border: 1px solid rgba(148, 163, 184, 0.22); border-radius: 1rem; padding: 2rem;">
            @forelse ($releases as $release)
                <article style="position: relative; padding-left: 1.75rem; padding-bottom: {{ $loop->last ? '0' : '2rem' }}; border-left: 2px solid {{ $accentSoft }};">
                    <span style="position: absolute; left: -0.45rem; top: 0.2rem; width: 0.8rem; height: 0.8rem; border-radius: 9999px; background: {{ $accent }}; box-shadow: 0 0 0 4px {{ $accentSoft }};"></span>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                        <span style="display: inline-block; padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.8rem; font-weight: 700; background: {{ $accentSoft }}; color: {{ $accent }};">
                            {{ $release['version'] }}
                        </span>
                        @php
                            $typeStyles = match ($release['type'] ?? 'patch') {
                                'major' => 'background: rgba(239, 68, 68, 0.12); color: #dc2626;',
                                'minor' => 'background: rgba(6, 182, 212, 0.12); color: #0891b2;',
                                default => 'background: rgba(16, 185, 129, 0.12); color: #059669;',
                            };
                        @endphp
                        <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; {{ $typeStyles }}">
                            {{ $release['type_label'] ?? 'Patch' }}
                        </span>
                        @if ($release['date'])
                            <time class="muted" style="font-size: 0.85rem; color: #64748b;">
                                {{ $release['date'] }}
                            </time>
                        @endif
                    </div>

                    @foreach ($release['sections'] as $section => $items)
                        <div style="margin-top: 0.85rem;">
                            <h2 class="muted" style="margin: 0 0 0.4rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b;">
                                {{ $section }}
                            </h2>
                            <ul class="item-list" style="margin: 0; padding-left: 1.2rem; font-size: 0.925rem; line-height: 1.65; color: #334155;">
                                @foreach ($items as $item)
                                    <li style="margin-bottom: 0.3rem;">{!! \Illuminate\Support\Str::inlineMarkdown($item) !!}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </article>
            @empty
                <p class="muted" style="margin: 0; color: #64748b;">No releases found in changelog.md.</p>
            @endforelse
        </div>
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
