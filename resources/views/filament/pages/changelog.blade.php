<x-filament-panels::page>
    <div style="max-width: 52rem;">
        <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
            <span style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.8rem; font-weight: 700; background: {{ $isProd ? 'rgba(6, 182, 212, 0.14)' : 'rgba(100, 116, 139, 0.16)' }}; color: {{ $isProd ? '#0891b2' : '#475569' }};">
                Current: {{ $latestVersion }} ({{ $isProd ? 'Production' : ucfirst(app()->environment()) }})
            </span>
            <span style="font-size: 0.85rem; opacity: 0.7;">
                Source: <code>changelog.md</code>
            </span>
        </div>

        <div style="border: 1px solid rgba(148, 163, 184, 0.22); border-radius: 0.85rem; padding: 1.75rem;">
            @forelse ($releases as $release)
                <div style="position: relative; padding-left: 1.5rem; padding-bottom: {{ $loop->last ? '0' : '1.75rem' }}; border-left: 2px solid {{ $isProd ? 'rgba(6, 182, 212, 0.25)' : 'rgba(100, 116, 139, 0.25)' }};">
                    <span style="position: absolute; left: -0.42rem; top: 0.2rem; width: 0.75rem; height: 0.75rem; border-radius: 9999px; background: {{ $isProd ? '#06b6d4' : '#64748b' }};"></span>

                    <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 0.5rem;">
                        <span style="font-weight: 700; font-size: 1rem;">{{ $release['version'] }}</span>
                        <x-filament::badge :color="match ($release['type'] ?? 'patch') { 'major' => 'danger', 'minor' => 'info', default => 'success' }">
                            {{ $release['type_label'] ?? 'Patch' }}
                        </x-filament::badge>
                        @if ($release['date'])
                            <span style="font-size: 0.82rem; opacity: 0.65;">{{ $release['date'] }}</span>
                        @endif
                    </div>

                    @foreach ($release['sections'] as $section => $items)
                        <div style="margin-top: 0.65rem;">
                            <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; opacity: 0.65; margin-bottom: 0.25rem;">
                                {{ $section }}
                            </div>
                            <ul style="margin: 0; padding-left: 1.15rem; font-size: 0.9rem; line-height: 1.6;">
                                @foreach ($items as $item)
                                    <li style="margin-bottom: 0.25rem;">{!! \Illuminate\Support\Str::inlineMarkdown($item) !!}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            @empty
                <p style="margin: 0; opacity: 0.7;">No releases found in changelog.md.</p>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
