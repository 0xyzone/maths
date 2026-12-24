@php
    /** @var array<int, array<string, mixed>> $items */
    /** @var string $emptyText */
@endphp

@if ($items !== [])
    <div style="display: flex; flex-direction: column; gap: 0.42rem; padding: 0.15rem 0;">
        @foreach ($items as $item)
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.4rem; font-size: 0.78rem; line-height: 1.35;">
                <span style="font-weight: 600; color: #94a3b8; font-size: 0.72rem; letter-spacing: 0.01em;">
                    {{ $item['label'] }}
                </span>

                @if ($item['type'] === 'image_diff')
                    @if ($item['old_url'])
                        <a href="{{ $item['old_url'] }}" target="_blank" rel="noopener" title="Previous image" style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.15rem; border-radius: 0.45rem; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.28);">
                            <img src="{{ $item['old_url'] }}" alt="Previous {{ $item['label'] }}" style="width: 1.85rem; height: 1.85rem; object-fit: contain; border-radius: 0.3rem; display: block;">
                        </a>
                    @elseif ($item['old_exists'] === false && filled($item['old_raw']))
                        <span style="padding: 0.12rem 0.48rem; border-radius: 9999px; font-size: 0.7rem; background: rgba(148, 163, 184, 0.12); border: 1px solid rgba(148, 163, 184, 0.22); color: #94a3b8;">
                            Previous (replaced)
                        </span>
                    @else
                        <span style="padding: 0.12rem 0.48rem; border-radius: 9999px; font-size: 0.7rem; background: rgba(148, 163, 184, 0.1); border: 1px solid rgba(148, 163, 184, 0.2); color: #94a3b8;">
                            None
                        </span>
                    @endif

                    <span style="color: #64748b; font-size: 0.75rem;">&rarr;</span>

                    @if ($item['new_url'])
                        <a href="{{ $item['new_url'] }}" target="_blank" rel="noopener" title="Latest image" style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.15rem; border-radius: 0.45rem; background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.35);">
                            <img src="{{ $item['new_url'] }}" alt="Latest {{ $item['label'] }}" style="width: 1.85rem; height: 1.85rem; object-fit: contain; border-radius: 0.3rem; display: block;">
                        </a>
                    @elseif ($item['new_exists'] === false && filled($item['new_raw']))
                        <span style="padding: 0.12rem 0.48rem; border-radius: 9999px; font-size: 0.7rem; background: rgba(148, 163, 184, 0.12); border: 1px solid rgba(148, 163, 184, 0.22); color: #94a3b8;">
                            Image removed
                        </span>
                    @else
                        <span style="padding: 0.12rem 0.48rem; border-radius: 9999px; font-size: 0.7rem; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.28); color: #fca5a5;">
                            Removed
                        </span>
                    @endif
                @elseif ($item['type'] === 'diff')
                    <span style="padding: 0.12rem 0.5rem; border-radius: 9999px; font-size: 0.72rem; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.24); color: #fca5a5; text-decoration: line-through; text-decoration-color: rgba(252, 165, 165, 0.55);">
                        {{ $item['old'] }}
                    </span>
                    <span style="color: #64748b; font-size: 0.75rem;">&rarr;</span>
                    <span style="padding: 0.12rem 0.52rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 500; background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #6ee7b7;">
                        {{ $item['new'] }}
                    </span>
                @else
                    <span style="padding: 0.12rem 0.52rem; border-radius: 9999px; font-size: 0.72rem; background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.24); color: #bae6fd;">
                        {{ $item['value'] }}
                    </span>
                @endif
            </div>
        @endforeach
    </div>
@else
    <span style="display: inline-flex; align-items: center; padding: 0.14rem 0.55rem; border-radius: 9999px; font-size: 0.72rem; background: rgba(148, 163, 184, 0.1); border: 1px solid rgba(148, 163, 184, 0.2); color: #94a3b8;">
        {{ $emptyText }}
    </span>
@endif
