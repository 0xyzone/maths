<x-filament-panels::page>
    <div style="display: grid; gap: 1.5rem;">

        {{-- Live Gate Attendance Strip --}}
        <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr)); gap: 1rem;">
            <div class="maths-glass-panel" style="padding: 1.25rem 1.5rem;">
                <div style="font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.6;">
                    Checked In / Total Issued
                </div>
                <div class="maths-thin-metric" style="margin-top: 0.35rem;">
                    {{ $checkedIn }} <span style="font-size: 1rem; opacity: 0.55;">/ {{ $totalIssued }}</span>
                </div>
            </div>

            <div class="maths-glass-panel" style="padding: 1.25rem 1.5rem;">
                <label for="scanner-event-filter" style="display: block; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.6; margin-bottom: 0.5rem;">
                    Filter by Event
                </label>
                <select id="scanner-event-filter" wire:model.live="selectedEventId"
                        style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 0.75rem; background: rgba(15,23,42,0.65); border: 1px solid rgba(148,163,184,0.25); color: inherit; font-size: 0.85rem;">
                    <option value="">All Events</option>
                    @foreach ($events as $ev)
                        <option value="{{ $ev->id }}">{{ $ev->title }}</option>
                    @endforeach
                </select>
            </div>
        </section>

        {{-- Scan Result Banner --}}
        @if ($lastScan)
            @php
                $tone = match ($lastScan['state']) {
                    'valid' => ['bg' => 'rgba(16, 185, 129, 0.16)', 'border' => 'rgba(16, 185, 129, 0.55)', 'text' => '#6ee7b7'],
                    'used' => ['bg' => 'rgba(245, 158, 11, 0.16)', 'border' => 'rgba(245, 158, 11, 0.55)', 'text' => '#fcd34d'],
                    default => ['bg' => 'rgba(239, 68, 68, 0.16)', 'border' => 'rgba(239, 68, 68, 0.55)', 'text' => '#fca5a5'],
                };
            @endphp
            <div style="padding: 1.35rem 1.5rem; border-radius: 1.1rem; background: {{ $tone['bg'] }}; border: 1.5px solid {{ $tone['border'] }};">
                <div style="font-size: 1.15rem; font-weight: 700; letter-spacing: 0.04em; color: {{ $tone['text'] }};">
                    {{ $lastScan['headline'] }}
                </div>
                <div style="font-size: 0.92rem; margin-top: 0.25rem;">{{ $lastScan['message'] }}</div>
                @if (! empty($lastScan['holder']))
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 0.65rem; font-size: 0.8rem; opacity: 0.85;">
                        <span>Code: <strong>{{ $lastScan['code'] }}</strong></span>
                        <span>Holder: <strong>{{ $lastScan['holder'] }}</strong></span>
                        <span>Pass: <strong>{{ $lastScan['tier'] ?? '—' }}</strong></span>
                        <span>Event: <strong>{{ $lastScan['event'] ?? '—' }}</strong></span>
                    </div>
                @endif
            </div>
        @endif

        {{-- Camera QR Scanner + Manual Entry --}}
        <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(19rem, 1fr)); gap: 1.25rem; align-items: start;">
            <div class="maths-glass-panel" style="padding: 1.5rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem;">
                    <div>
                        <h2 style="margin: 0; font-size: 1.1rem; font-weight: 500;">Camera QR Scanner</h2>
                        <p style="margin: 0.2rem 0 0; font-size: 0.78rem; opacity: 0.65;">Point at a visitor's thermal or mobile QR ticket.</p>
                    </div>
                    <button type="button" id="maths-toggle-camera-btn"
                            style="padding: 0.45rem 0.95rem; border-radius: 9999px; background: rgba(6, 182, 212, 0.18); border: 1px solid rgba(6, 182, 212, 0.4); color: #67e8f9; font-size: 0.78rem; font-weight: 600; cursor: pointer;">
                        Start Camera
                    </button>
                </div>

                <div id="maths-qr-reader" wire:ignore
                     style="width: 100%; min-height: 240px; border-radius: 0.9rem; overflow: hidden; background: rgba(2, 6, 23, 0.55); border: 1px dashed rgba(148, 163, 184, 0.28); display: flex; align-items: center; justify-content: center; font-size: 0.8rem; opacity: 0.75;">
                    Click "Start Camera" to scan QR codes
                </div>
            </div>

            <div class="maths-glass-panel" style="padding: 1.5rem; display: grid; gap: 1rem;">
                <div>
                    <h2 style="margin: 0; font-size: 1.1rem; font-weight: 500;">Manual / USB Scanner Entry</h2>
                    <p style="margin: 0.2rem 0 0; font-size: 0.78rem; opacity: 0.65;">Type a ticket code (e.g. MTH-XXXXXX) or scan with a handheld USB scanner.</p>
                </div>

                <form wire:submit="submitManualCode" style="display: flex; gap: 0.6rem;">
                    <input
                        type="text"
                        wire:model="manualCode"
                        placeholder="MTH-XXXXXX"
                        autofocus
                        style="flex: 1; padding: 0.65rem 0.9rem; border-radius: 0.8rem; background: rgba(15, 23, 42, 0.65); border: 1px solid rgba(148, 163, 184, 0.25); color: inherit; font-family: monospace; font-size: 0.95rem;"
                    >
                    <button type="submit"
                            style="padding: 0.65rem 1.2rem; border-radius: 0.8rem; background: #06b6d4; color: #082f49; border: none; font-size: 0.85rem; font-weight: 700; cursor: pointer;">
                        Verify
                    </button>
                </form>

                <div style="border-top: 1px solid rgba(148, 163, 184, 0.14); padding-top: 0.85rem;">
                    <div style="font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; opacity: 0.6; margin-bottom: 0.5rem;">
                        Recent Gate Check-Ins
                    </div>
                    @if ($recentScans->isEmpty())
                        <div style="font-size: 0.8rem; opacity: 0.6;">No check-ins recorded yet.</div>
                    @else
                        <div style="display: grid; gap: 0.45rem;">
                            @foreach ($recentScans as $scan)
                                <div style="display: flex; justify-content: space-between; gap: 0.5rem; font-size: 0.8rem; padding: 0.45rem 0.65rem; border-radius: 0.6rem; background: rgba(148, 163, 184, 0.07);">
                                    <span><strong>{{ $scan->holder_name }}</strong> ({{ $scan->ticket_code }})</span>
                                    <span style="opacity: 0.65;">{{ $scan->checked_in_at?->diffForHumans() }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" defer></script>
    <script>
        (function () {
            function playScanTone(state) {
                try {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return;
                    const ctx = new AudioCtx();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = state === 'valid' ? 'sine' : 'triangle';
                    osc.frequency.setValueAtTime(state === 'valid' ? 880 : (state === 'used' ? 440 : 220), ctx.currentTime);
                    gain.gain.setValueAtTime(0.08, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.22);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.23);
                } catch (e) {}
            }

            window.addEventListener('ticket-scan-feedback', (event) => {
                playScanTone(event?.detail?.state || 'invalid');
            });

            let qrInstance = null;
            let running = false;
            let lastCode = '';
            let lastAt = 0;

            document.addEventListener('click', async (event) => {
                const btn = event.target instanceof Element ? event.target.closest('#maths-toggle-camera-btn') : null;
                if (!btn) return;

                if (running && qrInstance) {
                    await qrInstance.stop();
                    running = false;
                    btn.textContent = 'Start Camera';
                    return;
                }

                if (typeof Html5Qrcode !== 'function') {
                    alert('QR scanner library is still loading. Please try again in a moment.');
                    return;
                }

                qrInstance = qrInstance || new Html5Qrcode('maths-qr-reader');
                try {
                    await qrInstance.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        (decodedText) => {
                            const now = Date.now();
                            if (decodedText === lastCode && now - lastAt < 2500) return;
                            lastCode = decodedText;
                            lastAt = now;
                            @this.call('verifyScan', decodedText);
                        }
                    );
                    running = true;
                    btn.textContent = 'Stop Camera';
                } catch (err) {
                    alert('Unable to access camera: ' + (err?.message || err));
                }
            });
        })();
    </script>
</x-filament-panels::page>
