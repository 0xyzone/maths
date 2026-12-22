@php
    $isProd = app()->environment('production');
    $sheenColor = $isProd ? 'rgba(103, 232, 249, 0.11)' : 'rgba(255, 255, 255, 0.08)';
@endphp

<style>
    /* Global Motion & Interactive Depth for /portal & /school */
    @keyframes mathsFadeRise {
        from {
            opacity: 0;
            transform: translateY(10px) scale(0.992);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes mathsTitleReveal {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fi-header-heading,
    .maths-thin-display {
        animation: mathsTitleReveal 420ms cubic-bezier(0.05, 0.7, 0.1, 1) both;
    }

    .fi-wi-stats-overview-stat,
    .maths-glass-panel,
    .fi-ta-ctn {
        position: relative;
        overflow: hidden;
        transition:
            transform 240ms cubic-bezier(0.2, 0, 0, 1),
            border-color 240ms cubic-bezier(0.2, 0, 0, 1),
            box-shadow 240ms cubic-bezier(0.2, 0, 0, 1);
        animation: mathsFadeRise 380ms cubic-bezier(0.05, 0.7, 0.1, 1) both;
    }

    .fi-section:not(.fi-section-not-contained) {
        position: relative;
        overflow: visible !important;
        transition:
            border-color 240ms cubic-bezier(0.2, 0, 0, 1),
            box-shadow 240ms cubic-bezier(0.2, 0, 0, 1);
    }

    .fi-section:not(.fi-section-not-contained):focus-within {
        z-index: 40;
    }

    /* Subtle stagger for stat cards */
    .fi-grid-col:nth-child(1) .fi-wi-stats-overview-stat,
    .maths-glass-panel:nth-child(1) { animation-delay: 35ms; }
    .fi-grid-col:nth-child(2) .fi-wi-stats-overview-stat,
    .maths-glass-panel:nth-child(2) { animation-delay: 80ms; }
    .fi-grid-col:nth-child(3) .fi-wi-stats-overview-stat,
    .maths-glass-panel:nth-child(3) { animation-delay: 125ms; }
    .fi-grid-col:nth-child(4) .fi-wi-stats-overview-stat,
    .maths-glass-panel:nth-child(4) { animation-delay: 170ms; }

    /* Pointer-reactive specular glass sheen */
    .fi-wi-stats-overview-stat::after,
    .maths-glass-panel::after,
    .fi-section:not(.fi-section-not-contained)::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        pointer-events: none;
        opacity: 0;
        background: radial-gradient(
            340px circle at var(--mx, 50%) var(--my, 50%),
            {{ $sheenColor }},
            transparent 62%
        );
        transition: opacity 220ms ease;
    }

    @media (hover: hover) {
        .fi-wi-stats-overview-stat:hover,
        .maths-glass-panel:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.22) !important;
        }

        .fi-wi-stats-overview-stat:hover::after,
        .maths-glass-panel:hover::after,
        .fi-section:not(.fi-section-not-contained):hover::after {
            opacity: 1;
        }

        .fi-sidebar-item-button {
            transition: transform 160ms cubic-bezier(0.2, 0, 0, 1), background-color 160ms ease;
        }
        .fi-sidebar-item-button:hover {
            transform: translateX(3px);
        }

        .fi-topbar-item-button {
            transition: transform 160ms cubic-bezier(0.2, 0, 0, 1), background-color 160ms ease;
        }
        .fi-topbar-item-button:hover {
            transform: translateY(-1px);
        }
    }

    /* Tactile button press & lift */
    .fi-btn {
        transition:
            transform 150ms cubic-bezier(0.2, 0, 0, 1),
            box-shadow 180ms ease,
            background-color 150ms ease,
            opacity 150ms ease !important;
    }
    .fi-btn:hover {
        transform: translateY(-1px);
    }
    .fi-btn:active {
        transform: translateY(0) scale(0.975);
    }

    /* Smooth table row hover */
    .fi-ta-row {
        transition: background-color 160ms ease;
    }

    /* Smooth modal entrance */
    .fi-modal-window {
        animation: mathsFadeRise 240ms cubic-bezier(0.05, 0.7, 0.1, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
        .fi-header-heading,
        .maths-thin-display,
        .fi-wi-stats-overview-stat,
        .maths-glass-panel,
        .fi-section:not(.fi-section-not-contained),
        .fi-ta-ctn,
        .fi-modal-window {
            animation: none !important;
            transition: none !important;
        }
        .fi-wi-stats-overview-stat::after,
        .maths-glass-panel::after,
        .fi-section:not(.fi-section-not-contained)::after {
            display: none !important;
        }
    }
</style>

<script>
    (function () {
        if (window.__mathsPanelMotionBound) return;
        window.__mathsPanelMotionBound = true;

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        document.addEventListener('pointermove', (event) => {
            const target = event.target instanceof Element
                ? event.target.closest('.fi-wi-stats-overview-stat, .maths-glass-panel, .fi-section:not(.fi-section-not-contained), .fi-no-notification-read-ctn, .fi-no-notification-unread-ctn')
                : null;

            if (!target) return;

            const rect = target.getBoundingClientRect();
            target.style.setProperty('--mx', (event.clientX - rect.left) + 'px');
            target.style.setProperty('--my', (event.clientY - rect.top) + 'px');
        }, { passive: true });
    })();
</script>
