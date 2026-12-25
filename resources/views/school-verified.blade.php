@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#84cc16' : '#64748b';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Email Verified — {{ config('app.name', 'maths') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        @media (prefers-color-scheme: dark) {
            body { background: #090d16; color: #f1f5f9; }
            .card { background: #0f172a !important; border-color: rgba(148, 163, 184, 0.2) !important; }
            .muted { color: #94a3b8 !important; }
        }
    </style>
</head>
<body>
    <div class="card" style="max-width: 30rem; width: 100%; background: #ffffff; border: 1px solid rgba(148, 163, 184, 0.22); border-radius: 1.25rem; padding: 2.25rem; text-align: center;">
        <div style="margin-bottom: 1.25rem; display: flex; justify-content: center;">
            <x-brand-logo />
        </div>
        <h1 style="margin: 0 0 0.65rem; font-size: 1.5rem; font-weight: 700;">
            Email Verified
        </h1>
        <p class="muted" style="margin: 0 0 1.75rem; font-size: 0.95rem; line-height: 1.6; color: #475569;">
            Thank you, <strong>{{ $school->name }}</strong>. Your email address is verified and your registration is now <strong>pending admin approval</strong>. You will receive an email once your portal access is activated.
        </p>
        <a href="{{ url('/school/login') }}" style="display: inline-block; padding: 0.65rem 1.25rem; border-radius: 0.6rem; background: {{ $accent }}; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 0.9rem;">
            Go to School Login
        </a>
    </div>
</body>
</html>
