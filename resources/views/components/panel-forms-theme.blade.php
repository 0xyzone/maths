@php
    $isProd = app()->environment('production');
    $isSchoolPanel = \Filament\Facades\Filament::getCurrentPanel()?->getId() === 'school';
    $accent = $isProd ? ($isSchoolPanel ? '#84cc16' : '#06b6d4') : '#64748b';
    $accentGlow = $isProd ? ($isSchoolPanel ? 'rgba(132, 204, 22, 0.28)' : 'rgba(6, 182, 212, 0.28)') : 'rgba(100, 116, 139, 0.28)';
    $accentSoft = $isProd ? ($isSchoolPanel ? 'rgba(132, 204, 22, 0.16)' : 'rgba(6, 182, 212, 0.16)') : 'rgba(100, 116, 139, 0.18)';
@endphp

<style>
    /* Custom Glass Theme for Inputs, Select Dropdowns, Calendar DatePicker & Mobile */
    .fi-input-wrp,
    .fi-fo-textarea,
    .fi-select-input,
    .fi-fo-select .fi-select-trigger,
    .fi-fo-date-time-picker .fi-fo-date-time-picker-trigger {
        background: rgba(255, 255, 255, 0.72) !important;
        backdrop-filter: blur(16px) saturate(150%) !important;
        -webkit-backdrop-filter: blur(16px) saturate(150%) !important;
        border: 1px solid rgba(15, 23, 42, 0.1) !important;
        border-radius: 0.85rem !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6) !important;
        transition: border-color 180ms ease, box-shadow 180ms ease, background-color 180ms ease !important;
    }

    html.dark .fi-input-wrp,
    html.dark .fi-fo-textarea,
    html.dark .fi-select-input,
    html.dark .fi-fo-select .fi-select-trigger,
    html.dark .fi-fo-date-time-picker .fi-fo-date-time-picker-trigger {
        background: rgba(255, 255, 255, 0.045) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08) !important;
    }

    .fi-input-wrp:focus-within,
    .fi-fo-textarea:focus,
    .fi-fo-select .fi-select-trigger:focus,
    .fi-fo-select .fi-select-trigger[aria-expanded="true"],
    .fi-fo-date-time-picker .fi-fo-date-time-picker-trigger:focus {
        border-color: {{ $accent }} !important;
        box-shadow: 0 0 0 3px {{ $accentGlow }}, inset 0 1px 0 rgba(255, 255, 255, 0.14) !important;
        outline: none !important;
    }

    .fi-fo-field:focus-within {
        position: relative;
        z-index: 50;
    }

    /* Custom Select Dropdown Popover (Filament v5 Select & Choices) */
    .fi-select-panel,
    .fi-fo-select .choices__list--dropdown,
    .fi-fo-date-time-picker-panel {
        z-index: 60 !important;
        padding: 0.35rem !important;
        background: rgba(255, 255, 255, 0.96) !important;
        backdrop-filter: blur(28px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(28px) saturate(180%) !important;
        border: 1px solid rgba(15, 23, 42, 0.14) !important;
        border-radius: 1.05rem !important;
        box-shadow: 0 22px 48px -14px rgba(15, 23, 42, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.85) !important;
        overflow: hidden;
    }

    html.dark .fi-select-panel,
    html.dark .fi-fo-select .choices__list--dropdown,
    html.dark .fi-fo-date-time-picker-panel {
        background: rgba(11, 17, 30, 0.95) !important;
        border: 1px solid rgba(255, 255, 255, 0.16) !important;
        box-shadow: 0 26px 55px -16px rgba(0, 0, 0, 0.85), inset 0 1px 0 rgba(255, 255, 255, 0.14) !important;
    }

    .fi-select-option,
    .fi-fo-select .choices__item--selectable {
        padding: 0.55rem 0.8rem !important;
        margin-block: 0.12rem !important;
        border-radius: 0.65rem !important;
        font-size: 0.875rem !important;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease !important;
    }

    .fi-select-option:hover,
    .fi-select-option[aria-selected="true"],
    .fi-fo-select .choices__item--selectable.is-highlighted {
        background: {{ $accentSoft }} !important;
        color: {{ $accent }} !important;
        font-weight: 500 !important;
    }

    .fi-fo-select .choices__list--single {
        padding-right: 1.5rem !important;
    }

    /* Calendar DatePicker Day Cells */
    .fi-fo-date-time-picker-panel .fi-fo-date-time-picker-day {
        border-radius: 0.6rem !important;
        transition: background-color 140ms ease, transform 140ms ease !important;
    }

    .fi-fo-date-time-picker-panel .fi-fo-date-time-picker-day:hover {
        background: {{ $accentSoft }} !important;
    }

    .fi-fo-date-time-picker-panel .fi-fo-date-time-picker-day.fi-selected,
    .fi-fo-date-time-picker-panel [aria-selected="true"] {
        background: {{ $accent }} !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        box-shadow: 0 4px 12px -2px {{ $accentGlow }} !important;
    }

    /* Repeater & FileUpload glass cards */
    .fi-fo-repeater-item,
    .fi-fo-file-upload .filepond--panel-root {
        background: rgba(148, 163, 184, 0.06) !important;
        border: 1px solid rgba(148, 163, 184, 0.16) !important;
        border-radius: 1rem !important;
    }

    /* Mobile Responsiveness Optimization */
    html, body, .fi-layout, .fi-main {
        overflow-x: clip;
    }

    .fi-ta-content {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    @media (max-width: 640px) {
        .fi-main {
            padding-inline: 0.85rem !important;
        }

        .fi-header {
            gap: 0.75rem !important;
        }

        .fi-header-heading,
        .maths-thin-display {
            font-size: clamp(1.85rem, 8vw, 2.5rem) !important;
        }

        .fi-section-content,
        .maths-glass-panel {
            padding: 1.15rem !important;
        }

        .fi-input-wrp,
        .fi-btn,
        .fi-fo-select .fi-select-trigger,
        .fi-fo-date-time-picker .fi-fo-date-time-picker-trigger {
            min-height: 2.75rem;
        }

        [data-reverb-indicator] {
            padding: 0.18rem 0.45rem !important;
            font-size: 0.65rem !important;
        }
    }

    /* Prevent glass cards/tables from trapping position:fixed Filament modals */
    .fi-ta-ctn:has(.fi-modal-open),
    .fi-section:has(.fi-modal-open),
    .maths-glass-panel:has(.fi-modal-open),
    .fi-wi-stats-overview-stat:has(.fi-modal-open) {
        overflow: visible !important;
        transform: none !important;
        animation: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        z-index: 55 !important;
    }

    /* Ensure standard Filament modals sit above topbar/sidebar and scroll smoothly */
    .fi-modal:not(.fi-no-database):not(.fi-modal-slide-over) {
        position: relative;
        z-index: 60 !important;
    }

    .fi-modal:not(.fi-no-database):not(.fi-modal-slide-over) > .fi-modal-close-overlay {
        z-index: 60 !important;
    }

    .fi-modal:not(.fi-no-database):not(.fi-modal-slide-over) > .fi-modal-window-ctn {
        z-index: 61 !important;
        overflow-y: auto !important;
        padding: 1.25rem 0.75rem !important;
    }

    .fi-modal:not(.fi-no-database):not(.fi-modal-slide-over) > .fi-modal-window-ctn > .fi-modal-window {
        max-height: calc(100dvh - 2.5rem) !important;
        overflow-y: auto !important;
    }

    /* Frosted Glass Modals, Floating Slide-Over & Notification Cards */
    .fi-modal-close-overlay {
        background: rgba(2, 6, 23, 0.54) !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
    }

    .fi-modal-window {
        background: rgba(255, 255, 255, 0.8) !important;
        backdrop-filter: blur(30px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(30px) saturate(180%) !important;
        border: 1px solid rgba(15, 23, 42, 0.1) !important;
        box-shadow: 0 24px 60px -16px rgba(15, 23, 42, 0.25) !important;
    }

    html.dark .fi-modal-window {
        background:
            radial-gradient(ellipse 90% 35% at 80% 0%, {{ $accentSoft }}, transparent 65%),
            rgba(8, 13, 26, 0.82) !important;
        border-color: rgba(255, 255, 255, 0.11) !important;
        box-shadow:
            0 28px 70px -16px rgba(0, 0, 0, 0.72),
            inset 0 1px 0 rgba(255, 255, 255, 0.09) !important;
    }

    @media (min-width: 640px) {
        .fi-modal-slide-over:not(.fi-no-database) .fi-modal-window {
            margin-top: 0.75rem !important;
            margin-bottom: 0.75rem !important;
            margin-inline-end: 0.75rem !important;
            margin-inline-start: auto !important;
            height: calc(100dvh - 1.5rem) !important;
            max-height: calc(100dvh - 1.5rem) !important;
            border-radius: 1.35rem !important;
        }
    }

    /* Speech-Bubble Popover anchored directly below the Topbar Bell Icon */
    /* Keep page & bell icon crisp (no full-screen blur/dimming for a popover) */
    .fi-modal.fi-no-database .fi-modal-close-overlay {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    .fi-modal.fi-no-database .fi-modal-window {
        position: fixed !important;
        top: var(--bell-top, 4.15rem) !important;
        right: var(--bell-right, 1rem) !important;
        left: auto !important;
        bottom: auto !important;
        margin: 0 !important;
        width: min(23.5rem, calc(100vw - 1.5rem)) !important;
        height: auto !important;
        max-height: min(31rem, calc(100dvh - 5.5rem)) !important;
        border-radius: 1.25rem !important;
        overflow: visible !important;
        /* Override Filament slide-over horizontal translate so it blooms & tucks smoothly at the bell */
        --tw-translate-x: 0px !important;
        transform-origin: calc(100% - var(--bell-arrow-right, 1.45rem)) -6px !important;
        will-change: transform, opacity;
        animation: none !important;
    }

    .fi-modal.fi-no-database .fi-modal-window.fi-transition-enter {
        transition:
            opacity 240ms cubic-bezier(0.22, 1, 0.36, 1),
            transform 320ms cubic-bezier(0.34, 1.38, 0.64, 1) !important;
    }

    .fi-modal.fi-no-database .fi-modal-window.fi-transition-leave {
        transition:
            opacity 190ms cubic-bezier(0.4, 0, 1, 1),
            transform 220ms cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .fi-modal.fi-no-database .fi-modal-window.fi-transition-enter-start,
    .fi-modal.fi-no-database .fi-modal-window.fi-transition-leave-end {
        opacity: 0 !important;
        transform: translate3d(0, -10px, 0) scale(0.9) !important;
    }

    .fi-modal.fi-no-database .fi-modal-window.fi-transition-enter-end,
    .fi-modal.fi-no-database .fi-modal-window.fi-transition-leave-start {
        opacity: 1 !important;
        transform: translate3d(0, 0, 0) scale(1) !important;
    }

    .fi-modal.fi-no-database .fi-modal-window::before {
        content: "";
        position: absolute;
        top: -6.5px;
        right: var(--bell-arrow-right, 1.45rem);
        width: 12px;
        height: 12px;
        transform: rotate(45deg);
        background: rgba(255, 255, 255, 0.92);
        border-top: 1px solid rgba(15, 23, 42, 0.1);
        border-left: 1px solid rgba(15, 23, 42, 0.1);
        border-top-left-radius: 2px;
        pointer-events: none;
    }

    html.dark .fi-modal.fi-no-database .fi-modal-window::before {
        background: rgba(11, 18, 34, 0.96);
        border-top-color: rgba(255, 255, 255, 0.14);
        border-left-color: rgba(255, 255, 255, 0.14);
    }

    .fi-modal.fi-no-database .fi-modal-header {
        background: transparent !important;
        padding: 1rem 1.2rem 0.85rem !important;
        border-bottom: 1px solid rgba(15, 23, 42, 0.07) !important;
    }

    html.dark .fi-modal.fi-no-database .fi-modal-header {
        border-bottom-color: rgba(255, 255, 255, 0.08) !important;
    }

    .fi-modal.fi-no-database .fi-modal-header:has(.fi-modal-icon-ctn) {
        border-bottom: none !important;
        padding-top: 1.5rem !important;
        padding-bottom: 1.5rem !important;
    }

    .fi-no-database .fi-modal-heading {
        font-size: 1.2rem !important;
        font-weight: 300 !important;
        letter-spacing: -0.025em !important;
    }

    .fi-no-database .fi-modal-content {
        padding: 0.9rem 1rem !important;
        max-height: min(24rem, calc(100dvh - 11rem)) !important;
        overflow-y: auto !important;
    }

    .fi-no-notifications {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.75rem !important;
    }

    /* Single-layer glass notification cards (no double nested boxes) */
    .fi-no-notification-read-ctn,
    .fi-no-notification-unread-ctn {
        position: relative !important;
        overflow: hidden !important;
        background: rgba(255, 255, 255, 0.62) !important;
        backdrop-filter: blur(18px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(18px) saturate(160%) !important;
        border: 1px solid rgba(15, 23, 42, 0.08) !important;
        border-radius: 1.05rem !important;
        transition: transform 180ms cubic-bezier(0.2, 0, 0, 1), border-color 180ms ease, box-shadow 200ms ease !important;
    }

    html.dark .fi-no-notification-read-ctn,
    html.dark .fi-no-notification-unread-ctn {
        background: rgba(15, 23, 42, 0.56) !important;
        border-color: rgba(255, 255, 255, 0.09) !important;
    }

    .fi-no-notification-unread-ctn {
        border-color: {{ $accentGlow }} !important;
        box-shadow:
            inset 3px 0 0 {{ $accent }},
            0 10px 26px -14px {{ $accentSoft }} !important;
    }

    .fi-no-notification-read-ctn .fi-no-notification,
    .fi-no-notification-unread-ctn .fi-no-notification {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        padding: 0.95rem 1rem !important;
    }

    /* Pointer-reactive specular sheen on notification cards */
    .fi-no-notification-read-ctn::after,
    .fi-no-notification-unread-ctn::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        pointer-events: none;
        opacity: 0;
        background: radial-gradient(
            260px circle at var(--mx, 50%) var(--my, 50%),
            rgba(255, 255, 255, 0.09),
            transparent 62%
        );
        transition: opacity 200ms ease;
    }

    @media (hover: hover) {
        .fi-no-notification-read-ctn:hover,
        .fi-no-notification-unread-ctn:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.22) !important;
        }

        .fi-no-notification-read-ctn:hover::after,
        .fi-no-notification-unread-ctn:hover::after {
            opacity: 1;
        }
    }

    /* Clean pill styling for notification action links */
    .fi-no-notification-actions .fi-link {
        display: inline-flex !important;
        align-items: center !important;
        padding: 0.24rem 0.68rem !important;
        border-radius: 9999px !important;
        background: {{ $accentSoft }} !important;
        border: 1px solid {{ $accentGlow }} !important;
        font-size: 0.74rem !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        transition: transform 140ms ease, filter 140ms ease !important;
    }

    .fi-no-notification-actions .fi-link:hover {
        transform: translateY(-1px);
        filter: brightness(1.12);
    }

    /* Floating Live Toast Popups */
    .fi-no:not(.fi-no-database) .fi-no-notification {
        background: rgba(255, 255, 255, 0.84) !important;
        backdrop-filter: blur(24px) saturate(170%) !important;
        -webkit-backdrop-filter: blur(24px) saturate(170%) !important;
        border: 1px solid {{ $accentGlow }} !important;
        border-radius: 1.05rem !important;
        box-shadow: 0 18px 40px -12px rgba(15, 23, 42, 0.28) !important;
    }

    html.dark .fi-no:not(.fi-no-database) .fi-no-notification {
        background: rgba(10, 16, 31, 0.86) !important;
        border-color: {{ $accentGlow }} !important;
        box-shadow:
            0 20px 44px -12px rgba(0, 0, 0, 0.65),
            inset 0 1px 0 rgba(255, 255, 255, 0.08) !important;
    }
</style>
