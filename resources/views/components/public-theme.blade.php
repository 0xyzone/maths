@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentSecondary = $isProd ? '#6366f1' : '#475569';
    $accentTertiary = $isProd ? '#14b8a6' : '#94a3b8';
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.14)' : 'rgba(100, 116, 139, 0.15)';
    $accentGlow = $isProd ? 'rgba(6, 182, 212, 0.24)' : 'rgba(100, 116, 139, 0.20)';
@endphp
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@200;300;400;500;600&display=swap" rel="stylesheet">
<script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js"></script>

<style>
    :root {
        --ds-bg: #050811;
        --ds-surface: rgba(15, 23, 42, 0.44);
        --ds-surface-inset: rgba(5, 9, 19, 0.56);
        --ds-border: rgba(255, 255, 255, 0.11);
        --ds-border-highlight: rgba(255, 255, 255, 0.22);
        --ds-text: #f8fafc;
        --ds-accent: {{ $accent }};
        --ds-accent-2: {{ $accentSecondary }};
        --ds-accent-3: {{ $accentTertiary }};
        --ds-accent-bright: {{ $accentBright }};
        --ds-accent-soft: {{ $accentSoft }};
        --ds-accent-glow: {{ $accentGlow }};
        --ds-ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    html {
        scroll-behavior: smooth;
        scroll-padding-top: 5.5rem;
    }

    body.pub-canvas {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
        font-size: 16px;
        line-height: 1.65;
        background-color: var(--ds-bg);
        color: var(--ds-text);
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', ui-monospace, monospace;
    }

    /* Atmospheric multi-orb blurred gradient stage */
    .ambient-stage {
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
        background: radial-gradient(ellipse 90% 60% at 50% -15%, rgba(15, 23, 42, 0.92), var(--ds-bg));
    }

    .ambient-orb {
        position: absolute;
        border-radius: 9999px;
        filter: blur(115px);
        opacity: 0.42;
        will-change: transform;
    }

    .ambient-orb--one {
        width: 30rem;
        height: 30rem;
        top: -12rem;
        right: -8rem;
        background: radial-gradient(circle, var(--ds-accent) 0%, transparent 70%);
    }

    .ambient-orb--two {
        width: 26rem;
        height: 26rem;
        top: 34vh;
        left: -10rem;
        background: radial-gradient(circle, var(--ds-accent-2) 0%, transparent 72%);
        opacity: 0.30;
    }

    .ambient-orb--three {
        width: 24rem;
        height: 24rem;
        bottom: -10rem;
        right: 12%;
        background: radial-gradient(circle, var(--ds-accent-3) 0%, transparent 72%);
        opacity: 0.22;
    }

    @keyframes ambientLogoDrift {
        0% {
            transform: translate3d(0px, 0px, 0) scale(0.97);
        }
        25% {
            transform: translate3d(-18px, -12px, 0) scale(1.02);
        }
        50% {
            transform: translate3d(14px, -22px, 0) scale(1.05);
        }
        75% {
            transform: translate3d(20px, 10px, 0) scale(1.01);
        }
        100% {
            transform: translate3d(0px, 0px, 0) scale(0.97);
        }
    }

    .ambient-logo-float {
        position: fixed;
        inset: 0;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        padding: 0;
        margin-right: -6vw;
        margin-bottom: -10vh;
        opacity: 0.11;
        pointer-events: none;
        will-change: transform;
    }

    .ambient-logo-float .sutra-brand__mark {
        filter: none !important;
    }

    .ambient-logo-float .sutra-brand__svg {
        animation: none !important;
    }

    .ambient-logo-cursor {
        will-change: transform;
    }

    .ambient-logo-cursor > .sutra-brand {
        animation: ambientLogoDrift 20s cubic-bezier(0.37, 0, 0.63, 1) infinite;
        will-change: transform;
    }

    @media (min-width: 768px) {
        .ambient-orb--one { width: 46rem; height: 46rem; top: -16rem; right: -10rem; }
        .ambient-orb--two { width: 40rem; height: 40rem; left: -14rem; }
        .ambient-orb--three { width: 34rem; height: 34rem; bottom: -12rem; right: 16%; }
    }

    .scroll-progress-bar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        z-index: 60;
        transform-origin: left center;
        transform: scaleX(0);
        background: linear-gradient(90deg, var(--ds-accent), var(--ds-accent-2), var(--ds-accent-3));
        opacity: 0.85;
    }

    /* Mobile-first gigantic thin titles + readable body copy */
    .hero-gigantic {
        font-size: clamp(2.65rem, 8.2vw, 6.75rem);
        font-weight: 200;
        letter-spacing: -0.045em;
        line-height: 0.96;
    }

    .section-gigantic {
        font-size: clamp(1.95rem, 5vw, 3.75rem);
        font-weight: 200;
        letter-spacing: -0.036em;
        line-height: 1.05;
    }

    .card-title-thin {
        font-size: clamp(1.45rem, 2.6vw, 2rem);
        font-weight: 200;
        letter-spacing: -0.028em;
        line-height: 1.12;
    }

    .body-readable {
        font-size: 0.9375rem;
        font-weight: 300;
        line-height: 1.7;
        color: #cbd5e1;
    }

    @media (min-width: 640px) {
        .body-readable {
            font-size: 1rem;
        }
    }

    .meta-readable {
        font-size: 0.8125rem;
        font-weight: 400;
        line-height: 1.55;
        color: #94a3b8;
    }

    @media (min-width: 640px) {
        .meta-readable {
            font-size: 0.875rem;
        }
    }

    /* Gentle CSS-only hero entrance that never leaves content hidden */
    @keyframes pubHeroRise {
        from { transform: translateY(10px); }
        to { transform: translateY(0); }
    }

    .hero-animate {
        animation: pubHeroRise 480ms var(--ds-ease) both;
    }

    /* Layered frosted glassmorphism with subtle emboss */
    .glass-header {
        background: rgba(5, 8, 17, 0.62);
        backdrop-filter: blur(28px) saturate(160%);
        -webkit-backdrop-filter: blur(28px) saturate(160%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 10px 35px -20px rgba(0, 0, 0, 0.85);
    }

    .glass-surface-3d {
        position: relative;
        overflow: hidden;
        background: linear-gradient(150deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.025) 45%, rgba(6, 10, 22, 0.56) 100%);
        backdrop-filter: blur(34px) saturate(155%);
        -webkit-backdrop-filter: blur(34px) saturate(155%);
        border: 1px solid var(--ds-border);
        box-shadow:
            inset 0 1px 0 var(--ds-border-highlight),
            inset 0 -1px 0 rgba(0, 0, 0, 0.35),
            0 24px 54px -24px rgba(0, 0, 0, 0.72);
        transition:
            border-color 320ms var(--ds-ease),
            box-shadow 360ms var(--ds-ease);
    }

    .glass-surface-3d::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(
            440px circle at var(--mx, 50%) var(--my, -15%),
            rgba(255, 255, 255, 0.085),
            transparent 62%
        );
        opacity: 0;
        transition: opacity 320ms var(--ds-ease);
    }

    .glass-tilt:hover::after {
        opacity: 1;
    }

    .glass-tilt:hover {
        border-color: rgba(255, 255, 255, 0.22);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.28),
            inset 0 -1px 0 rgba(0, 0, 0, 0.40),
            0 32px 68px -22px rgba(0, 0, 0, 0.85),
            0 0 42px -18px var(--ds-accent-glow);
    }

    .glass-recessed {
        background: var(--ds-surface-inset);
        backdrop-filter: blur(20px) saturate(135%);
        -webkit-backdrop-filter: blur(20px) saturate(135%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow:
            inset 0 2px 8px rgba(0, 0, 0, 0.42),
            inset 0 -1px 0 rgba(255, 255, 255, 0.06);
    }

    .glass-emboss-btn {
        background: linear-gradient(135deg, var(--ds-accent) 0%, var(--ds-accent-2) 100%);
        border: 1px solid rgba(255, 255, 255, 0.24);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.36),
            inset 0 -2px 0 rgba(0, 0, 0, 0.22),
            0 14px 30px -12px var(--ds-accent-glow);
        transition: transform 200ms var(--ds-ease), filter 220ms var(--ds-ease), box-shadow 220ms var(--ds-ease);
    }

    .glass-emboss-btn:hover {
        filter: brightness(1.08);
        transform: translateY(-1.5px);
    }

    .glass-emboss-btn:active {
        transform: scale(0.97);
    }

    .glass-emboss-pill {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.09) 0%, rgba(255, 255, 255, 0.025) 100%);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.18),
            inset 0 -1px 0 rgba(0, 0, 0, 0.32),
            0 10px 24px -14px rgba(0, 0, 0, 0.65);
        transition: transform 200ms var(--ds-ease), border-color 220ms var(--ds-ease), background 220ms var(--ds-ease);
    }

    .glass-emboss-pill:hover {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0.045) 100%);
        border-color: rgba(255, 255, 255, 0.24);
        transform: translateY(-1.5px);
    }

    .glass-emboss-pill:active {
        transform: scale(0.97);
    }

    .ds-input {
        background: rgba(5, 9, 19, 0.62);
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        transition: border-color 200ms var(--ds-ease), box-shadow 200ms var(--ds-ease);
    }

    .ds-input:focus {
        outline: none;
        border-color: var(--ds-accent);
        box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.45), 0 0 0 3px var(--ds-accent-soft);
    }

    /* Custom Frosted-Glass Select Dropdowns */
    .ds-select-wrap {
        position: relative;
        width: 100%;
    }

    .ds-select-native-hidden {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        margin: -1px !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        white-space: nowrap !important;
        border: 0 !important;
        pointer-events: none !important;
    }

    .ds-select-trigger {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.68rem 0.95rem;
        border-radius: 0.85rem;
        font-size: 0.875rem;
        font-weight: 400;
        color: #f8fafc;
        text-align: left;
        cursor: pointer;
        background: rgba(5, 9, 19, 0.65);
        border: 1px solid rgba(255, 255, 255, 0.13);
        box-shadow:
            inset 0 2px 6px rgba(0, 0, 0, 0.45),
            inset 0 1px 0 rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(18px) saturate(145%);
        -webkit-backdrop-filter: blur(18px) saturate(145%);
        transition: border-color 180ms var(--ds-ease), box-shadow 180ms var(--ds-ease), background 180ms var(--ds-ease);
    }

    .ds-select-trigger:hover {
        border-color: rgba(255, 255, 255, 0.24);
        background: rgba(9, 14, 28, 0.75);
    }

    .ds-select-trigger[aria-expanded="true"],
    .ds-select-trigger:focus-visible {
        outline: none;
        border-color: var(--ds-accent);
        box-shadow:
            inset 0 2px 6px rgba(0, 0, 0, 0.45),
            0 0 0 3px var(--ds-accent-soft);
    }

    .ds-select-chevron {
        width: 1rem;
        height: 1rem;
        flex-shrink: 0;
        color: #94a3b8;
        transition: transform 220ms var(--ds-ease), color 220ms var(--ds-ease);
    }

    .ds-select-trigger[aria-expanded="true"] .ds-select-chevron {
        transform: rotate(180deg);
        color: var(--ds-accent-bright);
    }

    .ds-select-menu {
        position: fixed;
        z-index: 9999;
        padding: 0.4rem;
        border-radius: 1.05rem;
        background: linear-gradient(160deg, rgba(16, 24, 44, 0.94) 0%, rgba(7, 11, 22, 0.97) 100%);
        backdrop-filter: blur(32px) saturate(175%);
        -webkit-backdrop-filter: blur(32px) saturate(175%);
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.20),
            0 28px 60px -16px rgba(0, 0, 0, 0.88),
            0 0 28px -12px var(--ds-accent-glow);
        max-height: 16.5rem;
        overflow-y: auto;
        opacity: 0;
        transform: translateY(-6px) scale(0.98);
        pointer-events: none;
        transition: opacity 160ms var(--ds-ease), transform 180ms var(--ds-ease);
    }

    .ds-select-menu.is-open {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }

    .ds-select-option {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.62rem 0.85rem;
        border-radius: 0.72rem;
        font-size: 0.875rem;
        font-weight: 400;
        color: #cbd5e1;
        text-align: left;
        cursor: pointer;
        border: 1px solid transparent;
        transition: background-color 140ms var(--ds-ease), color 140ms var(--ds-ease), border-color 140ms var(--ds-ease);
    }

    .ds-select-option:hover,
    .ds-select-option.is-focused {
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
    }

    .ds-select-option[aria-selected="true"] {
        background: var(--ds-accent-soft);
        border-color: rgba(255, 255, 255, 0.12);
        color: var(--ds-accent-bright);
        font-weight: 500;
    }

    .ds-select-check {
        width: 0.95rem;
        height: 0.95rem;
        flex-shrink: 0;
        opacity: 0;
        color: var(--ds-accent-bright);
    }

    .ds-select-option[aria-selected="true"] .ds-select-check {
        opacity: 1;
    }

    @media (prefers-reduced-motion: reduce) {
        html {
            scroll-behavior: auto !important;
        }
        .hero-animate,
        .ambient-orb,
        .ambient-logo-float > .sutra-brand,
        .scroll-progress-bar,
        .glass-surface-3d,
        .glass-emboss-btn,
        .glass-emboss-pill {
            animation: none !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>

<script>
    (function () {
        function initDesignSystemMotion() {
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (!reduced && window.gsap && window.ScrollTrigger) {
                window.gsap.registerPlugin(window.ScrollTrigger);

                const mm = window.gsap.matchMedia();

                mm.add('(prefers-reduced-motion: no-preference)', () => {
                    // Top scroll progress hairline
                    const progressEl = document.querySelector('.scroll-progress-bar');
                    if (progressEl) {
                        window.gsap.to(progressEl, {
                            scaleX: 1,
                            ease: 'none',
                            scrollTrigger: {
                                trigger: document.documentElement,
                                start: 'top top',
                                end: 'bottom bottom',
                                scrub: 0.2,
                            },
                        });
                    }

                    // Scroll-scrubbed ambient blurred orbs
                    const orb1 = document.querySelector('.ambient-orb--one');
                    const orb2 = document.querySelector('.ambient-orb--two');
                    const orb3 = document.querySelector('.ambient-orb--three');
                    if (orb1) {
                        window.gsap.to(orb1, {
                            y: 140,
                            x: -60,
                            scale: 1.06,
                            ease: 'none',
                            scrollTrigger: { scrub: 1.1, start: 'top top', end: 'bottom bottom' },
                        });
                    }
                    if (orb2) {
                        window.gsap.to(orb2, {
                            y: -150,
                            x: 80,
                            scale: 0.95,
                            ease: 'none',
                            scrollTrigger: { scrub: 1.3, start: 'top top', end: 'bottom bottom' },
                        });
                    }
                    if (orb3) {
                        window.gsap.to(orb3, {
                            y: -95,
                            x: -45,
                            ease: 'none',
                            scrollTrigger: { scrub: 1.0, start: 'top top', end: 'bottom bottom' },
                        });
                    }

                    const bgLogo = document.querySelector('.ambient-logo-float');
                    if (bgLogo) {
                        window.gsap.to(bgLogo, {
                            y: -75,
                            rotation: 14,
                            scale: 1.07,
                            ease: 'none',
                            scrollTrigger: { scrub: 1.4, start: 'top top', end: 'bottom bottom' },
                        });

                        const cursorTarget = bgLogo.querySelector('.ambient-logo-cursor') || bgLogo.firstElementChild;
                        if (cursorTarget && window.matchMedia('(hover: hover)').matches) {
                            let targetX = 0;
                            let targetY = 0;
                            let currentX = 0;
                            let currentY = 0;
                            let rafId = null;

                            function tickCursor() {
                                currentX += (targetX - currentX) * 0.065;
                                currentY += (targetY - currentY) * 0.065;
                                cursorTarget.style.transform = `translate3d(${currentX.toFixed(2)}px, ${currentY.toFixed(2)}px, 0)`;

                                if (Math.abs(targetX - currentX) > 0.05 || Math.abs(targetY - currentY) > 0.05) {
                                    rafId = requestAnimationFrame(tickCursor);
                                } else {
                                    rafId = null;
                                }
                            }

                            window.addEventListener('pointermove', (e) => {
                                const nx = (e.clientX / window.innerWidth) - 0.5;
                                const ny = (e.clientY / window.innerHeight) - 0.5;
                                targetX = nx * 44;
                                targetY = ny * 32;
                                if (!rafId) {
                                    rafId = requestAnimationFrame(tickCursor);
                                }
                            }, { passive: true });
                        }
                    }

                    // Smooth scrolling for in-page navigation anchor links
                    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
                        anchor.addEventListener('click', (e) => {
                            const targetId = anchor.getAttribute('href');
                            if (!targetId || targetId === '#') return;
                            const target = document.querySelector(targetId);
                            if (!target) return;
                            e.preventDefault();
                            const headerOffset = 88;
                            const top = target.getBoundingClientRect().top + window.scrollY - headerOffset;
                            window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
                        });
                    });

                    // Smart viewport-aware blur-to-sharp + scale reveal ONLY for below-the-fold elements
                    const foldY = window.innerHeight * 0.92;

                    document.querySelectorAll('.scroll-title, .motion-reveal').forEach((el) => {
                        const rect = el.getBoundingClientRect();
                        if (rect.top < foldY) {
                            return; // Already in view: keep 100% sharp & visible immediately
                        }

                        window.gsap.fromTo(
                            el,
                            { y: 24, scale: 0.975, opacity: 0.35, filter: 'blur(7px)' },
                            {
                                y: 0,
                                scale: 1,
                                opacity: 1,
                                filter: 'blur(0px)',
                                duration: 0.65,
                                ease: 'power3.out',
                                clearProps: 'transform,filter',
                                scrollTrigger: {
                                    trigger: el,
                                    start: 'top 92%',
                                    end: 'top 62%',
                                    scrub: 0.65,
                                },
                            }
                        );
                    });
                });
            }

            // Custom frosted-glass Select Dropdowns (portaled to body to avoid clipping)
            document.querySelectorAll('body.pub-canvas select:not([data-native-select])').forEach((nativeSelect) => {
                if (nativeSelect.dataset.dsSelectBound === '1') return;
                nativeSelect.dataset.dsSelectBound = '1';

                const wrap = document.createElement('div');
                wrap.className = 'ds-select-wrap';
                nativeSelect.parentNode.insertBefore(wrap, nativeSelect);
                wrap.appendChild(nativeSelect);
                nativeSelect.classList.add('ds-select-native-hidden');
                nativeSelect.tabIndex = -1;

                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'ds-select-trigger';
                trigger.setAttribute('aria-haspopup', 'listbox');
                trigger.setAttribute('aria-expanded', 'false');

                const labelSpan = document.createElement('span');
                labelSpan.className = 'truncate';
                trigger.appendChild(labelSpan);

                const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                chevron.setAttribute('viewBox', '0 0 20 20');
                chevron.setAttribute('fill', 'currentColor');
                chevron.setAttribute('aria-hidden', 'true');
                chevron.classList.add('ds-select-chevron');
                chevron.innerHTML = '<path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>';
                trigger.appendChild(chevron);

                wrap.appendChild(trigger);

                const menu = document.createElement('div');
                menu.className = 'ds-select-menu';
                menu.setAttribute('role', 'listbox');
                document.body.appendChild(menu);

                let isOpen = false;
                let focusedIdx = -1;

                function syncLabelAndOptions() {
                    const selected = nativeSelect.options[nativeSelect.selectedIndex];
                    labelSpan.textContent = selected ? selected.text : 'Select an option';
                    menu.querySelectorAll('.ds-select-option').forEach((btn, idx) => {
                        const isSelected = idx === nativeSelect.selectedIndex;
                        btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                    });
                }

                function buildOptions() {
                    menu.innerHTML = '';
                    Array.from(nativeSelect.options).forEach((opt, idx) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'ds-select-option';
                        btn.setAttribute('role', 'option');
                        btn.setAttribute('data-value', opt.value);
                        btn.setAttribute('aria-selected', opt.selected ? 'true' : 'false');
                        if (opt.disabled) {
                            btn.disabled = true;
                            btn.style.opacity = '0.45';
                        }

                        const txt = document.createElement('span');
                        txt.className = 'truncate';
                        txt.textContent = opt.text;
                        btn.appendChild(txt);

                        const chk = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                        chk.setAttribute('viewBox', '0 0 20 20');
                        chk.setAttribute('fill', 'currentColor');
                        chk.setAttribute('aria-hidden', 'true');
                        chk.classList.add('ds-select-check');
                        chk.innerHTML = '<path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/>';
                        btn.appendChild(chk);

                        btn.addEventListener('click', () => {
                            nativeSelect.selectedIndex = idx;
                            nativeSelect.dispatchEvent(new Event('change', { bubbles: true }));
                            syncLabelAndOptions();
                            closeMenu();
                            trigger.focus();
                        });

                        menu.appendChild(btn);
                    });
                    syncLabelAndOptions();
                }

                function positionMenu() {
                    const rect = trigger.getBoundingClientRect();
                    const spaceBelow = window.innerHeight - rect.bottom;
                    const menuHeight = Math.min(menu.scrollHeight || 220, 264);
                    const openUp = spaceBelow < menuHeight + 16 && rect.top > spaceBelow;

                    menu.style.width = `${rect.width}px`;
                    menu.style.left = `${rect.left}px`;
                    if (openUp) {
                        menu.style.top = `${Math.max(8, rect.top - menuHeight - 6)}px`;
                    } else {
                        menu.style.top = `${rect.bottom + 6}px`;
                    }
                }

                function openMenu() {
                    document.querySelectorAll('.ds-select-menu.is-open').forEach((m) => {
                        if (m !== menu) m.classList.remove('is-open');
                    });
                    document.querySelectorAll('.ds-select-trigger[aria-expanded="true"]').forEach((t) => {
                        if (t !== trigger) t.setAttribute('aria-expanded', 'false');
                    });

                    isOpen = true;
                    focusedIdx = Math.max(0, nativeSelect.selectedIndex);
                    positionMenu();
                    trigger.setAttribute('aria-expanded', 'true');
                    menu.classList.add('is-open');
                }

                function closeMenu() {
                    isOpen = false;
                    trigger.setAttribute('aria-expanded', 'false');
                    menu.classList.remove('is-open');
                }

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (isOpen) {
                        closeMenu();
                    } else {
                        openMenu();
                    }
                });

                trigger.addEventListener('keydown', (e) => {
                    const items = Array.from(menu.querySelectorAll('.ds-select-option:not(:disabled)'));
                    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                        e.preventDefault();
                        if (!isOpen) openMenu();
                        if (!items.length) return;
                        focusedIdx = e.key === 'ArrowDown'
                            ? (focusedIdx + 1) % items.length
                            : (focusedIdx - 1 + items.length) % items.length;
                        items.forEach((el, i) => el.classList.toggle('is-focused', i === focusedIdx));
                        items[focusedIdx]?.scrollIntoView({ block: 'nearest' });
                    } else if (e.key === 'Enter' && isOpen) {
                        e.preventDefault();
                        items[focusedIdx]?.click();
                    } else if (e.key === 'Escape' && isOpen) {
                        e.preventDefault();
                        closeMenu();
                    }
                });

                document.addEventListener('click', (e) => {
                    if (isOpen && !wrap.contains(e.target) && !menu.contains(e.target)) {
                        closeMenu();
                    }
                });

                window.addEventListener('scroll', () => {
                    if (isOpen) positionMenu();
                }, { passive: true });
                window.addEventListener('resize', () => {
                    if (isOpen) positionMenu();
                }, { passive: true });

                nativeSelect.addEventListener('change', syncLabelAndOptions);
                buildOptions();
            });

            // Subtle pointer specular highlight + gentle 3D tilt on hover devices
            if (!reduced && window.matchMedia('(hover: hover)').matches) {
                document.querySelectorAll('.glass-tilt').forEach((card) => {
                    if (card.dataset.tiltBound === '1') return;
                    card.dataset.tiltBound = '1';
                    card.addEventListener('mousemove', (e) => {
                        const rect = card.getBoundingClientRect();
                        const px = (e.clientX - rect.left) / rect.width;
                        const py = (e.clientY - rect.top) / rect.height;
                        const rx = (0.5 - py) * 3.5;
                        const ry = (px - 0.5) * 4.5;
                        card.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`);
                        card.style.setProperty('--my', `${(py * 100).toFixed(1)}%`);
                        card.style.transform = `perspective(1200px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-2px)`;
                    });
                    card.addEventListener('mouseleave', () => {
                        card.style.transform = '';
                    });
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initDesignSystemMotion);
        } else {
            initDesignSystemMotion();
        }
    })();
</script>

<x-image-lightbox />
