# Project Memory (`maths`)

Read this file at the start of every task so you have immediate context without scanning the entire repository. Update this file whenever you add major features, routes, models, Filament resources, or architectural changes.

## 1. Tech Stack & Environment
- **Framework**: Laravel `^13.17` on PHP `8.4`
- **Admin / Portal**: Filament `^5.0` (`PortalPanelProvider` at `app/Providers/Filament/PortalPanelProvider.php`, path `/portal`)
- **Frontend**: Blade + Tailwind CSS v4 (`@tailwindcss/vite` + Vite 8). **NEVER run `npm run build` / `vite build`** (user rule). Use `npm run dev` or inline/CDN/Blade-safe styles when needed.
- **Database**: MySQL (`DB_DATABASE=maths`, `127.0.0.1:3306`, user `root`, empty password)
- **Local Domain**: `https://maths.local` (MAMP Apache vhost in `/Applications/MAMP/conf/apache/extra/httpd-vhosts.conf`, SSL certs in `/Applications/MAMP/conf/apache/ssl/maths*`)
- **Laravel Boost**: Installed (`laravel/boost` v2.11).

## 2. Key Files & Directories
- `app/Services/ChangelogService.php` — Parses `changelog.md` to extract the latest version (`vX.Y.Z`) and structured release timeline entries.
- `app/Providers/Filament/PortalPanelProvider.php` — Configures the `/portal` Filament panel: environment-aware primary color (`Color::Cyan` in production, `Color::Slate` in local), custom **M** brand logo + version pill, environment-aware favicon, and `Changelog` page.
- `app/Filament/Pages/Changelog.php` & `resources/views/filament/pages/changelog.blade.php` — Version Timeline page inside Filament `/portal`.
- `resources/views/components/brand-logo.blade.php` — Reusable **M** brand logo + interactive version pill component (opens Version Timeline modal and links to `/changelog`).
- `resources/views/components/version-timeline-modal.blade.php` — Reusable modal displaying the parsed `changelog.md` timeline.
- `resources/views/changelog.blade.php` — Dedicated public `/changelog` timeline page.
- `resources/views/welcome.blade.php` — Main landing page featuring the **M** brand logo, version pill, and environment indicator.
- `public/favicon-prod.svg` & `public/favicon-local.svg` — Environment-specific **M** favicons (Cyan Blue for production, Grayed-out Slate for local).
- `changelog.md` — Single source of truth for app version & release history.
- `scripts/complete-task.sh` — Task completion script: commits/pushes to `origin main` and sends a notification to `https://ntfy.sh/maths-task`.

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
4. **Never** run `npm run build`.
