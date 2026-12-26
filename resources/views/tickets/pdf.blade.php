@php
    $sutraMarkSvg = <<<'SVG'
<svg viewBox="140 110 520 465" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="a" x1="180" y1="140" x2="500" y2="540" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#cffafe"/>
            <stop offset="100%" stop-color="#06b6d4"/>
        </linearGradient>
        <linearGradient id="b" x1="400" y1="180" x2="620" y2="540" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#22d3ee"/>
            <stop offset="100%" stop-color="#6366f1"/>
        </linearGradient>
        <linearGradient id="c" x1="180" y1="530" x2="560" y2="300" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#14b8a6"/>
            <stop offset="100%" stop-color="#0284c7"/>
        </linearGradient>
    </defs>
    <path d="M 205 495 L 400 155 L 495 320" fill="none" stroke="url(#a)" stroke-width="54" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M 445 235 L 615 530 L 345 530" fill="none" stroke="url(#b)" stroke-width="54" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M 535 530 L 185 530 L 330 280" fill="none" stroke="url(#c)" stroke-width="54" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;
    $sutraMarkUri = 'data:image/svg+xml;base64,' . base64_encode($sutraMarkSvg);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Exhibition Ticket' }}</title>
    <style>
        @page {
            margin: 14px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            background: #e2e8f0;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.4;
        }

        .ticket {
            position: relative;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 16px;
            overflow: hidden;
        }

        .ticket-break {
            page-break-after: always;
        }

        .ticket-top-bar {
            height: 6px;
            background: #06b6d4;
        }

        .ticket-hero {
            background: #0b1120;
            color: #ffffff;
            padding: 18px 22px 18px;
        }

        .brand-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .brand-cell {
            vertical-align: middle;
        }

        .brand-logo-img {
            width: 24px;
            height: 22px;
            vertical-align: middle;
            margin-right: 6px;
        }

        .brand-wordmark {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.03em;
            color: #ffffff;
            vertical-align: middle;
        }

        .brand-tra {
            color: #22d3ee;
        }

        .admit-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            background: #0f172a;
            color: #67e8f9;
            border: 1px solid #0891b2;
        }

        .event-title {
            margin: 0;
            font-size: 27px;
            font-weight: 300;
            line-height: 1.08;
            letter-spacing: -0.02em;
            color: #ffffff;
        }

        .event-meta {
            margin-top: 7px;
            font-size: 10.5px;
            color: #94a3b8;
        }

        .ticket-details {
            padding: 16px 22px 14px;
            background: #ffffff;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table td {
            padding: 5px 8px 5px 0;
            vertical-align: top;
        }

        .field-label {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #64748b;
            margin-bottom: 2px;
        }

        .field-value {
            font-size: 12.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .field-value-sub {
            font-size: 11px;
            font-weight: 600;
            color: #334155;
        }

        .tier-pill {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 6px;
            background: #ecfeff;
            color: #0e7490;
            border: 1px solid #a5f3fc;
            font-size: 10px;
            font-weight: 700;
        }

        /* Movie-ticket perforated tear-off divider with left/right punch cutouts */
        .perforation-wrap {
            position: relative;
            height: 22px;
            background: #ffffff;
        }

        .perforation-line {
            position: absolute;
            top: 10px;
            left: 14px;
            right: 14px;
            border-top: 2px dashed #cbd5e1;
        }

        .notch-left,
        .notch-right {
            position: absolute;
            top: 0;
            width: 22px;
            height: 22px;
            border-radius: 999px;
            background: #e2e8f0;
            border: 1.5px solid #cbd5e1;
        }

        .notch-left {
            left: -12px;
        }

        .notch-right {
            right: -12px;
        }

        /* Detachable QR stub */
        .ticket-stub {
            background: #f8fafc;
            padding: 12px 22px 16px;
            text-align: center;
        }

        .stub-kicker {
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #0e7490;
            margin-bottom: 10px;
        }

        .qr-card {
            display: inline-block;
            background: #ffffff;
            border: 1.5px solid #bae6fd;
            border-radius: 12px;
            padding: 10px;
        }

        .qr-img {
            width: 192px;
            height: 192px;
            display: block;
        }

        .ticket-code {
            margin-top: 10px;
            font-family: DejaVu Sans Mono, Courier New, monospace;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.16em;
            color: #0f172a;
        }

        .scan-caption {
            margin-top: 3px;
            font-size: 9.5px;
            color: #475569;
        }

        .ticket-footer {
            background: #0b1120;
            color: #94a3b8;
            padding: 8px 22px;
            font-size: 8.5px;
            letter-spacing: 0.04em;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    @foreach ($tickets as $ticket)
        <div class="ticket {{ $loop->last ? '' : 'ticket-break' }}">
            <div class="ticket-top-bar"></div>

            <div class="ticket-hero">
                <table class="brand-table">
                    <tr>
                        <td class="brand-cell">
                            <img class="brand-logo-img" src="{{ $sutraMarkUri }}" alt="sutra">
                            <span class="brand-wordmark">su<span class="brand-tra">tra</span></span>
                        </td>
                        <td style="text-align: right; vertical-align: middle;">
                            <span class="admit-pill">Admit One</span>
                        </td>
                    </tr>
                </table>

                <h1 class="event-title">{{ $ticket->event?->title ?? 'Maths Exhibition' }}</h1>

                <div class="event-meta">
                    @if ($ticket->event?->starts_at)
                        {{ $ticket->event->starts_at->format('D, M j, Y · g:i A') }}
                    @else
                        Schedule TBA
                    @endif
                    @if ($ticket->event?->venue)
                        &nbsp;&middot;&nbsp; {{ $ticket->event->venue }}
                    @endif
                </div>
            </div>

            <div class="ticket-details">
                <table class="details-table">
                    <tr>
                        <td style="width: 55%;">
                            <div class="field-label">Pass Holder</div>
                            <div class="field-value">{{ $ticket->holder_name }}</div>
                        </td>
                        <td style="width: 45%;">
                            <div class="field-label">Pass Tier</div>
                            <div><span class="tier-pill">{{ $ticket->ticketType?->name ?? 'General' }}</span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="field-label">Order Reference</div>
                            <div class="field-value-sub">{{ $ticket->order?->order_code ?? '—' }}</div>
                        </td>
                        <td>
                            <div class="field-label">Issued On</div>
                            <div class="field-value-sub">{{ ($ticket->created_at ?? now())->format('M j, Y') }}</div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="perforation-wrap">
                <div class="perforation-line"></div>
                <div class="notch-left"></div>
                <div class="notch-right"></div>
            </div>

            <div class="ticket-stub">
                <div class="stub-kicker">Entry Gate Scan Stub</div>
                <div class="qr-card">
                    <img class="qr-img" src="{{ $ticket->qrSvgDataUri(260) }}" alt="Ticket QR Code">
                </div>
                <div class="ticket-code">{{ $ticket->ticket_code }}</div>
                <div class="scan-caption">Present this QR code at the entrance for instant verification.</div>
            </div>

            <div class="ticket-footer">
                <table class="footer-table">
                    <tr>
                        <td>{{ config('app.name', 'sutra') }} &middot; Official Exhibition Ticket</td>
                        <td style="text-align: right;">Ticket {{ $loop->iteration }} of {{ $tickets->count() }}</td>
                    </tr>
                </table>
            </div>
        </div>
    @endforeach
</body>
</html>
