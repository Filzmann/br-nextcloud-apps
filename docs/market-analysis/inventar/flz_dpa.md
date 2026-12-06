# Inventar: flz_dpa

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `86470a4`, 2026-12-05, „chore(skills): work-in-nextcloud-app an Parent nach localbase-Aufloesung synchronisieren"; Working Tree clean.
- **Identitaet:** App-ID `flz_dpa`, Name „DPA-Fallsteuerung", Version `0.1.0-dev.1`, Lizenz AGPL, NC 33–35, PHP 8.3 (`flz_dpa/appinfo/info.xml`). Keine deklarierten App-Abhängigkeiten. Pilot für Vormerkung ZM-02 im systemweiten Zukunftsplan (`flz_dpa/README.md`; `docs/zukunftsplan.md`).
- **Status:** Pilot/dev (`0.1.0-dev.1`, CHANGELOG nur „Unreleased“). **Nur Einstiegsseite** — „fachliche Funktionen folgen erst nach den in ROADMAP.md aufgeführten Entscheidungen" (`README.md`). Store-Kandidat gebaut (`dist/flz_dpa-store-nc35-rc20261204-01.tar.gz`), nicht signierbar, kein Upload (`docs/change-report-2026-12-04.md`). Nicht in ADR-0005-Store-Production.

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- **Pilot-Einstiegsseite:** `GET /` rendert Pilot-Seite mit Status-Hinweis (lib/Controller/PageController.php, templates/index.php, Route `page#index` appinfo/routes.php) (`README.md`).
- **Fachliches Domain-/Servicemodell (noch nicht verdrahtet):** Session-gebundener Service mit synthetischen Fällen getestet — BR-Fallanlage, Monatswerte, geschützte Beiträge/Feldfreigaben, Dokumentationsschalter, Pause/Fortsetzung, gemeinsam bestätigter Abschluss/Wiederöffnung; native Gruppen bestimmen die Fachrolle; interne Argumentation geschützt (lib/Domain/* 7 Klassen, `flz_dpa/lib/Service/DpaCaseService.php`, `DpaRoleResolver.php`; `README.md`; `CHANGELOG.md` Unreleased). **Fehlt noch:** Oberfläche, Runtime-Verdrahtung, Persistenz, Audit, Datenschutzprovider, Löschprozess (`README.md`).
- Nicht angeschlossener Repositoryadapter mit transaktionalem Compare-and-Swap + datenarmem Audit vorbereitet (`flz_dpa/lib/Db/CaseRepository.php` etc.); optionaler SQLite-Smoke (`flz_dpa/tests/Integration/CaseRepositorySqliteSmoke.php`, FFI, keine Produktabhängigkeit) (`CHANGELOG.md` Unreleased; `README.md`).
- Navigation: Suite `flz` (nicht BR), Standalone-Eintrag „DPA-Fallsteuerung" Order 88 via flz_shared `SuiteNavigation` 0.5.0 (vendor/flz-shared), keine statische `<navigations>`-Deklaration; keine Rechte durch Navigation (`README.md`; lib/Listener/StandaloneNavigationListener.php).
- Lokalisierung: NC-l10n, Kataloge l10n/en.*/en_GB.*, JS-Adapter js/shared/l10n.js aus flz_shared-Browser-Bundle (`README.md`; docs/l10n-inventory.md).

## Getestet (Arten/Umfang)
- 28 PHP-Testdateien (`php tests/run.php`: Domain-/Service-Laufzeittests mit nativen Session-/Gruppen-/Zeitzonen-Stubs, Struktur-, L10N-Katalog- und Vertragstests) + `node tests/run-js.mjs` (Smoke/Lokalisierung/Runtime gegen gemockte DOM); optionaler SQLite-Smoke mit FFI (Exit 2 wenn nicht verfügbar) (`README.md`). Bootstrap-Test prüft alleinige Navigationsregistrierung.
- Noch nicht nachgewiesen: Nextcloud-DI, echter nativer QueryBuilder, Installationsmigration, HTTP-Endpunkte (`README.md`).

## Freigegeben/Releases
- `0.1.0-dev.1`; keine versionierten Releases. Fachentscheidungen + Freigabe der ersten Ausbaustufe vom 04.12.2026 in `docs/architecture.md` dokumentiert (ROADMAP.md).

## Geplant (ROADMAP) — fachliche Funktionen nach Entscheidungen
- Native Gruppen-IDs für DPA/BR/GF/DSB administrierbar; Quelle der fallzuständigen Einsatzbegleitung; Rechtsgrundlagen-Änderung durch DSB ohne Fallinhalt; Aufbewahrungsausnahmen/Wiederöffnung an der Löschfrist (Fristen entschieden: Falldaten + Protokolle 6 Monate nach endgültigem Abschluss, Backups max. 1 Jahr, nach Restore erneut ausführen).
- Erste Ausbaustufe: Domainmodell in DB/DI/UI integrieren, CAS-Revisionsprüfung persistent, HTTP-Endpunkte mit CSRF, app-lokales Audit, Löschung nach 6 Monaten + Restore-Re-Run, bei erster echter Verarbeitung `privacy-processing.json` + PersonalDataProvider/PermissionProvider/ProcessingMetadataProvider mitführen (`flz_dpa/ROADMAP.md`).

## Unbekannt
- Alle fachlichen Entscheidungen der ROADMAP offen; ob/wann Aufnahme in orgsuite `SuiteTargetCatalog` beauftragt wird; Store-Ziel.

## Datenmodell (Tabellen)
- Keine — „der Pilot legt keine Datenbankstruktur an“ (`README.md`). Geplant: kanonisches Installationsschema über den vorbereiteten Repositoryadapter (ROADMAP.md).

## Oeffentliche APIs/Vertraege
- Keine eigenen öffentlichen Provider. Nur Route `page#index`. Consumer: orgsuite `SuiteMenuCapability` via flz_shared `SuiteNavigation` (read-only).

## Berechtigungen
- Keine implementiert. Geplant: native Gruppen bestimmen Fachrolle (BR-Fallanlage, GF, DSB); Resolver übernimmt keine Rollen aus Browserdaten, ohne gültige Zuordnung keine Fallrolle (ROADMAP.md; `flz_dpa/lib/Service/DpaRoleResolver.php` im Testumfang).

## Datenschutz
- Keine eigenen personenbezogenen Verarbeitungen; `PersonalDataProvider`/`PermissionProvider`/`ProcessingMetadataProvider` begründet nicht anwendbar; irrtümlich übernommene Processing-Registrierung wurde entfernt; kein Katalog nicht implementierter Funktionen (`README.md`; `CHANGELOG.md` Unreleased; `docs/architecture.md`). Geplante Fristen: 6 Monate nach Abschluss + Audit-Protokolle (ROADMAP.md).

## Cross-App-Integrationen
- orgsuite/flz_shared: Standalone-Navigation (`SuiteNavigation` 0.5.0, Suite flz, Order 88). Keine Integration mit flz_data_protection/flz_organization aktiv (fail-closed nicht nötig, da keine Provider). Aufnahme in SuiteTargetCatalog ist gesonderter Auftrag.

## UI/Navigation
- Nur Pilot-Einstiegsseite (templates/index.php, js/app.js 501 LOC JS-Bundle-Setup). Standalone-Navigationseintrag „DPA-Fallsteuerung" Order 88, Route `flz_dpa.page.index`.

## Portierbarkeit (Plattformabhaengigkeit)
- OCP/OCS; NC 33–35, PHP 8.3; keine DB-Tabellen; app-lokales Vendor-Bundle vendor/flz-shared 0.5.0 + Browser-Bundle js/shared/; keine LocalBase-Abhängigkeit.

## Umfang (LOC, Klassen, Tests)
- lib/: 1.714 LOC PHP, 18 Klassen (Domain 7, Db 6, Service 3, Controller/Listener/AppInfo je 1). js/: 501 LOC. Tests: 28 PHP-Dateien + JS-Runner.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: reiner Pilot-Scaffold (Einstiegsseite) + getestetes, aber nicht verdrahtetes Domainmodell; 0.1.0-dev.1.
- Kernwert (geplant, ZM-02): DPA-Fallsteuerung (Dienstplanausschuss) mit geschützten Beiträgen, Feldfreigaben und gemeinsamem Abschluss; Datenschutz-Fristen bereits entschieden (6 Monate nach Abschluss).
- USP laut Doku: strikte Trennung — BR erfasst Stellungnahmen manuell, bis die Quelle der Einsatzbegleitung festgelegt ist; interne Argumentation bleibt geschützt.
- Luecken: fast alles fachliche fehlt (UI, Persistenz, Audit, Endpunkte, Provider, Löschung); alle Rollen-/Rechtsgrundlagen-Entscheidungen offen; nicht im Suite-Katalog.
