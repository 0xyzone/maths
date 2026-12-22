@php
    $webUser = auth('web')->user();
    $canViewReverbIndicator = $webUser instanceof \App\Models\User
        && $webUser->hasAnyRole(['super_admin', 'admin']);
@endphp

@if ($canViewReverbIndicator)
<span
    data-reverb-indicator
    title="WebSocket Server Status"
    style="display: inline-flex; align-items: center; gap: 0.38rem; padding: 0.22rem 0.6rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.01em; border: 1px solid rgba(148, 163, 184, 0.28); background: rgba(148, 163, 184, 0.1); color: #64748b; user-select: none; white-space: nowrap;"
>
    <span data-reverb-dot style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background: #94a3b8; flex-shrink: 0;"></span>
    <span data-reverb-label>WS Connecting</span>
</span>

<script>
    (function () {
        if (window.__mathsReverbIndicatorBound) return;
        window.__mathsReverbIndicatorBound = true;

        function updateIndicators(state) {
            const nodes = document.querySelectorAll('[data-reverb-indicator]');
            nodes.forEach((el) => {
                const dot = el.querySelector('[data-reverb-dot]');
                const label = el.querySelector('[data-reverb-label]');
                if (!dot || !label) return;

                if (state === 'connected') {
                    dot.style.background = '#10b981';
                    el.style.borderColor = 'rgba(16, 185, 129, 0.35)';
                    el.style.background = 'rgba(16, 185, 129, 0.1)';
                    el.style.color = '#059669';
                    label.textContent = 'WS Live';
                    el.title = 'WebSocket server connected';
                } else if (state === 'connecting' || state === 'initialized') {
                    dot.style.background = '#f59e0b';
                    el.style.borderColor = 'rgba(245, 158, 11, 0.35)';
                    el.style.background = 'rgba(245, 158, 11, 0.1)';
                    el.style.color = '#d97706';
                    label.textContent = 'WS Connecting';
                    el.title = 'Connecting to WebSocket server...';
                } else {
                    dot.style.background = '#ef4444';
                    el.style.borderColor = 'rgba(239, 68, 68, 0.35)';
                    el.style.background = 'rgba(239, 68, 68, 0.1)';
                    el.style.color = '#dc2626';
                    label.textContent = 'WS Offline';
                    el.title = 'WebSocket server is offline or unreachable (' + state + ')';
                }
            });
        }

        function bindConnection() {
            const conn = window.Echo?.connector?.pusher?.connection;
            if (!conn) return false;

            updateIndicators(conn.state || 'connecting');
            conn.bind('state_change', (states) => {
                updateIndicators(states?.current || 'disconnected');
            });
            return true;
        }

        if (!bindConnection()) {
            let attempts = 0;
            const timer = setInterval(() => {
                attempts++;
                if (bindConnection()) {
                    clearInterval(timer);
                } else if (attempts >= 16) {
                    clearInterval(timer);
                    updateIndicators('offline');
                }
            }, 300);
        }
    })();
</script>
@endif
