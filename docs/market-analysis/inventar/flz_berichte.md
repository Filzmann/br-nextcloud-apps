# Inventar: flz_berichte

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `8d080ec`, 2026-12-05, „chore(skills): work-in-nextcloud-app an Parent nach localbase-Aufloesung synchronisieren"; Working Tree clean.
- **Identitaet:** App-ID `flz_berichte`, Name „Aggregierte Berichte", Version `0.1.0-dev.1`, Lizenz AGPL, NC 33–35, PHP 8.3 (`flz_berichte/appinfo/info.xml`). Keine deklarierten App-Abhängigkeiten. Pilot für Vormerkung ZM-05 im systemweiten Zukunftsplan (`flz_berichte/README.md`; `docs/zukunftsplan.md`).
- **Status:** Pilot/dev. **Nur Einstiegsseite** — fachliche Funktionen folgen erst nach ROADMAP-Entscheidungen (`README.md`). Store-Kandidat gebaut, nicht signierbar/hochgeladen (`docs/change-report-2026-12-04.md`). Nicht in ADR-0005-Store-Production.

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- **Pilot-Einstiegsseite:** `GET /` rendert Pilot-Seite mit Status-Hinweis (lib/Controller/PageController.php, templates/index.php) (`README.md`).
- **Keine fachlichen Funktionen** — lib hat nur 3 Klassen: `AppInfo/Application.php`, `Controller/PageController.php`, `Listener/StandaloneNavigationListener.php` (129 LOC PHP).
- Navigation: Suite `flz`, Standalone-Eintrag „Aggregierte Berichte" Order 88 via flz_shared `SuiteNavigation` 0.5.0; keine statische `<navigations>`-Deklaration (`README.md`).
- Lokalisierung: NC-l10n + js/shared/l10n.js aus flz_shared-Browser-Bundle (`README.md`).
- **Datenschutzkonzept ZM-05 liegt verbindlich vor** (`flz_berichte/docs/datenschutzkonzept.md`, 28.11.2026, Freigabe Simon): k≥5-Mindestschwelle je Aggregationszelle, Jahresscheiben, keine Persistenz von Berichten (pro Aufruf neu berechnet), Export nur PDF/CSV direkt im Browser mit Wasserzeichen (kein Massenexport/E-Mail), Audit-Log nur Berichtstyp + Empfängergruppe; Empfänger = Gruppen mit Berichtspflicht (ROADMAP.md; `docs/zukunftsplan.md`).

## Getestet (Arten/Umfang)
- 9 PHP-Testdateien (`php tests/run.php`: Struktur-, L10N-Katalog-, Vertragstests) + `node tests/run-js.mjs` (`README.md`).

## Freigegeben/Releases
- `0.1.0-dev.1`; keine versionierten Releases (CHANGELOG „Unreleased“). Datenschutzkonzept (nicht die App) verbindlich entschieden 28.11.2026.

## Geplant (ROADMAP)
- Fachliche Umsetzung ausstehend: Empfänger, Granularität, Export, Aufbewahrung, Reidentifikationsrisiko; Produktgrenze, Owner, Daten, Rechte, Datenschutz, Runtimegrenze, Releaseweg entscheiden; Aufnahme in orgsuite `SuiteTargetCatalog` gesonderter Auftrag (`flz_berichte/ROADMAP.md`).

## Unbekannt
- Umsetzung des Datenschutzkonzepts in Produktfunktionen; Store-Ziel; Katalogaufnahme.

## Datenmodell (Tabellen)
- Keine — Pilot legt keine Datenbankstruktur an (`README.md`). Konzept: keine Persistenz von Berichten, Audit nur Berichtstyp + Empfängergruppe.

## Oeffentliche APIs/Vertraege
- Keine eigenen. Consumer: orgsuite `SuiteMenuCapability` via flz_shared `SuiteNavigation` (read-only).

## Berechtigungen
- Keine implementiert. Konzept: Empfänger = Gruppen mit Berichtspflicht.

## Datenschutz
- Keine eigenen persistierten personenbezogenen Daten; alle drei Privacy-Provider begründet nicht anwendbar (`README.md`; `CHANGELOG.md` Unreleased). Datenschutzkonzept mit k≥5-Anonymisierung, Wasserzeichen-Export, transiente Berechnung (`flz_berichte/docs/datenschutzkonzept.md`; ROADMAP.md).

## Cross-App-Integrationen
- orgsuite/flz_shared: Standalone-Navigation (Suite flz, Order 88). Sonst keine.

## UI/Navigation
- Nur Pilot-Einstiegsseite; Standalone-Navigationseintrag „Aggregierte Berichte" Order 88, Route `flz_berichte.page.index`.

## Portierbarkeit (Plattformabhaengigkeit)
- OCP/OCS; NC 33–35, PHP 8.3; keine DB; Vendor-Bundle vendor/flz-shared 0.5.0 + Browser-Bundle; keine LocalBase-Abhängigkeit.

## Umfang (LOC, Klassen, Tests)
- lib/: 129 LOC PHP, 3 Klassen. js/: 501 LOC. Tests: 9 PHP-Dateien + JS-Runner. Zusätzlich `flz_berichte/docs/datenschutzkonzept.md`.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: Pilot-Scaffold; das Datenschutzkonzept ist weiter fortgeschritten als der Code.
- Kernwert (geplant, ZM-05): aggregierte Berichte mit k≥5-Anonymität, Wasserzeichen-Export, keiner Persistenz — datenschutzrechtlich bereits verbindlich entschieden.
- Luecken: keine fachliche Umsetzung; Empfänger/Granularität/Export im Produkt noch zu entscheiden; nicht im Suite-Katalog.
