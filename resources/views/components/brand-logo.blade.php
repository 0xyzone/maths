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
        'sm' => ['markW' => '1.75rem', 'markH' => '1.55rem', 'font' => '1rem', 'subFont' => '0.58rem', 'gap' => '0.5rem'],
        'lg' => ['markW' => '2.9rem', 'markH' => '2.55rem', 'font' => '1.45rem', 'subFont' => '0.68rem', 'gap' => '0.75rem'],
        'xl' => ['markW' => '6.5rem', 'markH' => '5.7rem', 'font' => '2.25rem', 'subFont' => '0.75rem', 'gap' => '1rem'],
        'hero' => ['markW' => '13rem', 'markH' => '11.5rem', 'font' => '3rem', 'subFont' => '0.85rem', 'gap' => '1.25rem'],
        default => ['markW' => '2.15rem', 'markH' => '1.9rem', 'font' => '1.125rem', 'subFont' => '0.62rem', 'gap' => '0.6rem'],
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
            width: var(--sb-mark-w, 2.15rem);
            height: var(--sb-mark-h, 1.9rem);
            flex-shrink: 0;
            transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1), filter 280ms ease;
        }

        .sutra-brand--prod .sutra-brand__mark {
            filter: drop-shadow(0 4px 12px rgba(6, 182, 212, 0.34));
        }

        .sutra-brand--school .sutra-brand__mark {
            filter: drop-shadow(0 4px 12px rgba(132, 204, 22, 0.34));
        }

        .sutra-brand--local .sutra-brand__mark {
            filter: drop-shadow(0 4px 10px rgba(100, 116, 139, 0.28));
        }

        .sutra-brand:hover .sutra-brand__mark {
            transform: translateY(-1px) scale(1.05);
        }

        .sutra-brand--prod:hover .sutra-brand__mark {
            filter: drop-shadow(0 6px 20px rgba(34, 211, 238, 0.52));
        }

        .sutra-brand--school:hover .sutra-brand__mark {
            filter: drop-shadow(0 6px 20px rgba(163, 230, 53, 0.52));
        }

        .sutra-brand__svg {
            width: 100%;
            height: 100%;
            overflow: visible;
            display: block;
        }

        .sutra-s-ghost {
            fill: none;
            stroke-width: 84;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0.14;
        }

        .sutra-s-stroke {
            fill: none;
            stroke-width: 84;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            animation: sutra-draw-in 750ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .sutra-s-s1 { animation-delay: 0ms; }
        .sutra-s-s2 { animation-delay: 110ms; }
        .sutra-s-s3 { animation-delay: 220ms; }
        .sutra-s-s4 { animation-delay: 330ms; }

        .sutra-s-fold {
            animation: sutra-ribbon-pulse 3.6s ease-in-out infinite;
        }

        .sutra-s-f1 { animation-delay: 0.7s; }
        .sutra-s-f2 { animation-delay: 1.0s; }
        .sutra-s-f3 { animation-delay: 1.3s; }
        .sutra-s-f4 { animation-delay: 1.6s; }

        @keyframes sutra-draw-in {
            from {
                stroke-dashoffset: 1;
            }
            to {
                stroke-dashoffset: 0;
            }
        }

        @keyframes sutra-ribbon-pulse {
            0%, 100% {
                opacity: 0.92;
                filter: brightness(1);
            }
            50% {
                opacity: 1;
                filter: brightness(1.18);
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
        }

        .sutra-brand__su {
            font-weight: 200;
            color: inherit;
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
            margin-left: 0.38rem;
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
            .sutra-s-stroke {
                stroke-dashoffset: 0 !important;
                animation: none !important;
            }
            .sutra-s-fold {
                opacity: 0.96 !important;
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
        <svg class="sutra-brand__svg" viewBox="0 0 720 640" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <defs>
                @if (! $isProd)
                    <linearGradient id="sutra-grad-a-{{ $uid }}" x1="160" y1="110" x2="560" y2="530" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#cbd5e1" />
                        <stop offset="55%" stop-color="#94a3b8" />
                        <stop offset="100%" stop-color="#475569" />
                    </linearGradient>
                    <linearGradient id="sutra-grad-b-{{ $uid }}" x1="560" y1="110" x2="160" y2="530" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#e2e8f0" />
                        <stop offset="55%" stop-color="#64748b" />
                        <stop offset="100%" stop-color="#334155" />
                    </linearGradient>
                @elseif ($isSchoolPanel)
                    <linearGradient id="sutra-grad-a-{{ $uid }}" x1="160" y1="110" x2="560" y2="530" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#bef264" />
                        <stop offset="55%" stop-color="#84cc16" />
                        <stop offset="100%" stop-color="#10b981" />
                    </linearGradient>
                    <linearGradient id="sutra-grad-b-{{ $uid }}" x1="560" y1="110" x2="160" y2="530" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#a3e635" />
                        <stop offset="55%" stop-color="#4ade80" />
                        <stop offset="100%" stop-color="#059669" />
                    </linearGradient>
                @else
                    <linearGradient id="sutra-grad-a-{{ $uid }}" x1="160" y1="110" x2="560" y2="530" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#67e8f9" />
                        <stop offset="55%" stop-color="#06b6d4" />
                        <stop offset="100%" stop-color="#6366f1" />
                    </linearGradient>
                    <linearGradient id="sutra-grad-b-{{ $uid }}" x1="560" y1="110" x2="160" y2="530" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#22d3ee" />
                        <stop offset="55%" stop-color="#14b8a6" />
                        <stop offset="100%" stop-color="#0284c7" />
                    </linearGradient>
                @endif
            </defs>

            {{-- Subtle ghost track --}}
            <g aria-hidden="true">
                <path class="sutra-s-ghost" d="M 550 130 L 210 130" stroke="url(#sutra-grad-a-{{ $uid }})" />
                <path class="sutra-s-ghost" d="M 210 130 L 510 320" stroke="url(#sutra-grad-b-{{ $uid }})" />
                <path class="sutra-s-ghost" d="M 510 320 L 210 510" stroke="url(#sutra-grad-a-{{ $uid }})" />
                <path class="sutra-s-ghost" d="M 210 510 L 550 510" stroke="url(#sutra-grad-b-{{ $uid }})" />
            </g>

            {{-- 4 razor-sharp geometric folded ribbons forming Sutra (S / Sigma) --}}
            <g class="sutra-s-fold sutra-s-f1">
                <path class="sutra-s-stroke sutra-s-s1" d="M 550 130 L 210 130" pathLength="1" stroke="url(#sutra-grad-a-{{ $uid }})" />
            </g>
            <g class="sutra-s-fold sutra-s-f2">
                <path class="sutra-s-stroke sutra-s-s2" d="M 210 130 L 510 320" pathLength="1" stroke="url(#sutra-grad-b-{{ $uid }})" />
            </g>
            <g class="sutra-s-fold sutra-s-f3">
                <path class="sutra-s-stroke sutra-s-s3" d="M 510 320 L 210 510" pathLength="1" stroke="url(#sutra-grad-a-{{ $uid }})" />
            </g>
            <g class="sutra-s-fold sutra-s-f4">
                <path class="sutra-s-stroke sutra-s-s4" d="M 210 510 L 550 510" pathLength="1" stroke="url(#sutra-grad-b-{{ $uid }})" />
            </g>
        </svg>
    </span>

    @if (! $markOnly)
        <span class="sutra-brand__text">
            <span class="sutra-brand__wordmark">
                <span><span class="sutra-brand__su">su</span><span class="sutra-brand__tra">tra</span></span>
                <span class="sutra-brand__deva">सूत्र</span>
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
