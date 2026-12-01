#!/usr/bin/env bash
# Vertragstest für den App-Handbuch-Vertrag (docs/contracts/app-manual-v1.md):
# check-app-manuals und render-app-manual-pdf.sh gegen synthetische Fixture-
# Apps sowie die Wiring-Nachweise in Release-Builder, Delivery-Gate und
# check-fast.
set -euo pipefail

workspace="$(cd "$(dirname "$0")/.." && pwd)"
checker="$workspace/scripts/check-app-manuals"
renderer="$workspace/scripts/render-app-manual-pdf.sh"
contract="$workspace/docs/contracts/app-manual-v1.md"
template="$workspace/scripts/assets/manual-template.tex"

temporary="$(mktemp -d)"
cleanup() { rm -rf "$temporary"; }
trap cleanup EXIT

fixture="$temporary/ws"
mkdir -p "$fixture/config"
printf 'path\tkind\tapp_id\trequired_skills\n.\tparent\t-\t-\ndemoapp\tapp\tdemoapp\t-\nbrokenapp\tapp\tbrokenapp\t-\n' \
    > "$fixture/config/workspace-repositories.tsv"

# 1x1-PNG als synthetischer Screenshot-Fixture-Inhalt.
echo 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==' \
    | base64 -d > "$temporary/tiny.png"

# --- Vollständige Fixture-App ---
demo="$fixture/demoapp"
mkdir -p "$demo/docs/manual/screenshots" "$demo/appinfo"
printf '<info><id>demoapp</id><name>Demo-App</name></info>\n' > "$demo/appinfo/info.xml"
cat > "$demo/docs/manual/HANDBUCH.md" <<'EOF'
# Demo-App

## Für Anwenderinnen und Anwender

So bedienen Sie die App. ![Hauptansicht](screenshots/hauptansicht.png) ![Bedienung](screenshots/bedienung.png)

## Für Administratorinnen und Administratoren

So richten Sie die App ein. ![Admin-Bereich](screenshots/admin.png)

Alle Screenshots zeigen ausschließlich synthetische Demo-Daten.
EOF
printf 'id\tkategorie\tzielgruppe\tdatei\tbeschreibung\tsynthetische_daten\n' > "$demo/docs/manual/screenshots.tsv"
printf 'hauptansicht\thauptansicht\tnutzer\tscreenshots/hauptansicht.png\tHauptansicht mit Demo-Daten\tja\n' >> "$demo/docs/manual/screenshots.tsv"
printf 'bedienung\tbedienung\tnutzer\tscreenshots/bedienung.png\tKernaktion mit Demo-Daten\tja\n' >> "$demo/docs/manual/screenshots.tsv"
printf 'admin\tadmin\tadmin\tscreenshots/admin.png\tAdmin-Einstellungen\tja\n' >> "$demo/docs/manual/screenshots.tsv"
cp "$temporary/tiny.png" "$demo/docs/manual/screenshots/hauptansicht.png"
cp "$temporary/tiny.png" "$demo/docs/manual/screenshots/bedienung.png"
cp "$temporary/tiny.png" "$demo/docs/manual/screenshots/admin.png"

# --- App mit Lücken und Verletzungen ---
broken="$fixture/brokenapp"
mkdir -p "$broken/docs/manual/screenshots" "$broken/appinfo"
printf '<info><id>brokenapp</id><name>Broken-App</name></info>\n' > "$broken/appinfo/info.xml"
cat > "$broken/docs/manual/HANDBUCH.md" <<'EOF'
# Broken-App

## Für Anwenderinnen und Anwender

Text. ![Hauptansicht](screenshots/hauptansicht.png) ![Extra](screenshots/extra.png)

Alle Screenshots zeigen ausschließlich synthetische Demo-Daten.
EOF
printf 'id\tkategorie\tzielgruppe\tdatei\tbeschreibung\tsynthetische_daten\n' > "$broken/docs/manual/screenshots.tsv"
printf 'hauptansicht\thauptansicht\tnutzer\tscreenshots/hauptansicht.png\tHauptansicht\tja\n' >> "$broken/docs/manual/screenshots.tsv"
printf 'bedienung\tbedienung\tnutzer\tscreenshots/bedienung.png\tKernaktion\tja\n' >> "$broken/docs/manual/screenshots.tsv"
printf 'real\tadmin\tadmin\tscreenshots/real.png\tAdmin mit echten Daten\tnein\n' >> "$broken/docs/manual/screenshots.tsv"
cp "$temporary/tiny.png" "$broken/docs/manual/screenshots/hauptansicht.png"
# bedienung.png und real.png fehlen absichtlich; extra.png ist nicht deklariert.

fail() { echo "App-Handbuch-Vertragstest fehlgeschlagen: $*" >&2; exit 1; }

# 1) Vollständige App besteht den Check.
"$checker" --workspace "$fixture" --app demoapp >"$temporary/demo.out" 2>&1 \
    || fail 'demoapp wurde fälschlich abgelehnt'
grep -q 'Handbuch-Vertrag erfüllt.' "$temporary/demo.out" || fail 'demoapp-Report enthält keine Erfolgsmeldung'

# 2) App mit Lücken wird abgelehnt und nennt jeden Befund.
if "$checker" --workspace "$fixture" --app brokenapp >"$temporary/broken.out" 2>&1; then
    fail 'brokenapp wurde fälschlich akzeptiert'
fi
for expected in \
    "FEHLT Abschnitt '## Für Administratorinnen und Administratoren'" \
    'FEHLT Screenshot' \
    'bedienung.png' \
    'real.png' \
    "synthetische_daten='nein'" \
    'extra.png' \
    'FEHLT mindestens ein admin-Screenshot-Verweis'; do
    grep -Fq -- "$expected" "$temporary/broken.out" || fail "brokenapp-Report nennt nicht: $expected"
done

# 3) Gesamtlauf über alle Apps: exit 1, Zusammenfassung zählt beide Apps.
if "$checker" --workspace "$fixture" >"$temporary/all.out" 2>&1; then
    fail 'Gesamtlauf wurde trotz Lücken akzeptiert'
fi
grep -q 'Apps geprüft: 2' "$temporary/all.out" || fail 'Zusammenfassung zählt nicht beide Apps'

# 4) Unbekannte App wird mit Exit 2 abgewiesen.
if "$checker" --workspace "$fixture" --app unknownapp >/dev/null 2>&1; then
    fail 'unbekannte App wurde akzeptiert'
else
    status=$?
    (( status == 2 )) || fail "unbekannte App lieferte Exit $status statt 2"
fi

# 5) PDF-Render (nur wenn pandoc+lualatex vorhanden; sonst explizit melden).
if command -v pandoc >/dev/null 2>&1 && command -v lualatex >/dev/null 2>&1; then
    "$renderer" --workspace "$fixture" --app demoapp --output "$temporary/demoapp.pdf" >"$temporary/render.out" 2>&1 \
        || { cat "$temporary/render.out" >&2; fail 'Render der vollständigen App schlug fehl'; }
    [[ -s "$temporary/demoapp.pdf" && "$(head -c 5 "$temporary/demoapp.pdf")" == '%PDF-' ]] \
        || fail 'Render-Ausgabe ist kein gültiges PDF'
    if "$renderer" --workspace "$fixture" --app brokenapp --output "$temporary/broken.pdf" >/dev/null 2>&1; then
        fail 'Render einer unvollständigen App wurde nicht abgelehnt'
    fi
else
    echo 'Hinweis: pandoc/lualatex nicht installiert – PDF-Render-Subtest ÜBERSPRUNGEN (Release-Builder weisen dann selbst ab).'
fi

# 6) Wiring-Nachweise.
for script in \
    "$workspace/scripts/build-flz-full-suite-release.sh" \
    "$workspace/scripts/build-app-store-candidate.sh" \
    "$workspace/scripts/verify-flz-full-suite-delivery.sh"; do
    grep -Fq 'check-app-manuals' "$script" || fail "$(basename "$script") ruft check-app-manuals nicht auf"
done
for script in \
    "$workspace/scripts/build-flz-full-suite-release.sh" \
    "$workspace/scripts/build-app-store-candidate.sh"; do
    grep -Fq 'render-app-manual-pdf.sh' "$script" || fail "$(basename "$script") rendert das Handbuch-PDF nicht"
done
grep -Fq 'HANDBUCH.pdf' "$workspace/scripts/verify-flz-full-suite-delivery.sh" \
    || fail 'Delivery-Verify prüft HANDBUCH.pdf nicht im App-Archiv'
grep -Fq 'manuals/' "$workspace/scripts/build-flz-full-suite-release.sh" \
    || fail 'Suite-Builder sammelt keine manuals/ im Release-Verzeichnis'
grep -Fq 'tests/check-app-manual-contract.sh' "$workspace/scripts/check-fast" \
    || fail 'check-fast registriert den Handbuch-Vertragstest nicht'
grep -Fq 'app-manual-v1' "$workspace/README.md" || fail 'README verlinkt den Handbuch-Vertrag nicht'

# 7) Vertrags- und Template-Dateien vorhanden mit Kerninhalten.
[[ -f "$contract" ]] || fail 'Vertragsdatei fehlt'
for expected in 'synthetische_daten' 'synthetische Demo-Daten' 'render-app-manual-pdf.sh' 'check-app-manuals'; do
    grep -Fq -- "$expected" "$contract" || fail "Vertrag nennt nicht: $expected"
done
[[ -f "$template" ]] || fail 'LaTeX-Template fehlt'
grep -Fq 'pandocbounded' "$template" || fail 'Template definiert pandocbounded nicht'

echo 'App-Handbuch-Vertrag: OK'
