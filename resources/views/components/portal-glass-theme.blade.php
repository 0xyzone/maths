@php
    $isProd = app()->environment('production');
    $glowPrimary = $isProd ? 'rgba(6, 182, 212, 0.22)' : 'rgba(148, 163, 184, 0.16)';
    $glowAccent = $isProd ? 'rgba(56, 189, 248, 0.14)' : 'rgba(100, 116, 139, 0.12)';
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600&display=swap" rel="stylesheet">

<style>
    /* Frosted Glass Command-Center Theme for /portal (distinct from /school) */
    body.fi-body {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif !important;
        font-size: 15px !important;
        background-color: #eef2f7 !important;
        background-image:
            radial-gradient(ellipse 65% 45% at 85% 0%, {{ $glowPrimary }}, transparent 58%),
            radial-gradient(ellipse 55% 45% at 15% 95%, {{ $glowAccent }}, transparent 58%),
            radial-gradient(rgba(15, 23, 42, 0.08) 1px, transparent 1px) !important;
        background-size: 100% 100%, 100% 100%, 26px 26px !important;
        background-attachment: fixed !important;
    }

    html.dark body.fi-body {
        background-color: #03060d !important;
        background-image:
            radial-gradient(ellipse 65% 45% at 82% 4%, {{ $glowPrimary }}, transparent 58%),
            radial-gradient(ellipse 55% 45% at 18% 92%, {{ $glowAccent }}, transparent 58%),
            radial-gradient(rgba(148, 163, 184, 0.1) 1px, transparent 1px) !important;
        background-size: 100% 100%, 100% 100%, 26px 26px !important;
        background-attachment: fixed !important;
    }

    /* Frosted Glass Sidebar & Topbar */
    .fi-sidebar,
    .fi-topbar {
        background: rgba(255, 255, 255, 0.62) !important;
        backdrop-filter: blur(26px) saturate(170%) !important;
        -webkit-backdrop-filter: blur(26px) saturate(170%) !important;
        border-color: rgba(15, 23, 42, 0.08) !important;
    }

    html.dark .fi-sidebar,
    html.dark .fi-topbar {
        background: rgba(7, 11, 22, 0.55) !important;
        border-color: rgba(255, 255, 255, 0.09) !important;
    }

    /* Gigantic Ultra-Thin Command Titles */
    .fi-header-heading {
        font-size: clamp(2.4rem, 4.6vw, 3.85rem) !important;
        font-weight: 200 !important;
        letter-spacing: -0.04em !important;
        line-height: 1.06 !important;
    }

    /* Ultra-Thin Stat Numbers */
    .fi-wi-stats-overview-stat-value {
        font-size: clamp(2.1rem, 3.4vw, 2.85rem) !important;
        font-weight: 200 !important;
        letter-spacing: -0.04em !important;
    }

    /* Frosted Glass Cards, Tables, Widgets, & Auth (excluding non-contained wrappers) */
    .fi-section:not(.fi-section-not-contained),
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat,
    .fi-simple-main {
        background: rgba(255, 255, 255, 0.66) !important;
        backdrop-filter: blur(26px) saturate(175%) !important;
        -webkit-backdrop-filter: blur(26px) saturate(175%) !important;
        border: 1px solid rgba(255, 255, 255, 0.65) !important;
        border-radius: 1.25rem !important;
        box-shadow: 0 8px 28px -8px rgba(15, 23, 42, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.85) !important;
    }

    html.dark .fi-section:not(.fi-section-not-contained),
    html.dark .fi-ta-ctn,
    html.dark .fi-wi-stats-overview-stat,
    html.dark .fi-simple-main {
        background: rgba(255, 255, 255, 0.055) !important;
        backdrop-filter: blur(26px) saturate(175%) !important;
        -webkit-backdrop-filter: blur(26px) saturate(175%) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        box-shadow: 0 8px 28px -10px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.15) !important;
    }

    /* Ensure non-contained widget sections never render an outer box */
    .fi-section-not-contained,
    html.dark .fi-section-not-contained,
    .fi-wi-stats-overview .fi-section,
    html.dark .fi-wi-stats-overview .fi-section,
    .fi-wi-stats-overview .fi-section-content-ctn,
    .fi-ta-header-ctn,
    .fi-ta-table thead tr {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: none !important;
        box-shadow: none !important;
    }

    .fi-wi-stats-overview .fi-section-content {
        padding: 0 !important;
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
        .fi-section-content {
            padding: 1rem !important;
        }
        .fi-ta-ctn {
            border-radius: 1rem !important;
        }
    }
</style>
