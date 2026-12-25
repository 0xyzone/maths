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
        --ds-surface: rgba(15, 23, 42, 0.42);
        --ds-surface-strong: rgba(13, 20, 38, 0.62);
        --ds-surface-inset: rgba(5, 9, 19, 0.56);
        --ds-border: rgba(255, 255, 255, 0.10);
        --ds-border-highlight: rgba(255, 255, 255, 0.20);
        --ds-text: #f8fafc;
        --ds-text-muted: #94a3b8;
        --ds-accent: {{ $accent }};
        --ds-accent-2: {{ $accentSecondary }};
        --ds-accent-3: {{ $accentTertiary }};
        --ds-accent-bright: {{ $accentBright }};
        --ds-accent-soft: {{ $accentSoft }};
        --ds-accent-glow: {{ $accentGlow }};
        --ds-ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    body.pub-canvas {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
        font-size: 13px;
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

    /* Subtle atmospheric ambient gradient stage */
    .ambient-stage {
        position: fixed;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        overflow: hidden;
        background:
            radial-gradient(ellipse 90% 60% at 50% -15%, rgba(15, 23, 42, 0.92), var(--ds-bg));
    }

    .ambient-orb {
        position: absolute;
        border-radius: 9999px;
        filter: blur(115px);
        opacity: 0.42;
        will-change: transform;
    }

    .ambient-orb--one {
        width: 46rem;
        height: 46rem;
        top: -16rem;
        right: -10rem;
        background: radial-gradient(circle, var(--ds-accent) 0%, transparent 70%);
    }

    .ambient-orb--two {
        width: 40rem;
        height: 40rem;
        top: 34vh;
        left: -14rem;
        background: radial-gradient(circle, var(--ds-accent-2) 0%, transparent 72%);
        opacity: 0.30;
    }

    .ambient-orb--three {
        width: 34rem;
        height: 34rem;
        bottom: -12rem;
        right: 16%;
        background: radial-gradient(circle, var(--ds-accent-3) 0%, transparent 72%);
        opacity: 0.22;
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

    /* Gigantic ultra-thin titles + minimal small body contrast */
    .hero-gigantic {
        font-size: clamp(3.4rem, 9.2vw, 7.5rem);
        font-weight: 200;
        letter-spacing: -0.048em;
        line-height: 0.94;
    }

    .section-gigantic {
        font-size: clamp(2.25rem, 5vw, 4.1rem);
        font-weight: 200;
        letter-spacing: -0.038em;
        line-height: 1.02;
    }

    .card-title-thin {
        font-size: clamp(1.55rem, 2.5vw, 2.15rem);
        font-weight: 200;
        letter-spacing: -0.03em;
        line-height: 1.1;
    }

    .body-minimal {
        font-size: 0.8125rem;
        font-weight: 300;
        line-height: 1.7;
        color: rgba(203, 213, 225, 0.82);
    }

    .meta-minimal {
        font-size: 0.72rem;
        font-weight: 400;
        line-height: 1.5;
        color: rgba(148, 163, 184, 0.85);
    }

    /* Layered frosted glassmorphism with subtle emboss */
    .glass-header {
        background: rgba(5, 8, 17, 0.58);
        backdrop-filter: blur(28px) saturate(160%);
        -webkit-backdrop-filter: blur(28px) saturate(160%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 10px 35px -20px rgba(0, 0, 0, 0.85);
    }

    .glass-surface-3d {
        position: relative;
        overflow: hidden;
        background: linear-gradient(150deg, rgba(255, 255, 255, 0.075) 0%, rgba(255, 255, 255, 0.025) 45%, rgba(6, 10, 22, 0.55) 100%);
        backdrop-filter: blur(36px) saturate(155%);
        -webkit-backdrop-filter: blur(36px) saturate(155%);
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
        border-color: rgba(255, 255, 255, 0.20);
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
        border: 1px solid rgba(255, 255, 255, 0.075);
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
        border: 1px solid rgba(255, 255, 255, 0.13);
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
        border: 1px solid rgba(255, 255, 255, 0.11);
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

    @media (prefers-reduced-motion: reduce) {
        .ambient-orb,
        .scroll-progress-bar,
        .glass-surface-3d,
        .glass-emboss-btn,
        .glass-emboss-pill {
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
                            y: 160,
                            x: -70,
                            scale: 1.08,
                            ease: 'none',
                            scrollTrigger: { scrub: 1.1, start: 'top top', end: 'bottom bottom' },
                        });
                    }
                    if (orb2) {
                        window.gsap.to(orb2, {
                            y: -170,
                            x: 90,
                            scale: 0.94,
                            ease: 'none',
                            scrollTrigger: { scrub: 1.3, start: 'top top', end: 'bottom bottom' },
                        });
                    }
                    if (orb3) {
                        window.gsap.to(orb3, {
                            y: -110,
                            x: -50,
                            ease: 'none',
                            scrollTrigger: { scrub: 1.0, start: 'top top', end: 'bottom bottom' },
                        });
                    }

                    // Hero initial entrance + scroll-linked depth exit
                    const heroItems = document.querySelectorAll('.hero-animate');
                    if (heroItems.length) {
                        window.gsap.fromTo(
                            heroItems,
                            { opacity: 0, y: 24 },
                            { opacity: 1, y: 0, duration: 0.78, stagger: 0.08, ease: 'power3.out', clearProps: 'transform' }
                        );
                    }

                    const heroStage = document.querySelector('.scroll-hero-stage');
                    const heroTitle = document.querySelector('.scroll-hero-title');
                    if (heroStage && heroTitle) {
                        window.gsap.to(heroTitle, {
                            y: -36,
                            opacity: 0.45,
                            ease: 'none',
                            scrollTrigger: {
                                trigger: heroStage,
                                start: 'top top',
                                end: 'bottom top',
                                scrub: 0.75,
                            },
                        });
                    }

                    // Scroll-position-scrubbed gigantic section titles
                    document.querySelectorAll('.scroll-title').forEach((title) => {
                        window.gsap.fromTo(
                            title,
                            { y: 38, opacity: 0.18 },
                            {
                                y: 0,
                                opacity: 1,
                                ease: 'none',
                                scrollTrigger: {
                                    trigger: title,
                                    start: 'top 92%',
                                    end: 'top 48%',
                                    scrub: 0.85,
                                },
                            }
                        );
                    });

                    // Scroll-position-scrubbed glass cards
                    document.querySelectorAll('.motion-reveal').forEach((card) => {
                        window.gsap.fromTo(
                            card,
                            { y: 42, scale: 0.965, opacity: 0.12 },
                            {
                                y: 0,
                                scale: 1,
                                opacity: 1,
                                ease: 'none',
                                scrollTrigger: {
                                    trigger: card,
                                    start: 'top 95%',
                                    end: 'top 62%',
                                    scrub: 0.8,
                                },
                            }
                        );
                    });
                });
            }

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
