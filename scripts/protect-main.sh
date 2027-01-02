#!/usr/bin/env bash
# Schützt main in einem GitHub-Repo des Workspace (öffentliche Repos).
#
# Regeln: Pull-Request-Pflicht ohne Review-Anforderung (Einzelentwickler),
# Status-Checks müssen grün sein (strict), Force-Push und Löschen verboten.
# Deployment-Jobs (laufen nur auf main) duerfen nicht als required contexts
# konfiguriert werden — sonst blocken sie PRs dauerhaft.
#
# Aufruf: scripts/protect-main.sh <owner>/<repo> [app-id]
#   ohne app-id werden nur PR-Pflicht + Force-Push-/Löschschutz gesetzt
#   (z. B. flz_shared, flz-full-suite ohne CI).
# Voraussetzung: gh-CLI authentifiziert mit Admin-Recht auf dem Repo.
set -euo pipefail

REPO="${1:?Usage: protect-main.sh <owner>/<repo> [app-id]}"
APP_ID="${2:-}"

CONTEXTS=()
if [ -n "$APP_ID" ]; then
    CONTEXTS+=(
        "PHP 8.3"
        "PHP 8.5"
        "JavaScript"
        "GitGuardian Security Checks"
        "Store-Review Dry-Run / Store-Review Dry-Run (${APP_ID})"
    )
fi
# Ohne app-id (Library/Doku-Repos ohne CI-Workflows) keine required contexts —
# ein nie laufender Check wuerde PRs dauerhaft blocken.

CONTEXTS_JSON=$(printf '%s\n' "${CONTEXTS[@]}" | python3 -c 'import json,sys; print(json.dumps([l.strip() for l in sys.stdin if l.strip()]))')

PAYLOAD=$(python3 -c '
import json, sys
contexts = json.loads(sys.argv[1])
print(json.dumps({
    "required_status_checks": {"strict": True, "contexts": contexts},
    "enforce_admins": False,
    "required_pull_request_reviews": {
        "dismiss_stale_reviews": True,
        "require_code_owner_reviews": False,
        "required_approving_review_count": 0,
    },
    "restrictions": None,
    "allow_force_pushes": False,
    "allow_deletions": False,
    "required_linear_history": False,
}))
' "$CONTEXTS_JSON")

printf '%s' "$PAYLOAD" | gh api -X PUT "repos/${REPO}/branches/main/protection" --input - > /dev/null
echo "main geschützt: ${REPO} (checks: ${CONTEXTS_JSON})"
