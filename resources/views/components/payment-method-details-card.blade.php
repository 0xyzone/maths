@props(['method'])

@php
    /** @var \App\Models\PaymentMethod $method */
    $qrUrl = filled($method->qr_code_path)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($method->qr_code_path)
        : null;
@endphp

<div style="padding: 1rem; border-radius: 0.95rem; background: rgba(148, 163, 184, 0.08); border: 1px solid rgba(148, 163, 184, 0.22); display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-start;">
    @if ($qrUrl)
        <button
            type="button"
            data-lightbox-src="{{ $qrUrl }}"
            data-lightbox-title="{{ $method->name }}"
            data-lightbox-subtitle="{{ $method->typeLabel() }} · Scan QR to pay"
            data-lightbox-white="true"
            title="Click to view full-size QR code"
            style="flex-shrink: 0; display: block; padding: 0.35rem; border-radius: 0.75rem; background: #ffffff; border: 1px solid rgba(15, 23, 42, 0.12); cursor: zoom-in;"
        >
            <img src="{{ $qrUrl }}" alt="{{ $method->name }} QR Code" style="width: 7.5rem; height: 7.5rem; object-fit: contain; display: block; border-radius: 0.45rem;">
        </button>
    @endif

    <div style="flex: 1; min-width: 12rem; display: grid; gap: 0.38rem; font-size: 0.82rem;">
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <strong style="font-size: 0.95rem;">{{ $method->name }}</strong>
            <span style="padding: 0.1rem 0.5rem; border-radius: 9999px; font-size: 0.68rem; font-weight: 600; background: rgba(56, 189, 248, 0.14); color: #7dd3fc;">
                {{ $method->typeLabel() }}
            </span>
        </div>

        @if ($method->type === \App\Models\PaymentMethod::TYPE_BANK_TRANSFER)
            @if ($method->bank_name)<div><span style="opacity: 0.65;">Bank:</span> <strong>{{ $method->bank_name }}</strong> @if($method->branch) ({{ $method->branch }}) @endif</div>@endif
            @if ($method->account_name)<div><span style="opacity: 0.65;">Account Name:</span> <strong>{{ $method->account_name }}</strong></div>@endif
            @if ($method->account_number)<div><span style="opacity: 0.65;">Account No:</span> <strong>{{ $method->account_number }}</strong></div>@endif
            @if ($method->swift_code)<div><span style="opacity: 0.65;">SWIFT:</span> {{ $method->swift_code }}</div>@endif
        @elseif ($method->type === \App\Models\PaymentMethod::TYPE_QR_WALLET)
            @if ($method->wallet_provider)<div><span style="opacity: 0.65;">Provider:</span> <strong>{{ $method->wallet_provider }}</strong></div>@endif
            @if ($method->wallet_id)<div><span style="opacity: 0.65;">Wallet ID / Phone:</span> <strong>{{ $method->wallet_id }}</strong></div>@endif
            @if ($method->account_name)<div><span style="opacity: 0.65;">Account Name:</span> {{ $method->account_name }}</div>@endif
        @elseif ($method->type === \App\Models\PaymentMethod::TYPE_CASH)
            @if ($method->cash_location)<div><span style="opacity: 0.65;">Cash Desk:</span> <strong>{{ $method->cash_location }}</strong></div>@endif
            @if ($method->contact_person)<div><span style="opacity: 0.65;">Contact:</span> {{ $method->contact_person }}</div>@endif
        @else
            @if ($method->details)<div style="white-space: pre-line;">{{ $method->details }}</div>@endif
        @endif

        @if ($method->instructions)
            <div style="margin-top: 0.25rem; padding-top: 0.35rem; border-top: 1px dashed rgba(148, 163, 184, 0.25); font-size: 0.78rem; opacity: 0.8;">
                {{ $method->instructions }}
            </div>
        @endif
    </div>
</div>
