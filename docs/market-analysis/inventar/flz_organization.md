# Inventar: flz_organization

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `71d7542`, 2026-12-06, „docs(store-readiness): Kandidaten-Welle nc35-rc20261205-01 + Zertifikats-PR-Stand 2026-12-06 nachtragen"; Working Tree clean (`git -C flz_organization status --porcelain` leer).
- **Identitaet:** App-ID `flz_organization`, Name „Organisationsdienste", Version `0.1.0`, Lizenz AGPL, Kategorie `organization`, Autor „Filzmann Software", Namespace `FlzOrganization` (`flz_organization/appinfo/info.xml`). NC-Support min 33 / max 35, PHP min 8.3 (info.xml). Keine deklarierten App-Abhängigkeiten in `info.xml` (Store kennt keine App-App-Abhängigkeiten, ADR 0001 Store-Vertrag). Runtime: Kategorie-B-Laufzeit-App nach ADR 0001, ohne LocalBase-Abhängigkeit (`flz_organization/README.md`); optionale Consumer-Verträge zu `flz_kapazitaet` (`AssistantContextQueryEvent`) und `flzplaner` (read-only `AcuteShiftCatalogProvider`), fail-closed (`flz_organization/CHANGELOG.md` Unreleased). Background-Job `RefreshHolidayCalendarJob`; Admin-Navigation + js/admin.js (info.xml).
- **Status:** Store-Kandidat, noch nicht im Store. CHANGELOG nennt 0.1.0 (2026-12-04) als „Erstes Store-Release" (Build/Artefakt `dist/flz_organization-store-0.1.0.tar.gz`), aber Store-Upload ist ein separates menschliches Delivery-Ereignis und erfolgte nicht; Zertifikats-PR nextcloud/app-certificate-requests#1543 ist OPEN (geprüft 2026-12-06) (`docs/change-report-2026-12-04.md`; `flz_organization/docs/store-readiness.md`). Nach ADR 0005 gilt nur `flzrooms`/`flzcalendar`/`flzurlaub` als Store-Production (docs/architecture-decisions/0005-...md) — `flz_organization` ist damit dev/rc, nicht Production; ADR-0005-Regeln gelten erst nach Store-Release (`flz_organization/docs/store-readiness.md`).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- Versionierte Organisationsdefinition (Rollen mit NC-Gruppen, Bereiche, Identitätsgruppen inkl. stabilem Schlüssel `works_council_member`, Hierarchie, Organisationsteams), persistiert in AppConfig (`flz_organization/lib/Organization/OrganizationDefinition.php`, `OrganizationSettingsService.php`; `info.xml` Beschreibung). Deny-by-default: frische Installation liefert ungültigen Snapshot bis explizite Persistierung (`README.md`).
- Öffentlicher V1-Vertrag `OCA\FlzOrganization\PublicApi\V1` Contract 1.0 mit Aktivierungs-/Versionshandshake (`Contract::supports()`): `OrganizationSnapshotService`, `OrganizationAuthorizationService` (Scopes `calendar.edit`, `vacation.edit`, `vacation.approve`), `CalendarContextProvider`, `HolidayCalendarProvider` (Cache-Status `stale`/`unavailable`), Events `AbsenceQueryEvent`, `AbsenceEmployeeDiscoveryEvent`, `ScheduleConflictQueryEvent`, `IntegrationCapabilityQueryEvent` (lib/PublicApi/V1/*; dokumentiert in `flz_organization/docs/public-api-v1.md`).
- Kalenderkontext (Land, ISO-3166-2-Region, IANA-Zeitzone = Instanz-Zeitzone) + täglicher Cache von Schulferien/Feiertagen via OpenHolidays (lib/Calendar/*, `OpenHolidaysClient.php`, `HolidayCalendarCacheStore.php` — AppConfig-basiert, `IAppConfig`); Background-Job `RefreshHolidayCalendarJob`.
- Admin-Bereich serverseitig geschützt (HTTP 403 für Nicht-Admins, 401 für Gäste): Routen `admin#index|organizationForm|saveOrganization|calendarForm|saveCalendar` (appinfo/routes.php; Test `flz_organization/tests/Contract/AdminRouteSecurityContractTest.php`; `CHANGELOG.md` 0.1.0).
- Provider für fremde V1-Verträge: `PermissionProvider` (`flz_organization/lib/Permission/PermissionProvider.php` + Listener), `ProcessingMetadataProvider` (lib/Privacy/*), `AssistantContextQueryEvent`-Listener für flz_kapazitaet (`flz_organization/lib/Listener/AssistantContextListener.php`, read-only Gateway `Service/PlanerTeamCatalogGateway.php`).

## Getestet (Arten/Umfang)
- 28 PHP-Testdateien (plain-PHP-Runner tests/run.php, keine PHPUnit-Abhängigkeit): Contract-Tests (`PublicApiV1ContractTest`, `AdminRouteSecurityContractTest`, `OptionalPermissionRuntimeContractTest`, `PhpCoverageRunnerContractTest`), Controller/Job/Service/Domain-Execution-Tests, L10n-Katalog-Vertrag (tests/*); plus tests/run-js.mjs (JS-Verhalten, js/admin.js 51/51 Zeilen = 100 % in CI) (`README.md`).
- Gemessene PHP-Line-Coverage 86,20 % (918/1065) bei 0.1.0; isolierter Runner 67,79 % (646/953), Ziel 85 % (`CHANGELOG.md` 0.1.0; `README.md`). Runtime-Matrix auf NC 35 dokumentiert (`flz_organization/docs/runtime-matrix-test.md`), inkl. Findings (Job-Row nach Fresh-Enable, app:remove-Bind-Mount-Hazard).
- Noch nicht nachgewiesen: DI/Job/Provider-Failure/Deaktivierungs-/Entfernungs-/Reinstall-Matrix in autorisierter NC-Runtime; Store-Eignung/Maintainer-Governance offen (ROADMAP.md).

## Freigegeben/Releases
- `0.1.0 (2026-12-04)` — erster Store-Release-Kandidat (Handbuch V1 docs/manual/HANDBUCH.md, Store-Texte, Icon, Screenshots, Runtime-Matrix, Coverage 86,20 %) (CHANGELOG.md). Store-Upload ausstehend (Zertifikats-PR #1543 OPEN; Kandidat `nc35-rc20261205-01` SHA-256 `74bb4a99…` gebaut, Gate grün) (docs/store-readiness.md).

## Geplant (ROADMAP)
- Coverage > 85 %; Admin-Oberfläche mit Autorisierungseinstellungen + Accessibility-Checks; PersonalDataProvider nur bei app-eigenen Personenwerten; Runtime-Matrix im autorisierten NC; Store-Eignung/Maintainer-Governance entscheiden (ROADMAP.md).

## Unbekannt
- Ob/wann Store-Upload + Zertifikats-Merge erfolgt (PR #1543 OPEN); endgültige Store-ID-Reservierung; Maintainer-Governance eines öffentlichen Vertrags.

## Datenmodell (Tabellen)
- Keine eigenen DB-Tabellen (keine Migration, kein `createTable` in lib/). Persistenz ausschließlich über AppConfig (`organization_definition`, Kalenderkontext, Holiday-Cache-Jahresstände — `flz_organization/lib/Calendar/HolidayCalendarCacheStore.php`).

## Oeffentliche APIs/Vertraege
- **Provider:** `OCA\FlzOrganization\PublicApi\V1` v1.0 — `Contract`, `OrganizationSnapshot(Service)`, `OrganizationAuthorizationService`, `CalendarContextProvider`, `HolidayCalendarProvider`, Events `AbsenceQueryEvent`/`AbsenceEmployeeDiscoveryEvent`/`ScheduleConflictQueryEvent`/`IntegrationCapabilityQueryEvent` (`flz_organization/docs/public-api-v1.md`; Parent-Inventar `docs/public-v1-contract-inventory.md`). Consumer: flzcalendar, flzurlaub, flz_kapazitaet, BR-Apps, flz_permission_matrix.
- **Consumer:** flz_data_protection V1 `ProcessingMetadataProvider` (Stubs in tests/stubs/FlzDataProtection/...); flzplaner V1 `AcuteShiftCatalogProvider::teamsForBureaux()` read-only; flz_kapazitaet V1 `AssistantContextQueryEvent` (Provider-seitig hier implementiert).
- Eigene HTTP-API nur Admin (`/admin`, `/admin/organization`, `/admin/calendar`, POST-Saves).

## Berechtigungen
- `PermissionProvider` V1 (`flz_organization/lib/Permission/PermissionProvider.php`, Doku `flz_organization/docs/public-api-v1.md`): beschreibt org-weite Berechtigungsbedingungen für Consumer (flz_permission_matrix). Admin-Bereich hart auf native NC-Admins beschränkt (serverseitig, 403/401). Keine gruppenbasierte Fachberechtigung in dieser App; `OrganizationAuthorizationService::canManage()` wertet Hierarchie/Bereiche/Peer-Gruppen für die Scopes aus und behandelt nativen Admin-Status nie als fachlichen Bypass (`flz_organization/docs/public-api-v1.md`).

## Datenschutz
- resources/privacy-processing.json (Schema 1.0, Root-Schema `docs/contracts/privacy-processing-metadata.schema.json`): Processing `organization_definition` (Rollen-/Bereichs-/Identitätsgruppen-Schlüssel, Konfigurationshistorie in AppConfig; Controller flz_organization, Business-Owner `Datenschutzbeauftragte`) (resources/privacy-processing.json). Kein `PersonalDataProvider` — begründet nicht anwendbar, solange keine app-eigenen Personen-Records existieren (`CHANGELOG.md` Unreleased; ROADMAP.md). `ProcessingMetadataProvider` registriert (`flz_organization/lib/Privacy/FlzOrganizationProcessingMetadataProvider.php`). Keine Retention (reine Konfiguration).

## Cross-App-Integrationen
- Provider für flzcalendar/flzurlaub/flz_kapazitaet/BR-Apps/flz_permission_matrix (s. öffentl. Verträge); Consumer von flz_data_protection V1 (ProcessingMetadata) und flz_kapazitaet V1 (AssistantContextQueryEvent); flzplaner V1 read-only. Alle fail-closed ohne Fatal Error bei fehlendem Provider (`flz_organization/docs/public-api-v1.md`).

## UI/Navigation
- Admin-Navigation „Organisationsdienste" unter Einstellungen → Administration (info.xml), templates/, js/admin.js (51 LOC), css/admin.css. Kein App-Menüeintrag für Nutzer.

## Portierbarkeit (Plattformabhaengigkeit)
- Ausschließlich OCP/OCS; NC 33–35, PHP 8.3; keine eigenen DB-Tabellen; kein vendor/ (kein flz_shared-Bundle); keine LocalBase-Abhängigkeit. Store-Archiv dist/flz_organization-store-*.tar.gz gebaut und ge-gatet.

## Umfang (LOC, Klassen, Tests)
- lib/: 2.659 LOC PHP, 36 Klassen (8 Verzeichnisse: AppInfo, BackgroundJob, Calendar, Controller, Listener, Organization, Permission, Privacy, PublicApi/V1, Service). js/admin.js: 51 LOC. Tests: 28 PHP-Dateien + JS-Runner.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: jung (0.1.0, erster Store-Kandidat), aber mit dokumentierter Runtime-Matrix, 86 % Coverage und Store-Readiness-Prozess; noch nicht Production (kein Store-Upload).
- Kernwert: kanonische, versionierte Organisationsdefinition + Kalender-/Feiertagskontext als Kategorie-B-Quelle für alle FLZ-Apps — „no extra infrastructure app required" bzw. genau eine leichtgewichtige Infrastruktur-App ohne eigene Tabellen.
- USPs laut Doku: öffentlicher V1-Vertrag mit Handshake und fail-closed ohne LocalBase-Fallback; Deny-by-default (ungültiger Snapshot bis explizite Persistierung); `works_council_member`-Identitätsgruppe ohne Memberlisten; stale/unavailable-Cache-Status im Holiday-Vertrag.
- Luecken: keine eigenen Tabellen (Config-only) — Persistenz-/Restore-Verhalten von AppConfig-Historie begrenzt; Store-Publikation und Maintainer-Governance offen; Runtime-Lifecycle-Matrix in autorisierter NC noch nicht voll nachgewiesen; Permission-Inventar noch leer (ROADMAP).
