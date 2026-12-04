#!/usr/bin/env bash
set -euo pipefail

workspace="$(cd "$(dirname "$0")/.." && pwd)"
cd "$workspace"

decision='docs/architecture-decisions/0004-app-local-temporary-admin-full-access.md'

test -f "$decision"

for required in \
    'Kategorie C' \
    'pro Admin und App' \
    '24 Stunden' \
    'standardmäßig aus' \
    'fehlende oder abgelaufene Freigabe' \
    'PersonalDataProvider' \
    'PermissionProvider'; do
    grep -Fq "$required" "$decision" || {
        echo "Admin-Vollzugriffsvertrag fehlt in $decision: $required" >&2
        exit 1
    }
done

grep -Fq '0004-app-local-temporary-admin-full-access.md' AGENTS.md
grep -Fq 'check-app-local-admin-full-access-contract.sh' scripts/check-fast

# Duplikationsschutz (Amendment 2026-12-04): Die Vertragsklassen des
# Admin-Vollzugriffs liegen zentral in flz_shared 0.4.0 (Kategorie A,
# Modul AdminAccess). App-lokale Kopien unter lib/ (außerhalb des
# namespace-isolierten Vendor-Bundles) sind unzulässig; Apps mit
# full-access-Routen müssen das Vendor-Bundle in der DI registrieren.
manifest="$workspace/config/workspace-repositories.tsv"
while IFS=$'\t' read -r path kind app_id required_skills; do
    [[ "$path" == 'path' ]] && continue
    [[ "$kind" == 'app' ]] || continue
    repo="$workspace/$path"
    [[ -d "$repo" ]] || continue
    while IFS= read -r file; do
        case "$file" in
            */Vendor/*) continue ;;
        esac
        [[ -f "$repo/$file" ]] || continue
        # Erlaubt: dünner Controller-Adapter (extends Vendor-AdminAccess-Controller).
        # Verboten: eigene Service-/Checker-/Exception-/Repository-Vertragsklassen.
        if grep -qE '(class|interface) TemporaryAdminAccess(Service|Checker|DeniedException|Repository)' "$repo/$file"; then
            echo "Unzulässige app-lokale TemporaryAdminAccess-Vertragsklasse in $path/$file — der Vertrag liegt zentral in flz_shared (AdminAccess 0.4.0); bitte auf das Vendor-Bundle migrieren." >&2
            exit 1
        fi
        if grep -qE 'class TemporaryAdminAccessController' "$repo/$file" \
            && ! grep -Fq 'Vendor\Filzmann\Shared\AdminAccess' "$repo/$file"; then
            echo "Unzulässiger app-lokaler TemporaryAdminAccessController in $path/$file ohne Vendor-AdminAccess-Erweiterung." >&2
            exit 1
        fi
    done < <(git -C "$repo" ls-files 'lib/*.php' 2>/dev/null)
    if grep -q 'full-access' "$repo/appinfo/routes.php" 2>/dev/null; then
        grep -Fq 'Vendor\Filzmann\Shared\AdminAccess' "$repo/lib/AppInfo/Application.php" || {
            echo "App $path nutzt full-access-Routen, registriert aber nicht das flz_shared AdminAccess-Bundle in lib/AppInfo/Application.php." >&2
            exit 1
        }
    fi
done < "$manifest"

echo 'App-lokaler Admin-Vollzugriffsvertrag: OK'
