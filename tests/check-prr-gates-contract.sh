#!/usr/bin/env bash
# Vertragstest für die zentralen Public-Repository-Readiness-Gates (PRR) des
# Parents: Asset-Reference-Contract (PRR-02, in check-fast verankert) sowie
# L10n-Gate (PRR-01) und Public-Docs-Hygiene (PRR-03) als Skripte mit Befundausgabe.
set -euo pipefail

workspace="$(cd "$(dirname "$0")/.." && pwd)"

fail() {
    echo "FEHLER: $*" >&2
    exit 1
}

require_exec() {
    [[ -x "$workspace/$1" ]] || fail "Skript fehlt oder ist nicht ausführbar: $1"
}

require_text() {
    grep -Fq -- "$2" "$workspace/$1" \
        || fail "'$2' fehlt in $1"
}

# --- PRR-02: Asset-Reference-Contract zentral, in check-fast verankert ---
require_exec 'scripts/check-asset-references'
require_text 'scripts/check-asset-references' 'add(Script|Style)'
require_text 'scripts/check-asset-references' 'workspace-repositories.tsv'
require_text 'scripts/check-fast' 'bash scripts/check-asset-references'

# --- PRR-01: L10n-Gate (node --check + JSON/JS-Konsistenz) ---
require_exec 'scripts/check-l10n-catalogs'
require_text 'scripts/check-l10n-catalogs' 'node --check'
require_text 'scripts/check-l10n-catalogs' 'OC.L10N.register'
require_text 'scripts/check-l10n-catalogs' 'workspace-repositories.tsv'

# --- PRR-03: Public-Docs-Hygiene (Markdown-Links + /home/-Scan) ---
require_exec 'scripts/check-public-docs-hygiene'
require_text 'scripts/check-public-docs-hygiene' '/home/'
require_text 'scripts/check-public-docs-hygiene' 'DEAD LINK'
require_text 'scripts/check-public-docs-hygiene' 'workspace-repositories.tsv'

# --- PRR-04: Versionskonsistenz-Gate (WARN-only, Abweichungen sichtbar) ---
require_exec 'scripts/check-version-consistency'
require_text 'scripts/check-version-consistency' 'info.xml'
require_text 'scripts/check-version-consistency' 'CHANGELOG'
require_text 'scripts/check-version-consistency' 'WARN:'
require_text 'scripts/check-fast' 'bash scripts/check-version-consistency'

# --- Migration-ohne-Versions-Bump-Gate (Learning 2026-12-23) ---
require_exec 'scripts/check-migration-bumps'
require_text 'scripts/check-migration-bumps' 'appinfo/info.xml'
require_text 'scripts/check-migration-bumps' 'lib/Migration'
require_text 'scripts/check-migration-bumps' 'WARN:'
require_text 'scripts/check-fast' 'bash scripts/check-migration-bumps'

# --- Registrierung im schnellen Parent-Check ---
require_text 'scripts/check-fast' 'bash tests/check-prr-gates-contract.sh'

echo 'check-prr-gates-contract: OK'
