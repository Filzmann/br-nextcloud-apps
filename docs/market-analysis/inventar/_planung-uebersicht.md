# Planungs-Apps Uebersicht — Cross-App-Integrationen & Abgrenzung

Analyse-Datum: 2026-12-06 (UTC). Scope: `flzcalendar`, `flzplaner`, `flzurlaub`, `flzroom` (App-ID `flzrooms`). Quellen: jeweilige Repos, `config/workspace-repositories.tsv`, docs/architecture-decisions/0005-…md, `docs/public-v1-contract-inventory.md`, `flz_organization/lib/PublicApi/V1/`, `orgsuite/`, `flz_shared/`.

## 1. Was plant was? (Abgrenzung, Doppelungen/Ueberschneidungen)

| App | Plant | Zeitraumgranularitaet | Kernobjekt | UI-Matrix |
| --- | --- | --- | --- | --- |
| `flzcalendar` (0.15.5) | **Dienste („Dienst/Büro") + Termine + Meetings** von Personen; read-only Urlaubsmarkierungen; Feiertage | Woche/Monat, stundengenau; wiederkehrende Serien | `flz_calendar_entries` (Kalendereintrag) | Wochen-/Monatsmatrix (Tage oder Personen als Zeilen) |
| `flzplaner` (0.7.0-rc.3) | **Wunschdienstplan für Assistenzteams (ASN)** — Urlaub bewusst **nicht** hier (README: „liegt ausschließlich in flzurlaub") | Monat, Schicht-Slots pro Tag | `flz_planer_month_plans`, `shift_slots`, `shift_candidates` | Monatsplan + mobile Tagesliste; Status draft→planned→approved |
| `flzurlaub` (0.8.2) | **Urlaub/Abwesenheiten** (ganztägig, planned vs. approved) + Ferien/Feiertage als read-only Ebene | Jahr (Tagesmatrix) | `flz_vacation_vacations` | Jahresmatrix |
| `flzrooms` (0.13.4) | **Raumbelegung/Buchungen** (kollisionsfrei) | Monat, Uhrzeit | `flz_room_bookings`, `flz_room_rooms` | Monatsmatrix |

- **Keine echte fachliche Doppelung**, aber **bewusste Ueberschneidung der Konfliktlogik**: Wer wann wo arbeitet, ist in drei Apps sichtbar — flzcalendar (Dienst/Termin), flzplaner (Assistenzschicht), flzurlaub (Urlaub). Geloest über den gemeinsamen Konflikt-Event, nicht über geteilte Tabellen (siehe §2).
- Naechste Ueberschneidung (geplant, noch nicht umgesetzt): **Direktbuchung von Räumen aus Kalender/Planer** via `ROOM_AVAILABILITY_READ`/`ROOM_BOOKING_WRITE` (flzroom ROADMAP; noch kein Consumer im Workspace).
- Gemeinsame Ebene in allen vier: **Feiertage/Ferien + Kalenderkontext** kommen immer von `flz_organization` V1 (OpenHolidays, ODbL) — keine app-eigenen Feiertagsdaten.

## 2. flz_organization — oeffentliche V1-Vertraege (zentrale Integrationsschicht)

Vertrag-Klassen in `flz_organization/lib/PublicApi/V1/`: `Contract` (APP_ID `flz_organization`, VERSION `1.0`, `supports()`), `OrganizationSnapshot(Service)`, `OrganizationAuthorizationService`, `CalendarContextProvider`/`CalendarContextSnapshot`, `HolidayCalendarProvider`/`HolidayCalendarSnapshot`, `AbsenceQueryEvent`/`AbsenceEmployeeDiscoveryEvent`/`AbsenceInterval`, `ScheduleConflictQueryEvent`/`ScheduleConflict`, `IntegrationCapabilityQueryEvent`/`IntegrationCapabilities`, `AssistantContextListener` (registriert in `flz_organization/lib/AppInfo/Application.php`).

- `IntegrationCapabilities` (`flz_organization/lib/PublicApi/V1/IntegrationCapabilities.php`): `absence.read`, `schedule.conflicts.read`, `schedule.block.write`, `room.availability.read`, `room.booking.write`, `assistant.schedule.read` — „verfuegbar, nicht berechtigt; Schreibrechte prueft immer die anbietende App".
- Provider-Matrix (wer meldet welche Capability via `IntegrationCapabilityQueryEvent`):
  - `flzurlaub` → `ABSENCE_READ` (lib/Listener/IntegrationCapabilityQueryListener.php)
  - `flzcalendar` → `SCHEDULE_CONFLICT_READ` + `SCHEDULE_BLOCK_WRITE`
  - `flzrooms` → `ROOM_AVAILABILITY_READ` + `ROOM_BOOKING_WRITE`
  - `flzplaner` → eigener Listener vorhanden (Assistenz-Konflikte; `ASSISTANT_SCHEDULE_READ` wird org-seitig über `AssistantContextListener`/PlanerTeamCatalogGateway abgedeckt)
- Parent-Inventar `docs/public-v1-contract-inventory.md` (Stand 27.11., Anbieter-Spalte 05.12. aktualisiert): `CalendarContextProvider`/`HolidayCalendarProvider`/`OrganizationSnapshot`/`AbsenceQueryEvent`/`ScheduleConflictQueryEvent`/`IntegrationCapabilityQueryEvent` alle „implementiert" mit Consumer-Angabe (flzcalendar, flzurlaub, flz_kapazitaet etc.). Hinweis: Der dort genannte `VacationAuthorizationSnapshot V1` (flzurlaub→flzcalendar) ist im Code nicht mehr auffindbar — durch `AbsenceQueryEvent` ersetzt.

### Urlaubs-Abwesenheiten an andere Apps (Event-Fluss)

- **Provider**: `flzurlaub` — `AbsenceQueryListener` liefert `AbsenceInterval` (geplant = Hinweis `STATUS_PLANNED`, genehmigt = blockierend `STATUS_APPROVED`); `AbsenceEmployeeDiscoveryListener` liefert nur betroffene **UIDs** (keine Notizen; README flzurlaub Abs. 1). Registrierung mit `class_exists`-Guard (`flzurlaub/lib/AppInfo/Application.php`).
- **Consumer**: `flzcalendar` (`flzcalendar/lib/Service/AbsenceService.php`: read-only Markierungen; `assertShiftWritable()` blockiert Dienste in genehmigtem Urlaub), `flzplaner` (`flzplaner/lib/Service/PlanningHintService.php`: read-only Planungshinweise), `flz_akut` (`flz_akut/lib/Service/AbsenceGateway.php`). Alle fail-closed (leere Liste) ohne Provider.

### Schedule-Konflikte (bidirektional calendar <-> planer, plus urlaub)

- `ScheduleConflictQueryEvent` (definiert in flz_organization V1) wird gefeuert von: `flzcalendar` (`PlanningConflictService.php` — fragt Planer-Assistenzschichten ab, zeigt „Assistenz“/„AS“-Sperrzeiten, `SCHEDULE_BLOCK_WRITE`), `flzplaner` (`PlanningHintService.php`), `flzurlaub` (VacationService.php — genehmigter Urlaub vs. Kalender-Dienste).
- Antworten liefern: `flzcalendar` (`ScheduleConflictQueryListener.php`, providerAppId `flzcalendar`, Label „Dienst/Büro"/„Termin") und `flzplaner` (`ScheduleConflictQueryListener.php`, providerAppId `flzplaner`, Label „Assistenz", Typ `shift`). README flzcalendar: „Überlappende manuelle und regelmäßige Kalenderdienste werden verhindert; ohne FlzPlaner bleibt der Kalender eigenständig nutzbar."

### Weitere flzplaner-V1-Schnittstelle

- `OCA\FlzPlaner\PublicApi\V1\AcuteShiftCatalogProvider`/`AcuteShiftTeam` (read-only ASN-Teamkatalog pro Büro; contractVersion `1.0`). Consumer: `flz_akut/lib/Service/PlanerCatalogGateway.php` (MISSING/INCOMPATIBLE/AVAILABLE/UNAVAILABLE, fail-closed) und `flz_organization/lib/Service/PlanerTeamCatalogGateway.php` (AssistantContext).

## 3. orgsuite — gemeinsame Navigation (SuiteMenu-Vertrag 2026-12-01)

- `orgsuite` („Filzmann Hub", 0.4.0-rc.1) publiziert `SuiteMenuCapability` (`orgsuite/lib/Capability/SuiteMenuCapability.php`): `['orgsuite' => ['menu_enabled' => bool, 'menu_apps' => ['flz' => [...], 'br' => [...]]]]` über die oeffentliche `OCP\Capabilities\ICapabilitiesManager`-API.
- Produktkatalog `orgsuite/resources/flz-product-catalog.json` (VERSION 1, `orgsuite/lib/Catalog/FlzProductCatalog.php`): FLZ-Produkte mit Order/Route — `flzcalendar` 80, `flzplaner` 81, `flzurlaub` 82, `flzrooms` 83, danach flzrecruitment 84, flzbqplanung 85, flz_akut 86.
- Jede Planungs-App registriert ihren **eigenen** Hauptnavigationseintrag (gleiche Order/ID, z. B. flzcalendar Order 80 „Kalender"), wenn orgsuite inaktiv ist ODER `menu_enabled === false` ODER die eigene App-ID in `menu_apps.flz` fehlt (Fallback gegen stilles Verschwinden; verbindlich seit Simon 2026-12-01). Umsetzung: lib/Listener/StandaloneNavigationListener.php als duenne Subklasse des Vendor-Moduls `SuiteNavigation` aus dem app-lokalen `flz_shared` 0.5.0 (CHANGELOG Unreleased in allen vier Apps). „Navigation erteilt keine Rechte."

## 4. Gemeinsame flz_shared-Nutzung (Kategorie-A, app-lokal gebündelt)

- Bibliothek `flz_shared/packages/`: `php-runtime` (src: `AdminAccess`, `Controller`, `Model`, `Service`, **`SuiteNavigation`**) und `browser` (src: `api-client.js`, `l10n.js`, `model.js`, `overlay.js`, `repository.js`, `tabs.js`, `ui.js`, `pdfjs-loader.js`) + `pdfjs`.
- Jede App bündelt app-lokal und namespace-isoliert: PHP vendor/flz-shared/ (`OCA\<App>\Vendor\Filzmann\Shared`, Lock `flz-shared.lock.json`, Runtime 0.5.0), Browser js/shared/ (Global `window.OCA.<App>.Shared`, Lock js/shared/flz-shared.lock.json; Browser-Versionen je App: flzplaner 0.1.0, flzcalendar 0.2.0, flzrooms 0.4.0 — Versionsstand laut README/CHANGELOG). Lizenz AGPL, sha256-gepinnt (ROADMAP CAL-STORE-05).
- Geteilt werden u. a.: `SuiteNavigation` (orgsuite-SuiteMenuCapability-Consumer), `AdminAccess\DbTemporaryAdminAccessRepository` (nutzt z. B. flzcalendar-Tabelle `flz_calendar_admin_access`), Kategorie-A-Frontend-Module (ApiClient/Model/Repository/l10n/overlay/tabs). Kategorie-B (flz_organization & Co.) wird **nicht** gebündelt, nur über oeffentliche V1-Vertraege konsumiert (ADR 0001; ROADMAP CAL-STORE-06).

## 5. Store-/Production-Status (laut ADR 0005)

- ADR 0005 (`docs/architecture-decisions/0005-store-apps-in-production-no-breaking-changes.md`, entschieden 2026-12-01): Apps mit freigegebenem (nicht-nightly) Store-Release sind **Production**, Breaking Changes ausgeschlossen (API, Cross-App-Vertraege, DB-Migrationen nur additiv, Berechtigungsmodell, Store-Metadaten, Dateiformate). Aktuell genannt: **`flzrooms` (0.13.1/0.13.2), `flzcalendar` (0.15.0/0.15.1), `flzurlaub` (0.7.0/0.7.1)** — freigegeben seit 2026-11-30, Patches seit 2026-12-01.
- Daraus abgeleitet (CHANGELOG-Prüfung): `flzcalendar` 0.15.5, `flzurlaub` 0.8.2, `flzrooms` 0.13.4 → **Production**. **`flzplaner` 0.7.0-rc.3 → rc/dev, nicht im Store, nicht Production** (kein Store-Eintrag im CHANGELOG, nicht in ADR 0005; ADR: rc im Store erst Production, wenn nicht mehr als Nightly markiert).
- Konsequenz: flzcalendar/flzurlaub/flzrooms duerfen nur additiv erweitert werden (PATCH/MINOR, kein MAJOR); flzplaner ist noch frei bearbeitbar.

## 6. Export/Import (quer)

- **flzcalendar**: einziger Export im Quartett — persoenlicher Export eigener Dienste/Termine/Urlaube in den privaten **Nextcloud-DAV-Kalender** + **dienst-only Export** zu externen CalDAV (Kopano/manuell, Google OAuth, Apple; ICS via `ShiftCalendarEventSerializer`; HTTPS+SSRF; **Rückimport verboten**, ROADMAP listet „Vor einem Rückimport zu entscheiden“). Keine Import-Funktion.
- **flzplaner**: kein Export; geplant: persoenliche Monatsansicht „Alle meine Einsätze“ **mit PDF-Export** + optionale Kalenderverbindung (ROADMAP; pdfjs-loader im flz_shared-Browser-Bundle vorhanden, z. B. flzrooms 0.4.0).
- **flzurlaub**, **flzrooms**: kein Export/Import (reine Verwaltungs-Apps; Abgabe an andere Apps read-only via Events).

## 7. Berechtigungsmodell (quer)

- Einheitliches Muster: serverseitige Prüfung in `<App>AccessService`/`PermissionPolicy`; Doku + Maske ueber `flz_permission_matrix` V1 (`RegisterPermissionProvidersEvent` → jeweiliger *PermissionProvider, Descriptor `<app-id>` 1.0). Alle vier registrieren zusaetzlich `flz_data_protection`-Provider (PersonalDataProvider + ProcessingMetadataProvider; flzurlaub + flzrooms zusaetzlich RetentionProvider, flzrooms auch RetentionExecutionProvider V2).
- Gemeinsame Konvention: **nativer Nextcloud-Admin hat keinen automatischen fachlichen Vollzugriff** (Ausnahme bei flzcalendar: ausdruecklich dokumentierte native Admin-Ausnahme `calendar.entry.manage-all`); stattdessen **temporärer app-lokaler Admin-Vollzugriff ≤ 24 h**, verwaltet von der kanonischen Gruppe `Datenschutzbeauftragte` (flzurlaub, flzrooms) bzw. DPO **oder** zustaendiger EB (flzplaner); auditierbar in *_admin_access-Tabellen; Demo-Packs getrennt und synthetisch, nur native Admins.
- Rollenlogik ohne `flz_organization`: fail-closed bzw. Standalone ueber NC-App-Gruppen (flzcalendar 0.15.5/flzurlaub 0.8.2: alle sehen alle, eigene Eintraege; flzrooms: native App-Gruppen-Aktivierung gewaehrt Lese-/Eigenschreibrechte). Mit flz_organization: Organigramm-Rollen/Hierarchie/Büro-Begrenzungen (Vorgesetzte, Peers mit gemeinsamem Buerobereich bei BO/EB; EB genehmigt ASN-Team; BL genehmigt EB/BO).

## 8. Datenschutz (quer)

- Alle vier mit resources/privacy-processing.json (Processing-Katalog, Policy-Metadaten only) + subjectgebundenem PersonalDataProvider; offene Rechtsgrundlagen/Backup/Restore als `PRIVACY-DECISION-REQUIRED` markiert (ADR 0002 Standalone-Privacy). Retention: flzcalendar P24M nach Jahresende (Autolöschung deaktiviert), flzurlaub REVIEW-only, flzrooms 1 Jahr Buchung / 6 Monate Admin-Historie + V2-Execution nach Aktivierung; flzplaner ohne RetentionProvider.

## 9. Portierbarkeit (quer)

- Alle vier: NC 33–35, PHP ≥ 8.3, ausschliesslich OCP\*-APIs, eigene DB-Tabellen (Migrationen), app-lokales JS + vendor/flz-shared, kein LocalBase mehr. Vollständig standalone lauffähig (Store-Installation ohne Begleit-Apps), optionale Provider fail-closed mit `class_exists`-Guards (seit 0.13.2/0.15.1/0.7.1 gegen HTTP-500 "Class not found" abgesichert).

## 10. Uebersicht: Umfang & Status

| App (Dir) | App-ID | Version | Status (ADR 0005) | PHP LOC / Dateien | JS LOC | Tests (Dateien / *Test.php) | Tabellen | Eigene PublicApi V1 |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| flzcalendar | flzcalendar | 0.15.5 | **Production (Store)** | 6.462 / 76 | 3.065 | 108 / 76 | flz_calendar_entries, flz_calendar_admin_access | nur Consumer/Listener (keine eigene Klasse) |
| flzplaner | flzplaner | 0.7.0-rc.3 | rc/dev (nicht im Store) | 4.694 / 57 | 2.055 | 80 / 39 | 11 flz_planer_* | **AcuteShiftCatalogProvider/AcuteShiftTeam** (→ flz_akut, flz_organization) |
| flzurlaub | flzurlaub | 0.8.2 | **Production (Store)** | 3.455 / 50 | 1.060 | 74 / 39 | flz_vacation_vacations, flz_vacation_admin_access | Events (AbsenceQuery/Discovery-Listener) |
| flzroom | flzrooms | 0.13.4 | **Production (Store)** | 4.385 / 58 | 2.005 | 88 / 47 | 6 flz_room_* | Capability-Events (ROOM_*) |
