# Inventar: flzbqplanung

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `e6385a4`, 2026-12-05, „chore(skills): work-in-nextcloud-app …“; Working Tree clean.
- **Identitaet:** App-ID `flzbqplanung`, Name „Filzmann BQ-Planer“, Version `0.5.0-dev.3`, AGPL, Kategorie `organization` (`flzbqplanung/appinfo/info.xml`). NC 33–35, PHP 8.3 (info.xml). Keine deklarierten App-Abhaengigkeiten in `info.xml`; Laufzeitquelle ist der öffentliche flz_organization-V1-Snapshot (lib/Service/UnifiedOrganizationSnapshotSource.php:8-9,47-49). Admin-Settings (info.xml).
- **Status:** dev (`0.5.0-dev.3`) und laut Doku **noch nicht in Full-Suite- oder Einzelprodukt-Bundles ausgeliefert** (`flzbqplanung/README.md`); Full-Suite-README: „bereits Menü- und Standalone-Produkt, seine Full-Suite- und Einzelbundle-Flags bleiben bis zur Release-Reife deaktiviert“ (`flz-full-suite/README.md`). `dist/` enthält nur einen Store-Kandidaten (`flzbqplanung-store-nc35-rc20261204-01.tar.gz` + Evidence), **keine** flz-product-flzbqplanung-*-Bundles. Nicht im NC App Store (ADR 0005). Release-Gate: Bundle-Freigabe erst nach grünen Release-/Datenschutz-/Rechte-/Integrations-/Staging-Nachweisen (`flzbqplanung/ROADMAP.md`).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- Planungskern: konfigurierbare Kursdauer (Arbeitstage) + Starttag; erklärbare Monatsvorschläge unter Berücksichtigung von Ferien/Feiertagen/Brücken-/Sperrtagen; Praxisreflexionsvorschläge nach 1/3/4 Monaten; versionierte Curriculum-Snapshots mit umordnungs-/einzeln terminierbaren Modulen; Haupt-PFK mit optionalen abweichenden Dozentinnen je Modul (`flzbqplanung/README.md`; `flzbqplanung/lib/Domain/Scheduling/DateProposalService.php`, `ReflectionPlanner.php`, `PlanningRules.php`).
- Jahresvorschau prüft alle 12 Monate, weist je Monat Vorschlag/verwarfene Starttermine mit Konfliktgründen/fehlenden Grund aus (`README.md`).
- Persistenter Admin-Arbeitsstand: BQ-Durchläufe (regulär max. 10 Plätze, keine Warteliste; Nachholplätze nur an Modulen), optimistische Versionierung, transaktionale Snapshot-Kopie der Curriculum-Vorlage beim Anlegen (`README.md`; `flzbqplanung/lib/Repository/RunRepository.php`, `CurriculumTemplateRepository.php`).
- Dozentinnenbereich: interne PFK als NC-UID (Rolle `pfk` aus flz_organization-Snapshot zur Gruppe aufgelöst, serverseitig erneut geprüft), externe Dozentinnen mit Name+E-Mail; Haupt-PFK + externe Anfragen je Modul (Anfrage/Zusage/Ablehnung/Absage dokumentiert, **noch kein E-Mail-Versand**); Profile `Aktiv`/`Inaktiv` versionsgesichert (`README.md`; `flzbqplanung/lib/Service/InternalPfkDirectory.php`, `TeachingService.php`).
- Ferien/Feiertage über flz_organization V1 `HolidayCalendarProvider` (lib/Service/OrganizationHolidayCalendarService.php:7-9,60); README nennt noch „versionierten LocalBase-Jahreskalender“ (`README.md`) — nach FR-01 ist die Code-Quelle flz_organization. Vollständigkeitsausweis der Kalenderquellen getrennt; bei fehlenden/inkompatiblen Daten kein automatischer Vorschlag (`README.md`).
- **ZM-07-Consumer:** `ApplicationHiredListener` bucht `OCA\FlzRecruitment\PublicApi\V1\ApplicationHiredEvent` in die begrenzte Inbox `bq_hiring_events_v1` (AppConfig, max. 100 Einträge, nur Vorgangskennungen applicationId/areaKey/occurredAt; ohne aktiviertes flzrecruitment No-Op; Registrierung nur wenn Event-Klasse existiert, lib/AppInfo/Application.php) — `flzbqplanung/lib/Listener/ApplicationHiredListener.php`, `flzbqplanung/lib/Service/BqHiringEventInboxService.php`; Processing-Katalog-Eintrag `bq_hiring_event_inbox` (Rechtsgrundlage `PRIVACY-DECISION-REQUIRED`) (`flzbqplanung/CHANGELOG.md` Unreleased; resources/privacy-processing.json).

## Getestet (Arten/Umfang)
- 62 Dateien unter `tests/`: 40 PHP-Testdateien (Runner tests/run.php, inkl. stubs/FlzDataProtection/PublicApi/V1/*) + 5 `.mjs`-Suiten + `flzbqplanung/tests/TestRunner.php`; Contract-Tests u. a. `AppContractTest`, `FrameworkContractTest`, `ProviderMissingGuardsTest`, `AdminFullAccessContractTest`, `PermissionProviderTest`, `PrivacyProviderTest`, `ProcessingMetadataProviderTest`, `Listener/ApplicationHiredListenerTest`, `Migration/RunMigrationContractTest`, `UnifiedOrganizationSnapshotSourceTest`.

## Freigegeben/Releases
- CHANGELOG: `## Unreleased` + `## 0.5.0-dev.2` (`flzbqplanung/CHANGELOG.md`) — keine versionierten Releases, kein Store-Release, keine Produkt-Bundles (s. Status).

## Geplant (ROADMAP)
- Freigabepflichtige Pakete (`flzbqplanung/ROADMAP.md`): externer Anfragen-Versandkanal erst nach anbieterbezogener Datenschutzfreigabe; Anwesenheitsrolle erst mit Fachfunktionen; optionaler Recruitment-Consumervertrag für terminlich vollständige BQs (kein direkter Zugriff, keine Eignungsentscheidung); Datenschutzausbau (app-eigene stabile ID für externe Dozentinnen, Recruitment-Referenz statt Akteninhalte, 12-Monats-Regel mit automatischer Löschung erst nach Lösch-/Restore-/Integritätsnachweis); Bundle-Freigabe erst nach grünen Nachweisen; Org-V1-Consumer-Prüfung gegen deinstalliertes/entferntes/erneut installiertes flz_organization (fail-closed).

## Unbekannt
- **THIRD_PARTY.md:** entgegen der Aufgabenstellung hat nur `flzrecruitment` eine `THIRD_PARTY.md`; `flzbqplanung` besitzt **keine** (find flzbqplanung -iname '*third*' leer) und kein resources/third-party-components.cdx.json. coverage/tmp/ ist vorhanden (Coverage-Artefakte). Es gibt js/shared/pdfjs-loader.js im Shared-Browser-Bundle, aber keine app-lokalen pdfjs-Vendor-Assets in flzbqplanung.
- Release-Zeitplan; ob `PRIVACY.md`-Gates (externer Subject-Vertrag, 12-Monats-Löschung) vor einem Store-Kandidaten gelöst werden.

## Datenmodell (Tabellen)
- 4 Migrationen: `flz_bq_runs`, `flz_bq_modules`, `flz_bq_lecturers`, `flz_bq_lecturer_requests`, `flz_bq_admin_access`, `flz_bq_templates`, `flz_bq_template_modules` (lib/Migration/).

## Oeffentliche APIs/Vertraege
- HTTP-API (appinfo/routes.php): `run#list|create|update|addModule|updateModule|moveModule|publish`, `run#settings|updateSettings`, `curriculumTemplate#current|save`, `roleSettings#current|update`, `proposal#suggest|suggestYear`, `teaching#lecturers|createLecturer|internalPfkMembers|updateLecturerStatus|requests|setLead|createRequest|transitionRequest`, `temporary_admin_access#status|activate|revoke`.
- **Consumer V1:** `ApplicationHiredEvent` (flzrecruitment) → `bq_hiring_event_inbox` (ZM-07).
- **Consumer flz_organization V1:** `Contract` + `OrganizationSnapshotService` (Rollen→Gruppen, fail-closed), `HolidayCalendarProvider` (Kalender).
- **Provider an zentrale Apps:** PersonalData-/ProcessingMetadata-/Permission-Provider mit `class_exists`-Guards (lib/AppInfo/Application.php).

## Berechtigungen
- Vier granulare Permissions — Planung, Lehre, Veröffentlichung, Verwaltung des internen PFK-Pools (`planning`/`teaching`/`publishing` + PFK-Pool, lib/Service/AuthorizationService.php) — getrennt von der Organisationszugehörigkeit; je Permission stabile Rollen-Keys aus dem flz_organization-Organigramm wählbar (Default nur stellvertretende PDL; PDL/PFK einzeln hinzunehmbar); NC-Gruppen erst beim Zugriff aus dem V1-Snapshot aufgelöst; fehlende/ungültige Snapshots erteilen kein Recht (`flzbqplanung/README.md`).
- Interne PFK-Eignung fest an semantische Rolle `pfk` gebunden; PFK-Pool-Recht allein gewährt keine Durchlaufdaten (`README.md`).
- Temporärer Admin-Vollzugriff: app-lokal, UID-genau, max. 24 h, nur durch native Gruppe `Datenschutzbeauftragte` steuerbar, protokolliert (`flz_bq_admin_access`; `README.md`; lib/Controller/TemporaryAdminAccessController.php). UI blendet unzulässige Aktionen aus; jeder API-Pfad prüft serverseitig (`README.md`).

## Datenschutz
- `PRIVACY.md` (eigenes Dokument): Dozentinnendaten (interne PFK-UID, externe Name/E-Mail, Bearbeitungsreferenzen, Zuordnungen); externe Profile/Anfragen bis zu sicherem externen Subject-Vertrag `PRIVACY-DECISION-REQUIRED`; 12-Monats-Regel beschlossen, aber automatische Löschung bis zum vollständigen Lösch-/Restore-/Integritätsnachweis **deaktiviert** — „bis dahin lokaler Entwicklungsstand, nicht releasefähig“ (`flzbqplanung/PRIVACY.md`).
- resources/privacy-processing.json: 5 Processings (`bq_run_curriculum_and_schedule_management`, `lecturer_profile_and_assignment_management`, `external_lecturer_request_tracking`, `temporary_admin_full_access`, `bq_hiring_event_inbox`). Provider: `BqPersonalDataProvider`, `BqProcessingMetadataProvider`, `BqPrivacySource`/`NextcloudBqPrivacySource`. Katalog ohne personenbezogene Laufzeitdaten; offene Punkte sichtbar (`README.md`).

## Cross-App-Integrationen
- **flzrecruitment → flzbqplanung (ZM-07):** einseitiger Minimalvertrag — recruitment dispatcht `ApplicationHiredEvent` beim Übergang auf `hired` (`flzrecruitment/lib/Service/ApplicationStatusService.php`); flzbqplanung schreibt read-only in `bq_hiring_event_inbox` (AppConfig `bq_hiring_events_v1`, max. 100, nur Kennungen, kein Rückkanal) (`docs/zukunftsplan.md`; `flzbqplanung/lib/Listener/ApplicationHiredListener.php`; `flzbqplanung/lib/Service/BqHiringEventInboxService.php`). Kein direkter Zugriff auf Bewerbungsakten; keine Eignungsentscheidung (`README.md`).
- **flz_organization:** OrganizationSnapshot V1 (Rollen `pfk`, PDL/stellv. PDL → Gruppen) + HolidayCalendarProvider V1 (Ferien/Feiertage für Vorschläge) — beide fail-closed.
- **flzrecruitment (Richtung, geplant):** Bewerber*innen nur über stabile Recruitment-Referenz, nie über Akteninhalte (ROADMAP.md).
- **orgsuite/flz_shared:** Navigation über `SuiteNavigation` aus vendor/flz-shared 0.5.0, Standalone-Eintrag „BQ-Planer“ Order 85 (`README.md`); Browser-Bundle js/shared (`@filzmann/shared-browser` 0.4.0, `shared.ui.Tabs`) (`README.md`).

## UI/Navigation
- Templates `index.php`, `admin.php`; JS 983 LOC: js/main.js, `admin-settings.js`, `admin-access.js` + js/shared/*. Admin-Tabs `Durchläufe`/`Dozentinnen`/`Einstellungen` über `shared.ui.Tabs` (`README.md`).

## Portierbarkeit (Plattformabhaengigkeit)
- 33 distinct OCP-Imports; eigene DB-Tabellen (7); NC 33–35 (Fresh-Install-NC33.0.9, Upgrades NC34.0.4/35.0.1 mit synthetischen Bestandsdaten geprüft laut README), PHP 8.3; Vendor-Bundle vendor/flz-shared 0.5.0 + Browser-Bundle 0.4.0; openDesk-Zielversion laut Doku nicht Teil des Kompatibilitätslaufs (`README.md`).

## Umfang (LOC, Klassen, Tests)
- lib/: 59 PHP-Klassen, 4.574 LOC. `tests/`: 62 Dateien (40 PHP + 5 mjs + Stubs/Support). JS (ohne Vendor): 983 LOC. LOC gesamt lib+tests PHP: 10.492. l10n: 8 Dateien.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: dev (0.5.0-dev.3), funktional breiter Planungskern, aber ausdrücklich **nicht releasefähig** (Dozentinnenbereich) und nicht in Bundles; Store-Kandidat-Artefakt existiert, Bundle-Freigabe ist ein explizites ROADMAP-Gate.
- Kernwert/USP: erklärbare, jahresweise BQ-Terminvorschläge (Ferien/Feiertage/Sperrtage mit Vollständigkeitsausweis), versionierte Curriculum-Snapshots, Dozentinnen-Pool mit Anfragezuständen, ZM-07-Inbox als schlanken Recruitment-Anschluss ohne Rückkanal.
- Lücken/Komplexität: externer Subject-Vertrag + 12-Monats-Löschung ohne automatische Ausführung (`PRIVACY.md`); kein E-Mail-Versand externer Anfragen; Org-V1-Lifecycle gegen (Re-)Installation von flz_organization ungeprüft; keine THIRD_PARTY.md/CDX (im Gegensatz zu flzrecruitment); Bundle-Flags deaktiviert.
