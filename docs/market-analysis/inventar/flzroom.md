# Inventar: flzroom (App-ID: flzrooms)

Analyse-Datum: 2026-12-06 (UTC). Nur Lesezugriff. Repo-Ordner `flzroom`, App-ID laut `config/workspace-repositories.tsv` und appinfo/info.xml: **`flzrooms`**.

- Repo/Stand: `/home/filzmann/projects/br-nextcloud-apps/flzroom`, Commit `d4c3a15` vom 2026-12-05, Working Tree clean (0 dirty files).
- Identitaet: App-ID `flzrooms`, Name „Filzmann Rooms", Version **0.13.4**, Lizenz AGPL, Kategorie `organization`, Namespace `FlzRooms`, NC-Support **33–35**, PHP min 8.3 (appinfo/info.xml). **Harte Abhaengigkeiten: keine** — README: „alleinstehend lauffähig; localbase wird nicht benötigt“, Store-Installation ohne Begleit-Apps funktionsfähig. Optionale Kategorie-B (V1-Verträge, deny by default / fail-closed): `flz_organization` (Snapshot, Kalenderkontext, Feiertage, Capability-Events), `flz_data_protection` (Privacy-Registry + RiskScope `ScopeAuthorizationQueryEvent`), `flz_permission_matrix`, `orgsuite`. Gebündelt: vendor/flz-shared/ + js/shared/ Browser-Bundle **0.4.0** (inkl. tabs/l10n/pdfjs-loader/overlay; CHANGELOG Unreleased).
- Status: **Production im offiziellen Nextcloud App Store** — ADR 0005 nennt `flzrooms`; CHANGELOG: 0.13.1 (2026-11-30) „Stabile Version für den offiziellen Nextcloud App Store" (Nachfolger 0.13.1-rc.1, signiert), 0.13.2 (2026-12-01) Patch. Aktuelle Version 0.13.4. Breaking Changes ausgeschlossen (ADR 0005).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)

- **Monatliche, zeitlich ausgerichtete Raumbelegung** mit **kollisionsfreien Buchungen** (Datum, Uhrzeit, Zweck, Titel): `GET /api/month/{month}`, CRUD `/api/bookings`, Kollisions-Exception `flzroom/lib/Exception/BookingConflictException.php`, `flzroom/lib/Service/BookingService.php`, `flzroom/lib/Repository/BookingRepository.php` (README Abs. 1).
- **Raumverwaltung**: CRUD `/api/rooms` (`flzroom/lib/Service/RoomService.php`, `RoomRepository.php`); Räume werden im eigenen Adminabschnitt „Filzmann Rooms“ eingerichtet (README); Admin-Dashboard-Layout pro Konto (`IUserConfig admin_dashboard_layout`, gelöscht bei Kontolöschung via `flzroom/lib/Listener/UserDeletedLayoutListener.php` und Deinstallation via `flzroom/lib/Repair/UninstallLayoutCleanup.php`; Routen `/api/admin/layout`).
- **Feiertage + Kalenderkontext** über flz_organization V1 (lib/Service/OrganizationHolidayCalendarService.php `HolidayCalendarProvider`, `OrganizationCalendarContextService.php` `CalendarContextProvider`); ohne Provider: keine Feiertage behauptet, UTC (ROADMAP ROOM-STORE-03/04).
- **Begründeter Fremdeingriff in fremde Buchungen** (Sekretariat, (stv.) Büroleitungen, (stv.) PDL, Geschäftsführung): nur mit Begründung 10–500 Zeichen **und** aktiver neutraler Risikoscope-Freigabe aus flz_data_protection (`ScopeAuthorizationQueryEvent`, Scope-ID `flzrooms.secretariat_foreign_booking_intervention`; CHANGELOG 0.13.3); atomare Speicherung von Mutation + minimiertem Audit + Benachrichtigungsqueue (`flzroom/lib/Service/SecretariatBookingInterventionService.php`, `SecretariatForeignBookingInterventionGuard.php`); Audit-Default 12 Monate (DPO konfigurierbar 30–1095 Tage / 1–3 Jahre), Queue-Retries 5 min/1 h/24 h, Success sofort gelöscht, dauerhaft fehlgeschlagen nach 30 Tagen (1–365 Tage) — `flzroom/lib/BackgroundJob/InterventionNotificationJob.php` (in info.xml registriert), `flzroom/lib/Notification/Notifier.php` (native NC-Benachrichtigung), Repositories `BookingInterventionAuditRepository`, `InterventionNotificationQueueRepository`. Routen: `/api/privacy/intervention-audit`, Retention-Policy/Holds (/api/privacy/retention-policy*, `/api/privacy/retention-holds`), Permission-Settings (`/api/privacy/permission-settings`).
- **Retention**: Default 1 Jahr ab Buchungsende, Adminfreigabe-Historie 6 Monate; `flzroom/lib/Privacy/RoomRetentionProvider.php` (read-only REVIEW-Vorschau, paginiert, datenminimiert) **und** `RoomRetentionExecutionProvider.php` (V2, löscht nach gültiger Aktivierung im Datenschutz-Center in app-eigener Transaktion; isolierte NC-34/PostgreSQL-16-Abnahme laut README).
- **Temporärer Admin-Vollzugriff** ≤ 24 h, verwaltet nur von Gruppe `Datenschutzbeauftragte`; nativer Admin allein genügt nicht (lib/Controller/TemporaryAdminAccessController.php, /api/admin/full-access*, Tabelle `flz_room_admin_access`).
- **Rechtezuordnung durch DPO**: Organigrammrollen je Einzelrecht zuordnen (default: alle Rollen außer `flz-AS`/flz-ASN-* dürfen lesen, eigene Buchungen verwalten, freie Titel lesen; `flzroom/lib/Service/RoomPermissionPolicyService.php`, `PermissionSettingsController.php`).
- **Standalone-Fallback ohne flz_organization**: native App-Aktivierung pro NC-Gruppe gewährt `ROOM_READ` + `BOOKING_MANAGE_OWN` + `BOOKING_TITLE_READ`; Raumverwaltung nur native Admins; Fremdeingriff/Rechtematrix/Retention/Admin-Vollzugriff fail-closed (ROADMAP, umgesetzt 29.11.2026, zentral in `flzroom/lib/Service/RoomAccessService.php`).
- **Demo-Pack** synthetisch für native Admins (`occ flzrooms:demo:seed`, lib/Command/SeedDemoCommand.php).

## Getestet (Arten/Umfang)

- 88 Dateien unter `tests/`, davon 47 *Test.php; Runner tests/run.php/`run-js.mjs`; Contract-Tests (Routen, Provider-Guards, StandaloneNavigationListenerTest Fälle a–g, Privacy-DDEV-Smoke); isolierte NC-34-SQLite- und NC-34/PostgreSQL-16-Abnahmen des Fremdeingriffs/Retention dokumentiert (README, ROADMAP) — synthetisch, keine reale DPO-Freigabe.

## Freigegeben/Releases

- CHANGELOG: 0.13.1 (2026-11-30, Store-stabil, signiert; davor 0.13.0 Store-Release), 0.13.2 (2026-12-01, Provider-Missing-Guards), 0.13.3 (2026-12-03), 0.13.4 (2026-12-04, Store-Auftritt), Unreleased (flz_shared 0.4.0 Browser-Bundle). Store-Evidence: docs/store-readiness.md, `store-package-evidence.md`, `store-delivery-evidence.md`, `rc-gate-evidence.md`, `release-evidence.md`, `standalone-manifest.md`.

## Geplant (ROADMAP)

- `ROADMAP.md`: Staging-Abnahmen (Admin-Vollzugriff, Fremdeingriff nach echter DPO-Entscheidung zum RiskScope — aktuell `configuration_missing`). Geplant: optionale **Direktbuchungen aus Kalender oder Assistenzplanung** (fachlicher Auslöser, Zielraum, Zeitraum, Besitzer*in noch zu klären — berührt flzcalendar/flzplaner-Capabilities `ROOM_AVAILABILITY_READ`/`ROOM_BOOKING_WRITE`), späterer In-App-Anfrageworkflow für Änderungswünsche fremder Buchungen (nur bei Bedarf + eigenem Vertrag).

## Unbekannt

- Ob 0.13.4 bereits im Store ausgerollt (ADR-Stand 2026-12-01; Store-API nicht abgefragt). Ob die RiskScope-Freigabe `flzrooms.secretariat_foreign_booking_intervention` in flz_data_protection real konfiguriert ist — laut ROADMAP derzeit `configuration_missing`, keine echte DPO-Bestätigung. Backup/Restore des Layout-Werts offen (ROADMAP).

## Datenmodell (Tabellen)

- Migrationen lib/Migration/Version000001…000004: **`flz_room_rooms`**, **`flz_room_bookings`**, **`flz_room_booking_audit`**, **`flz_room_notify_queue`**, **`flz_room_retention_holds`**, **`flz_room_admin_access`** (+ Indizes u.a. `flz_room_room_range`, `flz_room_notify_due`).

## Oeffentliche APIs/Vertraege

- HTTP-API (22 Routen, appinfo/routes.php): `GET /`, `/api/month/{month}`, `/api/rooms`; CRUD `/api/bookings`, `/api/rooms`; Admin/Privacy: demo-pack, `/api/admin/settings`, `/api/privacy/retention-policy` (+review), `/api/privacy/retention-holds`, `/api/privacy/permission-settings`, `/api/privacy/intervention-audit`, `/api/admin/layout`, /api/admin/full-access*.
- **Provider**: `IntegrationCapabilityQueryListener` provides `IntegrationCapabilities::ROOM_AVAILABILITY_READ` + `ROOM_BOOKING_WRITE` (noch kein Consumer in diesem Workspace gefunden außer Konstanten-Definition — geplante Direktbuchung aus Kalender/Planer, ROADMAP). **Consumer**: flz_organization V1 (`OrganizationSnapshotService`/`OrganizationSnapshot`, `HolidayCalendarProvider`, `CalendarContextProvider`/`CalendarContextSnapshot`, `IntegrationCapabilityQueryEvent`, `Contract`), flz_data_protection V1 (`ScopeAuthorizationQueryEvent` RiskScope; RegisterPersonalDataProviders/ProcessingMetadata/Retention/RetentionExecution-Events).
- Registry-Events in lib/AppInfo/Application.php: PersonalDataProvider, ProcessingMetadataProvider, RetentionProvider, RetentionExecutionProvider (V2), PermissionProvider (flz_permission_matrix).

## Berechtigungen

- `flzroom/lib/Permission/RoomPermissionProvider.php` (Descriptor `flzrooms` 1.0): Einzelrechte als Konstanten in `RoomPermissionPolicyService` — `ROOM_READ` (zugewiesene Org-Rollen + temp. Admin; AS/ASN serverseitig ausgeschlossen), `BOOKING_MANAGE_OWN` (self), `BOOKING_TITLE_READ` (freie Titel nur für zugewiesene Rollen — buchende Person + `flz-Sekretariat`, ROADMAP), `BOOKING_INTERVENE_FOREIGN` (zugewiesene Rolle + aktiver Risikoscope), `booking.intervention-audit.read` (DPO), `booking.manage-all` (native Admin + temp. App-Freigabe ≤24h), `ROOM_MANAGE` (zugewiesene Rollen + native Admin — erteilt keinen Buchungszugriff), `permission.assignments.manage`, `retention.manage`, `temporary-admin.manage` (jeweils DPO). Ohne gültigen Org-Snapshot: fail-closed + Standalone-Fallback (ROOM_READ/manage-own/title-read über native App-Gruppen).

## Datenschutz

- resources/privacy-processing.json (Processings `room_booking_management`, `secretariat_foreign_booking_intervention`, `temporary_admin_full_access`, `personal_admin_layout` — schema-konform ohne App-Präfix, CHANGELOG 0.13.3; `PRIVACY-DECISION-REQUIRED` für Rechtsgrundlagen). `flzroom/lib/Privacy/RoomPersonalDataProvider.php` (subjectgebunden), `RoomProcessingMetadataProvider.php`, `RoomRetentionProvider.php` (REVIEW-only), `RoomRetentionExecutionProvider.php` (V2-Löschung nach Aktivierung). Fremdeingriff-Audit + Benachrichtigungs-Retention app-lokal konfigurierbar.

## Cross-App-Integrationen

- flz_organization V1 (Snapshot/Rollen, Feiertage, Kalenderkontext, Capability-Events); flz_data_protection V1 (4 Provider + RiskScope für Sekretariats-Fremdeingriff); flz_permission_matrix; orgsuite SuiteMenu; **geplant**: Direktbuchung aus flzcalendar/flzplaner via `ROOM_AVAILABILITY_READ`/`ROOM_BOOKING_WRITE` (noch ohne Consumer). Details: `_planung-uebersicht.md`.

## UI/Navigation

- lib/Listener/StandaloneNavigationListener.php (Order **83**, „Räume“, Route `flzrooms.page.index`), Vendor-Subklasse flz_shared; orgsuite-Katalog `flz-product-catalog.json`: `flzrooms` order 83. Frontend: js/main.js, `settings-tabs.js` (nutzt gebündeltes `shared.ui.Tabs`), `room-management-settings.js`, `permission-settings.js`, `retention-policy.js`, `admin-access.js`, `admin.js`.

## Portierbarkeit (Plattformabhaengigkeit)

- Nur OCP\*; NC 33–35, PHP ≥8.3; eigene Tabellen; app-lokales flz_shared (Browser 0.4.0); kein LocalBase (README/standalone-manifest). Vollständig standalone lauffähig.

## Umfang (LOC, Klassen, Tests)

- PHP: 58 Dateien, **4.385 LOC**; JS: **2.005 LOC**; Tests: 88 Dateien (47 *Test.php).

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet

- Reife: **Production/Store-stabil** (ADR 0005), signiert, mit dokumentierten isolierten Runtime-Abnahmen (Fremdeingriff, Retention, Benachrichtigung). Kernwert: kollisionsfreie Raumbuchung in Monatsmatrix — einziger Ressourcen-/Raum-Planer im Portfolio. USPs: begründeter, auditierter Sekretariats-Fremdeingriff mit neutralem Risikoscope + Benachrichtigungsqueue, DPO-gesteuerte Rechtezuordnung, Retention V1 (REVIEW) + V2 (löschend), vollständig standalone. Lücken: RiskScope lokal `configuration_missing` (keine echte DPO-Freigabe), Direktbuchung aus anderen Apps erst geplant, kein Import/Export, Backup/Restore des Layouts offen.
