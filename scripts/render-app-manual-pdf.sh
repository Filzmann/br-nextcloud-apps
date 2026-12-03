#!/usr/bin/env bash
# Rendert das App-Handbuch (docs/manual/HANDBUCH.md + Screenshots) nach PDF.
# Gemäß docs/contracts/app-manual-v1.md: pandoc + lualatex mit dem Template
# scripts/assets/manual-template.tex. Ruft vorher check-app-manuals auf;
# unvollständige Handbücher (z. B. fehlende Screenshots) werden abgelehnt.
set -euo pipefail

self_dir="$(cd "$(dirname "$0")" && pwd)"
workspace="$(cd "$self_dir/.." && pwd)"
app=""
output=""

while (( $# > 0 )); do
    case "$1" in
        --workspace) workspace="$(cd "${2:?--workspace braucht einen Wert}" && pwd)"; shift 2 ;;
        --app) app="${2:?--app braucht einen Wert}"; shift 2 ;;
        --output) output="${2:?--output braucht einen Wert}"; shift 2 ;;
        --help|-h)
            echo 'Verwendung: render-app-manual-pdf.sh --app <app-id> --output <pdf> [--workspace <root>]' >&2
            exit 0 ;;
        *) echo "Unbekannte Option: $1" >&2; exit 2 ;;
    esac
done

if [[ -z "$app" || -z "$output" ]]; then
    echo 'Verwendung: render-app-manual-pdf.sh --app <app-id> --output <pdf> [--workspace <root>]' >&2
    exit 2
fi

for tool in pandoc lualatex; do
    if ! command -v "$tool" >/dev/null 2>&1; then
        echo "Erforderliches Werkzeug fehlt fuer den Handbuch-Export: $tool (siehe docs/contracts/app-manual-v1.md, Build-Voraussetzungen)" >&2
        exit 1
    fi
done

# --app darf App-ID oder Repository-Pfad sein (path != app_id ist zulaessig, z. B. flzroom/flzrooms)
app_repo="$app"
if [[ -f "$workspace/config/workspace-repositories.tsv" ]]; then
    while IFS=$'\t' read -r manifest_path manifest_kind manifest_app_id manifest_skills; do
        [[ "$manifest_kind" == "app" ]] || continue
        if [[ "$manifest_app_id" == "$app" ]]; then app_repo="$manifest_path"; break; fi
        if [[ "$manifest_path" == "$app" ]]; then app_repo="$manifest_path"; break; fi
    done < "$workspace/config/workspace-repositories.tsv"
fi
repo="$workspace/$app_repo"
manual_rel='docs/manual/HANDBUCH.md'
manifest_rel='docs/manual/screenshots.tsv'
if [[ ! -f "$repo/$manual_rel" ]]; then
    echo "Handbuchquelle fehlt: $repo/$manual_rel" >&2
    exit 1
fi

# Vollständigkeit vor dem Rendern sicherstellen (fehlende Screenshots blockieren).
"$self_dir/check-app-manuals" --workspace "$workspace" --app "$app"

app_name="$(php -r '$x = simplexml_load_file($argv[1]); echo trim((string)($x->name ?? ""));' "$repo/appinfo/info.xml" 2>/dev/null || true)"
[[ -n "$app_name" ]] || app_name="$app"
title="Handbuch: $app_name"

work="$(mktemp -d)"
cleanup() { rm -rf "$work"; }
trap cleanup EXIT

cp "$repo/$manual_rel" "$work/HANDBUCH.md"
# Unicode-Typografie auf ASCII mappen: Minimale TeX-Installationen (ohne
# fontspec) können –, —, „, “ usw. nicht als Literal setzen; -- ligiert in
# LuaTeX nicht zuverlässig zu U+2013. Einfache Bindestriche sind für das
# Handbuch (einfache Sprache) ausreichend.
sed -i -e 's/–/-/g' -e 's/—/-/g' -e 's/„/"/g' -e 's/[“”]/"/g' \
    -e "s/[‘’]/'/g" "$work/HANDBUCH.md"
# Nur die im Manifest deklarierten Screenshots kopieren (Pfadstruktur erhalten).
tail -n +2 "$repo/$manifest_rel" | while IFS=$'\t' read -r id kategorie zielgruppe datei beschreibung synth; do
    [[ -n "${datei:-}" ]] || continue
    mkdir -p "$work/$(dirname "$datei")"
    cp "$repo/docs/manual/$datei" "$work/$datei"
done

mkdir -p "$(dirname "$output")"
(cd "$work" && pandoc HANDBUCH.md \
    --from=markdown-smart \
    --template="$self_dir/assets/manual-template.tex" \
    --pdf-engine=lualatex \
    --metadata title="$title" \
    -o "$output")

if [[ ! -s "$output" ]] || [[ "$(head -c 5 "$output")" != '%PDF-' ]]; then
    echo "Gerendertes Handbuch ist kein gültiges PDF: $output" >&2
    exit 1
fi
echo "Handbuch-PDF: $output"
