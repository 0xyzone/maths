@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
    $tiersJson = $event->ticketTypes->mapWithKeys(fn ($t) => [
        $t->getKey() => [
            'price' => $t->effectivePrice($event),
            'currency' => $t->currency,
            'name' => $t->name,
            'available' => $t->availableQuantity($event->getKey()),
            'on_sale' => $t->isOnSale($event->getKey()),
        ],
    ]);
    $methodsHtml = $event->paymentMethods->mapWithKeys(fn ($m) => [
        $m->getKey() => view('components.payment-method-details-card', ['method' => $m])->render(),
    ]);
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Passes — {{ $event->title }}</title>
    <link rel="icon" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
    <x-public-theme />
</head>
<body class="pub-canvas min-h-screen antialiased">
    <div class="scroll-progress-bar" aria-hidden="true"></div>
    <div class="ambient-stage" aria-hidden="true">
        <div class="ambient-orb ambient-orb--one"></div>
        <div class="ambient-orb ambient-orb--two"></div>
        <div class="ambient-orb ambient-orb--three"></div>
        <div class="ambient-logo-float">
            <div class="ambient-logo-cursor">
                <x-brand-logo size="hero" :mark-only="true" />
            </div>
        </div>
    </div>

    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="shrink-0"><x-brand-logo /></a>
            <a href="{{ route('events.show', $event) }}" class="text-xs sm:text-sm font-medium text-slate-300 hover:text-white transition">
                &larr; Back to Event
            </a>
        </div>
    </header>

    <main class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-16">
        <div class="glass-surface-3d rounded-3xl sm:rounded-[2.25rem] p-6 sm:p-11 space-y-7 hero-animate">
            <div class="space-y-3">
                <span class="glass-recessed inline-flex px-3.5 py-1 rounded-full text-xs font-medium"
                      style="color: {{ $accentBright }};">
                    Visitor Passes
                </span>
                <h1 class="section-gigantic text-white">Book Tickets</h1>
                <p class="body-readable">
                    {{ $event->title }} &middot; {{ $event->venue ?? 'Venue TBA' }} &middot; {{ $event->starts_at?->format('M j, Y · g:i A') ?? 'TBA' }}
                </p>
            </div>

            @if ($event->ticketTypes->isEmpty())
                <div class="glass-recessed p-6 rounded-2xl text-sm text-slate-400">
                    Ticket packages for this exhibition have not been published yet.
                </div>
            @else
                <form id="ticket-checkout-form" method="POST" action="{{ route('events.purchase', $event) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="form_loaded_at" value="{{ now()->timestamp }}">
                    <div aria-hidden="true" style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;">
                        <label for="website_url">Website</label>
                        <input id="website_url" name="website_url" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="ticket_type_id" class="block text-xs font-medium text-slate-300 mb-1.5">Choose your pass</label>
                            <select id="ticket_type_id" name="ticket_type_id" required
                                    class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white">
                                @foreach ($event->ticketTypes as $tier)
                                    @php
                                        $tierAvailable = $tier->availableQuantity($event->getKey());
                                    @endphp
                                    <option value="{{ $tier->getKey() }}" @selected((int) old('ticket_type_id') === $tier->getKey())>
                                        {{ $tier->name }} — {{ $tier->formattedPrice($event) }}@if($tierAvailable !== null) ({{ $tierAvailable > 0 ? "{$tierAvailable} left" : 'Sold out' }})@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('ticket_type_id') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label for="quantity" class="block text-xs font-medium text-slate-300">How many passes?</label>
                                <span id="quantity-availability-hint" class="text-[11px] font-medium text-cyan-300"></span>
                            </div>
                            <input id="quantity" name="quantity" type="number" min="1" max="20" value="{{ old('quantity', 1) }}" required
                                   class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white">
                            <p id="quantity-live-error" class="mt-1 text-xs text-rose-400 hidden"></p>
                            @error('quantity') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="glass-recessed p-5 rounded-2xl flex items-center justify-between">
                        <span class="text-xs text-slate-400">Total payable</span>
                        <strong id="ticket-total-display" class="text-2xl font-light text-white">NPR 0</strong>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="buyer_name" class="block text-xs font-medium text-slate-300 mb-1.5">Your full name</label>
                            <input id="buyer_name" name="buyer_name" type="text" value="{{ old('buyer_name') }}" required
                                   class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white">
                            @error('buyer_name') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="buyer_phone" class="block text-xs font-medium text-slate-300 mb-1.5">Phone number</label>
                            <input id="buyer_phone" name="buyer_phone" type="text" value="{{ old('buyer_phone') }}" required
                                   class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white">
                            @error('buyer_phone') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="buyer_email" class="block text-xs font-medium text-slate-300 mb-1.5">Email (Optional, for pass confirmation)</label>
                            <input id="buyer_email" name="buyer_email" type="email" value="{{ old('buyer_email') }}"
                                   class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white">
                            @error('buyer_email') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div id="payment-section" class="space-y-4 pt-5 border-t border-white/10">
                        <h2 class="text-lg font-light text-white">Payment &amp; proof</h2>

                        @if ($event->paymentMethods->isNotEmpty())
                            <div>
                                <label for="payment_method_id" class="block text-xs font-medium text-slate-300 mb-1.5">Choose payment method</label>
                                <select id="payment_method_id" name="payment_method_id"
                                        class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white">
                                    @foreach ($event->paymentMethods as $method)
                                        <option value="{{ $method->getKey() }}" @selected((int) old('payment_method_id') === $method->getKey())>
                                            {{ $method->name }} ({{ $method->typeLabel() }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="payment-method-card-slot"></div>
                        @else
                            <input type="hidden" name="payment_method" value="bank_transfer">
                        @endif

                        <div class="grid gap-4 sm:grid-cols-2 items-start">
                            <div>
                                <label for="reference_number" class="block text-xs font-medium text-slate-300 mb-1.5">Transaction / Reference ID</label>
                                <input id="reference_number" name="reference_number" type="text" value="{{ old('reference_number') }}"
                                       placeholder="e.g. TXN-984120"
                                       class="ds-input w-full rounded-xl px-3.5 py-2.5 text-sm text-white">
                                @error('reference_number') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="receipt" class="block text-xs font-medium text-slate-300 mb-1.5">Payment receipt screenshot</label>
                                <input id="receipt" name="receipt" type="file" accept="image/*" class="sr-only">
                                <div id="receipt-dropzone"
                                     role="button"
                                     tabindex="0"
                                     class="glass-recessed rounded-2xl p-4 border border-dashed border-white/15 hover:border-white/30 transition cursor-pointer flex flex-col gap-3">
                                    <div id="receipt-empty-state" class="flex items-center gap-3">
                                        <span class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center shrink-0 text-slate-300">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-xs font-medium text-white">Click or drop screenshot here</div>
                                            <div class="text-[11px] text-slate-400">PNG, JPG, WebP up to 8 MB</div>
                                        </div>
                                    </div>

                                    <div id="receipt-preview-state" class="hidden items-center gap-3">
                                        <img id="receipt-preview-img" src="" alt="Receipt preview" class="w-16 h-16 rounded-xl object-cover border border-white/15 bg-black/40 shrink-0">
                                        <div class="min-w-0 flex-1">
                                            <div id="receipt-preview-name" class="text-xs font-medium text-white truncate"></div>
                                            <div id="receipt-preview-size" class="text-[11px] text-slate-400 mt-0.5"></div>
                                            <button id="receipt-clear-btn" type="button" class="mt-1.5 text-[11px] font-medium text-rose-300 hover:text-rose-200 cursor-pointer">
                                                Remove &amp; choose another
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @error('receipt') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <button id="checkout-submit-btn" type="submit"
                                class="glass-emboss-btn w-full py-3.5 rounded-full text-sm font-semibold text-white cursor-pointer transition">
                            Confirm Ticket Order
                        </button>
                        <p id="checkout-submit-hint" class="text-center text-xs text-amber-300/90 hidden"></p>
                    </div>
                </form>
            @endif
        </div>
    </main>

    <script>
        (function () {
            const eventId = {{ (int) $event->getKey() }};
            const tiers = @json($tiersJson);
            const methodsHtml = @json($methodsHtml);

            const form = document.getElementById('ticket-checkout-form');
            const tierSelect = document.getElementById('ticket_type_id');
            const qtyInput = document.getElementById('quantity');
            const qtyHint = document.getElementById('quantity-availability-hint');
            const qtyError = document.getElementById('quantity-live-error');
            const submitBtn = document.getElementById('checkout-submit-btn');
            const submitHint = document.getElementById('checkout-submit-hint');
            const buyerNameInput = document.getElementById('buyer_name');
            const buyerPhoneInput = document.getElementById('buyer_phone');
            const buyerEmailInput = document.getElementById('buyer_email');
            const refInput = document.getElementById('reference_number');
            const receiptInputEl = document.getElementById('receipt');
            const totalEl = document.getElementById('ticket-total-display');
            const paymentSection = document.getElementById('payment-section');
            const methodSelect = document.getElementById('payment_method_id');
            const methodSlot = document.getElementById('payment-method-card-slot');

            function updateSubmitState(qtyValid, onSale, available, total) {
                if (!submitBtn) return;

                if (!onSale || available === 0) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    submitBtn.textContent = 'Sold Out';
                    if (submitHint) {
                        submitHint.textContent = 'This pass tier is currently sold out.';
                        submitHint.classList.remove('hidden');
                    }
                    return;
                }

                const missing = [];
                if (!qtyValid) missing.push('valid pass quantity');
                if (!buyerNameInput || buyerNameInput.value.trim() === '') missing.push('full name');
                if (!buyerPhoneInput || buyerPhoneInput.value.trim() === '') missing.push('phone number');
                if (buyerEmailInput && buyerEmailInput.value.trim() !== '' && !buyerEmailInput.checkValidity()) {
                    missing.push('valid email');
                }
                if (total > 0) {
                    if (!refInput || refInput.value.trim() === '') missing.push('transaction / reference ID');
                    if (!receiptInputEl || !receiptInputEl.files || receiptInputEl.files.length === 0) missing.push('payment receipt screenshot');
                }

                const ready = missing.length === 0;
                submitBtn.disabled = !ready;
                submitBtn.classList.toggle('opacity-50', !ready);
                submitBtn.classList.toggle('cursor-not-allowed', !ready);
                submitBtn.textContent = 'Confirm Ticket Order';

                if (submitHint) {
                    if (ready) {
                        submitHint.textContent = '';
                        submitHint.classList.add('hidden');
                    } else {
                        submitHint.textContent = `Please provide: ${missing.join(', ')}.`;
                        submitHint.classList.remove('hidden');
                    }
                }
            }

            function updateTotalAndAvailability() {
                if (!tierSelect || !qtyInput || !totalEl) return;
                const tier = tiers[tierSelect.value];
                const available = tier && tier.available !== null && tier.available !== undefined
                    ? Number(tier.available)
                    : null;
                const onSale = tier ? Boolean(tier.on_sale) : false;
                const maxAllowed = available === null ? 20 : Math.max(0, Math.min(20, available));

                qtyInput.max = String(maxAllowed);

                if (qtyHint) {
                    if (!onSale || available === 0) {
                        qtyHint.textContent = 'Sold out';
                        qtyHint.className = 'text-[11px] font-semibold text-rose-400';
                    } else if (available !== null) {
                        qtyHint.textContent = available <= 5 ? `Only ${available} left` : `${available} remaining`;
                        qtyHint.className = available <= 5
                            ? 'text-[11px] font-semibold text-amber-300'
                            : 'text-[11px] font-medium text-cyan-300';
                    } else {
                        qtyHint.textContent = 'Max 20 per order';
                        qtyHint.className = 'text-[11px] font-medium text-slate-400';
                    }
                }

                const rawVal = qtyInput.value.trim();
                const parsedQty = rawVal === '' ? NaN : Number(rawVal);
                let errorMsg = '';

                if (!onSale || available === 0) {
                    errorMsg = `${tier?.name || 'This tier'} is currently sold out.`;
                } else if (!Number.isInteger(parsedQty) || parsedQty < 1) {
                    errorMsg = 'Please enter at least 1 pass.';
                } else if (available !== null && parsedQty > available) {
                    errorMsg = `Only ${available} ticket(s) remaining for ${tier.name}.`;
                } else if (parsedQty > 20) {
                    errorMsg = 'Maximum 20 passes allowed per order.';
                }

                const isValid = errorMsg === '';
                if (qtyError) {
                    qtyError.textContent = errorMsg;
                    qtyError.classList.toggle('hidden', isValid);
                }

                qtyInput.setCustomValidity(errorMsg);
                qtyInput.classList.toggle('border-rose-400/70', !isValid);

                const effectiveQty = isValid ? parsedQty : Math.max(1, Math.min(maxAllowed || 1, Number.isFinite(parsedQty) ? parsedQty : 1));
                const price = tier ? Number(tier.price) : 0;
                const total = (!onSale || available === 0) ? 0 : price * effectiveQty;
                totalEl.textContent = (!onSale || available === 0)
                    ? 'Unavailable'
                    : (total <= 0 ? 'Free' : `${tier.currency} ${total.toLocaleString()}`);

                if (paymentSection) {
                    paymentSection.style.display = total <= 0 ? 'none' : 'block';
                }

                updateSubmitState(isValid, onSale, available, total);
            }

            function refreshSelectOptionLabels() {
                if (!tierSelect) return;
                Array.from(tierSelect.options).forEach((opt) => {
                    const tier = tiers[opt.value];
                    if (!tier) return;
                    const priceLabel = Number(tier.price) <= 0 ? 'Free' : `${tier.currency} ${Number(tier.price).toLocaleString()}`;
                    const availSuffix = tier.available !== null && tier.available !== undefined
                        ? ` (${tier.available > 0 ? `${tier.available} left` : 'Sold out'})`
                        : '';
                    opt.textContent = `${tier.name} — ${priceLabel}${availSuffix}`;
                });
            }

            function updateMethodCard() {
                if (!methodSelect || !methodSlot) return;
                methodSlot.innerHTML = methodsHtml[methodSelect.value] || '';
            }

            tierSelect?.addEventListener('change', updateTotalAndAvailability);
            qtyInput?.addEventListener('input', updateTotalAndAvailability);
            qtyInput?.addEventListener('change', updateTotalAndAvailability);
            buyerNameInput?.addEventListener('input', updateTotalAndAvailability);
            buyerPhoneInput?.addEventListener('input', updateTotalAndAvailability);
            buyerEmailInput?.addEventListener('input', updateTotalAndAvailability);
            refInput?.addEventListener('input', updateTotalAndAvailability);
            methodSelect?.addEventListener('change', updateMethodCard);

            form?.addEventListener('submit', (e) => {
                updateTotalAndAvailability();
                if (submitBtn?.disabled) {
                    e.preventDefault();
                    qtyInput?.focus();
                }
            });

            updateTotalAndAvailability();
            updateMethodCard();

            function subscribeTicketAvailability() {
                if (!window.Echo) return false;
                window.Echo.channel(`event.${eventId}`)
                    .listen('.TicketAvailabilityUpdated', (payload) => {
                        if (!payload || !payload.tiers) return;
                        Object.entries(payload.tiers).forEach(([id, info]) => {
                            if (tiers[id]) {
                                tiers[id].available = info.available;
                                tiers[id].on_sale = info.on_sale;
                            }
                        });
                        refreshSelectOptionLabels();
                        updateTotalAndAvailability();
                    });
                return true;
            }

            if (!subscribeTicketAvailability()) {
                let tries = 0;
                const timer = setInterval(() => {
                    tries++;
                    if (subscribeTicketAvailability() || tries >= 25) {
                        clearInterval(timer);
                    }
                }, 400);
            }

            // Frosted-glass receipt upload dropzone + live image preview
            const receiptInput = document.getElementById('receipt');
            const dropzone = document.getElementById('receipt-dropzone');
            const emptyState = document.getElementById('receipt-empty-state');
            const previewState = document.getElementById('receipt-preview-state');
            const previewImg = document.getElementById('receipt-preview-img');
            const previewName = document.getElementById('receipt-preview-name');
            const previewSize = document.getElementById('receipt-preview-size');
            const clearBtn = document.getElementById('receipt-clear-btn');
            let objectUrl = null;

            function renderReceiptPreview(file) {
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                if (!file) {
                    emptyState?.classList.remove('hidden');
                    previewState?.classList.add('hidden');
                    previewState?.classList.remove('flex');
                    if (previewImg) previewImg.src = '';
                    updateTotalAndAvailability();
                    return;
                }

                objectUrl = URL.createObjectURL(file);
                if (previewImg) previewImg.src = objectUrl;
                if (previewName) previewName.textContent = file.name;
                if (previewSize) {
                    const kb = Math.max(1, Math.round(file.size / 1024));
                    previewSize.textContent = kb >= 1024 ? `${(kb / 1024).toFixed(1)} MB` : `${kb} KB`;
                }
                emptyState?.classList.add('hidden');
                previewState?.classList.remove('hidden');
                previewState?.classList.add('flex');
                updateTotalAndAvailability();
            }

            dropzone?.addEventListener('click', (e) => {
                if (clearBtn && (e.target === clearBtn || clearBtn.contains(e.target))) return;
                receiptInput?.click();
            });
            dropzone?.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    receiptInput?.click();
                }
            });
            dropzone?.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('border-white/45');
            });
            dropzone?.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-white/45');
            });
            dropzone?.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-white/45');
                const file = e.dataTransfer?.files?.[0];
                if (file && receiptInput) {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    receiptInput.files = dt.files;
                    renderReceiptPreview(file);
                }
            });
            receiptInput?.addEventListener('change', () => {
                renderReceiptPreview(receiptInput.files?.[0] || null);
            });
            clearBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                if (receiptInput) receiptInput.value = '';
                renderReceiptPreview(null);
            });
        })();
    </script>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
