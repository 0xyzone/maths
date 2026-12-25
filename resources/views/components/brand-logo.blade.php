@props([
    'inFilament' => false,
])

@php
    $isProd = app()->environment('production');
    $isSchoolPanel = $inFilament && \Filament\Facades\Filament::getCurrentPanel()?->getId() === 'school';
    $version = \App\Services\ChangelogService::latestVersion();
    $envLabel = $isProd ? 'PROD' : strtoupper(app()->environment());

    $markGradient = $isProd
        ? ($isSchoolPanel
            ? 'linear-gradient(135deg, #a3e635 0%, #84cc16 55%, #65a30d 100%)'
            : 'linear-gradient(135deg, #22d3ee 0%, #06b6d4 55%, #0891b2 100%)')
        : 'linear-gradient(135deg, #94a3b8 0%, #64748b 55%, #475569 100%)';

    $markShadow = $isProd
        ? ($isSchoolPanel ? '0 2px 8px rgba(132, 204, 22, 0.35)' : '0 2px 8px rgba(6, 182, 212, 0.35)')
        : '0 2px 6px rgba(71, 85, 105, 0.25)';

    $dotFill = $isProd ? ($isSchoolPanel ? '#ecfccb' : '#cffafe') : '#e2e8f0';
    $pillBorder = $isProd ? ($isSchoolPanel ? 'rgba(132, 204, 22, 0.42)' : 'rgba(6, 182, 212, 0.38)') : 'rgba(100, 116, 139, 0.38)';
    $pillBg = $isProd ? ($isSchoolPanel ? 'rgba(132, 204, 22, 0.14)' : 'rgba(6, 182, 212, 0.12)') : 'rgba(100, 116, 139, 0.12)';
    $pillText = $isProd ? ($isSchoolPanel ? '#65a30d' : '#0891b2') : '#475569';
    $pillDot = $isProd ? ($isSchoolPanel ? '#84cc16' : '#06b6d4') : '#64748b';
@endphp

<div style="display: inline-flex; align-items: center; gap: 0.625rem; user-select: none;">
    {{-- Geometric M Brand Mark (Cyan/Lime in Production, Grayed-out Slate in Local) --}}
    <span style="display: inline-flex; align-items: center; justify-content: center; width: 2rem; height: 2rem; border-radius: 0.55rem; flex-shrink: 0; background: {{ $markGradient }}; box-shadow: {{ $markShadow }};">
        <svg viewBox="0 0 32 32" fill="none" style="width: 1.25rem; height: 1.25rem;" aria-hidden="true">
            <path d="M7.5 23.5V8.5L16 17.75L24.5 8.5V23.5" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="16" cy="23.25" r="1.5" fill="{{ $dotFill }}"/>
        </svg>
    </span>

    {{-- Wordmark --}}
    <span style="font-weight: 700; font-size: 1.05rem; letter-spacing: -0.025em; line-height: 1;">
        maths
    </span>

    {{-- Interactive Version Pill --}}
    <button
        type="button"
        title="View version timeline ({{ $envLabel }})"
        onclick="event.preventDefault(); event.stopPropagation(); window.dispatchEvent(new CustomEvent('open-version-timeline'));"
        style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.175rem 0.55rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.02em; line-height: 1.2; cursor: pointer; transition: transform 150ms ease, opacity 150ms ease; border: 1px solid {{ $pillBorder }}; background: {{ $pillBg }}; color: {{ $pillText }};"
        onmouseover="this.style.transform='translateY(-1px)'"
        onmouseout="this.style.transform='translateY(0)'"
    >
        <span style="width: 0.4rem; height: 0.4rem; border-radius: 9999px; background: {{ $pillDot }};"></span>
        <span>{{ $version }}</span>
    </button>
</div>
