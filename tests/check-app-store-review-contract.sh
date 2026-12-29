#!/usr/bin/env bash
# Vertragstest für die Store-Review-Dry-Run-CI des Parents:
# gepinnte Tools mit SHA-256, kanonisches PHPCS-Ruleset, Lint-Check,
# Release-Artefakt + frische Instanz + sauberes Enable + app:check-code
# sowie wiederverwendbarer Workflow.
set -euo pipefail

workspace="$(cd "$(dirname "$0")/.." && pwd)"

fail() {
    echo "FEHLER: $*" >&2
    exit 1
}

require_file() {
    [[ -f "$workspace/$1" ]] || fail "Datei fehlt: $1"
}

require_exec() {
    [[ -x "$workspace/$1" ]] || fail "Skript fehlt oder ist nicht ausführbar: $1"
}

require_text() {
    grep -Fq -- "$2" "$workspace/$1" \
        || fail "'$2' fehlt in $1"
}

# --- Punkt 4: gepinnte CI-Tools mit SHA-256 ---
require_file 'config/ci-pinned-tools.tsv'
require_text 'config/ci-pinned-tools.tsv' $'tool\tversion\tplatform\turl\tsha256\tarchive'
while IFS=$'\t' read -r tool version platform url sha256 archive; do
    [[ "$tool" == "tool" ]] && continue
    [[ -n "$tool" && -n "$version" && -n "$url" && -n "$sha256" && -n "$archive" ]] \
        || fail "Unvollständige Zeile in config/ci-pinned-tools.tsv: $tool"
    [[ "$sha256" =~ ^[0-9a-f]{64}$ ]] \
        || fail "SHA-256 von $tool ist kein 64-stelliger Hex-Wert: $sha256"
    [[ "$url" == https://* ]] || fail "URL von $tool ist keine HTTPS-URL: $url"
done < "$workspace/config/ci-pinned-tools.tsv"
grep -Fqx 'nextcloud-server' <(awk -F'\t' 'NR>1 {print $1}' "$workspace/config/ci-pinned-tools.tsv") \
    || fail 'nextcloud-server fehlt in config/ci-pinned-tools.tsv'
grep -Fqx 'phpcs' <(awk -F'\t' 'NR>1 {print $1}' "$workspace/config/ci-pinned-tools.tsv") \
    || fail 'phpcs fehlt in config/ci-pinned-tools.tsv'

require_exec 'scripts/install-pinned-ci-tools'
require_text 'scripts/install-pinned-ci-tools' 'config/ci-pinned-tools.tsv'
require_text 'scripts/install-pinned-ci-tools' 'sha256sum --check'
require_text 'scripts/install-pinned-ci-tools' 'curl --fail --location'

# --- Punkt 3: kanonisches PHPCS-Ruleset + Lint-Check ---
require_file 'config/phpcs-nextcloud-apps.xml'
php -r '$x = simplexml_load_file($argv[1]); if ($x === false) { fwrite(STDERR, "Ruleset ist kein wohlgeformtes XML\n"); exit(1); }' \
    "$workspace/config/phpcs-nextcloud-apps.xml" \
    || fail 'config/phpcs-nextcloud-apps.xml ist kein wohlgeformtes XML'
require_text 'config/phpcs-nextcloud-apps.xml' 'Generic.PHP.ForbiddenFunctions'
require_text 'config/phpcs-nextcloud-apps.xml' 'Generic.PHP.DisallowShortOpenTag'

require_exec 'scripts/check-app-coding-standard'
require_text 'scripts/check-app-coding-standard' 'config/phpcs-nextcloud-apps.xml'
require_text 'scripts/check-app-coding-standard' 'install-pinned-ci-tools'
require_text 'scripts/check-app-coding-standard' 'config/workspace-repositories.tsv'

# --- Punkte 1+2+5: Store-Review-Dry-Run ---
require_exec 'scripts/check-app-store-review'
require_text 'scripts/check-app-store-review' 'Stufe 0: Secret-/Credential-Scan'
require_text 'scripts/check-app-store-review' 'PRIVATE KEY-----'
require_text 'scripts/check-app-store-review' 'appinfo/certificate.json'
require_text 'scripts/check-app-store-review' 'git -C'
require_text 'scripts/check-app-store-review' 'ls-files'
require_text 'scripts/check-app-store-review' 'build-app-store-candidate.sh'
require_text 'scripts/check-app-store-review' 'install-pinned-ci-tools'
require_text 'scripts/check-app-store-review' 'maintenance:install'
require_text 'scripts/check-app-store-review' '--database=sqlite'
require_text 'scripts/check-app-store-review' 'app:enable'
require_text 'scripts/check-app-store-review' 'app:check-code'
require_text 'scripts/check-app-store-review' 'nextcloud.log'
require_text 'scripts/check-app-store-review' 'config:system:set debug'
require_text 'scripts/check-app-store-review' '--type=bool'
require_text 'scripts/check-app-store-review' 'config:system:set loglevel'
require_text 'scripts/check-app-store-review' 'appinfo/info.xml'
require_text 'scripts/check-app-store-review' 'custom_apps'

# --- Wiederverwendbarer Workflow ---
require_file '.github/workflows/app-store-review.yml'
require_text '.github/workflows/app-store-review.yml' 'workflow_call:'
require_text '.github/workflows/app-store-review.yml' 'check-app-store-review'
require_text '.github/workflows/app-store-review.yml' 'check-app-coding-standard'

# --- Registrierung im schnellen Parent-Check ---
require_text 'scripts/check-fast' 'bash tests/check-app-store-review-contract.sh'

# --- Negative Fälle: Argumentprüfung ohne Netzwerk/DB ---
stage="$(mktemp -d)"
trap 'rm -rf "$stage"' EXIT

if "$workspace/scripts/check-app-store-review" >"$stage/out" 2>&1; then
    fail 'check-app-store-review ohne Argumente muss fehlschlagen'
fi
grep -Fq 'Verwendung:' "$stage/out" || fail 'check-app-store-review meldet ohne Argumente keine Verwendung'

if "$workspace/scripts/check-app-store-review" --app diese-app-gibt-es-nicht >"$stage/out2" 2>&1; then
    fail 'check-app-store-review mit unbekannter App muss fehlschlagen'
fi
grep -Fq 'nicht im Inventar' "$stage/out2" || fail 'Unbekannte App wird nicht mit Inventar-Hinweis abgelehnt'

if "$workspace/scripts/check-app-coding-standard" --app diese-app-gibt-es-nicht >"$stage/out3" 2>&1; then
    fail 'check-app-coding-standard mit unbekannter App muss fehlschlagen'
fi
grep -Fq 'nicht im Inventar' "$stage/out3" || fail 'Unbekannte App wird beim Lint nicht mit Inventar-Hinweis abgelehnt'

echo 'check-app-store-review-contract: OK'
