@php
    $isProd = app()->environment('production');
    $glowPrimary = $isProd ? 'rgba(132, 204, 22, 0.14)' : 'rgba(100, 116, 139, 0.14)';
    $glowSecondary = $isProd ? 'rgba(163, 230, 53, 0.08)' : 'rgba(148, 163, 184, 0.08)';
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600&display=swap" rel="stylesheet">

<style>
    /* Frosted Glassmorphism & Minimalist Editorial Theme for /school */
    body.fi-body {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif !important;
        font-size: 15px !important;
        background:
            radial-gradient(ellipse 80% 50% at 15% -10%, {{ $glowPrimary }}, transparent 60%),
            radial-gradient(ellipse 60% 45% at 88% 15%, {{ $glowSecondary }}, transparent 55%),
            #f8fafc !important;
        background-attachment: fixed !important;
    }

    html.dark body.fi-body {
        background:
            radial-gradient(ellipse 80% 50% at 15% -10%, {{ $glowPrimary }}, transparent 60%),
            radial-gradient(ellipse 60% 45% at 88% 15%, {{ $glowSecondary }}, transparent 55%),
            #050811 !important;
        background-attachment: fixed !important;
    }

    /* Translucent Frosted Topbar */
    .fi-topbar {
        background: rgba(255, 255, 255, 0.65) !important;
        backdrop-filter: blur(22px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(22px) saturate(160%) !important;
        border-bottom: 1px solid rgba(15, 23, 42, 0.07) !important;
        box-shadow: none !important;
    }

    html.dark .fi-topbar {
        background: rgba(9, 13, 24, 0.58) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    }

    /* Gigantic Huge Thin Page Titles */
    .fi-header-heading,
    .fi-simple-header-heading {
        font-size: clamp(2.25rem, 5vw, 4rem) !important;
        font-weight: 200 !important;
        letter-spacing: -0.04em !important;
        line-height: 1.05 !important;
    }

    /* Frosted Glass Cards, Tables, & Auth Panels (excluding non-contained wrappers) */
    .fi-section:not(.fi-section-not-contained),
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat,
    .fi-simple-main {
        background: rgba(255, 255, 255, 0.68) !important;
        backdrop-filter: blur(32px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(32px) saturate(160%) !important;
        border: 1px solid rgba(15, 23, 42, 0.08) !important;
        border-radius: 1.75rem !important;
        box-shadow: 0 24px 54px -22px rgba(15, 23, 42, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.7) !important;
    }

    html.dark .fi-section:not(.fi-section-not-contained),
    html.dark .fi-ta-ctn,
    html.dark .fi-wi-stats-overview-stat,
    html.dark .fi-simple-main {
        background: linear-gradient(150deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.025) 45%, rgba(6, 10, 22, 0.56) 100%) !important;
        border: 1px solid rgba(255, 255, 255, 0.11) !important;
        box-shadow: 0 24px 54px -24px rgba(0, 0, 0, 0.72), inset 0 1px 0 rgba(255, 255, 255, 0.2), inset 0 -1px 0 rgba(0, 0, 0, 0.35) !important;
    }

    /* Cleaner nested sections inside the wide signup glass card */
    .fi-simple-main {
        padding: 2rem !important;
        margin-block: 1.5rem !important;
    }

    html.dark .fi-simple-main .fi-section:not(.fi-section-not-contained) {
        background: rgba(5, 9, 19, 0.42) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.38) !important;
        border-radius: 1.25rem !important;
    }

    .fi-section-not-contained,
    html.dark .fi-section-not-contained,
    .fi-ta-header-ctn,
    .fi-ta-table thead tr,
    .fi-wi-stats-overview .fi-section,
    html.dark .fi-wi-stats-overview .fi-section,
    .fi-wi-stats-overview .fi-section-content-ctn,
    .fi-wi-table .fi-section,
    .fi-section .fi-section {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: none !important;
        box-shadow: none !important;
    }

    .fi-wi-stats-overview .fi-section-content {
        padding: 0 !important;
    }

    .maths-glass-panel {
        background: rgba(255, 255, 255, 0.66);
        backdrop-filter: blur(24px) saturate(160%);
        -webkit-backdrop-filter: blur(24px) saturate(160%);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 1.45rem;
        box-shadow: 0 20px 45px -20px rgba(15, 23, 42, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.75);
    }

    html.dark .maths-glass-panel {
        background: rgba(13, 19, 33, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.09);
        box-shadow: 0 6px 24px -6px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.08);
    }

    .maths-thin-display {
        font-size: clamp(2.65rem, 6vw, 4.75rem);
        font-weight: 200;
        letter-spacing: -0.045em;
        line-height: 1.02;
    }

    .maths-thin-metric {
        font-size: clamp(2rem, 3.6vw, 3rem);
        font-weight: 200;
        letter-spacing: -0.04em;
        line-height: 1;
    }

    /* Mobile-First Optimization */
    @media (max-width: 640px) {
        .fi-main {
            padding-inline: 1rem !important;
            padding-block: 1.25rem !important;
        }
        .fi-header-heading {
            font-size: clamp(2rem, 9vw, 2.75rem) !important;
        }
        .fi-header-actions {
            width: 100% !important;
            flex-wrap: wrap !important;
        }
        .maths-glass-panel {
            border-radius: 1.15rem;
            padding: 1.15rem !important;
        }
    }
</style>
