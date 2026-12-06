# Inventar: flzcalendar

Analyse-Datum: 2026-12-06 (UTC). Nur Lesezugriff; Quellen sind Datei:Zeile bzw. Datei sowie Repo-interne Dokumente.

- Repo/Stand: `/home/filzmann/projects/br-nextcloud-apps/flzcalendar`, Commit `92dd386` vom 2026-12-05 ("chore(skills): work-in-nextcloud-app an Parent nach localbase-Aufloesung synchronisieren"), Working Tree clean (0 dirty files). App-ID laut `config/workspace-repositories.tsv`: `flzcalendar`.
- Identitaet: App-ID `flzcalendar`, Name „Filzmann Kalender", Version **0.15.5**, Lizenz AGPL (appinfo/info.xml `<licence>agpl</licence>`, LICENSE), Kategorie `organization`, Namespace `FlzCalendar`, NC-Support **33–35** (`<nextcloud min-version="33" max-version="35"/>`), PHP min 8.3. **Harte Abhaengigkeiten: keine** (nur Nextcloud/PHP in info.xml). Optionale (Kategorie-B, fail-closed via V1-Verträge): `flz_organization` (Organigramm, Feiertage, Abwesenheiten, Konflikt-Events), `flzplaner` (Assistenz-Konflikte), `flzurlaub` (Urlaubsmarkierungen), `flz_data_protection` (Privacy-Registry), `flz_permission_matrix` (Berechtigungs-Registry), `orgsuite` (Suite-Menü). Gebündelt (Kategorie-A): app-lokales vendor/flz-shared (PHP-Runtime 0.5.0) + js/shared/ Browser-Bundle (Lock js/shared/flz-shared.lock.json, Global `window.OCA.FlzCalendar.Shared`).
- Status: **Production im offiziellen Nextcloud App Store** — ADR 0005 (`docs/architecture-decisions/0005-store-apps-in-production-no-breaking-changes.md`) nennt `flzcalendar`; CHANGELOG: 0.15.0 (2026-11-30) „Stabile Version für den offiziellen Nextcloud App Store", signiertes Store-Paket; 0.15.1 (2026-12-01) Patch-Release. Breaking Changes ausgeschlossen (ADR 0005).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)

- **Wochen- und Monatsplanungsmatrix** für Dienste und Termine: umschaltbar „Tage als Zeilen"/„Personen als Zeilen", sticky Kopf/Spalte, Wochenend-/Feiertagsverdichtung (README.md Abs. 1–2). Backend: lib/Controller/ApiController.php (`/api/week`, `/api/range`), lib/Service/CalendarService.php; Frontend: `flzcalendar/js/components/week-table.js`, `week-navigation.js`.
- **Dienste, Termine, wiederkehrende Termine (Serien)**: `flzcalendar/lib/Model/CalendarEntry.php`, `flzcalendar/lib/Model/RecurrenceRule.php`, `flzcalendar/lib/Service/RecurringAppointmentService.php` (Test: `flzcalendar/tests/Model/RecurrenceRuleTest.php`, `flzcalendar/tests/Service/RecurringAppointmentServiceTest.php`). Overlap-Schutz manueller vs. regelmäßiger Dienste (README).
- **Standard-Dienstzeiten** (persönlich, materialisiert): `flzcalendar/lib/Service/DefaultShiftMaterializer.php`, `DefaultShiftOccurrenceFactory.php`, Route `PUT /api/preferences/shifts` (Tests vorhanden).
- **Personensuche, Gruppen-/Bereichsfilter, Leitungs-/Stabsblock**: `flzcalendar/lib/Service/CalendarGroupProfile.php`, `flzcalendar/js/components/calendar-filters.js`; bereichsgebundene Rollen werden durch Bereichsfilter geschnitten, globale bleiben sichtbar (README).
- **Meetinglückensuche** über mehrere Personen: `flzcalendar/lib/Service/MeetingAvailabilityService.php`, lib/Service/MeetingService.php, `flzcalendar/lib/Controller/MeetingController.php` (`/api/meeting-gaps`, `/api/meetings` CRUD; Tests: `flzcalendar/tests/Service/MeetingBlockServiceTest.php`, `flzcalendar/tests/Controller/MeetingControllerExecutionTest.php`).
- **Read-only Urlaubsmarkierungen** als Abwesenheits-Consumer: `flzcalendar/lib/Service/AbsenceService.php` konsumiert `AbsenceQueryEvent`/`AbsenceEmployeeDiscoveryEvent` von `flz_organization` V1 (geplant = Hinweis, genehmigt = blockierend; `assertShiftWritable()` sperrt Dienste in Urlaub); ohne flzurlaub: manuelle Sperrtermine (README). Test: `flzcalendar/tests/Service/AbsenceServiceTest.php`.
- **Konfliktvertrag mit FlzPlaner**: `flzcalendar/lib/Service/PlanningConflictService.php` fragt `ScheduleConflictQueryEvent` ab — belegte Assistenzschichten erscheinen als nicht bearbeitbare Sperrzeiten („Assistenz“/„AS“); eigener Listener lib/Listener/ScheduleConflictQueryListener.php meldet Kalender-Dienste read-only als Konflikte zurück (Test: `flzcalendar/tests/Service/ScheduleConflictQueryListenerTest.php`, `PlanningConflictServiceTest.php`).
- **Feiertage** der organisationsweit konfigurierten Region über `HolidayCalendarProvider` V1 von flz_organization: lib/Service/OrganizationHolidayCalendarService.php (leere `holidayCalendars` ohne Provider, HTTP 200 — CHANGELOG 0.15.1).
- **Persönlicher Export** eigener Dienste/Termine/Urlaube in den privaten Nextcloud-DAV-Kalender sowie **dienst-only Export** zu externen Kalendern (Kopano/manuelles CalDAV, Google via systemweiten OAuth-Client, Apple; HTTPS erzwungen, SSRF-Sperre; **kein Rückimport**): `flzcalendar/lib/CalendarSync/` (CalDavClient, GoogleCalendarClient, GoogleOAuthService, NextcloudDavShiftCalendarPublisher, ExternalShiftCalendarPublisher, ShiftCalendarEventSerializer = ICS), Routen /api/external-calendars/*, `/oauth/google/callback`; Admin-Vorgaben (CalDAV-Adresse, Zielkalendername, Google-OAuth, read-only CalDAV-Test) unter Administrationseinstellungen; Background-Job `ReconcileShiftCalendarsJob` (appinfo/info.xml). Secrets verschlüsselt als sensitive User/App-Config (README „Externe Kalender“). Tests: `flzcalendar/tests/Service/CalDavClientTest.php`, `GoogleCalendarClientTest.php`, `GoogleOAuthServiceTest.php`, `ShiftCalendarEventSerializerTest.php` u.a.
- **Persönliche Standards/Filter speichern**: `flzcalendar/lib/Service/CalendarPreferenceService.php`, `PUT /api/preferences`.
- **Onboarding für Store-Neuinstallationen** ohne flz_organization: default-Gruppe `admin`, Admin-Banner zur Gruppenzuordnung, `GET/PUT /api/admin/onboarding` (CHANGELOG 0.15.2; `flzcalendar/lib/Service/CalendarOnboardingService.php`, `flzcalendar/js/components/onboarding-banner.js`).
- **Demo-Pack** (synthetisch, nur native Admins): `occ flzcalendar:demo:seed` (lib/Command/SeedDemoCommand.php), `POST /api/admin/demo-pack/install`.
- **Standalone-Modus ohne flz_organization** (ab 0.15.5): alle eingeloggten Konten sehen alle Kalender, verwalten eigene Einträge; Einschränkung über NC-App-Gruppen (CHANGELOG 0.15.5).

## Getestet (Arten/Umfang)

- 108 Test-/Support-Dateien unter `tests/`, davon 76 *Test.php; Runner tests/run.php + tests/run-js.mjs; Contract-Tests für Provider-Missing-Guards (`flzcalendar/tests/Service/ProviderAvailabilityGuardTest.php`, `OrganizationConsumerBoundaryTest.php`), Kategorie-A/B-Bundle (`CategoryABundleContractTest.php`, `LocalBaseIndependenceContractTest.php`), Controller-Execution/Security-Smoke, l10n-Katalog (tests/Ui/L10nCatalogContractTest.php), DDEV-Smoke-Skripte (tests/*.sh, `nextcloud-compatibility-smoke.php`).

## Freigegeben/Releases

- CHANGELOG-Versionen: 0.15.0 (2026-11-30, Store-stabil, signiert), 0.15.1 (2026-12-01), 0.15.2–0.15.5 (2026-12-01…04, u.a. Standalone-Dreh, Store-Auftritt, Onboarding), Unreleased (flz_shared 0.5.0 SuiteNavigation-Migration). Store-Evidence: docs/store-package-evidence.md, docs/rc-gate-evidence.md, docs/store-delivery-evidence.md; Zertifikatsantrag nextcloud/app-certificate-requests PR #1510 (ROADMAP CAL-STORE-08).

## Geplant (ROADMAP)

- `ROADMAP.md`: offene Staging-Abnahmen (FLZC-STAGING-ACCEPTANCE/-FOLLOWUP, L10N, Mobile), Store-Review-Prozess (CAL-STORE-07 Rest offen; Signierung/Upload eigene Freigabeschritte CAL-STORE-08). Zurückgestellt: externe Kalenderprovider-Freigabe (Export/Aktualisierung/Löschung prüfen), Betriebsstatus (Jobhistorie/Benachrichtigung), weitere Auswertungszeiträume. **Vor einem Rückimport** externer Kalender zu entscheiden: Zuständigkeit, Konfliktauflösung, Idempotenz etc. (kein Import implementiert).

## Unbekannt

- Ob die Store-Freigabe von 0.15.5 bereits im Store ausgerollt ist (ADR nennt Stand 2026-12-01; kanonische Quelle wäre Store-API `https://apps.nextcloud.com/api/v1/apps.json`, hier nicht abgefragt). Konkrete betriebliche Rechtsgrundlagen/Backup-Entscheidungen: `PRIVACY-DECISION-REQUIRED` in resources/privacy-processing.json.

## Datenmodell (Tabellen)

- Eigene DB-Tabellen (Migrationen lib/Migration/Version000001…000009): **`flz_calendar_entries`** (Dienste/Termine/Meetings inkl. Serien-/Parent-Referenzen) und **`flz_calendar_admin_access`** (historische Adminfreigaben, nur noch read-only Datenschutzprojektion; flz_shared `DbTemporaryAdminAccessRepository`). Keine Daten in Files/Team-Folders (README).

## Oeffentliche APIs/Vertraege

- HTTP-API (25 Routen, appinfo/routes.php): `GET /`, `/api/week`, `/api/range`; CRUD `/api/entries`; `/api/preferences` GET/PUT, `/api/preferences/shifts`, `/api/preferences/calendar-sync`; externe Kalender `/api/external-calendars` (+caldav POST, DELETE {provider}, google/start, `/oauth/google/callback`); Meetings `/api/meeting-gaps`, `/api/meetings`; Admin: demo-pack, google-oauth, caldav/test, calendar-defaults, onboarding.
- **Consumer** `flz_organization` PublicApi V1 (lib/… greift auf `OCA\FlzOrganization\PublicApi\V1\…`): `AbsenceQueryEvent`, `AbsenceEmployeeDiscoveryEvent`, `AbsenceInterval`, `ScheduleConflictQueryEvent` (als Consumer für Planer-Konflikte), `IntegrationCapabilityQueryEvent`, `HolidayCalendarProvider`, `OrganizationSnapshotService`/`OrganizationAuthorizationService` (über `flzcalendar/lib/Service/CalendarOrganization.php`/`OrganizationRuntime.php`).
- **Provider**: `ScheduleConflictQueryListener` (meldet eigene Dienste/Termine als `ScheduleConflict` mit `providerAppId 'flzcalendar'`), `IntegrationCapabilityQueryListener` provides `IntegrationCapabilities::SCHEDULE_CONFLICT_READ` + `SCHEDULE_BLOCK_WRITE` (lib/Listener/IntegrationCapabilityQueryListener.php).
- **Registry-Provider** (Event-basiert, registriert in lib/AppInfo/Application.php): `RegisterPersonalDataProvidersEvent` → `CalendarPersonalDataProvider`; `RegisterProcessingMetadataProvidersEvent` → `CalendarProcessingMetadataProvider`; `RegisterPermissionProvidersEvent` (flz_permission_matrix) → `CalendarPermissionProvider`. **Kein RetentionProvider** (Retention nur als Policy im privacy-processing.json, automatische Löschung deaktiviert).

## Berechtigungen

- `flzcalendar/lib/Permission/CalendarPermissionProvider.php` (Descriptor `flzcalendar` 1.0): native-Admin-Ausnahme (`calendar.entry.manage-all`, `calendar.read`, `calendar.meeting.search` mit `PermissionCondition::nextcloudAdmin()` — „ausdrücklich dokumentierte App-Ausnahme“, README „Rechte und Administration“), eigene Einträge (`calendar.entry.manage-own` = self + Organigramm-Rolle), Unterstellte über direkte Hierarchie (`calendar.entry.manage-subordinate`; BO/EB zusätzlich gemeinsamer Bürobereich), Peer-Gruppen (`calendar.entry.manage-peer`), eigene Konnektoren (`calendar.connector.manage-own`), System-Integration + Demo (`calendar.integration.manage-system`, `calendar.demo.install`, admin-only). Ohne flz_organization V1: fail-closed, nur Admin-/Self-Regeln mit Warning (CHANGELOG 0.15.1 Provider-Missing-Guards; 0.15.5 Standalone: Sichtbarkeit über NC-App-Gruppen `calendar_visible_groups` default `['admin']`).
- Fachlogik serverseitig in `flzcalendar/lib/Service/CalendarAccessService.php` + `flzcalendar/lib/Permission/NextcloudCalendarPermissionSource.php`.

## Datenschutz

- resources/privacy-processing.json (Processings u.a. `calendar_entry_management`, externe Verbindungen, abgeleitete Kalenderveröffentlichungen, historische Adminfreigaben); Rechtsgrundlage/Backup/Restore/Einschränkung als `PRIVACY-DECISION-REQUIRED`; Retention-Policy: **P24M nach Ende des Kalenderjahres, delete**, automatische Ausführung deaktiviert bis getesteter Vertrag.
- `flzcalendar/lib/Privacy/CalendarPersonalDataProvider.php`: subjectgebundene Art.-15-Auskunft eigener Dienste/Termine, Filter-Standards, Standard-Dienstzeiten, Sync-Status, externe Anbieter; andere Meetingbeteiligte nur abstrakt, Filter-Personen nur gezählt; keine Secrets (README „Datenschutz-Auskunft“). `CalendarProcessingMetadataProvider.php` liefert Policy-Metadaten an flz_data_protection. Tests: `flzcalendar/tests/Service/CalendarPrivacyProviderTest.php`, `ProcessingMetadataProviderTest.php`.

## Cross-App-Integrationen

- Siehe `_planung-uebersicht.md`: flz_organization V1 (Org-Snapshot, Feiertage, Abwesenheits-/Konflikt-Events), flzplaner (Assistenz-Konflikte beidseitig via ScheduleConflictQueryEvent), flzurlaub (Urlaubsmarkierungen via AbsenceQueryEvent), flz_data_protection + flz_permission_matrix (Provider-Registrierung), orgsuite (SuiteMenuCapability-Consumer).

## UI/Navigation

- lib/Listener/StandaloneNavigationListener.php (Order **80**, Eintrag „Kalender“, Route `flzcalendar.page.index`) — dünne Subklasse des Vendor-`SuiteNavigation\StandaloneNavigationListener` aus `flz_shared` 0.5.0; liest orgsuite `SuiteMenuCapability` (`menu_enabled`, `menu_apps.flz`) über öffentliche `OCP\Capabilities\ICapabilitiesManager`-API, Fallback eigener Eintrag bei `menu_enabled === false` oder fehlender App-ID (SuiteMenu-Vertrag 2026-12-01; CHANGELOG Unreleased). orgsuite-Katalog: `orgsuite/resources/flz-product-catalog.json` Eintrag `flzcalendar` order 80.
- Frontend: js/main.js, js/admin.js, 10 Komponenten (week-table, calendar-filters, entry-dialog, meeting-finder, external-calendars, shift-defaults, shift-calendar-sync, onboarding-banner, tab-navigation, week-navigation, calendar-cell), 6 Module, templates/index.php + `admin.php` laden js/shared/*.

## Portierbarkeit (Plattformabhaengigkeit)

- Nutzt ausschließlich OCP\*-Schnittstellen (AppFramework, IDBConnection, IEventDispatcher, ICapabilitiesManager, INavigationManager via Vendor); keine privaten NC-APIs (CHANGELOG Unreleased). NC 33–35, PHP ≥8.3. Eigene DB-Tabellen (Migrationen), JS-Bundles app-lokal, vendor/flz-shared namespace-isoliert (`OCA\FlzCalendar\Vendor\Filzmann\Shared`). Keine LocalBase-Runtime mehr (CHANGELOG: LocalBaseIndependenceContractTest).

## Umfang (LOC, Klassen, Tests)

- PHP: 76 Dateien, **6.462 LOC** (find lib -name "*.php" | xargs wc -l); JS: **3.065 LOC**; Tests: 108 Dateien (76 *Test.php).

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet

- Reife: **Production/Store-stabil** (ADR 0005), signierte Releases, umfangreiche Contract-Tests, fail-closed Standalone. Kernwert: gemeinsame Wochen-/Monats-Dienst- und Terminplanung ohne parallele persönliche Kalender (info.xml) inkl. Meetinglückensuche. USPs: Export eigener Dienste zu Nextcloud/externen CalDAV (export-only), Urlaubs-/Assistenz-Konflikte read-only, Feiertage via org-Vertrag. Lücken/Komplexität: externe Kalender nur Export (Rückimport bewusst offen), Retention-Automatik deaktiviert, viele PRIVACY-DECISION-REQUIRED, hohe Komplexität durch Sync-Job/DAV/CalDAV/OAuth.
