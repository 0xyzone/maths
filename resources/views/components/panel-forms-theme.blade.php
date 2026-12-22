@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentGlow = $isProd ? 'rgba(6, 182, 212, 0.28)' : 'rgba(100, 116, 139, 0.28)';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.16)' : 'rgba(100, 116, 139, 0.18)';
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
        background: rgba(255, 255, 255, 0.99) !important;
        backdrop-filter: blur(26px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(26px) saturate(180%) !important;
        border: 1px solid rgba(15, 23, 42, 0.14) !important;
        border-radius: 1.05rem !important;
        box-shadow: 0 22px 48px -14px rgba(15, 23, 42, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.8) !important;
        overflow: hidden;
    }

    html.dark .fi-select-panel,
    html.dark .fi-fo-select .choices__list--dropdown,
    html.dark .fi-fo-date-time-picker-panel {
        background: rgba(11, 17, 30, 0.99) !important;
        border: 1px solid rgba(255, 255, 255, 0.16) !important;
        box-shadow: 0 26px 55px -16px rgba(0, 0, 0, 0.85), inset 0 1px 0 rgba(255, 255, 255, 0.12) !important;
    }

    .fi-select-option:hover,
    .fi-select-option[aria-selected="true"],
    .fi-fo-select .choices__item--selectable.is-highlighted {
        background: {{ $accentSoft }} !important;
        color: {{ $accent }} !important;
        border-radius: 0.55rem;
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
</style>
