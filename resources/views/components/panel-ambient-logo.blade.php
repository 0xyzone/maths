<style>
    @keyframes panelAmbientLogoDrift {
        0%, 100% {
            transform: translate3d(0px, 0px, 0) scale(0.97);
        }
        50% {
            transform: translate3d(-14px, -16px, 0) scale(1.04);
        }
    }

    .panel-ambient-logo {
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        margin-right: -6vw;
        margin-bottom: -10vh;
    }

    .panel-ambient-logo__inner {
        opacity: 0.055;
        animation: panelAmbientLogoDrift 18s cubic-bezier(0.37, 0, 0.63, 1) infinite;
        will-change: transform;
    }

    .panel-ambient-logo__inner .sutra-brand__mark {
        filter: none !important;
    }

    .panel-ambient-logo__inner .sutra-brand__svg {
        animation: none !important;
    }

    html.dark .panel-ambient-logo__inner {
        opacity: 0.085;
    }

    .fi-layout {
        position: relative;
        z-index: 10;
    }

    @media (prefers-reduced-motion: reduce) {
        .panel-ambient-logo__inner {
            animation: none !important;
        }
    }
</style>

<div class="panel-ambient-logo" aria-hidden="true">
    <div class="panel-ambient-logo__inner">
        <x-brand-logo :in-filament="true" size="hero" :mark-only="true" />
    </div>
</div>
