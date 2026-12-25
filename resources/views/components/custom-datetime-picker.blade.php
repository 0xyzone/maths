@php
    $isProd = app()->environment('production');
    $isSchoolPanel = \Filament\Facades\Filament::getCurrentPanel()?->getId() === 'school';
    $accent = $isProd ? ($isSchoolPanel ? '#84cc16' : '#06b6d4') : '#64748b';
    $accentSoft = $isProd ? ($isSchoolPanel ? 'rgba(132, 204, 22, 0.18)' : 'rgba(6, 182, 212, 0.18)') : 'rgba(100, 116, 139, 0.2)';
    $accentGlow = $isProd ? ($isSchoolPanel ? 'rgba(132, 204, 22, 0.42)' : 'rgba(6, 182, 212, 0.42)') : 'rgba(100, 116, 139, 0.4)';
    $activeText = $isProd && $isSchoolPanel ? '#0f172a' : '#ffffff';
@endphp

<style>
    /* Custom Frosted Glass DatePicker & 12-Hour DateTimePicker */
    .fi-fo-date-time-picker-panel {
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(28px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(28px) saturate(180%) !important;
        border: 1px solid rgba(15, 23, 42, 0.12) !important;
        border-radius: 1.15rem !important;
        padding: 0.9rem !important;
        box-shadow: 0 24px 55px -15px rgba(15, 23, 42, 0.28) !important;
    }

    html.dark .fi-fo-date-time-picker-panel {
        background: rgba(9, 14, 28, 0.92) !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        box-shadow:
            0 28px 65px -16px rgba(0, 0, 0, 0.78),
            inset 0 1px 0 rgba(255, 255, 255, 0.08) !important;
    }

    .fi-fo-date-time-picker-panel-header {
        gap: 0.5rem !important;
        margin-bottom: 0.55rem !important;
    }

    .fi-fo-date-time-picker-panel-header select,
    .fi-fo-date-time-picker-panel-header input {
        border-radius: 0.65rem !important;
        border: 1px solid rgba(148, 163, 184, 0.22) !important;
        background: rgba(148, 163, 184, 0.1) !important;
        font-weight: 600 !important;
        font-size: 0.82rem !important;
        padding: 0.28rem 0.55rem !important;
    }

    .fi-fo-date-time-picker-calendar-day {
        border-radius: 0.65rem !important;
        transition: background-color 140ms ease, transform 140ms ease !important;
    }

    .fi-fo-date-time-picker-calendar-day:hover:not(.fi-disabled) {
        background: {{ $accentSoft }} !important;
        transform: scale(1.06);
    }

    .fi-fo-date-time-picker-calendar-day.fi-focused,
    .fi-fo-date-time-picker-calendar-day.fi-selected {
        background: {{ $accent }} !important;
        color: {{ $activeText }} !important;
        font-weight: 700 !important;
        box-shadow: 0 6px 16px -4px {{ $accentGlow }} !important;
    }

    /* Hide native 24h spinbox when enhanced by 12h custom control */
    .fi-fo-date-time-picker-time-inputs[data-maths-12h-bound="1"] > input:first-of-type {
        display: none !important;
    }

    .maths-12h-time-wrap {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        margin-top: 0.45rem;
        padding: 0.45rem 0.6rem;
        border-radius: 0.85rem;
        background: rgba(148, 163, 184, 0.1);
        border: 1px solid rgba(148, 163, 184, 0.2);
    }

    .maths-12h-hour {
        width: 3.35rem;
        padding: 0.3rem 0.4rem;
        border-radius: 0.55rem;
        border: 1px solid rgba(148, 163, 184, 0.24);
        background: rgba(15, 23, 42, 0.45);
        color: inherit;
        font-size: 0.85rem;
        font-weight: 600;
        text-align: center;
    }

    html:not(.dark) .maths-12h-hour {
        background: rgba(255, 255, 255, 0.85);
    }

    .maths-12h-ampm {
        display: inline-flex;
        padding: 0.15rem;
        border-radius: 0.65rem;
        background: rgba(15, 23, 42, 0.35);
        border: 1px solid rgba(148, 163, 184, 0.2);
        gap: 0.15rem;
    }

    html:not(.dark) .maths-12h-ampm {
        background: rgba(148, 163, 184, 0.18);
    }

    .maths-12h-ampm button {
        padding: 0.24rem 0.55rem;
        border-radius: 0.5rem;
        border: none;
        background: transparent;
        color: inherit;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        cursor: pointer;
        opacity: 0.68;
        transition: all 140ms ease;
    }

    .maths-12h-ampm button[data-active="true"] {
        background: {{ $accent }};
        color: {{ $activeText }};
        opacity: 1;
        box-shadow: 0 4px 12px -3px {{ $accentGlow }};
    }
</style>

<script>
    (function () {
        if (window.__mathsCustom12hPickerBound) return;
        window.__mathsCustom12hPickerBound = true;

        function to12Hour(h24) {
            const h = Math.max(0, Math.min(23, parseInt(h24 || '0', 10) || 0));
            const period = h >= 12 ? 'PM' : 'AM';
            const h12 = h % 12 === 0 ? 12 : h % 12;
            return { h12, period };
        }

        function to24Hour(h12, period) {
            const h = Math.max(1, Math.min(12, parseInt(h12 || '12', 10) || 12));
            if (period === 'AM') {
                return h === 12 ? 0 : h;
            }
            return h === 12 ? 12 : h + 12;
        }

        function enhanceTimeInputs(container) {
            if (!container || container.getAttribute('data-maths-12h-bound') === '1') return;

            const inputs = container.querySelectorAll('input[type="number"]');
            if (inputs.length < 2) return;

            const hour24Input = inputs[0];
            const minuteInput = inputs[1];
            const separator = container.querySelector('.fi-fo-date-time-picker-time-input-separator');

            container.setAttribute('data-maths-12h-bound', '1');

            const hourSelect = document.createElement('select');
            hourSelect.className = 'maths-12h-hour';
            hourSelect.setAttribute('aria-label', 'Hour (12-hour)');
            for (let h = 1; h <= 12; h++) {
                const opt = document.createElement('option');
                opt.value = String(h);
                opt.textContent = String(h).padStart(2, '0');
                hourSelect.appendChild(opt);
            }

            const ampmWrap = document.createElement('div');
            ampmWrap.className = 'maths-12h-ampm';
            ampmWrap.innerHTML = `
                <button type="button" data-period="AM" data-active="true">AM</button>
                <button type="button" data-period="PM" data-active="false">PM</button>
            `;

            const amBtn = ampmWrap.querySelector('[data-period="AM"]');
            const pmBtn = ampmWrap.querySelector('[data-period="PM"]');

            let currentPeriod = 'AM';

            function syncFromAlpine() {
                const { h12, period } = to12Hour(hour24Input.value);
                currentPeriod = period;
                if (hourSelect.value !== String(h12)) {
                    hourSelect.value = String(h12);
                }
                amBtn.setAttribute('data-active', period === 'AM' ? 'true' : 'false');
                pmBtn.setAttribute('data-active', period === 'PM' ? 'true' : 'false');
            }

            function pushToAlpine() {
                const next24 = to24Hour(hourSelect.value, currentPeriod);
                if (String(hour24Input.value) !== String(next24)) {
                    hour24Input.value = String(next24);
                    hour24Input.dispatchEvent(new Event('input', { bubbles: true }));
                    hour24Input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }

            hourSelect.addEventListener('change', pushToAlpine);

            ampmWrap.addEventListener('click', (event) => {
                const btn = event.target instanceof Element ? event.target.closest('button[data-period]') : null;
                if (!btn) return;
                currentPeriod = btn.getAttribute('data-period') || 'AM';
                amBtn.setAttribute('data-active', currentPeriod === 'AM' ? 'true' : 'false');
                pmBtn.setAttribute('data-active', currentPeriod === 'PM' ? 'true' : 'false');
                pushToAlpine();
            });

            hour24Input.addEventListener('input', syncFromAlpine);
            hour24Input.addEventListener('change', syncFromAlpine);

            // Style minute input consistently
            minuteInput.classList.add('maths-12h-hour');

            // Insert 12h select before the colon separator and AM/PM pill at the end
            if (separator) {
                container.insertBefore(hourSelect, separator);
            } else {
                container.prepend(hourSelect);
            }
            container.appendChild(ampmWrap);
            container.classList.add('maths-12h-time-wrap');

            syncFromAlpine();
            setTimeout(syncFromAlpine, 60);
        }

        function scanPickers() {
            document
                .querySelectorAll('.fi-fo-date-time-picker-time-inputs:not([data-maths-12h-bound="1"])')
                .forEach(enhanceTimeInputs);
        }

        const observer = new MutationObserver(() => {
            scanPickers();
        });
        observer.observe(document.body, { childList: true, subtree: true });

        document.addEventListener('click', (event) => {
            if (event.target instanceof Element && event.target.closest('.fi-fo-date-time-picker')) {
                requestAnimationFrame(scanPickers);
            }
        }, true);

        scanPickers();
    })();
</script>
