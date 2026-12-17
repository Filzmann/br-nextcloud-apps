# Inventar: flzurlaub

Analyse-Datum: 2026-12-06 (UTC). Nur Lesezugriff; Quellen sind Datei:Zeile bzw. Datei sowie Repo-interne Dokumente.

- Repo/Stand: `/home/filzmann/projects/br-nextcloud-apps/flzurlaub`, Commit `220c2bd` vom 2026-12-05, Working Tree clean (0 dirty files). App-ID laut `config/workspace-repositories.tsv`: `flzurlaub`.
- Identitaet: App-ID `flzurlaub`, Name „Filzmann Urlaubsplanung", Version **0.8.2**, Lizenz AGPL, Kategorie `organization`, Namespace `FlzUrlaub`, NC-Support **33–35**, PHP min 8.3 (appinfo/info.xml). **Harte Abhaengigkeiten: keine** (nur NC/PHP). Optionale Kategorie-B (fail-closed): `flz_organization` (Laufzeitbasis für Org/Autorisierung/Feiertage/Events), `flzcalendar` (Konfliktprüfung gegen Dienste/Termine), `flz_data_protection` (inkl. Retention-Registry), `flz_permission_matrix`, `orgsuite`. Gebündelt: vendor/flz-shared 0.5.0 + js/shared/ (Global `window.OCA.FlzUrlaub.Shared`).
- Status: **Production im offiziellen Nextcloud App Store** — ADR 0005 nennt `flzurlaub`; CHANGELOG: 0.7.0 (2026-11-30) „Stabile Version für den offiziellen Nextcloud App Store", signiert; 0.7.1 (2026-12-01) Patch. Aktuelle Version 0.8.2 (2026-12-04). Breaking Changes ausgeschlossen (ADR 0005).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)

- **Ganztägige Urlaubszeiträume** mit Status **planned vs. approved**: CRUD `/api/vacations` (lib/Controller/ApiController.php, `flzurlaub/lib/Service/VacationService.php`, `flzurlaub/lib/Model/Vacation.php`, `flzurlaub/lib/Repository/VacationRepository.php`); Overlap-/Konflikt-Exceptions (`flzurlaub/lib/Exception/VacationOverlapException.php`, `VacationConflictException.php`).
- **Jahresmatrix** mit Schulferien + gesetzlichen Feiertagen der organisationsweit konfigurierten Region als read-only Ebenen (inkl. Heiligabend/Silvester-Sonderdarstellung): Daten kommen über `HolidayCalendarProvider` V1 von flz_organization (OpenHolidays API, ODbL; normalisierte Jahresstände als AppConfig, täglicher Refresh durch `OCA\FlzOrganization\BackgroundJob\RefreshHolidayCalendarJob`; lib/Service/OrganizationHolidayCalendarService.php, `HolidayCalendarService.php`). Tests: `flzurlaub/tests/OrganizationHolidayCalendarServiceTest.php` (CHANGELOG 0.8.0 Fix).
- **Teamsichten**: Wechsel zwischen Geschäftsführung/Stab, Pflege, BO- und EB-Ansichten je Büro; AS + zuständige EB sehen ihr gemeinsames ASN-Team; Genehmigung durch zuständige EB (ASN-Teammitgliedschaft maßgeblich), BL/Stv. BL genehmigen EB und BO ihres Büros; Kolleg*innen-Bearbeitung und -Genehmigung sind getrennte, default deaktivierte Rechte (`flzurlaub/lib/Service/VacationViewDefinitionService.php`, `VacationVisibilityPolicy.php`, `VacationAuthorizationPolicy.php`, `VacationAccessService.php`).
- **Admin-konfigurierbare Teamsichtbarkeit** (`own`/`organization`, BL-Flag) nur in Lesepfaden: `GET/POST /api/admin/settings` (lib/Controller/AdminSettingsController.php, `VacationSettingsService.php`; CHANGELOG 0.8.0); Fremdzugriff auf nicht sichtbare Teams serverseitig 404.
- **Abwesenheiten an andere Apps liefern (Providerrolle)**: `flzurlaub/lib/Listener/AbsenceQueryListener.php` (geplant = `STATUS_PLANNED` Hinweis, genehmigt = `STATUS_APPROVED` blockierend; `AbsenceInterval`) und `flzurlaub/lib/Listener/AbsenceEmployeeDiscoveryListener.php` (Discovery meldet **ausschließlich betroffene Konto-UIDs** im Zeitraum — Notizen verlassen die App nicht, README Abs. 1) auf `AbsenceQueryEvent`/`AbsenceEmployeeDiscoveryEvent` von flz_organization V1; registriert per `class_exists`-Guard in lib/AppInfo/Application.php. Capability: `IntegrationCapabilityQueryListener` provides `IntegrationCapabilities::ABSENCE_READ`.
- **Konfliktprüfung genehmigter Urlaub gegen Dienste/Termine** aus flzcalendar: VacationService.php feuert `ScheduleConflictQueryEvent` (ohne Provider fail-closed + sichtbare Erklärung, README).
- **Temporärer Admin-Vollzugriff** (1/4/8/max. 24 h, widerrufbar, auditiert) verwaltet ausschließlich von der kanonischen NC-Gruppe `Datenschutzbeauftragte` — nativer Admin allein genügt weder für Steuerung noch Zugriff (lib/Controller/TemporaryAdminAccessController.php, Routen /api/admin/full-access*; Tabelle `flz_vacation_admin_access`). Demo-Pack getrennt für native Admins (`occ flzurlaub:demo:seed`).
- **Retention-Vorschau (read-only)**: `flzurlaub/lib/Privacy/VacationRetentionProvider.php` registriert `RegisterRetentionProvidersEvent` (lazy, Application.php:94) — globale Treffer paginiert, datenminimiert, nur `REVIEW`-Kandidaten, keine Löschung (`VacationRetentionPolicyService.php`).
- **Standalone ohne flz_organization** (ab 0.8.2): alle sehen alle Urlaubszeiträume (Team „Alle"), eigene Anträge verwaltbar, fremde Anträge/Genehmigungen serverseitig 403; Einschränkung über NC-App-Gruppen (CHANGELOG 0.8.2).

## Getestet (Arten/Umfang)

- 74 Dateien unter `tests/`, davon 39 *Test.php; Runner tests/run.php + `run-js.mjs`; u.a. `StandaloneNavigationListenerTest.php` (alle SuiteMenu-Szenarien), Provider-Guards, Privacy-DPROVIDER-Tests, DDEV-Smoke (`privacy-ddev-smoke.sh` etc.), Store-Evidence-Doku vorhanden (docs/store-readiness.md, `store-package-evidence.md`, `rc-gate-evidence.md`, `store-delivery-evidence.md`).

## Freigegeben/Releases

- CHANGELOG: 0.7.0 (2026-11-30, Store-stabil, signiert), 0.7.1 (2026-12-01), 0.8.0 (2026-12-03), 0.8.1/0.8.2 (2026-12-04, Store-Auftritt/Standalone), Unreleased (flz_shared 0.5.0 SuiteNavigation). Zertifikatsantrag analog PR-Serie nextcloud/app-certificate-requests (ROADMAP URL-STORE).

## Geplant (ROADMAP)

- `ROADMAP.md`: Staging-Abnahmen (Jahresmatrix, Genehmigungshierarchie, Konfliktprüfung gegen flzcalendar, Notizen-Sichtbarkeit/Datenschutz, DPO-Adminfreigabe mit getrennten Konten). Geplante Erweiterungen: „erst wenn konkreter fachlicher Bedarf und betroffener Rechtevertrag benannt“; optionale Integrationen bleiben read-only. Store-Vorbereitung URL-STORE-01…07 erhoben/entschieden (kein Rebrand), Review-Prozess Rest offen.

## Unbekannt

- Ob 0.8.x bereits im Store ausgerollt (ADR-Stand 2026-12-01; Store-API nicht abgefragt). Konkrete Rechtsgrundlagen/Retention-Entscheidungen: `PRIVACY-DECISION-REQUIRED` im Katalog. Ob `VacationAuthorizationSnapshot` V1 (im Parent-Inventar `docs/public-v1-contract-inventory.md` Stand 27.11. genannt) noch existiert — im Code nicht gefunden; durch AbsenceQueryEvent ersetzt.

## Datenmodell (Tabellen)

- Migrationen lib/Migration/Version000001…000006: **`flz_vacation_vacations`** (Urlaubszeiträume, Status, Notiz) und **`flz_vacation_admin_access`** (temporäre Adminfreigaben: target_uid, granted_by, starts_at, ends_at, revoked_*).

## Oeffentliche APIs/Vertraege

- HTTP-API (14 Routen, appinfo/routes.php): `GET /`, `/api/week`, `/api/teams`, `/api/teams/{teamId}/years/{year}`; POST `/api/teams/{teamId}/years/{year}/status`; CRUD `/api/vacations`; Admin: demo-pack, `/api/admin/settings`, /api/admin/full-access*.
- **Provider** flz_organization V1: `AbsenceQueryListener`, `AbsenceEmployeeDiscoveryListener` (Abwesenheiten an flzcalendar, flzplaner, flz_akut u.a.), `IntegrationCapabilityQueryListener` (`ABSENCE_READ`), konsumiert selbst `ScheduleConflictQueryEvent`, `HolidayCalendarProvider`, `OrganizationSnapshotService`, `OrganizationAuthorizationService`, `Contract`.
- Registry-Events: PersonalDataProvider, ProcessingMetadataProvider, **RetentionProvider** (`RegisterRetentionProvidersEvent`), PermissionProvider (flz_permission_matrix) — Application.php:82-94.

## Berechtigungen

- `flzurlaub/lib/Permission/VacationPermissionProvider.php`: `vacation.manage-own` (self), `vacation.manage-all` (native Admin **+** aktive temporäre App-Freigabe ≤24h), `vacation.demo.install` (native Admin, synthetisch), `vacation.admin-grant.manage` + `vacation.retention.manage` (Gruppe `Datenschutzbeauftragte`); mit Org-V1 zusätzlich `vacation.view-scope` pro Organigramm-Rolle (Visibility-Policy) und Team-Regeln (Genehmigung etc.). Ohne Org-V1: fail-closed mit Warning (Code: `PermissionProviderResult($rules, false, [...])`).

## Datenschutz

- resources/privacy-processing.json (Urlaubsverwaltung inkl. freiwilliger Notizen + temporäre Adminfreigaben; `PRIVACY-DECISION-REQUIRED` für Rechtsgrundlage/Retention/Backup/Betroffenenrechte). `flzurlaub/lib/Privacy/VacationPersonalDataProvider.php` (subjectgebundene Auskunft), `VacationProcessingMetadataProvider.php`, `VacationRetentionProvider.php` (REVIEW-only). Notizen verlassen die App nicht (Discovery liefert nur UIDs — README).

## Cross-App-Integrationen

- Zentrale Abwesenheitsquelle: flzcalendar (read-only Urlaubsmarkierungen, `AbsenceService`), flzplaner (Planungshinweise, `PlanningHintService`), flz_akut (`AbsenceGateway`) konsumieren `AbsenceQueryEvent`. flzurlaub konsumiert `ScheduleConflictQueryEvent` gegen flzcalendar-Dienste. flz_organization (Org, Feiertage, Autorisierung), flz_data_protection (4 Provider), flz_permission_matrix, orgsuite (Menü). Details: `_planung-uebersicht.md`.

## UI/Navigation

- lib/Listener/StandaloneNavigationListener.php (Order **82**, „Urlaub“, Route `flzurlaub.page.index`), Vendor-Subklasse flz_shared 0.5.0; orgsuite-Katalog: `flzurlaub` order 82. Frontend: js/main.js, js/admin.js, js/admin-access.js.

## Portierbarkeit (Plattformabhaengigkeit)

- Nur OCP\*; NC 33–35, PHP ≥8.3; eigene Tabellen; app-lokales flz_shared (PHP 0.5.0 + Browser); kein LocalBase. Externer Datenabruf nur über flz_organization (OpenHolidays, festes HTTPS, kein Schlüssel).

## Umfang (LOC, Klassen, Tests)

- PHP: 50 Dateien, **3.455 LOC**; JS: **1.060 LOC**; Tests: 74 Dateien (39 *Test.php).

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet

- Reife: **Production/Store-stabil** (ADR 0005), signierte Releases, RetentionProvider + DPO-gesteuerter Admin-Vollzugriff. Kernwert: zentrale Urlaubsplanung mit Genehmigungswegen — und die **Provider-Rolle `ABSENCE_READ`**: geplante Urlaube als Hinweis, genehmigte als blockierende Abwesenheit an alle Planungs-Apps (einzige Abwesenheitsquelle im Verbund). USPs: Jahresmatrix mit Ferien/Feiertagen, datensparsame Discovery (nur UIDs, keine Notizen), REVIEW-only Retention. Lücken: kein Export/Import, Rechtsgrundlagen offen (`PRIVACY-DECISION-REQUIRED`), Urlaubs-Notizen-Sichtbarkeit produktiv ungeprüft (ROADMAP).
