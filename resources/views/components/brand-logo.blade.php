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
        ? ($isSchoolPanel ? '0 4px 14px -2px rgba(132, 204, 22, 0.42)' : '0 4px 14px -2px rgba(6, 182, 212, 0.42)')
        : '0 4px 12px -2px rgba(71, 85, 105, 0.32)';

    $nodeFill = $isProd ? ($isSchoolPanel ? '#ecfccb' : '#cffafe') : '#e2e8f0';
    $pillBorder = $isProd ? ($isSchoolPanel ? 'rgba(132, 204, 22, 0.42)' : 'rgba(6, 182, 212, 0.38)') : 'rgba(100, 116, 139, 0.38)';
    $pillBg = $isProd ? ($isSchoolPanel ? 'rgba(132, 204, 22, 0.14)' : 'rgba(6, 182, 212, 0.12)') : 'rgba(100, 116, 139, 0.12)';
    $pillText = $isProd ? ($isSchoolPanel ? '#84cc16' : '#22d3ee') : '#94a3b8';
    $pillDot = $isProd ? ($isSchoolPanel ? '#84cc16' : '#06b6d4') : '#64748b';
@endphp

<style>
    @keyframes sutraThreadDraw {
        0% {
            stroke-dashoffset: 64;
            opacity: 0.4;
        }
        100% {
            stroke-dashoffset: 0;
            opacity: 1;
        }
    }

    @keyframes sutraNodePop {
        0% {
            transform: scale(0.4);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .sutra-logo-wrap:hover .sutra-mark {
        transform: translateY(-1px) scale(1.04);
    }

    .sutra-logo-wrap:hover .sutra-node {
        transform: scale(1.28);
    }

    .sutra-mark {
        transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sutra-thread-path {
        stroke-dasharray: 64;
        stroke-dashoffset: 0;
        animation: sutraThreadDraw 900ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .sutra-node {
        transform-box: fill-box;
        transform-origin: center;
        transition: transform 260ms cubic-bezier(0.22, 1, 0.36, 1);
        animation: sutraNodePop 500ms cubic-bezier(0.22, 1, 0.36, 1) 350ms both;
    }

    @media (prefers-reduced-motion: reduce) {
        .sutra-thread-path,
        .sutra-node {
            animation: none !important;
        }
    }
</style>

<div class="sutra-logo-wrap" style="display: inline-flex; align-items: center; gap: 0.625rem; user-select: none;">
    {{-- Animated Sutra Continuous-Thread & Himalayan Vertex Mark --}}
    <span class="sutra-mark" style="display: inline-flex; align-items: center; justify-content: center; width: 2.1rem; height: 2.1rem; border-radius: 0.65rem; flex-shrink: 0; background: {{ $markGradient }}; box-shadow: {{ $markShadow }}, inset 0 1px 0 rgba(255,255,255,0.35);">
        <svg viewBox="0 0 32 32" fill="none" style="width: 1.35rem; height: 1.35rem;" aria-hidden="true">
            <path class="sutra-thread-path" d="M22.5 9.5C22.5 6.8 18.8 5.6 15.8 6.9C12.2 8.4 12.1 12.8 16 15C19.9 17.2 20.1 21.8 16.2 23.4C13.1 24.7 9.5 23.4 9.5 20.6" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
            <circle class="sutra-node" cx="22.5" cy="9.5" r="2.2" fill="{{ $nodeFill }}"/>
            <circle class="sutra-node" cx="9.5" cy="20.6" r="2.2" fill="{{ $nodeFill }}"/>
        </svg>
    </span>

    {{-- Creative Minimal Wordmark --}}
    <span style="display: inline-flex; align-items: baseline; gap: 0.35rem; line-height: 1;">
        <span style="font-size: 1.15rem; letter-spacing: -0.04em;">
            <span style="font-weight: 200;">su</span><span style="font-weight: 600;">tra</span>
        </span>
        <span style="font-size: 0.68rem; font-weight: 400; opacity: 0.62; letter-spacing: 0.02em;">सूत्र</span>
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
