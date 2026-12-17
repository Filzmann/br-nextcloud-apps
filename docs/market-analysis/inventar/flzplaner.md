# Inventar: flzplaner

Analyse-Datum: 2026-12-06 (UTC). Nur Lesezugriff; Quellen sind Datei:Zeile bzw. Datei sowie Repo-interne Dokumente.

- Repo/Stand: `/home/filzmann/projects/br-nextcloud-apps/flzplaner`, Commit `03e28d8` vom 2026-12-05 ("chore(skills): work-in-nextcloud-app …"), Working Tree clean (0 dirty files). App-ID laut `config/workspace-repositories.tsv`: `flzplaner`.
- Identitaet: App-ID `flzplaner`, Name „Filzmann Assistenzplanung", Version **0.7.0-rc.3**, Lizenz AGPL, Kategorie `organization`, Namespace `FlzPlaner`, NC-Support **33–35**, PHP min 8.3 (appinfo/info.xml). **Harte Abhaengigkeiten: keine** (nur NC/PHP deklariert). Optionale Kategorie-B (fail-closed): `flz_organization` (V1-Org-Vertrag Pflicht für Fachrechte; ohne: Standalone über NC-Gruppen), `flzurlaub` (Urlaubs-Hinweise via AbsenceQueryEvent), `flzcalendar` (Konflikt-Hinweise via ScheduleConflictQueryEvent), `flz_data_protection`, `flz_permission_matrix`, `orgsuite`. Gebündelt: vendor/flz-shared PHP-Runtime 0.5.0 + js/shared/ Browser-Bundle 0.1.0 (Lock-Dateien vorhanden, Global `window.OCA.FlzPlaner.Shared`).
- Status: **dev/rc — nicht im Store, nicht Production**. Version `0.7.0-rc.3`; ADR 0005 nennt nur `flzrooms`, `flzcalendar`, `flzurlaub` als Store-Production — `flzplaner` fehlt. CHANGELOG enthält keine Store-Freigabe („Store" kommt nicht vor). README: Produktbundle/Installer noch nicht auslieferungsfähig ohne kompatibles flz_organization.

## Implementierter Funktionsumfang (Nachweis: Datei, Test)

- **Monatliche Wunschdienstplanung für Assistenzteams** (README Abs. 1): Assistenzteams aus zentral konfigurierten Nextcloud-Gruppen (Präfix aus Org-Definition), Monatsplan mit Status-Workflow **`draft` → `planned` → `approved`**; genehmigte Pläne gegen Wünsche/Zuweisungen/Bemerkungen gesperrt bis ausdrücklicher Rücknahme (lib/Controller/ApiController.php `transitionMonthStatus`, `flzplaner/lib/Service/ScheduleService.php`, `flzplaner/lib/Store/ShiftPlanStore.php`, `flzplaner/lib/Model/ShiftSlot.php`/`ShiftCandidate.php`/`ShiftDefinition.php`).
- **Schicht-Slots und Kandidaten**: eigene Wünsche als Lieblingsschicht oder „nur im Notfall“, team-sichtbare Anmerkung (`updateCandidateMetadata`), Fremdzuweisungen nur durch EB+Team (`addShiftCandidate`/`removeShiftCandidate`); Routen `/api/teams/{teamCode}/months/{month}/slots/...`.
- **Team-Konfiguration & Büro-Zuordnung**: variable Schichten/Teameinstellungen durch zuständige EB (`saveTeamSettings`, `flzplaner/lib/Service/TeamSettingsService.php`, `ShiftConfigService.php`); eine EB genau einem Büro (`team_bureau#save`, `flzplaner/lib/Service/TeamBureauAssignmentService.php`/`TeamBureauAssignmentPolicy.php`) — Büroleitung allein erteilt keine Planungsrechte (README).
- **Persönliche Workload-Grenzen** (min/max pro Kalenderwoche und Monat, `savePersonalWorkload`, `flzplaner/lib/Service/WorkloadPreferenceService.php`, Tabelle `flz_planer_workload_limits`); EB sieht Team-Auslastung mit Text-Markierung von Unter-/Überschreitung (README).
- **Regelmäßige (feste) Schichten + Festschichtkonflikte**: `savePersonalRegularShifts`, `reportFixedConflict`/`resolveFixedConflict` (`flzplaner/lib/Service/FixedShiftService.php`, Tabelle `flz_planer_fixed_conflicts`).
- **Tagesnotizen** (`saveDayNote`, `flzplaner/lib/Model/DayNote.php`).
- **Read-only Planungshinweise** ohne Schreibwirkung: Urlaub (AbsenceQueryEvent) + Kalender-/Assistenzbelegung (ScheduleConflictQueryEvent) aggregiert in `flzplaner/lib/Service/PlanningHintService.php` (datensparsam; Tests `flzplaner/tests/ScheduleConflictQueryListenerTest.php`).
- **Eigenes Provider-Verhalten**: lib/Listener/ScheduleConflictQueryListener.php veröffentlicht aktive Assistenzzuweisungen read-only als `ScheduleConflict('shift', …, 'Assistenz', 'flzplaner')` — flzcalendar blockiert damit überlappende Dienste (README; beidseitig eigenständig nutzbar).
- **Eigener oeffentlicher V1-Katalog**: `flzplaner/lib/PublicApi/V1/AcuteShiftCatalogProvider.php` + `AcuteShiftTeam.php` — read-only ASN-Teamkatalog (Teamcode, DisplayName, Büro, Schicht-Templates, Assistenten) für Büro-Schlüssel; unzugeordnete Teams fail-closed nicht ausgeliefert. Consumer: `flz_akut/lib/Service/PlanerCatalogGateway.php` (Status MISSING/INCOMPATIBLE/AVAILABLE, contractVersion '1.0') und `flz_organization/lib/Service/PlanerTeamCatalogGateway.php`.
- **Temporärer fachlicher Admin-Vollzugriff** ≤ 24 h: verwaltet von Gruppe `Datenschutzbeauftragte` ODER zuständiger EB mit Teammitgliedschaft — nativer Admin allein genügt nicht; auditierbar (lib/Controller/TemporaryAdminAccessController.php, `flzplaner/lib/Service/PlanerTemporaryAdminAccessManagerPolicy.php`, Routen /api/admin/full-access*, Tabelle `flz_planer_admin_access`). Demo-Pack getrennt für native Admins (`occ flzplaner:demo:seed`).
- **Mobile Tagesliste** (semantische Liste statt Matrix auf Smartphone-Viewports, README).
- **IntegrationCapability**: lib/Listener/IntegrationCapabilityQueryListener.php (provides Capability — siehe Übersicht; Konstanten in flz_organization `IntegrationCapabilities`; Planer liefert `ASSISTANT_SCHEDULE_READ`-Bezug über org `AssistantContextListener`).

## Getestet (Arten/Umfang)

- 80 Dateien unter `tests/`, davon 39 *Test.php; Runner tests/run.php, tests/run-js.mjs; Contract-Tests: `RouteContractTest.php`, `MigrationContractTest`/`MigrationExecutionTest`, `ProviderMissingGuardsTest.php`, `CategoryABundleContractTest.php`, `AccessSmokeContractTest.php`, `IntegrationCapabilityListenerTest.php`, DDEV-/HTTP-/Browser-Smoke (*.sh, `integration/`), JS-Tests (tests/js).

## Freigegeben/Releases

- CHANGELOG: 0.7.0-rc.1…rc.3 (2026-12-01); kein stabiler Store-Release. NC-33→34-Upgrade mit synthetischen Bestandsdaten geprüft (README „Staging-Kompatibilität“); NC 35.0.1 Fresh/Upgrade/Smokes grün, NC 36 ungeprüft (CHANGELOG).

## Geplant (ROADMAP)

- `ROADMAP.md`: Staging-Abnahmen (Admin-Vollzugriff DPO/EB, Rechte-/Datenschutzprüfung, Monatsplan, mobile Tagesliste). **Geplante Erweiterungen**: persönliche Monatsansicht „Alle meine Einsätze“ **mit PDF-Export** und optionaler Kalenderverbindung; Benachrichtigungen für Planungs-/Statusänderungen; teambezogene Regel-Erweiterungen. Davor zu klären: Exportformate/Zielsysteme/Datenschutzumfang, Benachrichtigungskanäle. Zurückgestellt: FLZP-L10N.

## Unbekannt

- Ob/wann ein Store-RC oder stabiler Release erfolgt (keine Store-Evidence in `docs/` — nur architecture/l10n/manual-Acceptance vorhanden, keine store-*.md). Ob `flz_planer_vacation_requests` (in Migration-Scan sichtbar) produktiv genutzt wird — Zweck nicht dokumentiert.

## Datenmodell (Tabellen)

- Migrationen lib/Migration/Version000001…000009: **`flz_planer_team_settings`** (inkl. `bureau_key`), **`flz_planer_month_plans`**, **`flz_planer_shift_slots`**, **`flz_planer_shift_candidates`**, **`flz_planer_day_notes`**, **`flz_planer_workload_limits`**, **`flz_planer_regular_shifts`**, **`flz_planer_fixed_conflicts`**, **`flz_planer_team_bureau`**, **`flz_planer_admin_access`**, **`flz_planer_vacation_requests`**.

## Oeffentliche APIs/Vertraege

- HTTP-API (17 Routen, appinfo/routes.php): `GET /`, `/api/state`, `/api/teams/{teamCode}/months/{month}`; POST Status/Settings/Büro/Notiz/Candidates/Workload/RegularShifts/FixedConflict; Admin: demo-pack, /api/admin/full-access*.
- **Eigene PublicApi V1**: `OCA\FlzPlaner\PublicApi\V1\AcuteShiftCatalogProvider`/`AcuteShiftTeam` (read-only; Consumer flz_akut, flz_organization).
- **Consumer** flz_organization V1: `OrganizationSnapshotService` (`PlanerOrganizationGateway.php`), `AbsenceQueryEvent`/`AbsenceInterval`, `ScheduleConflictQueryEvent`; **Provider**: `ScheduleConflictQueryListener` (Assistenz-Konflikte), `IntegrationCapabilityQueryListener`.
- Registry-Events (lib/AppInfo/Application.php): PersonalDataProvider + ProcessingMetadataProvider (flz_data_protection), PermissionProvider (flz_permission_matrix). **Kein RetentionProvider.**

## Berechtigungen

- `flzplaner/lib/Permission/PlanerPermissionProvider.php`: pro Assistenzteam (Gruppe): `plan.team.read`; own: `plan.assignment.manage-own`, `plan.assignment.preference.manage-own`, `plan.workload.manage-own`, `plan.fixed-shift.manage-own` (jeweils Team + self); EB+Team: `plan.assignment.manage-team`, `plan.team-settings.manage`, `plan.status.transition`, `plan.workload.read-team`, `plan.fixed-conflict.resolve`; app-weit: `plan.demo.manage` (native admin), `plan.admin-grant.manage` (Gruppe Datenschutzbeauftragte ODER EB+Team). Serverseitige Detailprüfung: `flzplaner/lib/Service/PlanerPermissionPolicy.php`, `TeamAccessService.php`. Nativer Admin hat **keinen** automatischen fachlichen Zugriff (README).

## Datenschutz

- resources/privacy-processing.json (Wunschdienstplanung + temporäre Adminfreigaben; Rechtsgrundlagen/Retention/Backup als `PRIVACY-DECISION-REQUIRED`). `flzplaner/lib/Privacy/PlanerPersonalDataProvider.php` (subjectgebundene Auskunft inkl. eigenem Freigabebezug, ohne andere Admin-Kennungen), `PlanerProcessingMetadataProvider.php`. Kein RetentionProvider.

## Cross-App-Integrationen

- flz_organization V1 (Org-Definition, EB-Rolle, Teamgruppen-Präfix, Events); flzcalendar (Konflikt-Events beidseitig: Planer liefert „Assistenz“-Sperren, konsumiert Kalender-Konflikte als Hinweise); flzurlaub (Urlaubs-Hinweise via AbsenceQueryEvent); flz_akut + flz_organization konsumieren eigenen `AcuteShiftCatalogProvider` V1; orgsuite SuiteMenu; flz_data_protection/flz_permission_matrix Provider-Registrierung. Details: `_planung-uebersicht.md`.

## UI/Navigation

- lib/Listener/StandaloneNavigationListener.php (Order **81**, „Assistenzplanung“, Route `flzplaner.page.index`), Vendor-Subklasse aus flz_shared 0.5.0 `SuiteNavigation` (SuiteMenuCapability-Consumer mit menu_apps-Fallback). orgsuite-Katalog `flz-product-catalog.json`: `flzplaner` order 81. Frontend: js/main.js, js/admin.js, js/admin-access.js + js/shared/.

## Portierbarkeit (Plattformabhaengigkeit)

- Nur OCP\* (IGroupManager, IEventDispatcher, IAppManager in Gateway), NC 33–35 (33.0.7→34.0.2 Upgrade geprüft, 35.0.1 Fresh/Upgrade), PHP ≥8.3; eigene Tabellen; app-lokales vendor/flz-shared/js/shared; kein LocalBase (CHANGELOG).

## Umfang (LOC, Klassen, Tests)

- PHP: 57 Dateien, **4.694 LOC**; JS: **2.055 LOC**; Tests: 80 Dateien (39 *Test.php).

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet

- Reife: **rc-Stadium** (0.7.0-rc.3, kein Store-Release, ADR-0005 nicht anwendbar), aber mit Contract-Tests, Provider-Missing-Guards, DDEV-Smokes und dokumentierter NC-33–35-Breite. Kernwert: monatliche Wunschdienstplanung für Assistenzteams mit EB-geführtem Status-Workflow (draft→planned→approved) — Urlaub bewusst ausgegliedert in flzurlaub (README Abs. 1: „Urlaubsplanung liegt ausschließlich in der separaten App flzurlaub“). USPs: fünf getrennte EB-Teamrechte, Workload-Grenzen, Festschichtkonflikte, own PublicApi-V1-Katalog für flz_akut, DPO/EB-gesteuerter temporärer Admin-Vollzugriff. Lücken: kein Store-Release, kein Export (PDF erst geplant), kein RetentionProvider, Urlaubsantrag-Tabelle `flz_planer_vacation_requests` unklar.
