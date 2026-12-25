<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thermal Ticket Print ({{ $width }}mm) — {{ config('app.name', 'maths') }}</title>
    <style>
        :root {
            --paper-width: {{ $width === '58' ? '58mm' : '80mm' }};
        }

        @page {
            size: var(--paper-width) auto;
            margin: 2mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 1rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace;
            background: #0f172a;
            color: #0f172a;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 1rem;
            border-radius: 9999px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #f8fafc;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 0.82rem;
        }

        .toolbar a,
        .toolbar button {
            padding: 0.38rem 0.85rem;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
        }

        .toolbar .active {
            background: #06b6d4;
            border-color: #06b6d4;
            color: #082f49;
        }

        .toolbar .print-btn {
            background: #10b981;
            border-color: #10b981;
            color: #022c22;
        }

        .receipt-stack {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .ticket-receipt {
            width: var(--paper-width);
            background: #ffffff;
            color: #000000;
            padding: {{ $width === '58' ? '3.5mm' : '4.5mm' }};
            border-radius: 4px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45);
        }

        .brand-row {
            text-align: center;
            border-bottom: 1.5px dashed #000000;
            padding-bottom: 2.5mm;
            margin-bottom: 2.5mm;
        }

        .brand-name {
            font-size: {{ $width === '58' ? '11pt' : '13pt' }};
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .event-title {
            font-size: {{ $width === '58' ? '9.5pt' : '11pt' }};
            font-weight: 700;
            margin-top: 1mm;
        }

        .meta {
            font-size: {{ $width === '58' ? '7.5pt' : '8.5pt' }};
            line-height: 1.45;
            margin-bottom: 2.5mm;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 2mm;
        }

        .tier-box {
            text-align: center;
            border: 1.5px solid #000000;
            padding: 1.5mm 2mm;
            font-size: {{ $width === '58' ? '8.5pt' : '9.5pt' }};
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 2.5mm;
        }

        .qr-wrap {
            display: flex;
            justify-content: center;
            padding: 1.5mm 0;
        }

        .qr-wrap svg {
            width: {{ $width === '58' ? '34mm' : '44mm' }};
            height: {{ $width === '58' ? '34mm' : '44mm' }};
            display: block;
        }

        .ticket-code {
            text-align: center;
            font-size: {{ $width === '58' ? '10pt' : '11.5pt' }};
            font-weight: 800;
            letter-spacing: 0.08em;
            margin-top: 1mm;
        }

        .footer-note {
            border-top: 1.5px dashed #000000;
            margin-top: 2.5mm;
            padding-top: 2mm;
            text-align: center;
            font-size: 7.2pt;
            line-height: 1.35;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
                display: block;
            }

            .toolbar {
                display: none !important;
            }

            .receipt-stack {
                gap: 0;
            }

            .ticket-receipt {
                width: var(--paper-width);
                box-shadow: none;
                border-radius: 0;
                margin: 0;
                page-break-after: always;
                break-after: page;
            }

            .ticket-receipt:last-child {
                page-break-after: auto;
                break-after: auto;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <span>Thermal Paper:</span>
        <a href="{{ request()->fullUrlWithQuery(['width' => '80']) }}" class="{{ $width === '80' ? 'active' : '' }}">80mm</a>
        <a href="{{ request()->fullUrlWithQuery(['width' => '58']) }}" class="{{ $width === '58' ? 'active' : '' }}">58mm</a>
        <button type="button" class="print-btn" onclick="window.print()">Print Ticket(s)</button>
    </div>

    <div class="receipt-stack">
        @foreach ($tickets as $ticket)
            <article class="ticket-receipt">
                <div class="brand-row">
                    <div class="brand-name">MATHS EXHIBITION</div>
                    <div class="event-title">{{ $ticket->event?->title }}</div>
                </div>

                <div class="tier-box">
                    {{ $ticket->ticketType?->name ?? 'ENTRY PASS' }}
                </div>

                <div class="meta">
                    <div class="meta-row">
                        <span>HOLDER:</span>
                        <strong>{{ $ticket->holder_name }}</strong>
                    </div>
                    <div class="meta-row">
                        <span>VENUE:</span>
                        <span>{{ $ticket->event?->venue ?? 'Main Venue' }}</span>
                    </div>
                    <div class="meta-row">
                        <span>DATE:</span>
                        <span>{{ $ticket->event?->starts_at?->format('M j, Y g:i A') ?? 'TBA' }}</span>
                    </div>
                    @if ($ticket->order)
                        <div class="meta-row">
                            <span>ORDER:</span>
                            <span>{{ $ticket->order->order_code }}</span>
                        </div>
                    @endif
                </div>

                <div class="qr-wrap">
                    {!! $ticket->qrSvg($width === '58' ? 140 : 180) !!}
                </div>

                <div class="ticket-code">{{ $ticket->ticket_code }}</div>

                <div class="footer-note">
                    Present this QR pass at the exhibition gate.<br>
                    Single-entry verification &middot; {{ strtoupper($ticket->status) }}
                </div>
            </article>
        @endforeach
    </div>
</body>
</html>
