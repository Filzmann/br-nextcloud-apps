#!/usr/bin/env bash
set -euo pipefail

workspace="$(cd "$(dirname "$0")/.." && pwd)"
manifest="$workspace/config/workspace-repositories.tsv"

fail() {
    echo "UI-Consistency-Vertrag (Bedienungsbeständigkeit) verletzt: $*" >&2
    exit 1
}

require() {
    local file="$1"
    local marker="$2"
    [[ -f "$file" ]] || fail "Datei fehlt: ${file#$workspace/}"
    grep -Fq "$marker" "$file" \
        || fail "Markierung fehlt in ${file#$workspace/}: $marker"
}

# Zentrale Regel im Parent: Architekturvertrag, AGENTS.md, kanonische Skills.
require "$workspace/docs/architecture.md" '### Bedienungsbeständigkeit: „Was funktioniert, darf bleiben“'
require "$workspace/AGENTS.md" '## Bedienungsbeständigkeit'
require "$workspace/.agents/skills/work-in-nextcloud-app/SKILL.md" '### Operational stability: "What works may stay" (Bedienungsbeständigkeit)'
require "$workspace/.agents/skills/build-flz-full-suite-release/SKILL.md" 'Bedienungsregression gate'

while IFS=$'\t' read -r path kind app_id required_skills; do
    [[ "$kind" == 'app' ]] || continue
    repo="$workspace/$path"
    # Lokale verbindliche Entwickleranweisung: Bedienungsbeständigkeit in AGENTS.md.
    require "$repo/AGENTS.md" '## Bedienungsbeständigkeit'
    # Vorhandene Release-Checkliste: Bedienungsregression als Gate-Abschnitt.
    acceptance="$repo/docs/manual-acceptance.md"
    require "$acceptance" '## Bedienungsregression (Release-Gate)'
    require "$acceptance" 'Referenzstand'
    # Gate-Sektion inhaltlich tragfähig: dokumentierter Referenzstand, Statusbegriffe,
    # mindestens ein benannter Kernablauf (nicht-leere Kernablauf-Zelle).
    section="$(awk '/^## Bedienungsregression \(Release-Gate\)/{f=1;next} /^## /{f=0} f' "$acceptance")"
    [[ -n "$section" ]] || fail "Gate-Sektion leer oder nicht abgrenzbar: $path/docs/manual-acceptance.md"
    grep -Fq 'Dokumentierter Referenzstand' <<<"$section" \
        || fail "dokumentierter Referenzstand fehlt im Gate: $path/docs/manual-acceptance.md"
    grep -Fq 'nicht betroffen' <<<"$section" \
        || fail "Statusbegriff nicht betroffen fehlt im Gate: $path/docs/manual-acceptance.md"
    grep -Eq '^\| R[0-9]+ \| [^|]+ \|' <<<"$section" \
        || fail "kein benannter Kernablauf (R-Zeile mit Kernablauf) im Gate: $path/docs/manual-acceptance.md"
done < <(tail -n +2 "$manifest")

# Gemeinsame UI-Komponenten: Regel gegen unbemerktes Durchschlagen in flz_shared.
require "$workspace/flz_shared/AGENTS.md" 'Bedienungsbeständigkeit'
# Öffentliches Delivery-Gate-Dokument der Suite.
require "$workspace/flz-full-suite/docs/DELIVERY-GATE.md" '## Bedienungsregression'

# Verbindliche Regel (docs/architecture.md, UI und Accessibility, ab 2026-12-12):
# Gruppenzuweisungen in Adminbereichen sind immer Combobox/Gruppensuche (select),
# nie Freitext. Präfix-Felder (z. B. teamGroupPrefix) sind keine Gruppenreferenz.
require "$workspace/docs/architecture.md" 'Combobox/Gruppensuche'
python3 - "$workspace" "$manifest" <<'PYEOF'
import re, sys
from pathlib import Path

workspace = Path(sys.argv[1])
manifest = Path(sys.argv[2])
group_name = re.compile(r'(group_?id|groups|role_(?:member|chair|deputy))', re.IGNORECASE)
input_tag = re.compile(r'<input\b[^>]*>', re.IGNORECASE | re.DOTALL)
text_type = re.compile(r'type\s*=\s*["\']text["\']', re.IGNORECASE)

violations = []
for line in manifest.read_text(encoding='utf-8').splitlines()[1:]:
    parts = line.split('\t')
    if len(parts) < 3 or parts[1] != 'app':
        continue
    templates = workspace / parts[0] / 'templates'
    if not templates.is_dir():
        continue
    for file in sorted(templates.rglob('*.php')):
        source = file.read_text(encoding='utf-8')
        for tag in input_tag.findall(source):
            if not text_type.search(tag):
                continue
            if group_name.search(tag):
                violations.append(f'{file.relative_to(workspace)}: {tag.strip()[:120]}')
if violations:
    for v in violations:
        print('Gruppenzuweisung als Freitext verboten (Combobox/Gruppensuche Pflicht): ' + v, file=sys.stderr)
    sys.exit(1)
PYEOF

echo 'UI-Consistency-Vertrag (Bedienungsbeständigkeit): OK'
