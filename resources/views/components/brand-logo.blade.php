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
        'sm' => ['markW' => '2rem', 'markH' => '1.45rem', 'font' => '1rem', 'subFont' => '0.58rem', 'gap' => '0.5rem'],
        'lg' => ['markW' => '3.4rem', 'markH' => '2.45rem', 'font' => '1.45rem', 'subFont' => '0.68rem', 'gap' => '0.75rem'],
        'xl' => ['markW' => '7.5rem', 'markH' => '5.4rem', 'font' => '2.25rem', 'subFont' => '0.75rem', 'gap' => '1rem'],
        'hero' => ['markW' => '14rem', 'markH' => '10rem', 'font' => '3rem', 'subFont' => '0.85rem', 'gap' => '1.25rem'],
        default => ['markW' => '2.55rem', 'markH' => '1.85rem', 'font' => '1.15rem', 'subFont' => '0.62rem', 'gap' => '0.62rem'],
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
            gap: var(--sb-gap, 0.62rem);
            user-select: none;
            text-decoration: none;
        }

        .sutra-brand__mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: var(--sb-mark-w, 2.55rem);
            height: var(--sb-mark-h, 1.85rem);
            flex-shrink: 0;
            transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1), filter 280ms ease;
        }

        .sutra-brand--prod .sutra-brand__mark {
            filter: drop-shadow(0 4px 12px rgba(6, 182, 212, 0.32));
        }

        .sutra-brand--school .sutra-brand__mark {
            filter: drop-shadow(0 4px 12px rgba(132, 204, 22, 0.32));
        }

        .sutra-brand--local .sutra-brand__mark {
            filter: drop-shadow(0 4px 10px rgba(100, 116, 139, 0.28));
        }

        .sutra-brand:hover .sutra-brand__mark {
            transform: translateY(-1px) scale(1.04);
        }

        .sutra-brand--prod:hover .sutra-brand__mark {
            filter: drop-shadow(0 6px 18px rgba(34, 211, 238, 0.48));
        }

        .sutra-brand--school:hover .sutra-brand__mark {
            filter: drop-shadow(0 6px 18px rgba(163, 230, 53, 0.48));
        }

        .sutra-brand__svg {
            width: 100%;
            height: 100%;
            overflow: visible;
            display: block;
        }

        .sutra-s-ghost {
            fill: none;
            stroke-width: 122;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0.16;
        }

        .sutra-s-stroke {
            fill: none;
            stroke-width: 122;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            opacity: 0;
            animation-name: sutra-s-trace;
            animation-duration: 6.4s;
            animation-timing-function: cubic-bezier(0.45, 0, 0.55, 1);
            animation-iteration-count: infinite;
        }

        .sutra-s-s1 { animation-delay: 0s; }
        .sutra-s-s2 { animation-delay: 0.13s; }
        .sutra-s-s3 { animation-delay: 0.26s; }
        .sutra-s-s4 { animation-delay: 0.39s; }

        .sutra-s-fold {
            animation-name: sutra-s-pulse;
            animation-duration: 3.2s;
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite;
        }

        .sutra-s-f1 { animation-delay: 0.8s; }
        .sutra-s-f2 { animation-delay: 1.05s; }
        .sutra-s-f3 { animation-delay: 1.3s; }
        .sutra-s-f4 { animation-delay: 1.55s; }

        @keyframes sutra-s-trace {
            0% {
                stroke-dashoffset: 1;
                opacity: 0;
            }
            0.8% {
                stroke-dashoffset: 0.96;
                opacity: 1;
            }
            8% {
                stroke-dashoffset: 0;
                opacity: 1;
            }
            84% {
                stroke-dashoffset: 0;
                opacity: 1;
            }
            91.5% {
                stroke-dashoffset: -1;
                opacity: 1;
            }
            93%, 100% {
                stroke-dashoffset: -1;
                opacity: 0;
            }
        }

        @keyframes sutra-s-pulse {
            0%, 100% {
                opacity: 0.9;
                filter: brightness(1) saturate(1);
            }
            45% {
                opacity: 1;
                filter: brightness(1.16) saturate(1.12);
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
            font-size: var(--sb-font, 1.15rem);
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
                opacity: 1 !important;
                animation: none !important;
            }
            .sutra-s-fold {
                opacity: 0.94 !important;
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
        <svg class="sutra-brand__svg" viewBox="0 0 880 640" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <defs>
                @if (! $isProd)
                    <linearGradient id="sutra-grad-a-{{ $uid }}" x1="120" y1="80" x2="760" y2="560" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#cbd5e1" />
                        <stop offset="50%" stop-color="#94a3b8" />
                        <stop offset="100%" stop-color="#475569" />
                    </linearGradient>
                    <linearGradient id="sutra-grad-b-{{ $uid }}" x1="760" y1="80" x2="120" y2="560" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#e2e8f0" />
                        <stop offset="50%" stop-color="#64748b" />
                        <stop offset="100%" stop-color="#334155" />
                    </linearGradient>
                @elseif ($isSchoolPanel)
                    <linearGradient id="sutra-grad-a-{{ $uid }}" x1="120" y1="80" x2="760" y2="560" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#bef264" />
                        <stop offset="50%" stop-color="#84cc16" />
                        <stop offset="100%" stop-color="#10b981" />
                    </linearGradient>
                    <linearGradient id="sutra-grad-b-{{ $uid }}" x1="760" y1="80" x2="120" y2="560" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#a3e635" />
                        <stop offset="50%" stop-color="#4ade80" />
                        <stop offset="100%" stop-color="#059669" />
                    </linearGradient>
                @else
                    <linearGradient id="sutra-grad-a-{{ $uid }}" x1="120" y1="80" x2="760" y2="560" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#67e8f9" />
                        <stop offset="50%" stop-color="#06b6d4" />
                        <stop offset="100%" stop-color="#6366f1" />
                    </linearGradient>
                    <linearGradient id="sutra-grad-b-{{ $uid }}" x1="760" y1="80" x2="120" y2="560" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#22d3ee" />
                        <stop offset="50%" stop-color="#14b8a6" />
                        <stop offset="100%" stop-color="#0284c7" />
                    </linearGradient>
                @endif
            </defs>

            {{-- Ghost track keeping the Sutra fold anchored between redraw sweeps --}}
            <g aria-hidden="true">
                <path class="sutra-s-ghost" d="M 650 135 Q 440 60 250 150" stroke="url(#sutra-grad-a-{{ $uid }})" />
                <path class="sutra-s-ghost" d="M 250 150 Q 130 235 440 320" stroke="url(#sutra-grad-b-{{ $uid }})" />
                <path class="sutra-s-ghost" d="M 440 320 Q 750 405 630 490" stroke="url(#sutra-grad-a-{{ $uid }})" />
                <path class="sutra-s-ghost" d="M 630 490 Q 440 580 230 505" stroke="url(#sutra-grad-b-{{ $uid }})" />
            </g>

            {{-- 4 sculpted overlapping ribbons forming the Sutra thread --}}
            <g class="sutra-s-fold sutra-s-f1">
                <path class="sutra-s-stroke sutra-s-s1" d="M 650 135 Q 440 60 250 150" pathLength="1" stroke="url(#sutra-grad-a-{{ $uid }})" />
            </g>
            <g class="sutra-s-fold sutra-s-f2">
                <path class="sutra-s-stroke sutra-s-s2" d="M 250 150 Q 130 235 440 320" pathLength="1" stroke="url(#sutra-grad-b-{{ $uid }})" />
            </g>
            <g class="sutra-s-fold sutra-s-f3">
                <path class="sutra-s-stroke sutra-s-s3" d="M 440 320 Q 750 405 630 490" pathLength="1" stroke="url(#sutra-grad-a-{{ $uid }})" />
            </g>
            <g class="sutra-s-fold sutra-s-f4">
                <path class="sutra-s-stroke sutra-s-s4" d="M 630 490 Q 440 580 230 505" pathLength="1" stroke="url(#sutra-grad-b-{{ $uid }})" />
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
