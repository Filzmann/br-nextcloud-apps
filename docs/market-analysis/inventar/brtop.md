# Inventar: brtop

Analyse-Datum: 2026-12-06 (UTC). Reiner Lesezugriff; Quellen sind Datei:Zeile bzw. URL.

- Repo/Stand: `git -C brtop log -1` → Commit `4874ab9`, 2026-12-06, „feat(permission-provider): BR-Datenschutzberechtigung gruppenbasiert melden, complete=true"; Arbeitsbaum sauber (0 modified). Aktueller Branch `chore/flz-shared-0.4.0-demo-registry-v2`; keine Tags.
- Identitaet: App-ID `brtop`, Name „BR TOP- und Sitzungsverwaltung", Version `0.1.35` (appinfo/info.xml:9), Lizenz AGPL, Autor „Simon / ChatGPT-Prototyp", Kategorie `organization`, Nextcloud min 33 / max 35 (info.xml:20), **kein `<php>`-Element in info.xml** (anders als die beiden anderen BR-Apps). Harte Abhaengigkeiten (info.xml:21-24): `calendar`, `flz_permission_matrix`, `orgsuite`. Optionale Integrationen: `flz_data_protection` (Provider-Events), `brsprechstundenbuch` (V1-Consumer, fail-closed). Admin-Settings: `OCA\BrTop\Settings\Admin` + AdminSection; Repair-Steps `EnsureBrGroupsStep` (install + post-migration).
- Status: **Development-Prototyp, nicht produktiv, nicht im Store** (README.md „## Status: Development-Prototyp. Nicht produktiv und nicht rechtssicher."). Kein Store-Release in CHANGELOG (Kopf „Unreleased" + „0.1.34"). Harte App-Abhaengigkeiten sind store-inkompatibel (ADR 0005: „der Store kennt keine App-App-Abhängigkeiten", docs/architecture-decisions/0005…md:14). Kein ZM-Eintrag; ZM-08 betrifft nur brsprechstundenbuch (docs/zukunftsplan.md:61,66).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)

- Sitzungsverwaltung: 5 Sitzungstypen (regulaere BR-Sitzung, Monatsgespraech, Betriebsausschuss, Ausschuss/AG, freie Sitzung) mit Ausschuss-Codes ASA/DPA/IKT/BA/IBF (AGENTS.md „Zielsetzung"; lib/Model/Meeting.php, lib/Service/MeetingService.php). Sitzungen werden nicht automatisch vorerzeugt, sondern über „naechste Sitzung planen" (AGENTS.md; Route `api#planNextRegular`, appinfo/routes.php:14).
- Legislaturen + Besetzung: versiegelte Legislatur- und Ladungssnapshots (lib/Model/LegislatureConfiguration.php, lib/Service/LegislatureService.php, lib/Repository/LegislatureRepository.php); Roster/Listen (lib/Service/BrRosterService.php, brtop_roster_members/brtop_electoral_lists).
- TOPs/Sub-TOPs bis Ebene 3 mit fachlicher TOP-Art und Protokollbloecken (lib/Service/AgendaService.php, AgendaTreeService.php, ProtocolBlockService.php; Routes `/api/meetings/{id}/tops…`, routes.php:15-22).
- Ladung mit rechtssicherem Snapshot (lib/Service/InvitationSnapshotService.php; Tabellen brtop_invitations, brtop_invitation_snapshots, brtop_invitation_recipients) + Abwesenheiten (MeetingAbsenceService.php, brtop_absence_reviews/brtop_meeting_absences).
- Dokumenterzeugung: Einladung, Protokollvorlage, Beschlussdokumente (ein Beschlussdokument je beschlussrelevantem Fall) als Markdown unter `BR-Sitzungen/...` (README „Datenschutz"-Abschnitt; lib/Service/DocumentGenerationService.php, FileExportService.php); ODT-Protokollvorlage mit ZIP-Pruefung, versionierten Entwuerfen, ausdruecklicher Freigabe und Fallback auf eingebaute Vorlage (lib/Service/OdtTemplateValidator.php, OdtTemplateRenderer.php, DocumentTemplateService.php; CHANGELOG Unreleased „Dokumentkonfiguration…").
- App-lokale Dokumentkonfiguration: Organisationsstammdaten + Ausschusskataloge validiert gespeichert (lib/Controller/DocumentConfigurationController.php; routes.php:35-41).
- Temporärer Admin-Vollzugriff: 1/4/8/24 h Freigabe durch BR-Vorsitz, Historie, Widerruf, app-lokale Protokollierung (lib/Controller/TemporaryAdminAccessController.php, lib/Service/TemporaryAdminAccessService.php; Tabelle brt_admin_access; Tests tests/Controller/TemporaryAdminAccessControllerTest.php, tests/Service/TemporaryAdminAccessServiceTest.php).
- BR-Datenschutzberechtigung (DPO): Zuweisung nur an aktuelle BR-Mitglieder ueber native Gruppe (`br_dpo_group`, Default `br_dpo`), keine Weiterdelegation (lib/Service/BrDpoAssignmentService.php, lib/Controller/BrDpoAssignmentController.php; CHANGELOG Unreleased).
- Cross-App-Consumer: „Bericht aus den Sprechstunden“ — `SprechstundenberichtGateway` (fail-closed, konsumiert `OCA\BrSprechstundenbuch\PublicApi\V1\SprechstundenberichtService`, null bei fehlendem Provider) + `SprechstundenberichtService::appendToMeeting` hängt an `planNextRegular` den TOP mit Sub-TOPs je Sprechstunde an (lib/Service/SprechstundenberichtGateway.php:8-9,27-64; lib/Service/SprechstundenberichtService.php; CHANGELOG Unreleased; Test tests/Service/SprechstundenberichtServiceTest.php).
- Demo-Seeding (lib/Service/DemoDataService.php, BrDemoUserProvisioningService.php; Route `api#seedDemo`).

## Getestet (Arten/Umfang)

- 49 PHP-Testdateien (find tests -name "*Test.php" | wc -l = 49) + 16 JS-Testdateien (tests/js/*.js|mjs) + Runner tests/run.php, tests/run-js.mjs (AGENTS.md „Tests").
- Arten: Unit-, Contract-, Smoke-, Integrations- und Charakterisierungstests — z. B. PermissionMiddlewareContractTest, CategoryABundleContractTest (flz_shared-Bundle-Vertrag), AdminAccessMigrationContractTest, DocumentTemplateMigrationContractTest, SprechstundenberichtServiceTest (Cross-App-Consumer inkl. Stichtag-Logik und Negativfaelle), Privacy-Tests (tests/Privacy/*), Ui-Tests (L10nCatalogContractTest, SuiteNavigationSmokeTest, AdminFullAccessContractTest). DDEV/occ-Smoke: tests/nextcloud-compatibility-smoke.php.

## Freigegeben/Releases

- CHANGELOG: „Unreleased" (PermissionProvider complete=true mit `brtop.br_dpo`-Regel; flz_shared-Bundle 0.4.0; Sprechstundenbericht-Consumer; min-version NC 33) + „0.1.34" (erster changelogierter Stand). info.xml-Version 0.1.35. Keine Tags, keine Store-Releases, kein GitHub-Release dokumentiert.

## Geplant (ROADMAP)

- BRT-NC-COMPAT: RC-Kompatibilitaetsgate ueber alle deklarierten Majors (ROADMAP.md „Nextcloud-Kompatibilitaetsgate").
- Aktueller Fokus: fachliche Charakterisierung + Staging-Abnahme des Sitzungs-/Agenda-/Dokumentprozesses; Rollen-/Rechte-/Datenschutz-/Aufbewahrungskonzept vor produktiver Nutzung (ROADMAP.md „Aktueller Fokus").
- Geplante Erweiterungen: Ersatzmitglied-/Nachladungslogik, Urlaub-/Krank-Import (nach Klaerung), direkter E-Mail-Versand, PDF/DOCX zusaetzlich, eigene Dokumentuebersicht mit DB-Metadaten, konfigurierbare Agenda-Templates/Sitzungstypen (ROADMAP.md „Geplante Erweiterungen").
- Zurueckgestellt: BRT-L10N (Oberflaeche/Dokumente lokalisieren) nach erneuter ZM-06-Freigabe (ROADMAP.md).

## Unbekannt

- Ob/wann brtop store-faehig wird (harte Deps calendar/flz_permission_matrix/orgsuite muessten geklaert werden) — nicht dokumentiert.
- Vollstaendige Browser-/DDEV-/Nextcloud-Runtime-Abnahme der Dokumentkonfiguration steht noch aus (README „Status": „…mit diesem Stand noch nicht durchgefuehrt").
- Rechtsgrundlagen/Retention vieler Verarbeitungen sind `PRIVACY-DECISION-REQUIRED` (resources/privacy-processing.json).

## Datenmodell (Tabellen)

17 `createTable(...)` in lib/Migration/Version000001…000010: `brtop_meetings`, `brtop_tops`, `brtop_members`, `brtop_absences`, `brtop_meeting_absences`, `brtop_invitations`, `brtop_invitation_recipients`, `brtop_invitation_snapshots`, `brtop_documents`, `brtop_protocol_blocks`, `brtop_legislatures`, `brtop_electoral_lists`, `brtop_roster_members`, `brtop_absence_reviews`, `brt_admin_access`, `brt_doc_templates` (+ Index-/Join-Namen wie brtop_inv_snapshot_meeting). 10 Migrationen + Repair-Step EnsureBrGroupsStep.

## Oeffentliche APIs/Vertraege

- HTTP-Routen: 30 Eintraege in appinfo/routes.php (page#index + api#* + temporary_admin_access#*, br_dpo_assignment#*, document_configuration#*). Keine OCS/OpenAPI-Dokumentation.
- Provider: `BrTopPermissionProvider` (flz_permission_matrix PublicApi V1, `RegisterPermissionProvidersEvent`; descriptor app `brtop` v1.0, `complete: true`, Regeln `brtop.session.read/.manage`, `brtop.document.generate`, `brtop.settings.manage`, `brtop.legislature.manage`, `brtop.absence.confirm`, `brtop.admin_access.manage`, `brtop.br_dpo.assign`, `brtop.br_dpo` — lib/Permission/BrTopPermissionProvider.php); `BrTopPersonalDataProvider` + `BrTopProcessingMetadataProvider` (flz_data_protection V1-Events, lib/Privacy/*; registriert in lib/AppInfo/Application.php:44-46). Kein eigener Capability-Provider (kein lib/Capability).
- Consumer: `OCA\BrSprechstundenbuch\PublicApi\V1\SprechstundenberichtService` (V1, fail-closed) und `OCA\FlzPermissionMatrix\PublicApi\V1\BrRoleSnapshotService` (V1, harte Quelle — lib/Service/BrRoleGateway.php:8-10).

## Berechtigungen

- Fail-closed BR-Rollenvertrag: Mitglieder-/Vorsitz-/Stellv.-Gruppe kommen aus flz_permission_matrix V1 (`BrRoleSnapshotService`), gueltigkeitsgeprueft; bei fehlendem/ungueltigem Vertrag werden Rechte verweigert (lib/Permission/BrTopPermissionProvider.php: `if(…===null) return new PermissionProviderResult([],false,…)`; lib/Service/BrRoleGateway.php:46-64). Middleware `BrAccessMiddleware` (Application.php:43).
- Alle BR-Mitglieder erhalten 6 getrennte Fachrechte im Scope aller Sitzungen; native Admins brauchen aktive app-lokale Freigabe (≤24 h); BR-Vorsitz verwaltet Freigaben + DPO-Zuweisung (docs/architecture.md:46-66 „Rechte und Integrationen").
- Gruppenlogik: native Nextcloud-Gruppen via `IGroupManager`; DPO als Gruppenmitgliedschaft (`br_dpo`), keine UID-Listen (AGENTS.md, CHANGELOG Unreleased).

## Datenschutz

- resources/privacy-processing.json (schema 1.0, app_id brtop): 6 Verarbeitungen — council_legislature_and_roster_management, meeting_agenda_and_protocol_management, invitation_snapshot_and_absence_management, document_generation_and_file_storage, temporary_admin_full_access, br_dpo_permission_assignment. Legal basis ueberall `PRIVACY-DECISION-REQUIRED`; Retention-Policies mit Triggern: Protokoll „Amtszeitende + 3 Jahre", Ladung/Abwesenheit „Sitzungsdatum + 3 Jahre", Dokumente folgen fuehrendem Protokoll/Beschluss, Admin-Zugriff 6 Monate, DPO bis Widerruf.
- `BrTopPersonalDataProvider` (Art. 15): nur explizit per UID zuordenbare Metadaten; Datei-/Anhangpfade und Inhalte ausgeschlossen, Ausgabe `partial` (README „Datenschutz"; lib/Privacy/BrTopPersonalDataProvider.php:16). Kein RetentionProvider (nicht in lib/Privacy).

## Cross-App-Integrationen

- → brsprechstundenbuch: Consumer `SprechstundenberichtService` V1 (fail-closed; CHANGELOG: „CI checkt brsprechstundenbuch für den Vertrag aus"). ZM-08 nennt „Sprechstundenbericht an brtop (V1)" (docs/zukunftsplan.md:61).
- → flz_permission_matrix: harter V1-Consumer (BrRoleSnapshotService) + PermissionProvider-Registrierung.
- → flz_data_protection: PersonalDataProvider + ProcessingMetadataProvider via Events (optional zur Laufzeit, fail-closed).
- → orgsuite: kein eigener Navigationseintrag; Template bindet OrgSuite-Menue mit `data-suite="br"`, `data-current-app="brtop"` (AGENTS.md „Verbindliche Suite-Navigation"); orgsuite SuiteTargetCatalog::BR_TARGETS listet brtop als „Sitzungen" (orgsuite/lib/Service/SuiteTargetCatalog.php:15).
- ← keine anderen BR-Apps konsumieren brtop.

## UI/Navigation

- templates/index.php + js/main.js mit Komponenten (meeting-list/detail, agenda-editor/list, protocol-editor, absence-review, top-form, legislature-editor), Modulen (api, view-router, ui), Settings-Tabs (js/settings-tabs.js ueber shared.ui.Tabs), admin-access.js, br-dpo-settings.js. Kein eigener Hauptnavigationseintrag — Einstieg ueber orgsuite-BR-Menue.

## Portierbarkeit (Plattformabhaengigkeit)

- Ausschliesslich OCP-APIs (`use OCP
eten` 24× IL10N, IDBConnection, IQueryBuilder, IGroupManager, AppFramework …); Nextcloud 33–35; eigene DB-Tabellen; JS als app-lokales Bundle `window.OCA.BrTop.Shared` aus flz_shared 0.4.0 (vendor/flz-shared, js/shared/flz-shared.lock.json) — keine flz_shared-Laufzeit-App nötig (README „Installation"). Harte App-Deps: calendar, flz_permission_matrix, orgsuite (info.xml) — store-inkompatibel. Historie: localbase wurde 28.11.2026 aufgeloest (docs/architecture.md LB-RUNTIME-RETIREMENT); brtop-AGENTS.md nennt localbase noch als historische Quelle.

## Umfang (LOC, Klassen, Tests)

- PHP: 8.952 LOC (find lib -name "*.php" | xargs wc -l), 69 Klassen in lib/ (Controller 5, Service 30+, Repository 7, Store 4, Model 5, Migration 11, Permission 4, Privacy 5, Settings 2, Middleware 1, View 1, AppInfo 1).
- JS: 2.291 LOC ohne js/shared (25 Dateien exkl. Bundle).
- Tests: 49 PHP + 16 JS.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet

- Reife: funktionsreicher Development-Prototyp (v0.1.35), complete PermissionProvider, umfangreiche Test-Suite; nicht produktiv, nicht store-faehig (harte Deps), Runtime-Abnahme der Dokumentkonfiguration offen.
- Kernwert laut Doku: „den wiederkehrenden Sitzungs- und Dokumentprozess des Betriebsrats abbilden, nicht nur einzelne Dateien erzeugen" (AGENTS.md „Zielsetzung") — Sitzungen, TOPs, versiegelte Ladungssnapshots, Protokolle, Beschlussdokumente aus einem Datenmodell.
- USPs: rechtssichere Ladungssnapshots; getrennte Beschlussdokumente je Fall (§99/§100/§102 BetrVG); versionierte, freigegebene Dokumentvorlagen mit Fallback; temporärer Admin-Vollzugriff mit Historie; fail-closed Cross-App-Bericht aus den Sprechstunden.
- Luecken/Komplexitaet: groesste App der drei (8.952 LOC PHP, 17 Tabellen); Datenschutz-Rechtsgrundlagen grossteils `PRIVACY-DECISION-REQUIRED`; Ersatzmitglieder/Nachladung/E-Mail/PDF-Export fehlen; hohe Komplexitaet durch Admin-Vollzugriff + DPO + Dokumentversionierung.
