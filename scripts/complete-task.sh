#!/usr/bin/env bash
set -euo pipefail

SUMMARY="${1:-Task completed}"
TITLE="${2:-maths.local: Task Completed}"
NTFY_CHANNEL="maths-task"

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

# Stage and commit if there are any uncommitted changes
if [[ -n "$(git status --porcelain)" ]]; then
    git add -A
    git commit -m "$SUMMARY"
fi

# Push to origin main
git push origin main

# Send ntfy.sh notification
curl -fsS -o /dev/null \
    -H "Title: $TITLE" \
    -H "Tags: white_check_mark,rocket" \
    -d "$SUMMARY" \
    "https://ntfy.sh/${NTFY_CHANNEL}"

echo "Pushed to origin main and notified https://ntfy.sh/${NTFY_CHANNEL}"
