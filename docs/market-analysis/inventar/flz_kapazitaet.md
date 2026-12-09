# Inventar: flz_kapazitaet

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `13b94e9`, 2026-12-05, „chore(skills): work-in-nextcloud-app …“; Working Tree clean.
- **Identitaet:** App-ID `flz_kapazitaet`, Name „Kapazitätsmeldungen“, Version `0.1.0-dev.3`, AGPL, Kategorie `organization` (`flz_kapazitaet/appinfo/info.xml`). NC 33–35, PHP 8.3 (info.xml). Keine deklarierten App-Abhaengigkeiten in `info.xml`; Kopplung zu anderen Apps laut ZM-04-Entscheidung (28.11.2026) **ausschließlich über öffentliche V1-Verträge** — die App ist Kategorie-B-eigene App gemäß ADR 0001 (`docs/zukunftsplan.md`). Background-Job `RetentionJob`; Admin-Settings (info.xml).
- **Status:** dev (`0.1.0-dev.3`). Nicht im NC App Store (ADR 0005 listet nur flzrooms/flzcalendar/flzurlaub). Store-Kandidat-Artefakt gebaut: `dist/flz_kapazitaet-store-nc35-rc20261204-01.tar.gz` + Evidence — aber kein freigegebener Store-Release dokumentiert. ZM-04 im Zukunftsplan entschieden als Kategorie-B-App (`docs/zukunftsplan.md`).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- Excel-Ersatz: „Die App ersetzt die bisherige Excel-Erfassung“ (`flz_kapazitaet/README.md`) — Massenerfassung vieler Kapazitäten pro Assistenz über Overlay (`POST /api/capacities`, `POST /api/capacities/bulk`), Einzel-Erfassung; pro Kapazität Tag (JJJJ-MM-TT), kanonische Einschränkung (`frueh`/`spaet`/`tag`/`nacht`, ODER-Semantik als Komma-Liste) + Notiz (max. 500 Zeichen) (`README.md`).
- Monatsübersicht (Default Tage als Zeilen, umschaltbar), Badges `•/F/S/T/N` + Kombinationen, Klick löscht (eigene/Büro), Liste mit Löschung (`README.md`; `flz_kapazitaet/lib/Domain/CapacityMatching.php` — Tag = 00:00–24:00 Instanz-Zeitzone, `nacht` = >50 % der Schichtdauer 00:00–06:00 Uhr, `README.md`).
- Komfortsuche GET /api/users?q= (Combobox, Debounce 250 ms, hartes Limit 20 + `truncated`, deny-by-default: nur Büros sehen fremde Nutzer) (`README.md`); Kontext-Hinweise (`entryDate`/`dpa`/`team`) über öffentlichen V1-Event `AssistantContextQueryEvent` (fail-closed leer ohne Provider; `flz_kapazitaet/lib/Service/AssistantContextService.php`).
- Berechtigung serverseitig deny-by-default: eigene Kapazitäten für jede Person; Büro-Gruppen aus AppConfig `office_groups` (Default `Buero,EB`, Rollen „office“/„eb“ der flz_organization-Definition; explizites Leeren schaltet Büro-Rechte ab; gegen `IGroupManager` validiert) (`README.md`; lib/Service/AccessService.php:23,48-49,66; CHANGELOG Unreleased: Default `Buero,EB`).
- Retention: Löschung X Tage nach Kapazitätstag (Default 30, 1–365, nur Gruppe „Datenschutzbeauftragte“ via `PUT /api/admin/retention`), täglicher `RetentionJob`, `RetentionProvider` V1 (`capacity_report_retention`, REVIEW) (`README.md`; lib/BackgroundJob/RetentionJob.php).
- Rechteinventar: `KapazitaetPermissionProvider` meldet Eigentums-/Büro-/Retention-/Adminrechte über flz_permission_matrix-V1 (`README.md`).
- Hinweis: CSV-Export `GET /api/export.csv` wurde in Commit `ad5eefc` („Remove CSV export …“) wieder entfernt — CHANGELOG-Eintrag `flz_kapazitaet/CHANGELOG.md` ist historisch; aktuelle appinfo/routes.php enthält keine Export-Route.

## Getestet (Arten/Umfang)
- 17 PHP-Testdateien (script-style, Runner tests/run.php) + 5 `.mjs`-Suiten (tests/run-js.mjs) + opt-in DDEV-Browser-Smoke; 28 Dateien unter `tests/`. Contract-Tests: `Contract/CapacityQueryContractTest.php`, `AssistantContextContractTest.php`, `PermissionProviderContractTest.php`, `PrivacyProviderContractTest.php`, `RetentionProviderContractTest.php`, `RouteSecurityContractTest.php`, `AppStructureContractTest.php`; Domain-Tests `CapacityMatchingTest`, `CapacityWorkflowTest` (inkl. Dubletten-Ablehnung `(assistant_uid, day, restriction)` mit 400 + UNIQUE-Index `flz_kap_as_day_restr_uq`, CHANGELOG Unreleased).

## Freigegeben/Releases
- Version `0.1.0-dev.3`; CHANGELOG nur `## Unreleased` (`flz_kapazitaet/CHANGELOG.md`). Store-Kandidat `dist/flz_kapazitaet-store-nc35-rc20261204-01.tar.gz` gebaut, kein Store-Release.

## Geplant (ROADMAP)
- Backup-/Restore-Verhalten bleibt `PRIVACY-DECISION-REQUIRED` (`flz_kapazitaet/ROADMAP.md`).
- Vormerkungen (noch nicht beauftragt): Kontext-Hinweis `dpa=true` sobald DPA-Modul existiert; Einstiegsdatum-Provider aus flzrecruitment (`plannedStartDate` einer `hired`-Bewerbung) nach Mapping-Entscheidung; Team-Hinweis bereits umgesetzt (flz_organization hört auf `AssistantContextQueryEvent`, liefert ASN-Team über flzplaner-V1-Katalog) (ROADMAP.md).

## Unbekannt
- Ob ein Store-Release geplant ist (kein store-readiness-Dokument); Produkt-Bundle in Full Suite/Einzelprodukt nicht dokumentiert (im Gegensatz zu flz_akut/flzrecruitment keine flz-product-flz_kapazitaet-*-Artefakte in `dist/`, nur Store-Kandidat).

## Datenmodell (Tabellen)
- `flz_kapazitaet_cap` (Migration `Version000001Date202611260001.php`), UNIQUE-Index `flz_kap_as_day_restr_uq` auf `(assistant_uid, day, restriction)` (Migration `Version000003Date202611260001.php`); 3 Migrationen gesamt.

## Oeffentliche APIs/Vertraege
- HTTP-API (appinfo/routes.php): `page#index`, `capacity#state|create|create_bulk|delete`, `capacity#users`, `capacity#set_retention`, `admin_settings#state|save_office_groups`.
- **Provider V1 (öffentlich, read-only):** `OCA\FlzKapazitaet\PublicApi\V1\CapacityQueryEvent` + `CapacityInterval` (Listener `flz_kapazitaet/lib/Listener/CapacityQueryListener.php`, registriert in lib/AppInfo/Application.php) und `AssistantContextQueryEvent` + `AssistantContext` — im Parent-Inventar als „implementiert, fail-closed“ geführt (`docs/public-v1-contract-inventory.md`); Consumer: flz_akut (Capacity) bzw. flz_organization (AssistantContext).
- Provider an zentrale Apps: PersonalData-/ProcessingMetadata-/Retention-Provider (flz_data_protection V1) + PermissionProvider (flz_permission_matrix V1), Registrierung lib/AppInfo/Application.php:44,67-70.

## Berechtigungen
- Deny-by-default, serverseitig: eigene Kapazitäten (self) für alle; Fremdzugriff nur über native Gruppen in `office_groups` (Default `Buero,EB`); `PUT /api/admin/office-groups` nur NC-Admin, `PUT /api/admin/retention` nur Gruppe „Datenschutzbeauftragte“ (`README.md`). Native Administration erteilt keinen fachlichen Vollzugriff (`README.md`).

## Datenschutz
- resources/privacy-processing.json: 1 Processing `capacity_reports`. Provider: `KapazitaetPersonalDataProvider`, `KapazitaetProcessingMetadataProvider`, `KapazitaetRetentionProvider` (V1 gegen flz_data_protection). Rechtsgrundlage: **Einwilligung (Art. 6 Abs. 1 lit. a DSGVO)** — freiwillige Meldung, jederzeit widerrufbar (`README.md`). Art.-15-Auskunft unterscheidet eigene Kapazitäten/Erfassungsreferenzen; fremde Daten fehlen, ungeprüfte Notizen als `partial` (`README.md`). Backup/Restore `PRIVACY-DECISION-REQUIRED`. Instanz-Zeitzone aus NC-Systemeinstellungen.

## Cross-App-Integrationen
- **flz_akut (Consumer-Seite):** liefert Kapazitäten read-only über `CapacityQueryEvent` V1; flz_akut zeigt Badges im Suchbogen (`flz_akut/README.md`).
- **flz_organization (Consumer-Seite):** hört `AssistantContextQueryEvent` und liefert Team-Hinweis über flzplaner-V1-Katalog (`flz_organization/lib/Listener/AssistantContextListener.php`; `flz_kapazitaet/ROADMAP.md`).
- **orgsuite/flz_shared:** Navigation über `SuiteNavigation` aus vendor/flz-shared 0.5.0; Standalone-Eintrag „Kapazität“ Order 87; OrgSuite-Eintrag über `SuiteTargetCatalog::FLZ_EXTRA_TARGETS` (`orgsuite/lib/Service/SuiteTargetCatalog.php`; `README.md`).
- Kein LocalBase (`README.md`).

## UI/Navigation
- Templates `index.php`, `admin.php`; JS `app.js`, `admin-settings.js` (301 LOC, kein js/shared-Bundle). Admin-Settings-Section „Kapazitätsmeldungen“ (info.xml).

## Portierbarkeit (Plattformabhaengigkeit)
- 32 distinct OCP-Imports, keine privaten NC-APIs (CHANGELOG Unreleased: Zeitzone über `getSystemValueString('timezone','UTC')` wg. NC-34-Inkompatibilität von `IConfig::getValueString()`); eigene DB-Tabelle; NC 33–35 / PHP 8.3; Vendor-Bundle vendor/flz-shared (PHP-Runtime 0.5.0, sha256-Lock).

## Umfang (LOC, Klassen, Tests)
- lib/: 33 PHP-Klassen, 1.517 LOC. `tests/`: 28 Dateien (17 PHP + 5 mjs + Runner/Support). JS: 301 LOC. LOC gesamt lib+tests PHP: 3.019. l10n: 8 Dateien.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: früher dev-Stand (0.1.0-dev.3), schlankestes der vier Repos, aber vollständig über öffentliche V1-Verträge angebunden (eigener Provider-Vertrag + Privacy/Permission-Provider), ZM-04-architekturkonform (Kategorie-B-eigene App, keine harten App-Abhängigkeiten).
- Kernwert/USP: expliziter **Excel-Ersatz** für monatliche Kapazitätsmeldungen mit Büro-Zentralpflege, Einwilligungs-Rechtsgrundlage, eingebauter Retention (Default 30 Tage) und read-only-Bereitstellung an die Akutvermittlung.
- Lücken/Komplexität: Backup/Restore offen (`PRIVACY-DECISION-REQUIRED`); Kontext-Hinweise DPA/Einstiegsdatum sind nur vorgemerkt und hängen von flz_dpa/flzrecruitment-Entscheidungen ab; kein Produkt-Bundle in `dist/` (nur Store-Kandidat); CSV-Export wurde entfernt.
