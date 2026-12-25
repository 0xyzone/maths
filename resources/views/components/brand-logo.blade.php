@props([
    'inFilament' => false,
    'size' => 'md',
    'markOnly' => false,
    'showVersion' => true,
    'subtitle' => null,
])

@php
    $isProd = app()->environment('production');
    $isSchoolPanel = $inFilament && \Filament\Facades\Filament::getCurrentPanel()?->getId() === 'school';
    $version = \App\Services\ChangelogService::latestVersion();
    $envLabel = $isProd ? 'PROD' : strtoupper(app()->environment());
    $uid = uniqid('sutra-');

    $metrics = match ($size) {
        'sm' => ['markW' => '1.85rem', 'markH' => '1.65rem', 'font' => '1.05rem', 'subFont' => '0.58rem', 'gap' => '0.4rem'],
        'lg' => ['markW' => '3rem', 'markH' => '2.68rem', 'font' => '1.5rem', 'subFont' => '0.68rem', 'gap' => '0.6rem'],
        'xl' => ['markW' => '6.5rem', 'markH' => '5.8rem', 'font' => '2.25rem', 'subFont' => '0.75rem', 'gap' => '0.85rem'],
        'hero' => ['markW' => 'min(108vw, 68rem)', 'markH' => 'min(96vw, 60rem)', 'font' => '3rem', 'subFont' => '0.85rem', 'gap' => '1.25rem'],
        default => ['markW' => '2.25rem', 'markH' => '2rem', 'font' => '1.2rem', 'subFont' => '0.62rem', 'gap' => '0.45rem'],
    };

    $envClass = ! $isProd
        ? 'sutra-brand--local'
        : ($isSchoolPanel ? 'sutra-brand--school' : 'sutra-brand--prod');
@endphp

@once
    <style>
        .sutra-brand {
            display: inline-flex;
            align-items: center;
            gap: var(--sb-gap, 0.6rem);
            user-select: none;
            text-decoration: none;
        }

        .sutra-brand__mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: var(--sb-mark-w, 2.25rem);
            height: var(--sb-mark-h, 2rem);
            flex-shrink: 0;
            perspective: 900px;
            transition: transform 320ms cubic-bezier(0.22, 1, 0.36, 1), filter 320ms ease;
        }

        .sutra-brand--prod .sutra-brand__mark {
            filter: drop-shadow(0 4px 14px rgba(6, 182, 212, 0.34));
        }

        .sutra-brand--school .sutra-brand__mark {
            filter: drop-shadow(0 4px 14px rgba(132, 204, 22, 0.34));
        }

        .sutra-brand--local .sutra-brand__mark {
            filter: drop-shadow(0 4px 12px rgba(100, 116, 139, 0.28));
        }

        .sutra-brand:hover .sutra-brand__mark {
            transform: translateY(-1px) scale(1.06);
        }

        .sutra-brand__svg {
            width: 100%;
            height: 100%;
            overflow: visible;
            display: block;
            transform-style: preserve-3d;
            transition: transform 360ms cubic-bezier(0.22, 1, 0.36, 1);
            animation: sutra-prism-depth 6.8s cubic-bezier(0.37, 0, 0.63, 1) infinite;
        }

        .sutra-prism-ghost {
            fill: none;
            stroke-width: 72;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0.16;
        }

        .sutra-prism-arm {
            fill: none;
            stroke-width: 72;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            opacity: 0;
            animation: sutra-prism-loop 6.8s cubic-bezier(0.45, 0, 0.55, 1) infinite;
        }

        .sutra-p1 { animation-delay: 0s; }
        .sutra-p2 { animation-delay: 0.16s; }
        .sutra-p3 { animation-delay: 0.32s; }

        .sutra-prism-glow {
            animation: sutra-prism-pulse 3.4s ease-in-out infinite;
        }

        .sutra-pg1 { animation-delay: 0.8s; }
        .sutra-pg2 { animation-delay: 1.2s; }
        .sutra-pg3 { animation-delay: 1.6s; }

        @keyframes sutra-prism-loop {
            0% {
                stroke-dashoffset: 1;
                opacity: 0;
            }
            2% {
                stroke-dashoffset: 0.96;
                opacity: 1;
            }
            14% {
                stroke-dashoffset: 0;
                opacity: 1;
            }
            76% {
                stroke-dashoffset: 0;
                opacity: 1;
            }
            90% {
                stroke-dashoffset: -1;
                opacity: 1;
            }
            93%, 100% {
                stroke-dashoffset: -1;
                opacity: 0;
            }
        }

        @keyframes sutra-prism-depth {
            0% {
                transform: rotateX(10deg) rotateY(-12deg) rotateZ(-4deg) scale(0.90);
            }
            20% {
                transform: rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1.04);
            }
            50% {
                transform: rotateX(-8deg) rotateY(12deg) rotateZ(5deg) scale(1.08);
            }
            82% {
                transform: rotateX(4deg) rotateY(-6deg) rotateZ(0deg) scale(1.01);
            }
            100% {
                transform: rotateX(10deg) rotateY(-12deg) rotateZ(-4deg) scale(0.90);
            }
        }

        @keyframes sutra-prism-pulse {
            0%, 100% {
                opacity: 0.9;
                filter: brightness(1) saturate(1);
            }
            45% {
                opacity: 1;
                filter: brightness(1.18) saturate(1.12);
            }
        }

        .sutra-brand__text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .sutra-brand__wordmark {
            display: inline-flex;
            align-items: baseline;
            gap: 0.28em;
            font-size: var(--sb-font, 1.125rem);
            letter-spacing: -0.035em;
            line-height: 1.08;
            white-space: nowrap;
            overflow: hidden;
        }

        .sutra-word-slice {
            display: inline-block;
            animation: sutra-text-loop 6.8s cubic-bezier(0.45, 0, 0.55, 1) infinite;
        }

        .sutra-ws-1 { animation-delay: 0.08s; }
        .sutra-ws-2 { animation-delay: 0.18s; }
        .sutra-ws-3 { animation-delay: 0.28s; }

        @keyframes sutra-text-loop {
            0% {
                transform: translateX(-12px);
                opacity: 0;
            }
            4% {
                opacity: 0.4;
            }
            15% {
                transform: translateX(0);
                opacity: 1;
            }
            76% {
                transform: translateX(0);
                opacity: 1;
            }
            89% {
                transform: translateX(10px);
                opacity: 0;
            }
            92%, 100% {
                transform: translateX(-12px);
                opacity: 0;
            }
        }

        .sutra-brand__su {
            font-weight: 300;
            color: #0f172a;
        }

        .dark .sutra-brand__su,
        .pub-canvas .sutra-brand__su {
            color: #f8fafc;
        }

        .sutra-brand--prod .sutra-brand__tra {
            font-weight: 600;
            background: linear-gradient(135deg, #22d3ee 0%, #06b6d4 52%, #818cf8 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sutra-brand--school .sutra-brand__tra {
            font-weight: 600;
            background: linear-gradient(135deg, #a3e635 0%, #84cc16 52%, #10b981 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sutra-brand--local .sutra-brand__tra {
            font-weight: 600;
            background: linear-gradient(135deg, #cbd5e1 0%, #94a3b8 55%, #64748b 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sutra-brand__deva {
            font-size: 0.62em;
            font-weight: 400;
            opacity: 0.56;
            letter-spacing: 0.02em;
        }

        .sutra-brand__sub {
            margin-top: 0.14rem;
            font-size: var(--sb-sub-font, 0.62rem);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            line-height: 1.1;
            opacity: 0.62;
            white-space: nowrap;
        }

        .sutra-brand__version {
            display: inline-flex;
            align-items: center;
            gap: 0.34rem;
            margin-left: 0.2rem;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            line-height: 1.2;
            cursor: pointer;
            transition: transform 160ms ease, opacity 160ms ease;
        }

        .sutra-brand__version:hover {
            transform: translateY(-1px);
        }

        .sutra-brand--prod .sutra-brand__version {
            background: rgba(6, 182, 212, 0.14);
            color: #22d3ee;
            border: 1px solid rgba(6, 182, 212, 0.35);
        }

        .sutra-brand--school .sutra-brand__version {
            background: rgba(132, 204, 22, 0.14);
            color: #84cc16;
            border: 1px solid rgba(132, 204, 22, 0.38);
        }

        .sutra-brand--local .sutra-brand__version {
            background: rgba(100, 116, 139, 0.14);
            color: #94a3b8;
            border: 1px solid rgba(100, 116, 139, 0.35);
        }

        .sutra-brand__vdot {
            width: 0.38rem;
            height: 0.38rem;
            border-radius: 9999px;
            flex-shrink: 0;
        }

        .sutra-brand--prod .sutra-brand__vdot {
            background: #06b6d4;
            box-shadow: 0 0 6px rgba(6, 182, 212, 0.85);
        }

        .sutra-brand--school .sutra-brand__vdot {
            background: #84cc16;
            box-shadow: 0 0 6px rgba(132, 204, 22, 0.85);
        }

        .sutra-brand--local .sutra-brand__vdot {
            background: #64748b;
        }

        @media (prefers-reduced-motion: reduce) {
            .sutra-prism-arm,
            .sutra-prism-glow,
            .sutra-brand__svg,
            .sutra-word-slice {
                stroke-dashoffset: 0 !important;
                opacity: 1 !important;
                transform: none !important;
                animation: none !important;
            }
        }
    </style>
@endonce

<span
    {{ $attributes->class(['sutra-brand', $envClass]) }}
    style="--sb-mark-w: {{ $metrics['markW'] }}; --sb-mark-h: {{ $metrics['markH'] }}; --sb-gap: {{ $metrics['gap'] }}; --sb-font: {{ $metrics['font'] }}; --sb-sub-font: {{ $metrics['subFont'] }};"
>
    <span class="sutra-brand__mark" aria-hidden="true">
        <svg class="sutra-brand__svg" viewBox="140 110 520 465" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <defs>
                @if (! $isProd)
                    <linearGradient id="sutra-prism-a-{{ $uid }}" x1="180" y1="140" x2="500" y2="540" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#f1f5f9" />
                        <stop offset="100%" stop-color="#94a3b8" />
                    </linearGradient>
                    <linearGradient id="sutra-prism-b-{{ $uid }}" x1="400" y1="180" x2="620" y2="540" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#cbd5e1" />
                        <stop offset="100%" stop-color="#64748b" />
                    </linearGradient>
                    <linearGradient id="sutra-prism-c-{{ $uid }}" x1="180" y1="530" x2="560" y2="300" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#94a3b8" />
                        <stop offset="100%" stop-color="#475569" />
                    </linearGradient>
                @elseif ($isSchoolPanel)
                    <linearGradient id="sutra-prism-a-{{ $uid }}" x1="180" y1="140" x2="500" y2="540" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#ecfccb" />
                        <stop offset="100%" stop-color="#84cc16" />
                    </linearGradient>
                    <linearGradient id="sutra-prism-b-{{ $uid }}" x1="400" y1="180" x2="620" y2="540" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#a3e635" />
                        <stop offset="100%" stop-color="#10b981" />
                    </linearGradient>
                    <linearGradient id="sutra-prism-c-{{ $uid }}" x1="180" y1="530" x2="560" y2="300" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#4ade80" />
                        <stop offset="100%" stop-color="#059669" />
                    </linearGradient>
                @else
                    <linearGradient id="sutra-prism-a-{{ $uid }}" x1="180" y1="140" x2="500" y2="540" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#cffafe" />
                        <stop offset="100%" stop-color="#06b6d4" />
                    </linearGradient>
                    <linearGradient id="sutra-prism-b-{{ $uid }}" x1="400" y1="180" x2="620" y2="540" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#22d3ee" />
                        <stop offset="100%" stop-color="#6366f1" />
                    </linearGradient>
                    <linearGradient id="sutra-prism-c-{{ $uid }}" x1="180" y1="530" x2="560" y2="300" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#14b8a6" />
                        <stop offset="100%" stop-color="#0284c7" />
                    </linearGradient>
                @endif
            </defs>

            {{-- Subtle ghost track --}}
            <g aria-hidden="true">
                <path class="sutra-prism-ghost" d="M 205 495 L 400 155 L 495 320" stroke="url(#sutra-prism-a-{{ $uid }})" />
                <path class="sutra-prism-ghost" d="M 445 235 L 615 530 L 345 530" stroke="url(#sutra-prism-b-{{ $uid }})" />
                <path class="sutra-prism-ghost" d="M 535 530 L 185 530 L 330 280" stroke="url(#sutra-prism-c-{{ $uid }})" />
            </g>

            {{-- 3-Ribbon Impossible Penrose Prism --}}
            <g class="sutra-prism-glow sutra-pg1">
                <path class="sutra-prism-arm sutra-p1" d="M 205 495 L 400 155 L 495 320" pathLength="1" stroke="url(#sutra-prism-a-{{ $uid }})" />
            </g>
            <g class="sutra-prism-glow sutra-pg2">
                <path class="sutra-prism-arm sutra-p2" d="M 445 235 L 615 530 L 345 530" pathLength="1" stroke="url(#sutra-prism-b-{{ $uid }})" />
            </g>
            <g class="sutra-prism-glow sutra-pg3">
                <path class="sutra-prism-arm sutra-p3" d="M 535 530 L 185 530 L 330 280" pathLength="1" stroke="url(#sutra-prism-c-{{ $uid }})" />
            </g>
        </svg>
    </span>

    @if (! $markOnly)
        <span class="sutra-brand__text">
            <span class="sutra-brand__wordmark">
                <span><span class="sutra-brand__su sutra-word-slice sutra-ws-1">su</span><span class="sutra-brand__tra sutra-word-slice sutra-ws-2">tra</span></span>
                <span class="sutra-brand__deva sutra-word-slice sutra-ws-3">सूत्र</span>
            </span>
            @if ($subtitle)
                <span class="sutra-brand__sub">{{ $subtitle }}</span>
            @endif
        </span>
    @endif

    @if ($showVersion && ! $markOnly)
        <button
            type="button"
            title="View version timeline ({{ $envLabel }})"
            onclick="event.preventDefault(); event.stopPropagation(); window.dispatchEvent(new CustomEvent('open-version-timeline'));"
            class="sutra-brand__version"
        >
            <span class="sutra-brand__vdot"></span>
            <span>{{ $version }}</span>
        </button>
    @endif
</span>
