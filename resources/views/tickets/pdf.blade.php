<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Exhibition Pass' }}</title>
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
            background: #f1f5f9;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.4;
        }

        .pass {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 14px;
            overflow: hidden;
        }

        .pass-break {
            page-break-after: always;
        }

        .accent-bar {
            height: 5px;
            background: #06b6d4;
        }

        .pass-header {
            background: #0b1120;
            color: #ffffff;
            padding: 18px 20px 16px;
        }

        .header-top {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .brand {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #ffffff;
        }

        .brand-accent {
            color: #22d3ee;
        }

        .pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: #164e63;
            color: #a5f3fc;
            border: 1px solid #0891b2;
        }

        .event-title {
            margin: 0;
            font-size: 24px;
            font-weight: 300;
            line-height: 1.12;
            letter-spacing: -0.02em;
            color: #ffffff;
        }

        .event-meta {
            margin-top: 6px;
            font-size: 10.5px;
            color: #94a3b8;
        }

        .pass-body {
            padding: 16px 20px 14px;
            background: #ffffff;
        }

        .info-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .info-grid td {
            padding: 5px 6px 5px 0;
            vertical-align: top;
        }

        .label {
            font-size: 8.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            margin-bottom: 2px;
        }

        .value {
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
        }

        .value-light {
            font-size: 11px;
            font-weight: 600;
            color: #334155;
        }

        .tier-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            background: #ecfeff;
            color: #0e7490;
            border: 1px solid #a5f3fc;
            font-size: 10px;
            font-weight: 700;
        }

        .tear-line {
            margin: 12px 0;
            border-top: 1.5px dashed #cbd5e1;
        }

        .qr-zone {
            background: #f8fafc;
            border: 1.5px solid #bae6fd;
            border-radius: 12px;
            padding: 14px 12px 12px;
            text-align: center;
        }

        .qr-box {
            display: inline-block;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px;
        }

        .qr-img {
            width: 190px;
            height: 190px;
            display: block;
        }

        .ticket-code {
            margin-top: 10px;
            font-family: DejaVu Sans Mono, Courier New, monospace;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.14em;
            color: #0f172a;
        }

        .scan-hint {
            margin-top: 4px;
            font-size: 9.5px;
            color: #475569;
        }

        .pass-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 9px 20px;
            font-size: 9px;
            color: #64748b;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    @foreach ($tickets as $ticket)
        <div class="pass {{ $loop->last ? '' : 'pass-break' }}">
            <div class="accent-bar"></div>
            <div class="pass-header">
                <table class="header-top">
                    <tr>
                        <td class="brand">su<span class="brand-accent">tra</span></td>
                        <td style="text-align: right;">
                            <span class="pill">Official Entry Pass</span>
                        </td>
                    </tr>
                </table>

                <h1 class="event-title">{{ $ticket->event?->title ?? 'Maths Exhibition' }}</h1>

                <div class="event-meta">
                    @if ($ticket->event?->starts_at)
                        {{ $ticket->event->starts_at->format('M j, Y · g:i A') }}
                    @endif
                    @if ($ticket->event?->venue)
                        &nbsp;&middot;&nbsp; {{ $ticket->event->venue }}
                    @endif
                </div>
            </div>

            <div class="pass-body">
                <table class="info-grid">
                    <tr>
                        <td style="width: 56%;">
                            <div class="label">Attendee</div>
                            <div class="value">{{ $ticket->holder_name }}</div>
                        </td>
                        <td style="width: 44%;">
                            <div class="label">Pass Tier</div>
                            <div><span class="tier-badge">{{ $ticket->ticketType?->name ?? 'General' }}</span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="label">Order Reference</div>
                            <div class="value-light">{{ $ticket->order?->order_code ?? '—' }}</div>
                        </td>
                        <td>
                            <div class="label">Pass Status</div>
                            <div class="value-light" style="text-transform: uppercase;">
                                {{ $ticket->status === \App\Models\Ticket::STATUS_USED ? 'Checked In' : 'Valid for Entry' }}
                            </div>
                        </td>
                    </tr>
                </table>

                <div class="tear-line"></div>

                <div class="qr-zone">
                    <div class="qr-box">
                        <img class="qr-img" src="{{ $ticket->qrSvgDataUri(260) }}" alt="Ticket QR Code">
                    </div>
                    <div class="ticket-code">{{ $ticket->ticket_code }}</div>
                    <div class="scan-hint">Present this QR code to security at the entrance for instant check-in.</div>
                </div>
            </div>

            <div class="pass-footer">
                <table class="footer-table">
                    <tr>
                        <td>{{ config('app.name', 'sutra') }} Exhibition Ticketing</td>
                        <td style="text-align: right;">Pass {{ $loop->iteration }} of {{ $tickets->count() }}</td>
                    </tr>
                </table>
            </div>
        </div>
    @endforeach
</body>
</html>
