<style>
    @keyframes panelAmbientLogoDrift {
        0%, 100% {
            transform: perspective(1200px) rotateX(6deg) rotateY(-8deg) translateY(0px);
        }
        50% {
            transform: perspective(1200px) rotateX(-5deg) rotateY(8deg) translateY(-16px);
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
        filter: blur(2px);
        animation: panelAmbientLogoDrift 16s ease-in-out infinite;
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
