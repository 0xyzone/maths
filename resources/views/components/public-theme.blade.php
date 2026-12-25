@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentBright = $isProd ? '#67e8f9' : '#cbd5e1';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.14)' : 'rgba(100, 116, 139, 0.16)';
    $accentGlow = $isProd ? 'rgba(6, 182, 212, 0.28)' : 'rgba(100, 116, 139, 0.22)';
@endphp
<style>
    :root {
        --pub-accent: {{ $accent }};
        --pub-accent-bright: {{ $accentBright }};
        --pub-accent-soft: {{ $accentSoft }};
        --pub-accent-glow: {{ $accentGlow }};
        --pub-ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    body.pub-canvas {
        background-color: #03060d;
        color: #f1f5f9;
        background-image:
            radial-gradient(ellipse 80% 50% at 78% -8%, var(--pub-accent-soft), transparent 62%),
            radial-gradient(ellipse 55% 40% at 12% 20%, rgba(148, 163, 184, 0.06), transparent 60%);
        background-attachment: fixed;
    }

    .hero-gigantic {
        font-size: clamp(3rem, 7.6vw, 6.25rem);
        font-weight: 200;
        letter-spacing: -0.045em;
        line-height: 0.96;
    }

    .section-gigantic {
        font-size: clamp(1.85rem, 3.8vw, 3rem);
        font-weight: 200;
        letter-spacing: -0.035em;
        line-height: 1.06;
    }

    .glass-header {
        background: rgba(6, 10, 20, 0.72);
        backdrop-filter: blur(22px) saturate(150%);
        -webkit-backdrop-filter: blur(22px) saturate(150%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.09);
        box-shadow: 0 12px 32px -18px rgba(0, 0, 0, 0.8);
    }

    .glass-surface-3d {
        position: relative;
        overflow: hidden;
        background: linear-gradient(155deg, rgba(16, 25, 46, 0.76) 0%, rgba(7, 11, 22, 0.88) 100%);
        backdrop-filter: blur(26px) saturate(145%);
        -webkit-backdrop-filter: blur(26px) saturate(145%);
        border: 1px solid rgba(255, 255, 255, 0.11);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.2),
            inset 0 -1px 0 rgba(0, 0, 0, 0.52),
            0 28px 60px -22px rgba(0, 0, 0, 0.78);
        transition:
            transform 380ms var(--pub-ease),
            border-color 320ms var(--pub-ease),
            box-shadow 380ms var(--pub-ease);
    }

    .glass-surface-3d::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(
            420px circle at var(--mx, 50%) var(--my, -20%),
            rgba(255, 255, 255, 0.10),
            transparent 60%
        );
        opacity: 0;
        transition: opacity 320ms var(--pub-ease);
    }

    .glass-tilt:hover::before {
        opacity: 1;
    }

    .glass-tilt:hover {
        border-color: rgba(255, 255, 255, 0.22);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.28),
            inset 0 -1px 0 rgba(0, 0, 0, 0.55),
            0 36px 72px -20px rgba(0, 0, 0, 0.86),
            0 0 36px -14px var(--pub-accent-glow);
    }

    .glass-recessed {
        background: rgba(4, 7, 15, 0.62);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow:
            inset 0 2px 8px rgba(0, 0, 0, 0.55),
            inset 0 -1px 0 rgba(255, 255, 255, 0.07);
    }

    .glass-emboss-btn {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.16) 0%, rgba(255, 255, 255, 0) 52%), var(--pub-accent);
        border: 1px solid rgba(255, 255, 255, 0.22);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.35),
            inset 0 -2px 0 rgba(0, 0, 0, 0.22),
            0 14px 28px -12px var(--pub-accent-glow);
        transition: transform 180ms var(--pub-ease), filter 220ms var(--pub-ease), box-shadow 220ms var(--pub-ease);
    }

    .glass-emboss-btn:hover {
        filter: brightness(1.08);
        transform: translateY(-1px);
    }

    .glass-emboss-btn:active {
        transform: scale(0.97);
    }

    .glass-emboss-pill {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.09) 0%, rgba(255, 255, 255, 0.03) 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.18),
            inset 0 -1px 0 rgba(0, 0, 0, 0.38),
            0 10px 24px -14px rgba(0, 0, 0, 0.75);
        transition: transform 180ms var(--pub-ease), background 220ms var(--pub-ease), border-color 220ms var(--pub-ease);
    }

    .glass-emboss-pill:hover {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0.05) 100%);
        border-color: rgba(255, 255, 255, 0.24);
        transform: translateY(-1px);
    }

    .glass-emboss-pill:active {
        transform: scale(0.97);
    }

    .motion-reveal {
        opacity: 0;
        transform: translateY(18px) scale(0.985);
        transition:
            opacity 520ms var(--pub-ease),
            transform 520ms var(--pub-ease);
        transition-delay: calc(var(--stagger, 0) * 65ms);
    }

    .motion-reveal.is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    @media (prefers-reduced-motion: reduce) {
        .motion-reveal {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .glass-surface-3d,
        .glass-emboss-btn,
        .glass-emboss-pill {
            transition: none !important;
            transform: none !important;
        }
    }
</style>

<script>
    (function () {
        function initPublicThemeMotion() {
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const els = document.querySelectorAll('.motion-reveal');

            if (reduced || !('IntersectionObserver' in window)) {
                els.forEach((el) => el.classList.add('is-visible'));
            } else {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.06 });
                els.forEach((el) => io.observe(el));
                setTimeout(() => els.forEach((el) => el.classList.add('is-visible')), 450);
            }

            if (!reduced && window.matchMedia('(hover: hover)').matches) {
                document.querySelectorAll('.glass-tilt').forEach((card) => {
                    if (card.dataset.tiltBound === '1') return;
                    card.dataset.tiltBound = '1';
                    card.addEventListener('mousemove', (e) => {
                        const rect = card.getBoundingClientRect();
                        const px = (e.clientX - rect.left) / rect.width;
                        const py = (e.clientY - rect.top) / rect.height;
                        const rx = (0.5 - py) * 5;
                        const ry = (px - 0.5) * 6;
                        card.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`);
                        card.style.setProperty('--my', `${(py * 100).toFixed(1)}%`);
                        card.style.transform = `perspective(1100px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-2px)`;
                    });
                    card.addEventListener('mouseleave', () => {
                        card.style.transform = '';
                    });
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initPublicThemeMotion);
        } else {
            initPublicThemeMotion();
        }
    })();
</script>
