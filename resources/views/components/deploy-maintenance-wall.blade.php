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
    $accent = $isProd ? '#06b6d4' : '#64748b';
@endphp

<div
    id="maths-deploy-maintenance-wall"
    role="dialog"
    aria-modal="true"
    aria-labelledby="maths-deploy-wall-title"
    style="display: {{ $initialActive ? 'flex' : 'none' }}; position: fixed; inset: 0; z-index: 99999; align-items: center; justify-content: center; padding: 1.5rem; background: rgba(9, 13, 22, 0.86); backdrop-filter: blur(10px); color: #f8fafc; font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;"
>
    <div style="max-width: 28rem; width: 100%; border-radius: 1.25rem; padding: 2rem; background: #0f172a; border: 1px solid rgba(148, 163, 184, 0.22); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); text-align: center;">
        <div style="display: inline-flex; align-items: center; justify-content: center; width: 3.25rem; height: 3.25rem; border-radius: 0.9rem; margin-bottom: 1.25rem; background: {{ $isProd ? 'linear-gradient(135deg, #22d3ee 0%, #06b6d4 55%, #0891b2 100%)' : 'linear-gradient(135deg, #94a3b8 0%, #64748b 55%, #475569 100%)' }};">
            <svg viewBox="0 0 32 32" fill="none" style="width: 1.9rem; height: 1.9rem;" aria-hidden="true">
                <path d="M7.5 23.5V8.5L16 17.75L24.5 8.5V23.5" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="16" cy="23.25" r="1.5" fill="{{ $isProd ? '#cffafe' : '#e2e8f0' }}"/>
            </svg>
        </div>

        <div style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; background: {{ $isProd ? 'rgba(6, 182, 212, 0.16)' : 'rgba(100, 116, 139, 0.2)' }}; color: {{ $accent }}; margin-bottom: 0.85rem;">
            <span style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background: {{ $accent }}; animation: mathsPulse 1.5s infinite;"></span>
            <span>System Updating</span>
        </div>

        <h2 id="maths-deploy-wall-title" style="margin: 0 0 0.5rem; font-size: 1.35rem; font-weight: 700; letter-spacing: -0.02em;">
            Updating maths
        </h2>
        <p id="maths-deploy-wall-message" style="margin: 0; font-size: 0.925rem; line-height: 1.6; color: #94a3b8;">
            {{ $initialMessage }}
        </p>
    </div>
</div>

<style>
    @keyframes mathsPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.85); }
    }
</style>

<script>
    (function () {
        if (window.__mathsMaintenanceBound) return;
        window.__mathsMaintenanceBound = true;

        const wall = document.getElementById('maths-deploy-maintenance-wall');
        const msgEl = document.getElementById('maths-deploy-wall-message');
        if (!wall || !msgEl) return;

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
