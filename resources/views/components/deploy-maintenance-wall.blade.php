@php
    $flagPath = \App\Console\Commands\DeployMaintenanceCommand::flagPath();
    $initialPayload = null;
    if (file_exists($flagPath)) {
        $decoded = json_decode((string) @file_get_contents($flagPath), true);
        if (is_array($decoded) && ! empty($decoded['active'])) {
            $initialPayload = $decoded;
        }
    }
    $initialActive = $initialPayload !== null;
    $initialMessage = $initialPayload['message'] ?? 'Deploying a new update to maths. Please wait...';
    $isProd = app()->environment('production');
    $accent = $isProd ? '#22d3ee' : '#94a3b8';
    $accentStrong = $isProd ? '#06b6d4' : '#64748b';
    $accentGlow = $isProd ? 'rgba(6, 182, 212, 0.28)' : 'rgba(100, 116, 139, 0.22)';
    $accentSoft = $isProd ? 'rgba(34, 211, 238, 0.14)' : 'rgba(148, 163, 184, 0.14)';
@endphp

<div
    id="maths-deploy-maintenance-wall"
    role="dialog"
    aria-modal="true"
    aria-labelledby="maths-deploy-wall-title"
    style="display: {{ $initialActive ? 'flex' : 'none' }}; position: fixed; inset: 0; z-index: 99999; align-items: center; justify-content: center; padding: 1.5rem; background: radial-gradient(circle at 50% 35%, {{ $accentGlow }} 0%, rgba(7, 11, 20, 0.88) 52%, rgba(4, 7, 14, 0.94) 100%); backdrop-filter: blur(22px) saturate(160%); -webkit-backdrop-filter: blur(22px) saturate(160%); color: #f8fafc; font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif; perspective: 1000px;"
>
    <div
        id="maths-deploy-glass-card"
        style="position: relative; max-width: 31rem; width: 100%; border-radius: 1.6rem; padding: 2.75rem 2.25rem 2.35rem; background: linear-gradient(155deg, rgba(255, 255, 255, 0.11) 0%, rgba(255, 255, 255, 0.04) 55%, rgba(255, 255, 255, 0.02) 100%); border: 1px solid rgba(255, 255, 255, 0.18); box-shadow: 0 30px 70px -15px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.24), inset 0 -1px 0 rgba(255, 255, 255, 0.06); backdrop-filter: blur(28px); -webkit-backdrop-filter: blur(28px); display: flex; flex-direction: column; align-items: center; text-align: center; overflow: hidden; transform-style: preserve-3d; transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1);"
    >
        {{-- Subtle glass specular rim highlight --}}
        <div aria-hidden="true" style="position: absolute; inset: 0; border-radius: inherit; background: linear-gradient(125deg, rgba(255,255,255,0.16) 0%, transparent 38%, transparent 65%, rgba(255,255,255,0.06) 100%); pointer-events: none;"></div>

        {{-- 3D Floating Emblem with Metallic Shine Sweep --}}
        <div style="position: relative; margin-bottom: 1.5rem; transform: translateZ(26px); transform-style: preserve-3d;">
            <div aria-hidden="true" style="position: absolute; inset: -0.65rem; border-radius: 1.5rem; background: {{ $accentGlow }}; filter: blur(18px); opacity: 0.75; animation: mathsGlowBreath 3.2s ease-in-out infinite;"></div>

            <div class="maths-3d-emblem" style="position: relative; display: inline-flex; align-items: center; justify-content: center; width: 4.5rem; height: 4.5rem; border-radius: 1.25rem; background: {{ $isProd ? 'linear-gradient(145deg, #67e8f9 0%, #06b6d4 45%, #0e7490 100%)' : 'linear-gradient(145deg, #cbd5e1 0%, #64748b 45%, #334155 100%)' }}; border: 1px solid rgba(255, 255, 255, 0.38); box-shadow: 0 18px 34px -10px rgba(0, 0, 0, 0.55), inset 0 2px 3px rgba(255, 255, 255, 0.5), inset 0 -4px 8px rgba(0, 0, 0, 0.3); overflow: hidden;">
                <svg viewBox="0 0 32 32" fill="none" style="position: relative; z-index: 2; width: 2.4rem; height: 2.4rem; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.28));" aria-hidden="true">
                    <path d="M7.5 23.5V8.5L16 17.75L24.5 8.5V23.5" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="16" cy="23.25" r="1.6" fill="{{ $isProd ? '#cffafe' : '#e2e8f0' }}"/>
                </svg>

                {{-- Diagonal 3D Specular Shine Sweep --}}
                <span aria-hidden="true" class="maths-shine-sweep" style="position: absolute; top: -40%; left: -120%; width: 75%; height: 180%; background: linear-gradient(110deg, transparent 20%, rgba(255, 255, 255, 0.65) 50%, transparent 80%); transform: rotate(12deg); pointer-events: none; z-index: 3;"></span>
            </div>
        </div>

        {{-- Status Pill --}}
        <div style="position: relative; display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.28rem 0.85rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; background: {{ $accentSoft }}; border: 1px solid rgba(255, 255, 255, 0.14); color: {{ $accent }}; margin-bottom: 1rem;">
            <span style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background: {{ $accent }}; box-shadow: 0 0 8px {{ $accent }}; animation: mathsPulse 1.6s ease-in-out infinite;"></span>
            <span>System Updating</span>
        </div>

        {{-- Centered Heading & Copy --}}
        <h2 id="maths-deploy-wall-title" style="position: relative; margin: 0 0 0.6rem; font-size: 1.6rem; font-weight: 700; letter-spacing: -0.03em; line-height: 1.2; color: #ffffff;">
            Updating maths
        </h2>
        <p id="maths-deploy-wall-message" style="position: relative; margin: 0 0 1.75rem; max-width: 24rem; font-size: 0.95rem; line-height: 1.65; color: rgba(226, 232, 240, 0.78);">
            {{ $initialMessage }}
        </p>

        {{-- Sleek Indeterminate Progress Shimmer --}}
        <div aria-hidden="true" style="position: relative; width: 100%; max-width: 17rem; height: 0.3rem; border-radius: 9999px; background: rgba(255, 255, 255, 0.1); overflow: hidden;">
            <div class="maths-progress-bar" style="position: absolute; top: 0; bottom: 0; left: -45%; width: 45%; border-radius: 9999px; background: linear-gradient(90deg, transparent 0%, {{ $accentStrong }} 45%, {{ $accent }} 80%, #ffffff 100%);"></div>
        </div>
    </div>
</div>

<style>
    @keyframes mathsPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.82); }
    }
    @keyframes mathsGlowBreath {
        0%, 100% { opacity: 0.55; transform: scale(0.96); }
        50% { opacity: 0.9; transform: scale(1.06); }
    }
    @keyframes mathsShineSweep {
        0% { left: -120%; }
        55%, 100% { left: 160%; }
    }
    @keyframes mathsEmblemFloat {
        0%, 100% { transform: rotateX(4deg) rotateY(-5deg) translateY(0px); }
        50% { transform: rotateX(-4deg) rotateY(5deg) translateY(-4px); }
    }
    @keyframes mathsProgressSlide {
        0% { left: -45%; }
        100% { left: 105%; }
    }
    .maths-3d-emblem {
        animation: mathsEmblemFloat 4.6s ease-in-out infinite;
    }
    .maths-shine-sweep {
        animation: mathsShineSweep 3.2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
    .maths-progress-bar {
        animation: mathsProgressSlide 1.65s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
    @media (prefers-reduced-motion: reduce) {
        .maths-3d-emblem, .maths-shine-sweep, .maths-progress-bar {
            animation: none !important;
        }
    }
</style>

<script>
    (function () {
        if (window.__mathsMaintenanceBound) return;
        window.__mathsMaintenanceBound = true;

        const wall = document.getElementById('maths-deploy-maintenance-wall');
        const card = document.getElementById('maths-deploy-glass-card');
        const msgEl = document.getElementById('maths-deploy-wall-message');
        if (!wall || !msgEl) return;

        // Subtle pointer-reactive 3D glass tilt
        if (card && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            wall.addEventListener('mousemove', (e) => {
                if (wall.style.display === 'none') return;
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = `rotateX(${(-y * 7).toFixed(2)}deg) rotateY(${(x * 7).toFixed(2)}deg)`;
            });
            wall.addEventListener('mouseleave', () => {
                card.style.transform = 'rotateX(0deg) rotateY(0deg)';
            });
        }

        let active = @json($initialActive);
        let pollTimer = null;

        function showWall(message) {
            active = true;
            msgEl.textContent = message || 'Deploying a new update to maths. Please wait...';
            wall.style.display = 'flex';
            startPolling();
        }

        function finishAndReload(message) {
            stopPolling();
            active = false;
            msgEl.textContent = message || 'Update complete! Reloading...';
            wall.style.display = 'flex';
            setTimeout(() => window.location.reload(), 700);
        }

        function startPolling() {
            if (pollTimer) return;
            pollTimer = setInterval(async () => {
                if (!active) return;
                try {
                    const res = await fetch('/deploy-maintenance-status', {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store',
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data && data.active === false) {
                        finishAndReload('Update complete! Reloading...');
                    }
                } catch (_) {
                    // Server may be mid-optimize; keep waiting
                }
            }, 4000);
        }

        function stopPolling() {
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }
        }

        function bindEcho() {
            if (!window.Echo) return false;
            window.Echo.channel('system.maintenance')
                .listen('.DeployMaintenanceUpdated', (e) => {
                    if (e && e.active) {
                        showWall(e.message);
                    } else {
                        finishAndReload(e?.message);
                    }
                });
            return true;
        }

        if (active) {
            startPolling();
        }

        if (!bindEcho()) {
            let attempts = 0;
            const timer = setInterval(() => {
                attempts++;
                if (bindEcho() || attempts > 30) {
                    clearInterval(timer);
                }
            }, 500);
        }
    })();
</script>
