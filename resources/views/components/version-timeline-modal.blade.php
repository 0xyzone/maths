@php
    $isProd = app()->environment('production');
    $releases = \App\Services\ChangelogService::releases();
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.12)' : 'rgba(100, 116, 139, 0.14)';
@endphp

<dialog
    id="version-timeline-dialog"
    aria-labelledby="version-timeline-title"
    style="margin: auto; padding: 0; border: 1px solid rgba(148, 163, 184, 0.25); border-radius: 1rem; max-width: 38rem; width: calc(100% - 2rem); max-height: 82vh; background: #ffffff; color: #0f172a; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.28); overflow: hidden;"
>
    <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem 1.25rem; border-bottom: 1px solid rgba(148, 163, 184, 0.2);">
        <div style="display: flex; align-items: center; gap: 0.6rem;">
            <span style="width: 0.6rem; height: 0.6rem; border-radius: 9999px; background: {{ $accent }};"></span>
            <h2 id="version-timeline-title" style="font-size: 1rem; font-weight: 700; margin: 0;">
                Version Timeline
            </h2>
        </div>
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <a
                href="{{ url('/changelog') }}"
                style="font-size: 0.78rem; font-weight: 600; color: {{ $accent }}; text-decoration: none;"
            >
                Full page &rarr;
            </a>
            <button
                type="button"
                onclick="document.getElementById('version-timeline-dialog')?.close()"
                aria-label="Close version timeline"
                style="border: none; background: rgba(148, 163, 184, 0.15); color: #475569; width: 1.75rem; height: 1.75rem; border-radius: 9999px; cursor: pointer; font-size: 1rem; line-height: 1;"
            >
                &times;
            </button>
        </div>
    </div>

    <div style="padding: 1.25rem; overflow-y: auto; max-height: calc(82vh - 4rem);">
        @forelse ($releases as $release)
            <div style="position: relative; padding-left: 1.5rem; padding-bottom: 1.5rem; border-left: 2px solid {{ $accentSoft }};">
                <span style="position: absolute; left: -0.42rem; top: 0.2rem; width: 0.75rem; height: 0.75rem; border-radius: 9999px; background: {{ $accent }}; border: 2px solid #ffffff;"></span>
                <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 0.5rem;">
                    <span style="display: inline-block; padding: 0.15rem 0.55rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; background: {{ $accentSoft }}; color: {{ $accent }};">
                        {{ $release['version'] }}
                    </span>
                    @php
                        $typeStyles = match ($release['type'] ?? 'patch') {
                            'major' => 'background: rgba(239, 68, 68, 0.12); color: #dc2626;',
                            'minor' => 'background: rgba(6, 182, 212, 0.12); color: #0891b2;',
                            default => 'background: rgba(16, 185, 129, 0.12); color: #059669;',
                        };
                    @endphp
                    <span style="display: inline-block; padding: 0.12rem 0.45rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; {{ $typeStyles }}">
                        {{ $release['type_label'] ?? 'Patch' }}
                    </span>
                    @if ($release['date'])
                        <span style="font-size: 0.78rem; color: #64748b;">
                            {{ $release['date'] }}
                        </span>
                    @endif
                </div>

                @foreach ($release['sections'] as $section => $items)
                    <div style="margin-top: 0.5rem;">
                        <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #64748b; margin-bottom: 0.25rem;">
                            {{ $section }}
                        </div>
                        <ul style="margin: 0; padding-left: 1.1rem; font-size: 0.85rem; line-height: 1.55; color: #334155;">
                            @foreach ($items as $item)
                                <li style="margin-bottom: 0.2rem;">{!! \Illuminate\Support\Str::inlineMarkdown($item) !!}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        @empty
            <p style="font-size: 0.875rem; color: #64748b; margin: 0;">No releases found in changelog.md.</p>
        @endforelse
    </div>
</dialog>

<style>
    #version-timeline-dialog::backdrop {
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
    }
    @media (prefers-color-scheme: dark) {
        #version-timeline-dialog {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }
        #version-timeline-dialog ul {
            color: #cbd5e1 !important;
        }
    }
</style>

<script>
    if (!window.__mathsTimelineBound) {
        window.__mathsTimelineBound = true;
        window.addEventListener('open-version-timeline', () => {
            const dialog = document.getElementById('version-timeline-dialog');
            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            }
        });
        document.addEventListener('click', (event) => {
            const dialog = document.getElementById('version-timeline-dialog');
            if (dialog && event.target === dialog) {
                dialog.close();
            }
        });
    }
</script>
