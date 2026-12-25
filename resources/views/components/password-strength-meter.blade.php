<style>
    .maths-pw-meter {
        margin-top: 0.55rem;
        padding: 0.72rem 0.85rem;
        border-radius: 0.75rem;
        background: rgba(15, 23, 42, 0.55);
        border: 1px solid rgba(148, 163, 184, 0.16);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        transition: border-color 180ms ease, opacity 180ms ease;
    }

    .maths-pw-meter[data-state="strong"] {
        border-color: rgba(16, 185, 129, 0.36);
    }

    .maths-pw-meter[data-state="weak"] {
        border-color: rgba(239, 68, 68, 0.34);
    }

    .maths-pw-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.45rem;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.01em;
    }

    .maths-pw-title {
        color: #94a3b8;
    }

    .maths-pw-badge {
        padding: 0.1rem 0.48rem;
        border-radius: 9999px;
        font-size: 0.68rem;
        font-weight: 600;
        border: 1px solid rgba(148, 163, 184, 0.25);
        background: rgba(148, 163, 184, 0.12);
        color: #cbd5e1;
        transition: all 180ms ease;
    }

    .maths-pw-badge[data-tone="weak"] {
        border-color: rgba(239, 68, 68, 0.38);
        background: rgba(239, 68, 68, 0.14);
        color: #fca5a5;
    }

    .maths-pw-badge[data-tone="fair"] {
        border-color: rgba(245, 158, 11, 0.38);
        background: rgba(245, 158, 11, 0.14);
        color: #fcd34d;
    }

    .maths-pw-badge[data-tone="strong"] {
        border-color: rgba(16, 185, 129, 0.38);
        background: rgba(16, 185, 129, 0.14);
        color: #6ee7b7;
    }

    .maths-pw-track {
        height: 4px;
        width: 100%;
        border-radius: 9999px;
        background: rgba(148, 163, 184, 0.16);
        overflow: hidden;
        margin-bottom: 0.6rem;
    }

    .maths-pw-fill {
        height: 100%;
        width: 0%;
        border-radius: 9999px;
        background: #94a3b8;
        transition: width 220ms cubic-bezier(0.2, 0, 0, 1), background-color 220ms ease;
    }

    .maths-pw-rules {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.32rem 0.65rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    @media (max-width: 640px) {
        .maths-pw-rules {
            grid-template-columns: 1fr;
        }
    }

    .maths-pw-rule {
        display: flex;
        align-items: center;
        gap: 0.38rem;
        font-size: 0.71rem;
        color: #94a3b8;
        transition: color 160ms ease;
    }

    .maths-pw-rule[data-met="true"] {
        color: #6ee7b7;
    }

    .maths-pw-rule[data-met="false"] {
        color: #fca5a5;
    }

    .maths-pw-dot {
        width: 0.4rem;
        height: 0.4rem;
        border-radius: 9999px;
        flex-shrink: 0;
        background: rgba(148, 163, 184, 0.45);
        transition: background-color 160ms ease, transform 160ms ease;
    }

    .maths-pw-rule[data-met="true"] .maths-pw-dot {
        background: #10b981;
        transform: scale(1.1);
    }

    .maths-pw-rule[data-met="false"] .maths-pw-dot {
        background: #ef4444;
    }

    @keyframes mathsPwShake {
        0%, 100% { transform: translateX(0); }
        20% { transform: translateX(-4px); }
        40% { transform: translateX(4px); }
        60% { transform: translateX(-3px); }
        80% { transform: translateX(3px); }
    }

    .maths-pw-shake {
        animation: mathsPwShake 320ms ease;
    }
</style>

<script>
    (function () {
        if (window.__mathsStrongPasswordBound) return;
        window.__mathsStrongPasswordBound = true;

        const RULES = [
            { key: 'len', label: '8-20 characters', test: (v) => v.length >= 8 && v.length <= 20 },
            { key: 'upper', label: 'Uppercase (A-Z)', test: (v) => /[A-Z]/.test(v) },
            { key: 'lower', label: 'Lowercase (a-z)', test: (v) => /[a-z]/.test(v) },
            { key: 'digit', label: 'Number (0-9)', test: (v) => /[0-9]/.test(v) },
            { key: 'symbol', label: 'Special (!@#$...)', test: (v) => /[^A-Za-z0-9]/.test(v) },
        ];

        function evaluate(value) {
            const results = {};
            let passed = 0;

            for (const rule of RULES) {
                const ok = rule.test(value);
                results[rule.key] = ok;
                if (ok) passed++;
            }

            return {
                results,
                passed,
                total: RULES.length,
                valid: passed === RULES.length,
            };
        }

        const PASSWORD_SELECTOR = 'input[data-strong-password="true"]';
        const CONFIRM_SELECTOR = 'input[data-password-confirmation="true"], input[id*="passwordConfirmation"], input[id*="password_confirmation"]';

        function findAnchor(input) {
            return input.closest('.fi-input-wrp') || input.parentElement || input;
        }

        function findPairedPasswordInput(confirmInput) {
            const scope = confirmInput.closest('.fi-section') || confirmInput.closest('form') || document;
            const inScope = scope.querySelector(PASSWORD_SELECTOR);
            if (inScope) {
                return inScope;
            }
            const form = confirmInput.closest('form') || document;
            return form.querySelector(PASSWORD_SELECTOR);
        }

        function getOrMountConfirmMeter(input) {
            const anchor = findAnchor(input);
            const next = anchor.nextElementSibling;
            if (next && next.classList.contains('maths-pw-confirm-meter')) {
                return next;
            }

            const meter = document.createElement('div');
            meter.className = 'maths-pw-meter maths-pw-confirm-meter';
            meter.setAttribute('data-state', 'idle');
            meter.innerHTML = `
                <div class="maths-pw-header">
                    <span class="maths-pw-title">Password Match</span>
                    <span class="maths-pw-badge" data-tone="idle">Waiting</span>
                </div>
                <div class="maths-pw-track">
                    <div class="maths-pw-fill"></div>
                </div>
                <ul class="maths-pw-rules" style="grid-template-columns: 1fr;">
                    <li class="maths-pw-rule" data-rule="match" data-met="idle">
                        <span class="maths-pw-dot"></span>
                        <span class="maths-pw-match-label">Matches password</span>
                    </li>
                </ul>
            `;

            anchor.insertAdjacentElement('afterend', meter);
            return meter;
        }

        function renderConfirmMeter(input) {
            if (!input || !input.isConnected) return;

            const meter = getOrMountConfirmMeter(input);
            const value = input.value || '';
            const primary = findPairedPasswordInput(input);
            const primaryValue = primary ? (primary.value || '') : '';

            const badge = meter.querySelector('.maths-pw-badge');
            const fill = meter.querySelector('.maths-pw-fill');
            const ruleEl = meter.querySelector('.maths-pw-rule');
            const labelEl = meter.querySelector('.maths-pw-match-label');

            if (value.length === 0) {
                meter.setAttribute('data-state', 'idle');
                badge.setAttribute('data-tone', 'idle');
                badge.textContent = 'Waiting';
                fill.style.width = '0%';
                fill.style.background = '#94a3b8';
                if (ruleEl) ruleEl.setAttribute('data-met', 'idle');
                if (labelEl) labelEl.textContent = 'Matches password';
                input.setCustomValidity('');
                return;
            }

            if (primaryValue.length > 0 && value === primaryValue) {
                meter.setAttribute('data-state', 'strong');
                badge.setAttribute('data-tone', 'strong');
                badge.textContent = 'Matched';
                fill.style.width = '100%';
                fill.style.background = '#10b981';
                if (ruleEl) ruleEl.setAttribute('data-met', 'true');
                if (labelEl) labelEl.textContent = 'Matches password';
                input.setCustomValidity('');
            } else {
                meter.setAttribute('data-state', 'weak');
                badge.setAttribute('data-tone', 'weak');
                badge.textContent = 'Mismatch';
                fill.style.width = '100%';
                fill.style.background = '#ef4444';
                if (ruleEl) ruleEl.setAttribute('data-met', 'false');
                if (labelEl) labelEl.textContent = 'Does not match password';
                input.setCustomValidity('Passwords do not match.');
            }
        }

        function syncConfirmMeters(scope = document) {
            scope.querySelectorAll(CONFIRM_SELECTOR).forEach((confirmInput) => {
                confirmInput.setAttribute('data-pw-confirm-mounted', '1');
                confirmInput.dataset.pwConfirmLastValue = confirmInput.value;
                renderConfirmMeter(confirmInput);
            });
        }

        function getOrMountMeter(input) {
            const anchor = findAnchor(input);
            const next = anchor.nextElementSibling;
            if (next && next.classList.contains('maths-pw-meter')) {
                return next;
            }

            const meter = document.createElement('div');
            meter.className = 'maths-pw-meter';
            meter.setAttribute('data-state', 'idle');
            meter.innerHTML = `
                <div class="maths-pw-header">
                    <span class="maths-pw-title">Password Strength</span>
                    <span class="maths-pw-badge" data-tone="idle">0 / 5</span>
                </div>
                <div class="maths-pw-track">
                    <div class="maths-pw-fill"></div>
                </div>
                <ul class="maths-pw-rules">
                    ${RULES.map((r) => `
                        <li class="maths-pw-rule" data-rule="${r.key}" data-met="idle">
                            <span class="maths-pw-dot"></span>
                            <span>${r.label}</span>
                        </li>
                    `).join('')}
                </ul>
            `;

            anchor.insertAdjacentElement('afterend', meter);
            return meter;
        }

        function renderMeter(input) {
            if (!input || !input.isConnected) return;

            const meter = getOrMountMeter(input);
            const value = input.value || '';
            const optional = input.getAttribute('data-password-optional') === 'true';

            const badge = meter.querySelector('.maths-pw-badge');
            const fill = meter.querySelector('.maths-pw-fill');
            const ruleEls = meter.querySelectorAll('.maths-pw-rule');

            if (value.length === 0) {
                if (meter.getAttribute('data-state') !== 'idle') {
                    meter.setAttribute('data-state', 'idle');
                }
                if (badge.getAttribute('data-tone') !== 'idle') {
                    badge.setAttribute('data-tone', 'idle');
                }
                const idleLabel = optional ? 'Optional on edit' : '0 / 5';
                if (badge.textContent !== idleLabel) {
                    badge.textContent = idleLabel;
                }
                fill.style.width = '0%';
                fill.style.background = '#94a3b8';
                ruleEls.forEach((el) => {
                    if (el.getAttribute('data-met') !== 'idle') {
                        el.setAttribute('data-met', 'idle');
                    }
                });
                input.setCustomValidity('');
                return;
            }

            const { results, passed, total, valid } = evaluate(value);
            const pct = Math.round((passed / total) * 100);

            fill.style.width = pct + '%';

            if (valid) {
                meter.setAttribute('data-state', 'strong');
                badge.setAttribute('data-tone', 'strong');
                if (badge.textContent !== 'Strong') {
                    badge.textContent = 'Strong';
                }
                fill.style.background = '#10b981';
                input.setCustomValidity('');
            } else if (passed >= 3) {
                const fairLabel = `Fair (${passed}/${total})`;
                meter.setAttribute('data-state', 'weak');
                badge.setAttribute('data-tone', 'fair');
                if (badge.textContent !== fairLabel) {
                    badge.textContent = fairLabel;
                }
                fill.style.background = '#f59e0b';
                input.setCustomValidity('Password must be 8-20 characters and include uppercase, lowercase, number, and special character.');
            } else {
                const weakLabel = `Weak (${passed}/${total})`;
                meter.setAttribute('data-state', 'weak');
                badge.setAttribute('data-tone', 'weak');
                if (badge.textContent !== weakLabel) {
                    badge.textContent = weakLabel;
                }
                fill.style.background = '#ef4444';
                input.setCustomValidity('Password must be 8-20 characters and include uppercase, lowercase, number, and special character.');
            }

            ruleEls.forEach((el) => {
                const key = el.getAttribute('data-rule');
                const met = results[key] ? 'true' : 'false';
                if (el.getAttribute('data-met') !== met) {
                    el.setAttribute('data-met', met);
                }
            });
        }

        function mountUnmounted() {
            document
                .querySelectorAll('input[data-strong-password="true"]:not([data-pw-meter-mounted="1"])')
                .forEach((input) => {
                    input.setAttribute('data-pw-meter-mounted', '1');
                    renderMeter(input);
                });

            document
                .querySelectorAll(CONFIRM_SELECTOR)
                .forEach((input) => {
                    if (input.getAttribute('data-pw-confirm-mounted') !== '1') {
                        input.setAttribute('data-pw-confirm-mounted', '1');
                        renderConfirmMeter(input);
                    }
                });
        }

        function syncAll() {
            document
                .querySelectorAll('input[data-strong-password="true"]')
                .forEach((input) => {
                    if (input.getAttribute('data-pw-meter-mounted') !== '1' || input.dataset.pwLastValue !== input.value) {
                        input.setAttribute('data-pw-meter-mounted', '1');
                        input.dataset.pwLastValue = input.value;
                        renderMeter(input);
                    }
                });

            document
                .querySelectorAll(CONFIRM_SELECTOR)
                .forEach((input) => {
                    const primary = findPairedPasswordInput(input);
                    const primaryVal = primary ? primary.value : '';
                    if (
                        input.getAttribute('data-pw-confirm-mounted') !== '1' ||
                        input.dataset.pwConfirmLastValue !== input.value ||
                        input.dataset.pwConfirmPrimaryLast !== primaryVal
                    ) {
                        input.setAttribute('data-pw-confirm-mounted', '1');
                        input.dataset.pwConfirmLastValue = input.value;
                        input.dataset.pwConfirmPrimaryLast = primaryVal;
                        renderConfirmMeter(input);
                    }
                });
        }

        document.addEventListener('input', (event) => {
            if (!(event.target instanceof HTMLInputElement)) return;

            if (event.target.matches(PASSWORD_SELECTOR)) {
                event.target.dataset.pwLastValue = event.target.value;
                renderMeter(event.target);
                syncConfirmMeters(event.target.closest('form') || document);
            } else if (event.target.matches(CONFIRM_SELECTOR)) {
                event.target.dataset.pwConfirmLastValue = event.target.value;
                renderConfirmMeter(event.target);
            }
        });

        document.addEventListener('change', (event) => {
            if (!(event.target instanceof HTMLInputElement)) return;

            if (event.target.matches(PASSWORD_SELECTOR)) {
                event.target.dataset.pwLastValue = event.target.value;
                renderMeter(event.target);
                syncConfirmMeters(event.target.closest('form') || document);
            } else if (event.target.matches(CONFIRM_SELECTOR)) {
                event.target.dataset.pwConfirmLastValue = event.target.value;
                renderConfirmMeter(event.target);
            }
        });

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;

            const inputs = form.querySelectorAll('input[data-strong-password="true"]');
            for (const input of inputs) {
                const value = input.value || '';
                const optional = input.getAttribute('data-password-optional') === 'true';

                if (value.length === 0 && optional) {
                    continue;
                }

                const { valid } = evaluate(value);
                if (!valid) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    renderMeter(input);

                    const meter = getOrMountMeter(input);
                    meter.classList.remove('maths-pw-shake');
                    void meter.offsetWidth;
                    meter.classList.add('maths-pw-shake');
                    input.focus();
                    return;
                }
            }

            const confirmInputs = form.querySelectorAll(CONFIRM_SELECTOR);
            for (const confirmInput of confirmInputs) {
                const primary = findPairedPasswordInput(confirmInput);
                const primaryValue = primary ? (primary.value || '') : '';
                const confirmValue = confirmInput.value || '';

                if ((primaryValue.length > 0 || confirmValue.length > 0) && confirmValue !== primaryValue) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    renderConfirmMeter(confirmInput);

                    const meter = getOrMountConfirmMeter(confirmInput);
                    meter.classList.remove('maths-pw-shake');
                    void meter.offsetWidth;
                    meter.classList.add('maths-pw-shake');
                    confirmInput.focus();
                    return;
                }
            }
        }, true);

        const observer = new MutationObserver(() => {
            mountUnmounted();
        });
        observer.observe(document.body, { childList: true, subtree: true });

        document.addEventListener('livewire:init', () => {
            if (window.Livewire?.hook) {
                window.Livewire.hook('commit', ({ succeed }) => {
                    succeed(() => {
                        requestAnimationFrame(syncAll);
                    });
                });
            }
        });

        document.addEventListener('livewire:navigated', syncAll);
        syncAll();
    })();
</script>
