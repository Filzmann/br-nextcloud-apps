#!/usr/bin/env bash
# Workspace-weiter Lauf: manuelle Abnahmefälle aus docs/manual-acceptance.md
# automatisiert per DDEV abnehmen. Pro App: tests/acceptance-ddev.cases.sh mit handle_case().
set -u
HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
WS="$(dirname "$HERE")"
# shellcheck source=assets/acceptance-ddev-lib.sh
source "$HERE/assets/acceptance-ddev-lib.sh"

APPS=("$@")
if [ ${#APPS[@]} -eq 0 ]; then
    mapfile -t APPS < <(awk -F'\t' '$2=="app"{print $1}' "$WS/config/workspace-repositories.tsv")
fi

OVERALL=0
for app in "${APPS[@]}"; do
    APP="$app"
    DOC="$WS/$app/docs/manual-acceptance.md"
    CASES="$WS/$app/tests/acceptance-ddev.cases.sh"
    echo "=== $app ==="
    if [ ! -f "$DOC" ]; then echo "  keine docs/manual-acceptance.md – übersprungen"; continue; fi
    if [ ! -f "$CASES" ]; then echo "  kein tests/acceptance-ddev.cases.sh – alle Fälle manuell"; fi
    acc_reset
    ADMIN_JAR="$(mktemp)"; USER_JAR="$(mktemp)"
    acc_ensure_user flz-accept-admin 'FlzAccept1!Admin' --admin
    acc_ensure_user flz-accept-user 'FlzAccept1!User'
    acc_login flz-accept-admin 'FlzAccept1!Admin' "$ADMIN_JAR" || { echo "  Login admin fehlgeschlagen"; OVERALL=1; continue; }
    acc_login flz-accept-user 'FlzAccept1!User' "$USER_JAR" || { echo "  Login user fehlgeschlagen"; OVERALL=1; continue; }
    if [ -f "$CASES" ]; then
        # shellcheck source=/dev/null
        source "$CASES"
        while IFS= read -r id; do
            [ -n "$id" ] || continue
            acc_ensure_row_groups "$(grep -E "^\\| ${id}( \\| |$)" "$DOC" | head -1)"
            if declare -F handle_case >/dev/null; then
                ACC_MANUAL_REASON=''
                handle_case "$id" "$DOC" "$ADMIN_JAR" "$USER_JAR"
                rc=$?
            else
                ACC_MANUAL_REASON='kein app-spezifischer Handler'
                rc=2
            fi
            case $rc in
                0) ;;
                2) acc_manual "$id" "${ACC_MANUAL_REASON:-manuell}" ;;
                *) acc_fail "$id" "Handler-Rückgabe $rc" ;;
            esac
        done < <(acc_doc_ids "$DOC")
    else
        while IFS= read -r id; do acc_manual "$id" 'kein Handler'; done < <(acc_doc_ids "$DOC")
    fi
    acc_summary "$app"
    [ "$ACC_FAIL" -gt 0 ] && OVERALL=1
    rm -f "$ADMIN_JAR" "$USER_JAR"
    acc_cleanup_users
done
exit $OVERALL
