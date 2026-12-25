@php
    $isProd = app()->environment('production');
    $releases = \App\Services\ChangelogService::releases();
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.14)' : 'rgba(100, 116, 139, 0.16)';
@endphp

<dialog
    id="version-timeline-dialog"
    aria-labelledby="version-timeline-title"
    style="margin: auto; padding: 0; border: 1px solid rgba(255, 255, 255, 0.14); border-radius: 1.5rem; max-width: 40rem; width: calc(100% - 2rem); max-height: 82vh; background: linear-gradient(155deg, rgba(16, 25, 46, 0.92) 0%, rgba(7, 11, 22, 0.96) 100%); backdrop-filter: blur(34px) saturate(160%); -webkit-backdrop-filter: blur(34px) saturate(160%); color: #f8fafc; box-shadow: 0 32px 72px -18px rgba(0, 0, 0, 0.85), inset 0 1px 0 rgba(255, 255, 255, 0.2); overflow: hidden; font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;"
>
    <div style="display: flex; align-items: center; justify-content: space-between; padding: 1.15rem 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
        <div style="display: flex; align-items: center; gap: 0.65rem;">
            <span style="width: 0.55rem; height: 0.55rem; border-radius: 9999px; background: {{ $accent }}; box-shadow: 0 0 8px {{ $accent }};"></span>
            <h2 id="version-timeline-title" style="font-size: 1.25rem; font-weight: 200; letter-spacing: -0.02em; margin: 0; color: #ffffff;">
                Version Timeline
            </h2>
        </div>
        <div style="display: flex; align-items: center; gap: 0.85rem;">
            <a
                href="{{ url('/changelog') }}"
                style="font-size: 0.8rem; font-weight: 500; color: {{ $accentBright }}; text-decoration: none;"
            >
                Full page &rarr;
            </a>
            <button
                type="button"
                onclick="document.getElementById('version-timeline-dialog')?.close()"
                aria-label="Close version timeline"
                style="border: 1px solid rgba(255, 255, 255, 0.14); background: rgba(255, 255, 255, 0.06); color: #cbd5e1; width: 2rem; height: 2rem; border-radius: 9999px; cursor: pointer; font-size: 1.1rem; line-height: 1;"
            >
                &times;
            </button>
        </div>
    </div>

    <div style="padding: 1.5rem; overflow-y: auto; max-height: calc(82vh - 4.5rem);">
        @forelse ($releases as $release)
            <div style="position: relative; padding-left: 1.5rem; padding-bottom: 1.65rem; border-left: 1px solid rgba(255, 255, 255, 0.14);">
                <span style="position: absolute; left: -0.36rem; top: 0.25rem; width: 0.65rem; height: 0.65rem; border-radius: 9999px; background: {{ $accent }}; box-shadow: 0 0 8px {{ $accent }};"></span>
                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.55rem; margin-bottom: 0.5rem;">
                    <span style="display: inline-block; padding: 0.2rem 0.65rem; border-radius: 9999px; font-family: 'JetBrains Mono', ui-monospace, monospace; font-size: 0.78rem; font-weight: 600; background: {{ $accentSoft }}; color: {{ $accentBright }}; border: 1px solid rgba(255, 255, 255, 0.12);">
                        {{ $release['version'] }}
                    </span>
                    <span style="display: inline-block; padding: 0.15rem 0.55rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; background: rgba(255, 255, 255, 0.07); color: #cbd5e1;">
                        {{ $release['type_label'] ?? 'Patch' }}
                    </span>
                    @if ($release['date'])
                        <span style="font-size: 0.8rem; color: #94a3b8;">
                            {{ $release['date'] }}
                        </span>
                    @endif
                </div>

                @foreach ($release['sections'] as $section => $items)
                    <div style="margin-top: 0.5rem;">
                        <div style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.07em; color: #64748b; margin-bottom: 0.25rem;">
                            {{ $section }}
                        </div>
                        <ul style="margin: 0; padding-left: 1.15rem; font-size: 0.88rem; line-height: 1.6; color: #cbd5e1; font-weight: 300;">
                            @foreach ($items as $item)
                                <li style="margin-bottom: 0.2rem;">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        @empty
            <p style="font-size: 0.9rem; color: #94a3b8; margin: 0;">No releases recorded yet in changelog.md.</p>
        @endforelse
    </div>
</dialog>

<style>
    #version-timeline-dialog::backdrop {
        background: rgba(3, 6, 13, 0.72);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
</style>

<script>
    window.addEventListener('open-version-timeline', function () {
        var dialog = document.getElementById('version-timeline-dialog');
        if (dialog && typeof dialog.showModal === 'function') {
            dialog.showModal();
        }
    });

    document.getElementById('version-timeline-dialog')?.addEventListener('click', function (event) {
        if (event.target === this) {
            this.close();
        }
    });
</script>
