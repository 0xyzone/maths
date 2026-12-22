# Changelog

All notable changes to this project are documented in this file.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [v0.1.0] - 2026-12-22

### Added
- Configured MAMP Apache virtual host for `maths.local` (HTTP & HTTPS with local CA certificate).
- Added `MEMORY.md` for instant agent onboarding without full-repo scans.
- Added `changelog.md` as the single source of truth for app versioning and the UI version timeline.
- Added `scripts/complete-task.sh` to push to `origin main` and send completion notifications to `ntfy.sh/maths-task`.
- Installed project-local skills in `.agents/skills/` and `.gemini/skills/` (UI/UX Pro Max, Motion Design, GSAP, Three.js, Unslop, UI Styling, Design System, Modern Web Guidance).
- Added custom geometric **M** brand logo and favicons with environment-aware schemes:
  - **Production (`APP_ENV=production`)**: Cyan Blue (`#06b6d4`) primary theme & favicon.
  - **Local (`APP_ENV=local` / non-production)**: Grayed-out Slate (`#64748b`) theme & favicon.
- Added interactive version pill next to the brand logo across the main app and Filament `/portal` panel, with a Version Timeline modal and dedicated `/changelog` page.
