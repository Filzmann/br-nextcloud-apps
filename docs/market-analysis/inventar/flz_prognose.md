# Inventar: flz_prognose

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `902bfdd`, 2026-12-05, „chore(skills): work-in-nextcloud-app an Parent nach localbase-Aufloesung synchronisieren"; Working Tree clean.
- **Identitaet:** App-ID `flz_prognose`, Name „Personalbedarfsprognose", Version `0.1.0-dev.1`, Lizenz AGPL, NC 33–35, PHP 8.3 (`flz_prognose/appinfo/info.xml`). Keine deklarierten App-Abhängigkeiten. Pilot für Vormerkung ZM-03 im systemweiten Zukunftsplan (`flz_prognose/README.md`; `docs/zukunftsplan.md`).
- **Status:** Pilot/dev. **Nur Einstiegsseite** — „fachliche Funktionen folgen erst nach den in ROADMAP.md aufgeführten Entscheidungen“ (`README.md`). Store-Kandidat gebaut, nicht signierbar/hochgeladen (`docs/change-report-2026-12-04.md`). Nicht in ADR-0005-Store-Production.

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- **Pilot-Einstiegsseite:** `GET /` rendert Pilot-Seite mit Status-Hinweis (lib/Controller/PageController.php, templates/index.php) (`README.md`).
- **Keine fachlichen Funktionen** — lib hat nur 3 Klassen: `AppInfo/Application.php`, `Controller/PageController.php`, `Listener/StandaloneNavigationListener.php` (136 LOC PHP).
- Navigation: Suite `flz` (nicht BR), Standalone-Eintrag „Personalbedarfsprognose" Order 88 via flz_shared `SuiteNavigation` 0.5.0 (vendor/flz-shared); keine statische `<navigations>`-Deklaration; Navigation erteilt keine Rechte (`README.md`).
- Lokalisierung: NC-l10n + js/shared/l10n.js aus flz_shared-Browser-Bundle (`README.md`; docs/l10n-inventory.md).

## Getestet (Arten/Umfang)
- 8 PHP-Testdateien (`php tests/run.php`: Struktur-, L10N-Katalog-, Vertragstests — inkl. Vendor-Wiring/Bundle-Lock) + `node tests/run-js.mjs` (Smoke/Lokalisierung/Runtime gemockt) (`README.md`; `CHANGELOG.md` Unreleased).

## Freigegeben/Releases
- `0.1.0-dev.1`; keine versionierten Releases (CHANGELOG „Unreleased“).

## Geplant (ROADMAP) — alle fachlichen Entscheidungen stehen noch aus
- ZM-03 beauftragt 28.11.2026 (als Nächstes nach DP-09): Kennzahlen, Quelle, Zeitbezug, Mindestmengen, Fehlinterpretationsschutz festlegen (ROADMAP.md; `docs/zukunftsplan.md`).
- Produktweite Leitplanke: **keine** Leistungs-/Vermittlungsscores, Rankings, Blacklists, Diagnosen, individuellen Ausfallprognosen oder automatischen Personalentscheidungen (`docs/zukunftsplan.md`).
- Produktgrenze, Owner, Daten, Rechte, Datenschutz, Runtimegrenze, Releaseweg vor fachlicher Umsetzung entscheiden; Aufnahme in orgsuite `SuiteTargetCatalog` ist gesonderter Cross-App-Auftrag (ROADMAP.md).

## Unbekannt
- Sämtliche fachlichen Entscheidungen (Kennzahlen, Datenquelle, Rechte); Store-Ziel; Katalogaufnahme.

## Datenmodell (Tabellen)
- Keine — „der Pilot legt keine Datenbankstruktur an“ (`README.md`).

## Oeffentliche APIs/Vertraege
- Keine eigenen. Consumer: orgsuite `SuiteMenuCapability` via flz_shared `SuiteNavigation` (read-only).

## Berechtigungen
- Keine implementiert.

## Datenschutz
- Keine eigenen persistierten personenbezogenen Daten; `PersonalDataProvider`/`PermissionProvider`/`ProcessingMetadataProvider` begründet nicht anwendbar; Neubewertung vor Scopeerweiterung verbindlich (`README.md`; `CHANGELOG.md` Unreleased).

## Cross-App-Integrationen
- orgsuite/flz_shared: Standalone-Navigation (Suite flz, Order 88). Sonst keine.

## UI/Navigation
- Nur Pilot-Einstiegsseite; Standalone-Navigationseintrag „Personalbedarfsprognose" Order 88, Route `flz_prognose.page.index`.

## Portierbarkeit (Plattformabhaengigkeit)
- OCP/OCS; NC 33–35, PHP 8.3; keine DB; Vendor-Bundle vendor/flz-shared 0.5.0 + Browser-Bundle; keine LocalBase-Abhängigkeit.

## Umfang (LOC, Klassen, Tests)
- lib/: 136 LOC PHP, 3 Klassen. js/: 501 LOC. Tests: 8 PHP-Dateien + JS-Runner.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: minimaler Pilot-Scaffold (Einstiegsseite + Navigation + l10n), 0.1.0-dev.1; fachlich noch nichts.
- Kernwert (geplant, ZM-03): Personalbedarfsprognose — mit expliziter ethischer Leitplanke gegen Scores/Rankings/individuelle Prognosen.
- Luecken: alle fachlichen Entscheidungen offen (beauftragt 28.11.2026); keine Daten, Rechte, Provider; nicht im Suite-Katalog.
