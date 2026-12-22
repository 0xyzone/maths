#!/usr/bin/env bash
set -euo pipefail

# ==============================================================================
# Maths Production Smart Deploy Script
# Connects via SSH alias `sb` (or falls back to `spelli@209.42.27.149`),
# activates the `maths` shell alias (Node 24 + /home/spelli/maths), pulls
# `main`, inspects changed files between OLD_HEAD and NEW_HEAD, and runs only
# the required Composer, migration, and Vite build steps, finishing with
# `optimize:clear` and `optimize`.
#
# Exit codes:
#   0 = Deployed successfully (or already up to date)
#   1 = Deployment command error
#   2 = SSH key authentication not configured on this device
#
# Usage:
#   ./scripts/deploy.sh               # Auto-detect required steps from git diff
#   ./scripts/deploy.sh --with-build  # Force npm run build on server
#   ./scripts/deploy.sh --skip-build  # Skip npm run build even if UI changed
# ==============================================================================

FALLBACK_SSH_TARGET="spelli@209.42.27.149"
BRANCH="${DEPLOY_BRANCH:-main}"
NTFY_CHANNEL="maths-task"

FORCE_BUILD=false
SKIP_BUILD=false

for arg in "$@"; do
    case "$arg" in
        --with-build) FORCE_BUILD=true ;;
        --skip-build) SKIP_BUILD=true ;;
        -h|--help)
            sed -n '3,21p' "$0"
            exit 0
            ;;
        *)
            echo "Unknown option: $arg" >&2
            exit 1
            ;;
    esac
done

info()  { printf "\033[1;34m[deploy]\033[0m %s\n" "$*"; }
ok()    { printf "\033[1;32m[  ok  ]\033[0m %s\n" "$*"; }
warn()  { printf "\033[1;33m[ warn ]\033[0m %s\n" "$*"; }

# Resolve SSH target: env override -> ~/.ssh/config `sb` alias -> direct user@ip
if [ -n "${DEPLOY_SSH_HOST:-}" ]; then
    SSH_HOST="$DEPLOY_SSH_HOST"
else
    RESOLVED_HOST=$(ssh -G sb 2>/dev/null | awk '/^hostname /{print $2; exit}' || true)
    if [ -n "$RESOLVED_HOST" ] && [ "$RESOLVED_HOST" != "sb" ]; then
        SSH_HOST="sb"
    else
        SSH_HOST="$FALLBACK_SSH_TARGET"
    fi
fi

# Verify non-interactive SSH key auth before running deploy
if ! ssh -o BatchMode=yes -o ConnectTimeout=8 "$SSH_HOST" true 2>/dev/null; then
    warn "SSH key authentication failed for '${SSH_HOST}' on this device."
    echo ""
    echo "To enable automatic deployment from this device:"
    echo "  1. If you don't have an SSH key yet, generate one:"
    echo "       ssh-keygen -t ed25519"
    echo "  2. Authorize your public key on the server:"
    echo "       ssh-copy-id ${FALLBACK_SSH_TARGET}"
    echo "  3. Optionally add this to ~/.ssh/config:"
    echo "       Host sb"
    echo "           HostName 209.42.27.149"
    echo "           User spelli"
    echo ""
    exit 2
fi

info "Activating live WebSocket maintenance wall on ${SSH_HOST}..."
ssh -o BatchMode=yes -o ConnectTimeout=10 "$SSH_HOST" bash -s <<'EOF' || true
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc || true
maths || cd /home/spelli/maths
php artisan deploy:maintenance on --message="Deploying a new update to maths. Please wait..." || true
EOF

info "Connecting to ${SSH_HOST} (alias: maths, branch: ${BRANCH})..."

REMOTE_META=$(ssh -o BatchMode=yes -o ConnectTimeout=15 "$SSH_HOST" bash -s -- "$BRANCH" <<'EOF'
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc || true
maths || cd /home/spelli/maths
set -euo pipefail

BRANCH="$1"
OLD_HEAD=$(git rev-parse HEAD)
git fetch origin "$BRANCH" --quiet
NEW_HEAD=$(git rev-parse "origin/$BRANCH")

if [ "$OLD_HEAD" != "$NEW_HEAD" ]; then
    git pull --ff-only origin "$BRANCH"
    CHANGED_FILES=$(git diff --name-only "$OLD_HEAD" "$NEW_HEAD")
else
    CHANGED_FILES=""
fi

echo "OLD_HEAD=$OLD_HEAD"
echo "NEW_HEAD=$NEW_HEAD"
echo "---CHANGED_FILES_START---"
printf "%s\n" "$CHANGED_FILES"
echo "---CHANGED_FILES_END---"
EOF
)

OLD_HEAD=$(printf "%s\n" "$REMOTE_META" | awk -F= '/^OLD_HEAD=/{print $2}')
NEW_HEAD=$(printf "%s\n" "$REMOTE_META" | awk -F= '/^NEW_HEAD=/{print $2}')
CHANGED_FILES=$(printf "%s\n" "$REMOTE_META" | sed -n '/^---CHANGED_FILES_START---$/,/^---CHANGED_FILES_END---$/{//!p;}' | sed '/^$/d')

if [ "$OLD_HEAD" = "$NEW_HEAD" ]; then
    ssh -o BatchMode=yes -o ConnectTimeout=10 "$SSH_HOST" bash -s <<'EOF' || true
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc || true
maths || cd /home/spelli/maths
php artisan deploy:maintenance off || true
EOF
    ok "Server already up to date at ${NEW_HEAD:0:7}."
    exit 0
else
    ok "Pulled ${OLD_HEAD:0:7} -> ${NEW_HEAD:0:7}"
fi

# Detect required steps from changed files
NEED_COMPOSER=false
NEED_FILAMENT_ASSETS=false
NEED_MIGRATE=false
NEED_NPM_INSTALL=false
NEED_VITE_BUILD=false

if [ -n "$CHANGED_FILES" ]; then
    if printf "%s\n" "$CHANGED_FILES" | grep -qE '^composer\.(json|lock)$'; then
        NEED_COMPOSER=true
        if printf "%s\n" "$CHANGED_FILES" | grep -qE '^composer\.lock$'; then
            NEED_FILAMENT_ASSETS=true
        fi
    fi

    if printf "%s\n" "$CHANGED_FILES" | grep -qE '^database/migrations/'; then
        NEED_MIGRATE=true
    fi

    if printf "%s\n" "$CHANGED_FILES" | grep -qE '^package(-lock)?\.json$'; then
        NEED_NPM_INSTALL=true
        NEED_VITE_BUILD=true
    fi

    if printf "%s\n" "$CHANGED_FILES" | grep -qE '^(resources/(css|js|views)/|app/(Filament|Livewire)/|vite\.config\.|postcss\.config\.|tailwind\.config\.)'; then
        NEED_VITE_BUILD=true
    fi
fi

if [ "$FORCE_BUILD" = true ]; then
    NEED_VITE_BUILD=true
fi
if [ "$SKIP_BUILD" = true ]; then
    NEED_VITE_BUILD=false
fi

info "Executing required server tasks..."
ssh -o BatchMode=yes "$SSH_HOST" bash -s -- \
    "$NEED_COMPOSER" \
    "$NEED_FILAMENT_ASSETS" \
    "$NEED_MIGRATE" \
    "$NEED_NPM_INSTALL" \
    "$NEED_VITE_BUILD" <<'EOF'
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc || true
maths || cd /home/spelli/maths
set -euo pipefail

NEED_COMPOSER="$1"
NEED_FILAMENT_ASSETS="$2"
NEED_MIGRATE="$3"
NEED_NPM_INSTALL="$4"
NEED_VITE_BUILD="$5"

if [ "$NEED_COMPOSER" = "true" ]; then
    echo "-> composer install --no-dev --optimize-autoloader"
    composer install --no-dev --optimize-autoloader --no-interaction
else
    echo "-> [skip] composer unchanged"
fi

if [ "$NEED_FILAMENT_ASSETS" = "true" ]; then
    echo "-> php artisan filament:assets"
    php artisan filament:assets --no-interaction
fi

if [ "$NEED_MIGRATE" = "true" ]; then
    echo "-> php artisan migrate --force"
    php artisan migrate --force --no-interaction
else
    echo "-> [skip] no migration changes"
fi

if [ "$NEED_NPM_INSTALL" = "true" ]; then
    echo "-> npm ci"
    npm ci --no-audit --no-fund
fi

if [ "$NEED_VITE_BUILD" = "true" ]; then
    echo "-> npm run build"
    npm run build
else
    echo "-> [skip] no frontend/asset changes"
fi

if [ ! -L public/storage ]; then
    echo "-> php artisan storage:link"
    php artisan storage:link --no-interaction || true
fi

echo "-> php artisan optimize:clear"
php artisan optimize:clear

echo "-> php artisan optimize"
php artisan optimize

echo "-> ensuring Reverb is running"
./scripts/run_reverb.sh || true

echo "-> php artisan deploy:maintenance off"
php artisan deploy:maintenance off || true
EOF

curl -fsS -o /dev/null \
    -H "Title: maths Production Deployed" \
    -H "Tags: rocket,white_check_mark" \
    -d "Deployed ${OLD_HEAD:0:7} -> ${NEW_HEAD:0:7} to ${SSH_HOST} (/home/spelli/maths)" \
    "https://ntfy.sh/${NTFY_CHANNEL}" || true

ok "Deployment complete! (${NEW_HEAD:0:7})"
