<x-filament-panels::page>
    <style>
        .ts-shell {
            display: grid;
            gap: 1rem;
        }

        .ts-top-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.25rem;
        }

        .ts-stats-group {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .ts-metric-value {
            font-size: clamp(1.85rem, 3vw, 2.5rem);
            font-weight: 200;
            letter-spacing: -0.04em;
            line-height: 1;
            color: #f8fafc;
        }

        .ts-metric-sub {
            font-size: 0.95rem;
            font-weight: 300;
            opacity: 0.55;
        }

        .ts-kicker {
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            opacity: 0.62;
        }

        .ts-pending-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.28rem 0.7rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 600;
            background: rgba(6, 182, 212, 0.14);
            border: 1px solid rgba(6, 182, 212, 0.32);
            color: #67e8f9;
        }

        .ts-filter-wrap {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            min-width: min(100%, 17rem);
            flex: 0 1 20rem;
        }

        .ts-select {
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
            padding: 0.55rem 2.2rem 0.55rem 0.85rem;
            border-radius: 0.8rem;
            background-color: rgba(255, 255, 255, 0.05);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.7rem center;
            background-size: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.13);
            color: #f8fafc;
            font-size: 0.84rem;
            cursor: pointer;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }

        .ts-select:focus {
            outline: none;
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.24);
        }

        .ts-select option {
            background: #0b1120;
            color: #f8fafc;
        }

        .ts-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            align-items: start;
        }

        @media (min-width: 1024px) {
            .ts-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .ts-card {
            padding: 1.25rem;
            display: grid;
            gap: 0.9rem;
        }

        .ts-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .ts-card-title {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            color: #f8fafc;
        }

        .ts-card-desc {
            margin: 0.15rem 0 0;
            font-size: 0.76rem;
            opacity: 0.65;
        }

        .ts-camera-box {
            width: 100%;
            min-height: 132px;
            border-radius: 0.9rem;
            overflow: hidden;
            background: rgba(2, 6, 23, 0.55);
            border: 1px dashed rgba(148, 163, 184, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            opacity: 0.8;
            transition: min-height 220ms ease;
        }

        .ts-camera-box[data-active="true"] {
            min-height: 240px;
            border-style: solid;
            border-color: rgba(6, 182, 212, 0.4);
            opacity: 1;
        }

        .ts-manual-input {
            flex: 1;
            min-width: 0;
            padding: 0.6rem 0.9rem;
            border-radius: 0.8rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.13);
            color: #f8fafc;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.9rem;
            letter-spacing: 0.04em;
        }

        .ts-manual-input:focus {
            outline: none;
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.24);
        }

        .ts-verify-btn {
            padding: 0.6rem 1.15rem;
            border-radius: 0.8rem;
            background: linear-gradient(135deg, #06b6d4, #0284c7);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 150ms ease, filter 150ms ease;
        }

        .ts-verify-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.08);
        }

        .ts-recent-list {
            display: grid;
            gap: 0.4rem;
            max-height: 14rem;
            overflow-y: auto;
        }

        .ts-recent-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.78rem;
            padding: 0.48rem 0.7rem;
            border-radius: 0.65rem;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.07);
        }

        .ts-code-badge {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.72rem;
            padding: 0.1rem 0.45rem;
            border-radius: 0.4rem;
            background: rgba(6, 182, 212, 0.14);
            color: #67e8f9;
        }
    </style>

    <div class="ts-shell">
        {{-- Compact Unified Command Bar --}}
        <section class="fi-section ts-top-bar">
            <div class="ts-stats-group">
                <div>
                    <div class="ts-kicker">Checked In / Issued</div>
                    <div class="ts-metric-value" style="margin-top: 0.25rem;">
                        {{ $checkedIn }} <span class="ts-metric-sub">/ {{ $totalIssued }}</span>
                    </div>
                </div>
                <span class="ts-pending-pill">
                    {{ max(0, $totalIssued - $checkedIn) }} Pending Entry
                </span>
            </div>

            <div class="ts-filter-wrap">
                <label for="scanner-event-filter" class="ts-kicker" style="white-space: nowrap;">Event</label>
                <select id="scanner-event-filter" wire:model.live="selectedEventId" class="ts-select">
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
            <div style="padding: 1rem 1.25rem; border-radius: 1rem; background: {{ $tone['bg'] }}; border: 1.5px solid {{ $tone['border'] }};">
                <div style="font-size: 1rem; font-weight: 700; letter-spacing: 0.04em; color: {{ $tone['text'] }};">
                    {{ $lastScan['headline'] }}
                </div>
                <div style="font-size: 0.86rem; margin-top: 0.2rem;">{{ $lastScan['message'] }}</div>
                @if (! empty($lastScan['holder']))
                    <div style="display: flex; flex-wrap: wrap; gap: 0.9rem; margin-top: 0.5rem; font-size: 0.78rem; opacity: 0.88;">
                        <span>Code: <strong>{{ $lastScan['code'] }}</strong></span>
                        <span>Holder: <strong>{{ $lastScan['holder'] }}</strong></span>
                        <span>Pass: <strong>{{ $lastScan['tier'] ?? '—' }}</strong></span>
                        <span>Event: <strong>{{ $lastScan['event'] ?? '—' }}</strong></span>
                    </div>
                @endif
            </div>
        @endif

        {{-- Compact 2-Column Workspace --}}
        <section class="ts-grid">
            <div class="fi-section ts-card">
                <div class="ts-card-header">
                    <div>
                        <h2 class="ts-card-title">Camera QR Scanner</h2>
                        <p class="ts-card-desc">Scan a visitor's thermal or mobile PDF pass.</p>
                    </div>
                    <button type="button" id="maths-toggle-camera-btn"
                            style="padding: 0.42rem 0.95rem; border-radius: 9999px; background: rgba(6, 182, 212, 0.18); border: 1px solid rgba(6, 182, 212, 0.4); color: #67e8f9; font-size: 0.76rem; font-weight: 600; cursor: pointer; white-space: nowrap;">
                        Start Camera
                    </button>
                </div>

                <div id="maths-qr-reader" wire:ignore class="ts-camera-box" data-active="false">
                    Click "Start Camera" to scan QR codes
                </div>
            </div>

            <div class="fi-section ts-card">
                <div>
                    <h2 class="ts-card-title">Manual / USB Scanner Entry</h2>
                    <p class="ts-card-desc">Enter a ticket code (e.g. MTH-XXXXXX) or scan with USB.</p>
                </div>

                <form wire:submit="submitManualCode" style="display: flex; gap: 0.55rem;">
                    <input
                        type="text"
                        wire:model="manualCode"
                        placeholder="MTH-XXXXXX"
                        autofocus
                        class="ts-manual-input"
                    >
                    <button type="submit" class="ts-verify-btn">
                        Verify
                    </button>
                </form>

                <div style="border-top: 1px solid rgba(255, 255, 255, 0.09); padding-top: 0.75rem;">
                    <div class="ts-kicker" style="margin-bottom: 0.45rem;">Recent Gate Check-Ins</div>
                    @if ($recentScans->isEmpty())
                        <div style="font-size: 0.78rem; opacity: 0.6;">No check-ins recorded yet.</div>
                    @else
                        <div class="ts-recent-list">
                            @foreach ($recentScans as $scan)
                                <div class="ts-recent-row">
                                    <span style="display: flex; align-items: center; gap: 0.45rem; min-width: 0;">
                                        <strong style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $scan->holder_name }}</strong>
                                        <span class="ts-code-badge">{{ $scan->ticket_code }}</span>
                                    </span>
                                    <span style="opacity: 0.62; white-space: nowrap;">{{ $scan->checked_in_at?->diffForHumans() }}</span>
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
                const readerBox = document.getElementById('maths-qr-reader');

                if (running && qrInstance) {
                    await qrInstance.stop();
                    running = false;
                    btn.textContent = 'Start Camera';
                    readerBox?.setAttribute('data-active', 'false');
                    return;
                }

                if (typeof Html5Qrcode !== 'function') {
                    alert('QR scanner library is still loading. Please try again in a moment.');
                    return;
                }

                qrInstance = qrInstance || new Html5Qrcode('maths-qr-reader');
                try {
                    readerBox?.setAttribute('data-active', 'true');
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
                    readerBox?.setAttribute('data-active', 'false');
                    alert('Unable to access camera: ' + (err?.message || err));
                }
            });
        })();
    </script>
</x-filament-panels::page>
