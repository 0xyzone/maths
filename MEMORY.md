# Project Memory (`maths`)

Read this file at the start of every task so you have immediate context without scanning the entire repository. Update this file whenever you add major features, routes, models, Filament resources, or architectural changes.

> **Core Directive**: Never make assumptions. Always ask the user whenever their input or clarification is required before implementing.

## 1. Tech Stack & Environment
- **Framework**: Laravel `^13.17` on PHP `8.4`
- **Admin / Portal**: Filament `^5.0` (`PortalPanelProvider` at `app/Providers/Filament/PortalPanelProvider.php`, path `/portal`)
- **Frontend**: Blade + Tailwind CSS v4 (`@tailwindcss/vite` + Vite 8). **NEVER run `npm run build` / `vite build`** (user rule). Use `npm run dev` or inline/CDN/Blade-safe styles when needed.
- **Database**: MySQL (`DB_DATABASE=maths`, `127.0.0.1:3306`, user `root`, empty password)
- **Local Domain**: `https://maths.local` (macOS MAMP vhost in `/Applications/MAMP/conf/apache/extra/httpd-vhosts.conf` & SSL in `/Applications/MAMP/conf/apache/ssl/maths*`; Windows WAMP64 vhost in `D:\wamp64\bin\apache\apache2.4.65\conf\extra\httpd-vhosts.conf` & CA-signed SSL in `D:\wamp64\bin\apache\apache2.4.65\conf\ssl\maths*`)
- **Laravel Boost**: Installed (`laravel/boost` v2.11).

## 2. Key Files & Directories
- **Auth & Panels**:
  - `/portal` (`app/Providers/Filament/PortalPanelProvider.php`): Admin panel (`web` guard) for `super_admin` & `admin` users (`App\Models\User` with `HasRoles`), protected by `FilamentShieldPlugin` + `FilamentShieldEnhancedPlugin`.
  - `/school` (`app/Providers/Filament/SchoolPanelProvider.php`): Separate school portal (`school` guard, `App\Models\School` as `Authenticatable`) with self-registration (`/school/register`, honeypot + timing + IP rate limit + signed email verification `/school/verify-email/{id}/{hash}`), admin approval workflow, and capped/lockable self-managed participants.
  - `config/auth.php`: Defines `web` (`users`) and `school` (`schools`) guards/providers.
- **Models & Migrations**:
  - `app/Models/User.php` — Admin/super_admin accounts (`HasRoles`, `FilamentUser`).
  - `app/Models/School.php` — `Authenticatable` school model (`name`, `address`, `website`, `logo`, `email`, `password`, `is_active`), `contacts()` (morphMany), `participants()` (hasMany).
  - `app/Models/Participant.php` — Student participant (`school_id`, `name`, `grade`, `date_of_birth`, `age`, `resolved_age` accessor), `contacts()` (morphMany), `exhibitorAssignments()` (belongsToMany `EventExhibitor`).
  - `app/Models/Contact.php` — Polymorphic contact (`contactable`, `relation`, `name`, `phone`, `alt_phone`, `email`, `is_primary`).
  - `app/Models/Event.php`, `EventPayment.php`, `EventExhibitor.php`, `EventSession.php`, `EventStaff.php`, `EventLiveStream.php`, `EventMedia.php`, `PaymentMethod.php` — Maths Exhibition events, reusable Payment Methods, exhibitor payment verification gate, confirmed exhibitor booths + per-event student assignments, schedule sessions, staff/pro mathematicians, embedded live streams, and live-synced event gallery.
  - `app/Models/TicketType.php`, `TicketOrder.php`, `Ticket.php` — Exhibition ticket tiers, online & counter ticket orders, HMAC-signed QR tickets, and offline SVG QR generation (`bacon/bacon-qr-code`).
- **Filament Resources & Pages**:
  - `app/Filament/Resources/Events/` (`EventResource` + `PaymentsRelationManager`, `ExhibitorsRelationManager`, `TicketTypesRelationManager`, `TicketOrdersRelationManager`, `SessionsRelationManager`, `StaffRelationManager`) — Manage exhibition events, attach accepted Payment Methods, verify school payments, attach verified/complimentary exhibitors, manage ticket tiers/orders/counter printing, schedule sessions, and staff.
  - `app/Filament/Pages/TicketScanner.php` — Live camera & USB/manual QR Ticket Scanner (`/portal/ticket-scanner`) accessible to `super_admin`, `admin`, and `security` roles.
  - `app/Filament/Resources/PaymentMethods/` (`PaymentMethodResource`) — Reusable Bank Transfer, QR/Digital Wallet, Cash Desk, and Custom payment method profiles with QR code images.
  - `app/Filament/Resources/TicketPackages/` (`TicketPackageResource`) — Reusable visitor Ticket Packages (`TicketType` templates) attachable during Event creation/editing with optional per-event price & cap overrides.
  - `app/Filament/Resources/Users/` (`UserResource`) — Manage `super_admin` & `admin` users.
  - `app/Filament/Resources/Schools/` (`SchoolResource` + `ParticipantsRelationManager`) — Manage schools, portal login credentials, contacts, and participants (no separate `ParticipantResource` in `/portal`).
  - `app/Filament/Resources/ActionLogs/` (`ActionLogResource`) — Read-only audit trail (`/portal/action-logs`) powered by `spatie/laravel-activitylog` v5 (`LogsModelActivity` trait on `User`, `School`, `Participant`, `Contact`).
  - `app/Filament/Widgets/` (`MathsStatsOverview`, `LatestSchoolsWidget`, `RecentActionLogsWidget`) — `/portal` dashboard widgets (default Filament/Account widgets removed).
  - `app/Filament/School/` (`SchoolDashboard`, `SchoolStatsOverview`, `SchoolParticipantsWidget`, read-only `ParticipantResource`) — School-facing overview, stats, & participants list.
  - `app/Console/Commands/VersionBumpCommand.php` (`php artisan version:bump <major|minor|patch>`) — Strict SemVer bumping into `changelog.md` with release-type classification (`Major` / `Minor` / `Patch`) in `ChangelogService`.
  - `app/Filament/Pages/Changelog.php` — Version Timeline page inside `/portal`.
- **Seeders**:
  - `database/seeders/RoleAndAdminSeeder.php` — Seeds `super_admin`, `admin`, Shield permissions, and local `admin@maths.local` (`password`).
- **Branding & Changelog**:
  - `app/Services/ChangelogService.php` — Parses `changelog.md` to extract the latest version (`vX.Y.Z`) and structured release timeline entries.
  - `resources/views/components/brand-logo.blade.php` — Reusable animated **`sutra` (सूत्र)** continuous-thread brand logo + interactive version pill component (opens Version Timeline modal and links to `/changelog`).
  - `resources/views/components/version-timeline-modal.blade.php` — Reusable modal displaying the parsed `changelog.md` timeline.
  - `resources/views/changelog.blade.php` & `resources/views/welcome.blade.php` — Public `/changelog` timeline page and main landing page.
  - `public/favicon-prod.svg` & `public/favicon-local.svg` — Environment-specific **M** favicons (Cyan Blue for production, Grayed-out Slate for local).
  - `changelog.md` — Single source of truth for app version & release history.
  - `scripts/complete-task.sh` — Task completion script: commits/pushes to `origin main` and sends a notification to `https://ntfy.sh/maths-task`.
  - `scripts/deploy.sh` — Smart production deploy script targeting SSH host `sb` (`spelli@209.42.27.149`, alias `maths` -> `/home/spelli/maths`), activating the live WebSocket maintenance wall (`deploy:maintenance on/off`), running needed build/migration steps, ensuring Reverb is running, and notifying `ntfy.sh/maths-task`.
  - `scripts/run_reverb.sh` — cPanel cronjob watchdog keeping `php artisan reverb:start` running (`* * * * *` on `sb`).
  - `app/Events/DeployMaintenanceUpdated.php`, `app/Events/SchoolDataUpdated.php`, `app/Console/Commands/DeployMaintenanceCommand.php`, & `resources/views/components/deploy-maintenance-wall.blade.php` — Native Laravel Reverb WebSockets (`system.maintenance` wall + private `school.{id}` live-refresh sync on `/school` without page reload).
  - `vite.config.js` & `resources/views/components/vite-hot-reload.blade.php` — Local HTTPS hot-reload on `https://maths.local` for Blade, CSS/JS, Livewire, and `app/Filament/**` when `npm run dev` is running.

## 3. Environment-Aware Branding Rules
- **Production (`app()->environment('production')`)**:
  - Primary color: **Cyan Blue** (`#06b6d4` / `Color::Cyan`)
  - Favicon: `/favicon-prod.svg`
- **Local / Non-production**:
  - Primary color: **Grayed-out Slate** (`#64748b` / `Color::Slate`)
  - Favicon: `/favicon-local.svg`
- This visual distinction lets the user immediately tell whether they are browsing local (`maths.local`) or production.

## 4. Installed Project Skills
Project-local skills are stored in `.agents/skills/` and `.gemini/skills/`:
- `ui-ux-pro-max`, `unslop`, `ui-styling`, `design-system`, `modern-web-guidance`
- `motion-design`, `gsap-core`, `gsap-timeline`, `gsap-scrolltrigger`, `gsap-plugins`, `gsap-performance`, `gsap-utils`
- `threejs-fundamentals`, `threejs-geometry`, `threejs-materials`, `threejs-lighting`, `threejs-animation`, `threejs-interaction`, `threejs-shaders`, `threejs-postprocessing`, `threejs-loaders`, `threejs-textures`, `threejs-performance`
- Plus Laravel Boost skills in `.claude/skills/` (`laravel-best-practices`, `tailwindcss-development`, `testing-best-practices`, `infer-conventions`, `deploying-to-cloud`).

## 5. Mandatory Task Completion Workflow
1. Update `changelog.md` with the new version/changes if user-facing or structural changes were made.
2. Update `MEMORY.md` if new key files, routes, models, or conventions were introduced.
3. Run `./scripts/complete-task.sh "Short task summary"` (stages, commits, pushes to `origin main`, and notifies `ntfy.sh/maths-task`).
4. **Deploy Trigger**: Whenever the user says `deploy`, run `./scripts/deploy.sh` (after ensuring `origin main` is up to date) to deploy to `sb` (`spelli@209.42.27.149` / `/home/spelli/maths`).
5. **Never** run `npm run build` locally.
