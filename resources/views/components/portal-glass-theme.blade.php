@php
    $isProd = app()->environment('production');
    $glowPrimary = $isProd ? 'rgba(6, 182, 212, 0.11)' : 'rgba(100, 116, 139, 0.12)';
    $glowAccent = $isProd ? 'rgba(14, 165, 233, 0.08)' : 'rgba(71, 85, 105, 0.08)';
@endphp

<style>
    /* Frosted Glass Command-Center Theme for /portal (distinct from /school) */
    body.fi-body {
        background-color: #f1f5f9 !important;
        background-image:
            radial-gradient(ellipse 70% 45% at 85% 0%, {{ $glowPrimary }}, transparent 55%),
            radial-gradient(ellipse 55% 40% at 10% 95%, {{ $glowAccent }}, transparent 55%),
            radial-gradient(rgba(15, 23, 42, 0.07) 1px, transparent 1px) !important;
        background-size: 100% 100%, 100% 100%, 26px 26px !important;
        background-attachment: fixed !important;
    }

    html.dark body.fi-body {
        background-color: #03060d !important;
        background-image:
            radial-gradient(ellipse 70% 45% at 85% 0%, {{ $glowPrimary }}, transparent 55%),
            radial-gradient(ellipse 55% 40% at 10% 95%, {{ $glowAccent }}, transparent 55%),
            radial-gradient(rgba(148, 163, 184, 0.09) 1px, transparent 1px) !important;
        background-size: 100% 100%, 100% 100%, 26px 26px !important;
        background-attachment: fixed !important;
    }

    /* Frosted Glass Sidebar & Topbar */
    .fi-sidebar,
    .fi-topbar {
        background: rgba(255, 255, 255, 0.68) !important;
        backdrop-filter: blur(24px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(24px) saturate(160%) !important;
        border-color: rgba(15, 23, 42, 0.08) !important;
    }

    html.dark .fi-sidebar,
    html.dark .fi-topbar {
        background: rgba(7, 11, 20, 0.62) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    /* Gigantic Ultra-Thin Command Titles */
    .fi-header-heading {
        font-size: clamp(2.35rem, 4.6vw, 3.85rem) !important;
        font-weight: 200 !important;
        letter-spacing: -0.04em !important;
        line-height: 1.06 !important;
    }

    /* Ultra-Thin Stat Numbers */
    .fi-wi-stats-overview-stat-value {
        font-size: clamp(2rem, 3.2vw, 2.75rem) !important;
        font-weight: 200 !important;
        letter-spacing: -0.04em !important;
    }

    /* Frosted Glass Cards, Tables, Widgets, & Auth */
    .fi-section,
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat,
    .fi-simple-main {
        background: rgba(255, 255, 255, 0.72) !important;
        backdrop-filter: blur(24px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(24px) saturate(160%) !important;
        border: 1px solid rgba(15, 23, 42, 0.08) !important;
        border-radius: 1.25rem !important;
        box-shadow: 0 20px 45px -20px rgba(15, 23, 42, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.75) !important;
    }

    html.dark .fi-section,
    html.dark .fi-ta-ctn,
    html.dark .fi-wi-stats-overview-stat,
    html.dark .fi-simple-main {
        background: linear-gradient(155deg, rgba(255, 255, 255, 0.065) 0%, rgba(255, 255, 255, 0.02) 100%) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 24px 55px -20px rgba(0, 0, 0, 0.68), inset 0 1px 0 rgba(255, 255, 255, 0.12) !important;
    }

    .fi-ta-header-ctn,
    .fi-ta-table thead tr,
    .fi-wi-stats-overview .fi-section,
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
</style>
