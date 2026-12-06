# Inventar: brstunden

Analyse-Datum: 2026-12-06 (UTC). Reiner Lesezugriff; Quellen sind Datei:Zeile bzw. URL.

- Repo/Stand: `git -C brstunden log -1` → Commit `06cff97`, 2026-12-06, „docs(store-readiness): Kandidaten-Welle nc35-rc20261205-01 + Zertifikats-PR-Stand 2026-12-06 nachtragen"; Arbeitsbaum sauber. Branch `chore/flz-shared-0.4.0-demo-registry-v2`; keine Tags.
- Identitaet: App-ID `brstunden`, Name „BR-Stunden", Version `0.4.4` (appinfo/info.xml:13), Lizenz AGPL, Autor „Filzmann Software", Kategorie `organization`, Nextcloud 33–35 + PHP min 8.3 (info.xml:29-31), **keine App-Abhaengigkeiten** (CHANGELOG Unreleased: flz_permission_matrix/orgsuite aus info.xml entfernt — store-faehig), Background-Job `MonthlyReminderJob`, Repair-Steps `EnsureBrGroupsStep`, Admin-Settings Admin/AdminSection.
- Status: **Development-Prototyp, nicht produktiv, noch nicht im Store** (README „## Status: Development-Prototyp. Nicht produktiv und nicht rechtssicher."), aber store-faehig vorbereitet: Kandidaten-Tarball `dist/brstunden-store-nc35-rc20261205-01.tar.gz` gebaut 06.12.2026 (Gate gruen, sha256 0729d8a0…, docs/store-readiness.md:90-96); Zertifikats-PR nextcloud/app-certificate-requests **#1544 OPEN** (seit 04.12.2026); App-Registrierung und Store-Upload stehen noch aus (store-readiness.md:64-82; ROADMAP BRS-STORE). Ab erstem Store-Release gilt ADR 0005 (store-readiness.md:77-78).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)

- Monatliche Stundeneintraege pro BR-Mitglied, getrennt BR-Stunden / FoBi-Stunden (README „Enthalten"; lib/Model/HourEntry.php, HourAmount.php; lib/Service/HoursService.php; Tabelle `brs_hour_entries`; Routes `api#saveEntry/deleteEntry`).
- Jahresuebersicht: Monate als Spalten, BR-Mitglieder als Zeilen, fehlende Monate je Mitglied; Jahresnavigation als `<select>` aus serverseitiger `years`-Liste (CHANGELOG Unreleased; lib/Controller/ApiController.php `api#state`, `api#year`; js/modules/overview.js).
- Monatsende-Reminder: `MonthlyReminderJob` (letzter Tag des Monats) bereitet Erinnerungs-E-Mails an Mitglieder mit fehlenden Monaten vor und versendet ueber Nextcloud-Mail-Transport; Reminder-Laeufe pro Jahr/Monat markiert (`brs_reminder_runs`), keine Empfaengerlisten/Kopien gespeichert, nur aggregierte Laufwerte (README; lib/BackgroundJob/MonthlyReminderJob.php, lib/Service/ReminderService.php, Repository/ReminderRunRepository.php; Route `api#reminderPreview`).
- PDF-Abrechnung: eigene Abrechnung pro Mitglied (`GET /api/entries/{year}/{month}/payroll.pdf`); generisches organisationsneutrales Standardformular **oder** eigenes PDF-Formular (Upload im Admin, AppData content-addressiert, Felder per PDF.js-Vorschau markiert, versionierte Entwuerfe + ausdrueckliche Freigabe, inkrementelles PDF-Overlay an markierten Stellen); PDF haelt Vorlagenversion + feste Ausgabelocale de-DE fest; keine app-seitige Speicherung erzeugter PDFs (README; lib/Service/PayrollPdfService.php, lib/Pdf/* (PdfParser/Writer/OverlayRenderer), lib/Store/FormTemplateStorage.php; Routes documentSettings#*; tests/unit/PayrollPdfServiceTest.php, PdfOverlayRendererTest.php, PayrollDocumentVersionTest.php).
- Rechte: 6 Fachberechtigungen (Eigen-/Fremdscope), BR-Mitglieder verwalten standardmaessig nur eigene Eintraege, Fremdkorrektur-Recht vorhanden aber deaktiviert; Vorsitz/Stellvertretung duerfen Abrechnungen anderer erzeugen + Reminder-Vorschau lesen; kein fachlicher Admin-Bypass (README „Enthalten"/„keinen fachlichen Nextcloud-Admin-Bypass"; lib/Service/AuthorizationService.php, BrMemberService.php; tests/unit/AuthorizationServiceTest.php, AdminGrantNonApplicabilityTest.php).
- Adminbereich: BR-Rollen-Gruppen (Mitglied/Vorsitz/Stellvertretung) app-lokal in AppConfig, serverseitig gegen vorhandene Nextcloud-Gruppen validiert, fail-closed; Fallback auf BR-Identitaetsgruppen aus `flz_organization` V1 (lazy/fail-closed), App bleibt auch ohne jede andere App funktionsfaehig (Standalone) (CHANGELOG Unreleased; lib/Service/BrGroupsService.php, FlzOrganizationBrRoleFallback.php; Route `PUT /api/role-settings`).
- Browser-Bundle: zustandslose flz_shared-Bausteine (inkl. `Shared.pdfjs`) als app-lokales Bundle `window.OCA.BrStunden.Shared` (README; js/shared); pdf.js 6.2.108 lokal gebundelt (js/vendor/pdfjs, resources/third-party-components.cdx.json CycloneDX).

## Getestet (Arten/Umfang)

- 26 PHP-Testdateien (find tests -name "*Test.php" | wc -l = 26; inkl. eigener Runner tests/unit/run.php) + 11 JS-Testdateien (tests/js/*.js|mjs exkl. fixtures); Runner tests/run.php, tests/run-js.mjs.
- Arten: Unit (AuthorizationService, HoursService, ReminderService, BrGroupsService, PermissionProvider, CustomFormTemplate, DocumentTemplateSettings), Contract/Smoke (CategoryABundleContractTest, ApiControllerAttributeSmokeTest, SuiteNavigationTest, StandaloneNavigationListenerTest, L10nCatalogContractTest, PdfJsAssetContractTest), Repository-Queries (HourEntryDistinctYearsQueryTest, HourEntryPrivacyQueryTest), PDF-Fixtures (tests/unit/pdf-fixtures.php), Privacy-Provider-Tests, nextcloud-compatibility-smoke.php, browser-ddev-smoke.mjs.

## Freigegeben/Releases

- CHANGELOG-Koepfe: „Unreleased" (Store-Readiness ohne App-Deps, Jahres-`<select>`, generisches Standardformular, eigenes PDF-Formular, min-version NC 33) + „0.4.4". Keine Store-Releases, keine Tags; nur Kandidaten-Tarballs in `dist/` (store-readiness.md:90-96). Version fuer erstes Store-Release noch zu setzen (store-readiness.md:76).

## Geplant (ROADMAP)

- BRS-STORE: Zertifikats-PR #1544 mergen lassen, App registrieren, Kandidat bauen/signieren, GitHub-Release, Store-Upload, Version setzen (ROADMAP „Store-Readiness"; store-readiness.md:64-82).
- BRS-NC-COMPAT: RC-Kompatibilitaetsgate ueber alle deklarierten Majors vor veroefentlichungsfaehigem RC (ROADMAP).
- Staging-Abnahme von Reminder, Jahresuebersicht und Abrechnung (ROADMAP „Weitere geplante Arbeiten").
- Zurueckgestellt: BRS-L10N (Oberflaeche/Reminder/E-Mail/PDF lokalisieren) nach erneuter ZM-06-Freigabe; PDF-Ausgabelocale app-lokal/reproduzierbar entscheidbar (ROADMAP).

## Unbekannt

- Zeitpunkt des Store-Uploads (abhaengig von Zertifikats-PR #1544-Merge und menschlicher Freigabe) — offen.
- Ob ein RetentionProvider V1 (DP-09) kuenftig ergaenzt wird — nicht dokumentiert; privacy-processing.json nennt klassenspezifische Retention-Policies.

## Datenmodell (Tabellen)

2 Tabellen (lib/Migration/Version000001…000003): `brs_hour_entries`, `brs_reminder_runs`. 3 Migrationen + Repair-Step EnsureBrGroupsStep.

## Oeffentliche APIs/Vertraege

- HTTP-Routen: 13 Eintraege in appinfo/routes.php (page#index, api#state/year/saveEntry/deleteEntry/payrollPdf/reminderPreview, capabilitySettings#update, roleSettings#update, documentSettings#state/saveDraft/approve/uploadForm/formPreview).
- Provider: `BrStundenPermissionProvider` (flz_permission_matrix PublicApi V1; sechs getrennte Rechte mit Eigen-/Fremdscope + Negativvertrag der Neubewertung bei Admin-Vollzugriff erzwingt — README; lib/Permission/BrStundenPermissionProvider.php; Source via BrStundenPermissionSourceInterface/NextcloudBrStundenPermissionSource.php); `BrStundenPersonalDataProvider` + `BrStundenProcessingMetadataProvider` (flz_data_protection V1; lib/Privacy/*). Kein eigener Capability-Provider (kein lib/Capability).
- Consumer: `OCA\FlzOrganization\PublicApi\V1\OrganizationSnapshotService` (lazy/fail-closed Fallback fuer BR-Rollen-Gruppen; lib/Service/FlzOrganizationBrRoleFallback.php:7-24). Optionale flz_permission_matrix-/orgsuite-Integrationen (StandaloneNavigationListener konsumiert orgsuite `SuiteMenuCapability` inkl. menu_apps-Fallback, lib/Listener/StandaloneNavigationListener.php:19).
- Keine Vertraege zu brtop oder brsprechstundenbuch (grep: keine Referenzen).

## Berechtigungen

- App-lokal konfigurierte BR-Rollen-Gruppen (Mitglied/Vorsitz/Stellvertretung) in eigener AppConfig; serverseitige Validierung gegen vorhandene NC-Gruppen; fail-closed bei fehlender/ungueltiger Konfiguration; Fallback flz_organization V1; technische Gruppen-IDs werden nicht als Berechtigung gespeichert, nur semantische Rollen (README; lib/Service/BrGroupsService.php, AuthorizationService.php).
- PermissionProvider meldet 6 Rechte mit Scope own/foreign; Matrix ist nur optionale read-only Projektion, kein Laufzeitvertrag (CHANGELOG Unreleased). Kein Admin-Bypass: native Admins ohne fachliche Rolle haben keine Stundenrechte (README).

## Datenschutz

- resources/privacy-processing.json (schema 1.0, app_id brstunden): 4 Verarbeitungen — `monthly_hours_management`, `monthly_reminder_communication`, `payroll_pdf_generation`, `payroll_document_template_administration`. Legal basis: PRIVACY-DECISION-REQUIRED (Template-Verwaltung: kein Personenbezug). Retention-Policies: klassenspezifische Stunden/Notizen-Retention, Reminder-Runs aggregiert 90 Tage, PDF transient (kein app-seitiges Speichern), Vorlagen versioniert.
- PersonalDataProvider: subjectgebundene Monatswerte/Fortbildungszeiten/Notizen, fremde Bearbeitungsreferenzen neutralisiert (README „Datenschutz"; lib/Privacy/BrStundenPersonalDataProvider.php; tests/Privacy/*).
- Dritte: resources/third-party-components.cdx.json (pdf.js 6.2.108 CycloneDX-Inventar).

## Cross-App-Integrationen

- Keine fachlichen Vertraege zu brtop/brsprechstundenbuch. Indirekt: orgsuite BR-Suite-Menue listet brstunden als „Stunden" (orgsuite/lib/Service/SuiteTargetCatalog.php:16); orgsuite AGENTS.md: „BR fuer BRTop und BR-Stunden … BR bevorzugt zu BRTop" (orgsuite/AGENTS.md:28,36). Optionale Provider/Consumer: flz_organization V1 (Rollen-Fallback), flz_permission_matrix (PermissionProvider + Events), flz_data_protection (Privacy-Provider), orgsuite SuiteMenuCapability (Standalone-Navigation).
- Duplikationsbefund: `br-required-groups` — BrGroupsService in brtop und brstunden „duplicated-and-partially-configurable" (flz-full-suite/docs/HARDCODING-INVENTORY.json findings[5]).

## UI/Navigation

- templates + js/main.js, js/modules/overview.js, js/admin-settings.js, js/admin-form.js, js/repositories/hour-repository.js, js/models/hour-entry.js; eigener Standalone-Navigationseintrag nur wenn OrgSuite-Menue inaktiv (StandaloneNavigationListener); sonst orgsuite-BR-Menue.

## Portierbarkeit (Plattformabhaengigkeit)

- Store-faehig: keine App-Abhaengigkeiten; OCP-APIs; Nextcloud 33–35, PHP 8.3; eigene 2 Tabellen; JS app-lokal inkl. gebundeltem pdf.js (js/vendor) und flz_shared-Bundle (js/shared); MonthlyReminderJob als registrierter Background-Job. Zertifikat CN=brstunden in Beantragung (PR #1544).

## Umfang (LOC, Klassen, Tests)

- PHP: 4.707 LOC, 43 Klassen in lib/ (Controller 5, Service 15, Repository 2, Store 3, Model 2, Migration 4, Permission 4, Privacy 4, Pdf 9, Settings 2, BackgroundJob 1, Listener 1, AppInfo 1).
- JS: 1.070 LOC ohne vendor/shared (10 Dateien).
- Tests: 26 PHP + 11 JS.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet

- Reife: Development-Prototyp v0.4.4, aber store-faehig vorbereitet (keine harten Deps, Kandidaten-Gate gruen, Handbuch/L10N/Lizenz geprueft 04.12.2026 — store-readiness.md:8); Production-Status erst nach erstem Store-Release (ADR 0005).
- Kernwert laut Doku: „Monatliche Erfassung und Jahresuebersicht von BR-Stunden" (info.xml summary) inkl. Monatsende-Reminder und PDF-Abrechnung.
- USPs: komplett eigenstaendig (Standalone ohne andere Apps) bei fail-closed Rechten; versioniertes eigenes PDF-Formular mit PDF.js-Markierung und inkrementellem Overlay; Reminder ohne Speicherung von Empfaengerlisten (nur aggregierte Laufwerte); datenschutzarme PDF-Erzeugung (transient).
- Luecken/Komplexitaet: kleinste App der drei; Rechtsgrundlagen grossteils PRIVACY-DECISION-REQUIRED; Zertifikats-PR #1544 noch offen (Store-Blocker); BR-Gruppenvertrag app-lokal + flz_organization-Fallback (Duplikation zu brtop laut HARDCODING-INVENTORY); feste PDF-Locale de-DE (L10N zurueckgestellt).
