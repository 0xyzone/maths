@props(['channel' => null])

@if (filled($channel))
<script>
    (function () {
        const channelName = @json($channel);
        window.__mathsLiveNotifChannels = window.__mathsLiveNotifChannels || {};
        if (window.__mathsLiveNotifChannels[channelName]) return;

        function playChime() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;

                const ctx = new AudioCtx();
                const now = ctx.currentTime;

                [587.33, 880].forEach((freq, idx) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, now + idx * 0.09);

                    gain.gain.setValueAtTime(0.0001, now + idx * 0.09);
                    gain.gain.exponentialRampToValueAtTime(0.06, now + idx * 0.09 + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + idx * 0.09 + 0.24);

                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now + idx * 0.09);
                    osc.stop(now + idx * 0.09 + 0.25);
                });
            } catch (e) {
                // Ignore browser autoplay restrictions
            }
        }

        function showToast(payload) {
            if (typeof window.FilamentNotification === 'function') {
                const toast = new window.FilamentNotification()
                    .title(payload?.title || 'Notification')
                    .body(payload?.body || '')
                    .duration(6000);

                const status = payload?.status || 'info';
                if (typeof toast[status] === 'function') {
                    toast[status]();
                }

                toast.send();
            }
        }

        function attach() {
            if (!window.Echo) return false;
            if (window.__mathsLiveNotifChannels[channelName]) return true;
            window.__mathsLiveNotifChannels[channelName] = true;

            window.Echo.private(channelName)
                .listen('.PanelNotification', (payload) => {
                    if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
                        window.Livewire.dispatch('databaseNotificationsSent');
                    }

                    showToast(payload);
                    playChime();
                });

            return true;
        }

        if (!attach()) {
            let tries = 0;
            const timer = setInterval(() => {
                tries++;
                if (attach() || tries >= 25) {
                    clearInterval(timer);
                }
            }, 300);
        }
    })();
</script>
@endif
