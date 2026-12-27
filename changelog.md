# Changelog

All notable changes to this project are documented in this file.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [v2.5.2] - 2026-12-27

### Fixed
- Redesign Ticket Scanner page into compact frosted-glass command bar and 2-column workspace

## [v2.5.1] - 2026-12-26

### Fixed
- Refine event page logo sizing, long-title wrapping, subtle logo/banner blur, and half-screen fading banner backdrop

## [v2.5.0] - 2026-12-26

### Added
- Add 1:1 PNG event logo and 16:9 event banner with Mount Everest fallback backdrop on public event pages

## [v2.4.2] - 2026-12-26

### Fixed
- Fix Filament popup modals clipped and unscrollable inside glass table/section containers

## [v2.4.1] - 2026-12-26

### Fixed
- Redesign PDF ticket into perforated movie-style stub pass with Sutra SVG logo and remove static status

## [v2.4.0] - 2026-12-26

### Added
- Add public Track My Tickets lookup, email pass delivery with PDF attachment, localStorage recent orders, and live Reverb order updates

## [v2.3.2] - 2026-12-26

### Fixed
- Disable ticket checkout submit until all required fields and payment proof are provided

## [v2.3.1] - 2026-12-26

### Fixed
- Fix per-event ticket package price and quantity cap overrides in TicketTypesRelationManager

## [v2.3.0] - 2026-12-26

### Added
- Add live ticket quantity validation, atomic concurrency locking, Reverb live availability sync, and bot protection on checkout

## [v2.2.0] - 2026-12-26

### Added
- Add downloadable A5 Sutra QR pass PDFs for public ticket orders and individual tickets

## [v2.1.10] - 2026-12-26

### Added
- Add frosted-glass image lightbox gallery for booking payment QR codes and all Filament ImageColumns

## [v2.1.9] - 2026-12-26

### Fixed
- Support Windows WAMP SSL paths in Vite config and disable Vite manifest requirement in PHPUnit TestCase

## [v2.1.8] - 2026-12-25

### Fixed
- Fix large top gap on mobile sign-in page using dvh and top-aligned mobile layout

## [v2.1.7] - 2026-12-25

### Fixed
- Add live Confirm Password match validation meter alongside Password Strength

## [v2.1.6] - 2026-12-25

### Fixed
- Isolate scroll, cursor lerp, and figure-8 drift onto separate GPU layers to eliminate background logo jumpiness and lag

## [v2.1.5] - 2026-12-25

### Fixed
- Remove Unified Portal Access pill from /login page

## [v2.1.4] - 2026-12-25

### Fixed
- Make Portal Password and Password Strength meter span full section width on /school/register

## [v2.1.3] - 2026-12-25

### Fixed
- Redesign /school/register into a wide 2-column frosted-glass layout with recessed sections and mobile-first stacking

## [v2.1.2] - 2026-12-25

### Fixed
- Tighten Penrose Prism SVG viewBox to remove symbol gap, enlarge navbar logo, and sharpen wordmark contrast

## [v2.1.1] - 2026-12-25

### Fixed
- Scale gigantic background Sutra emblem up to 68rem with edge-bleed framing across public pages and panels

## [v2.1.0] - 2026-12-25

### Added
- Add synchronized looping wordmark slide to Sutra logo and off-center figure-8 wandering with cursor & scroll parallax on background emblem

## [v2.0.0] - 2026-12-25

### Changed
- Major v2.0.0 release: Sutra (सूत्र) rebrand with 3-ribbon Penrose Prism animated logo & favicons, centered 3D floating background emblem, custom frosted-glass Select dropdowns & receipt upload preview, embedded live streams & WebSocket-synced gallery, and smooth anchor navigation

## [v0.30.6] - 2026-12-25

### Fixed
- Add smooth looping entry-hold-exit stroke animation with 3D depth rotation and scaling to Sutra logo

## [v0.30.5] - 2026-12-25

### Fixed
- Unify login, school registration, version timeline modal, changelog items/versioning, and maintenance wall with sutra design system

## [v0.30.4] - 2026-12-25

### Fixed
- Redesign Sutra logo as 3-ribbon Impossible Penrose Prism and place gigantic 3D floating emblem in main background (z-index 0) across public pages and panels

## [v0.30.3] - 2026-12-25

### Fixed
- Redesign Sutra logo into interlocking Mobius Knot with orbital ring and float gigantic 3D version in ambient background

## [v0.30.2] - 2026-12-25

### Fixed
- Refine geometric 4-fold Sutra logo animation and add frosted-glass receipt dropzone with live preview on ticket checkout

## [v0.30.1] - 2026-12-25

### Fixed
- Upgrade sutra logo to sculpted 4-ribbon folded animated emblem with gigantic hero placements

## [v0.30.0] - 2026-12-25

### Added
- Rebrand to sutra (सूत्र) with animated continuous-thread logo & favicons, plus custom frosted-glass Select dropdowns across public pages and panels

## [v0.29.0] - 2026-12-25

### Added
- Add embedded event live streams and live-synced photo/video gallery with Reverb WebSocket updates

## [v0.28.2] - 2026-12-25

### Fixed
- Fix above-the-fold scroll visibility, raise body typography to 15-16px, add mobile-first layouts, and unify Filament panel themes

## [v0.28.1] - 2026-12-25

### Fixed
- Refine public UI with gigantic ultra-thin titles, minimal small body copy, generous spacing, and scroll-scrubbed animations

## [v0.28.0] - 2026-12-25

### Added
- Introduce editorial glassmorphism design system with GSAP ScrollTrigger scroll-scrubbed motion, subtle blurred gradients, and human-friendly public pages

## [v0.27.2] - 2026-12-25

### Fixed
- Handle GET /portal/logout and /school/logout cleanly with redirect to login instead of 405

## [v0.27.1] - 2026-12-25

### Fixed
- Fix ambiguous id column in TicketOrdersRelationManager ticket package select query

## [v0.27.0] - 2026-12-25

### Added
- Redesign all public pages with gigantic ultra-thin typography, 3D frosted-glass embosses, smooth motion choreography, and live event showcases

## [v0.26.0] - 2026-12-25

### Added
- Add Both (Bulk School Fee + Per Student) event fee type with separate fee inputs and combined total calculation

## [v0.25.0] - 2026-12-25

### Added
- Add reusable Ticket Packages resource attachable during event creation with optional per-event price and cap overrides

## [v0.24.1] - 2026-12-25

### Fixed
- Add custom frosted-glass DatePicker and 12-hour AM/PM DateTimePicker across panels

## [v0.24.0] - 2026-12-25

### Added
- Add Exhibition Ticketing system: public /events & checkout, 58mm/80mm thermal QR ticket printing, counter issuance, and /portal/ticket-scanner for security & admins

## [v0.23.0] - 2026-12-25

### Added
- Support Bulk (flat per school) and Per-Student exhibitor fees with student selection and live fee calculation

## [v0.22.1] - 2026-12-25

### Fixed
- Remove competition/score terminology and rename navigation group and stats to Exhibitions

## [v0.22.0] - 2026-12-25

### Added
- Add reusable Payment Methods (Bank, QR/Wallet, Cash, Other) with QR codes, attachable to Events and displayed live in payment modals

## [v0.21.0] - 2026-12-25

### Added
- Add Maths Exhibition Event management, Payment verification gate, Exhibitor booths, per-event Student rosters, Schedule sessions, Staff, and /school/exhibitions

## [v0.20.0] - 2026-12-25

### Added
- Rename Participants UI and /school/students to Students associated with schools, add unified /login page, and redirect cross-panel users

## [v0.19.4] - 2026-12-25

### Fixed
- Switch /school custom glass glow, accents, forms theme, and brand mark to Lime in production

## [v0.19.3] - 2026-12-25

### Fixed
- Restore /portal production color to Cyan and set /school production color to Lime

## [v0.19.2] - 2026-12-25

### Fixed
- Update /portal production primary color to Lime

## [v0.19.1] - 2026-12-24

### Fixed
- Fix View Action Log modal layout by stacking summary and visual Field Changes cleanly

## [v0.19.0] - 2026-12-24

### Added
- Render rich visual Action Logs changes with before/after image thumbnails and human-friendly diff pills

## [v0.18.10] - 2026-12-24

### Fixed
- Display field-level old-to-new change summaries in Action Logs and skip noisy remember_token logs

## [v0.18.9] - 2026-12-24

### Fixed
- Display record name instead of ID number in Action Logs and Recent Action Logs widget

## [v0.18.8] - 2026-12-22

### Fixed
- Add smooth spring enter and exit transitions to bell notification popover

## [v0.18.7] - 2026-12-22

### Fixed
- Refine bell notification popover motion and remove full-screen blur overlay

## [v0.18.6] - 2026-12-22

### Fixed
- Anchor notification drawer below bell icon as a frosted speech-bubble popover

## [v0.18.5] - 2026-12-22

### Fixed
- Keep notification slide-over anchored to right edge with margin-inline-start: auto

## [v0.18.4] - 2026-12-22

### Fixed
- Polish slide-over notification drawer, remove nested card border, and add pointer-reactive glass sheen

## [v0.18.3] - 2026-12-22

### Fixed
- Apply frosted glassmorphism theme to slide-over modals and database notifications

## [v0.18.2] - 2026-12-22

### Fixed
- Keep /school hero logo clean without border/background frame and make it larger

## [v0.18.1] - 2026-12-22

### Fixed
- Increase school logo size in /school dashboard hero header

## [v0.18.0] - 2026-12-22

### Added
- Add zero-polling live notification bell, Reverb push toasts, and chime across /portal and /school

## [v0.17.1] - 2026-12-22

### Fixed
- Fix infinite MutationObserver loop in password strength meter on Edit School page

## [v0.17.0] - 2026-12-22

### Added
- Enforce 1:1 PNG school logos with auto-crop editor, GD optimization, storage cleanup, and /school pending-logo admin approval

## [v0.16.0] - 2026-12-22

### Added
- Add live strong password validation (8-20 chars, mixed case, number, symbol) across all password forms

## [v0.15.1] - 2026-12-22

### Fixed
- Restrict WebSocket connection pill visibility to super_admin and admin roles

## [v0.15.0] - 2026-12-22

### Added
- Added real-time WebSocket sync (SchoolDataUpdated on private channel school.{id}) so admin edits to schools, participants, or contacts live-update /school via Livewire without page reload.

## [v0.14.4] - 2026-12-22

### Fixed
- Made Participant Age field hidden until Date of Birth is picked, disabled/grayed out from direct input, and auto-calculated from Date of Birth.

## [v0.14.3] - 2026-12-22

### Fixed
- Enforced minimum 1 contact and scoped single primary contact (with live auto-switch and model-level enforcement) for every School and Participant.

## [v0.14.2] - 2026-12-22

### Fixed
- Raised z-index on active .fi-fo-field:focus-within so DatePicker and Select popovers layer cleanly above subsequent fields.

## [v0.14.1] - 2026-12-22

### Fixed
- Fixed overflow:hidden clipping and z-index stacking on Select dropdowns and DatePicker calendar popovers inside form sections.

## [v0.14.0] - 2026-12-22

### Added
- Added custom frosted-glass Grade select dropdown, custom themed Calendar DatePicker, unified glass input styling across all forms, and mobile responsiveness optimizations across /portal and /school.

## [v0.13.0] - 2026-12-22

### Added
- Added subtle global motion choreography, staggered card entrances, pointer-reactive specular glass sheen, and tactile micro-interactions across /portal and /school.

## [v0.12.3] - 2026-12-22

### Fixed
- Excluded .fi-section-not-contained from glass card styling (fixing extra outer box on stat widgets) and enhanced /portal frosted glass translucency.

## [v0.12.2] - 2026-12-22

### Fixed
- Refined frosted glass card shadows and backgrounds to eliminate dark shadow artifacts under stat widgets.

## [v0.12.1] - 2026-12-22

### Fixed
- Removed duplicate background/border wrappers on Filament widget sections in /portal and /school glass themes.

## [v0.12.0] - 2026-12-22

### Added
- Upgraded /portal admin panel with frosted glassmorphism command-center theme, dot-matrix canvas, collapsible glass sidebar, and gigantic ultra-thin headings.

## [v0.11.0] - 2026-12-22

### Added
- Redesigned /school panel with top-navigation, frosted glassmorphism theme, gigantic ultra-thin typography, and asymmetric bento dashboard layout.

## [v0.10.1] - 2026-12-22

### Fixed
- Added CreateAction to /school/participants and SchoolParticipantsWidget so schools can add participants, and redesigned the maintenance wall with glassmorphism and a 3D metallic shine emblem.

## [v0.10.0] - 2026-12-22

### Added
- Added self-service school registration (/school/register) with honeypot, timing check, IP rate limiting, signed email verification, admin Approve/Reject queue in /portal/schools, and capped/lockable self-managed participants in /school.

## [v0.9.3] - 2026-12-22

### Fixed
- Added HasWidgetShield to MathsStatsOverview, LatestSchoolsWidget, and RecentActionLogsWidget so widget visibility is controlled by Roles & Permissions.

## [v0.9.2] - 2026-12-22

### Fixed
- Fixed duplicate Filament Shield Roles nav item and added ManageParticipants:School & ResetPassword:School permissions to RoleResource and ParticipantPolicy.

## [v0.9.1] - 2026-12-22

### Fixed
- Published RoleResource with Filament Shield Enhanced structured permission tabs, HasEnhancedRoleForm pre-fill, and organized Portal navigation groups.

## [v0.9.0] - 2026-12-22

### Added
- Conditional School Portal Access auth fields (Option 2), one-click password generator, Portal Active/Not Activated status badge, and admin Reset Password action.

## [v0.8.2] - 2026-12-22

### Fixed
- Fixed Filament form Grid width by adding columnSpanFull() on School, User, and Participant forms.

## [v0.8.1] - 2026-12-22

### Fixed
- Removed LOCAL/PROD environment text label from the header version pill.

## [v0.8.0] - 2026-12-22

### Added
- Added School panel widgets (SchoolStatsOverview, SchoolParticipantsWidget), smart SemVer classification with Major/Minor/Patch badges and version:bump command, and 2/3 + 1/3 asymmetric Filament form layouts.

## [v0.7.0] - 2026-12-22

### Changed
- Removed default `AccountWidget` and `FilamentInfoWidget` from `/portal` Dashboard.

### Added
- Added domain-specific `/portal` dashboard widgets: `MathsStatsOverview` (Schools, Participants, Contacts, 24h Actions), `LatestSchoolsWidget`, and `RecentActionLogsWidget`.

## [v0.6.0] - 2026-12-22

### Added
- Added a live **WebSocket Server Status** indicator (`WS Live` / `WS Connecting` / `WS Offline`) in the top bar across public pages (`/`, `/changelog`) and both Filament panels (`/portal`, `/school`).
- Added `.htaccess` WebSocket proxy rules (`^app` -> `ws://127.0.0.1:8080/app`) for shared cPanel hosting compatibility without root Apache config.

## [v0.5.0] - 2026-12-22

### Added
- Installed and configured **Laravel Reverb** (`laravel/reverb` + `laravel-echo` + `pusher-js`) for native WebSockets on both local (`wss://maths.local/app` via MAMP Apache proxy) and production (`wss://maths.spellingbee.asia/app`).
- Added live WebSocket deployment maintenance wall (`DeployMaintenanceUpdated` on `system.maintenance`, `php artisan deploy:maintenance <on|off>`, `/deploy-maintenance-status`, and `components/deploy-maintenance-wall.blade.php` across public pages, `/portal`, and `/school`).
- Added [scripts/run_reverb.sh](scripts/run_reverb.sh) watchdog script with a `* * * * *` cronjob on `sb` (`spelli`) and wired `deploy:maintenance on/off` into [scripts/deploy.sh](scripts/deploy.sh).

## [v0.4.0] - 2026-12-22

### Added
- Configured Vite HTTPS hot-reload (`maths.local` SSL + `app/Filament/**` & `app/Livewire/**` watch paths) via `components/vite-hot-reload.blade.php` across public pages and both Filament panels (`/portal` and `/school`) so pages auto-refresh on local code changes when `npm run dev` is running.
- Added [scripts/deploy.sh](scripts/deploy.sh) for smart production deployment to `sb` (`spelli@209.42.27.149` / `/home/spelli/maths`), running only required Composer, migration, and Vite build steps from `git diff` and notifying `ntfy.sh/maths-task`.

## [v0.3.0] - 2026-12-22

### Added
- Installed `spatie/laravel-activitylog` (`v5.1`) and added `LogsModelActivity` to `User`, `School`, `Participant`, and `Contact` to track who made what changes and when (excluding sensitive fields like `password` and `remember_token`).
- Added read-only [ActionLogResource](app/Filament/Resources/ActionLogs/ActionLogResource.php) (`/portal/action-logs`) with filters by event/resource and an inspection modal showing previous vs. new field values.

## [v0.2.0] - 2026-12-22

### Added
- Installed and configured **Filament Shield** (`bezhansalleh/filament-shield`) and **Filament Shield Enhanced** (`agroezinger/filament-shield-enhanced`) on `/portal`.
- Added `UserResource` in `/portal` to manage `super_admin` and `admin` users.
- Added `School`, `Participant`, and polymorphic `Contact` models & migrations:
  - Schools include name (mandatory), address, website, logo, email, portal active toggle, password, and multiple contacts with relation and `is_primary` toggle.
  - Participants include name, grade, date of birth (auto-calculates age) or direct age input, and multiple contacts (parent/father/mother/guardian/etc.) with `is_primary` toggle.
- Added `SchoolResource` and `ParticipantsRelationManager` in `/portal` so schools, school contacts, and participants (with parent/guardian contacts) are managed together in one place.
- Added a separate `school` authentication guard and `/school` Filament panel (`SchoolPanelProvider`) so registered schools can log in independently to view their registration details, contacts, participants, and future event updates/scores.
- Seeded `super_admin` and `admin` roles with generated Shield permissions, plus local `admin@maths.local` (`password`).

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
