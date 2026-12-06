# Inventar: flzrecruitment

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `a402511`, 2026-12-06, „docs(store-readiness): Kandidaten-Welle nc35-rc20261205-01 + Zertifikats-PR-Stand 2026-12-06 nachtragen“; Working Tree clean.
- **Identitaet:** App-ID `flzrecruitment`, Name „Filzmann Recruitment“, Version `0.11.0-rc.20`, AGPL, Kategorie `organization` (`flzrecruitment/appinfo/info.xml`). NC 33–35, PHP 8.3 (info.xml). Keine deklarierten App-Abhaengigkeiten in `info.xml`. README nennt als Staging-Laufzeitbasis `localbase` + `flz_organization` (`flzrecruitment/README.md`) — LocalBase ist laut FR-01 am 28.11.2026 aufgelöst (`docs/zukunftsplan.md`); im Code ist LocalBase „deliberately not a fallback“ (`flzrecruitment/lib/Organization/OrganizationSnapshotService.php`), effektive Laufzeitquelle ist der flz_organization-V1-Snapshot. Background-Jobs `DeliverStatusMailJob`, `CandidatePoolMaintenanceJob`; occ-Commands `SeedDemoCommand`, `SeedInboxCommand`; Admin-Settings (info.xml).
- **Status:** **rc-Kanal, Store-Einreichung in Vorbereitung, noch nicht im Store.** docs/store-readiness.md: Store-Kandidat `dist/flzrecruitment-store-nc35-rc20261205-01.tar.gz` aus HEAD `5e533e9` gebaut, Gate grün; Zertifikats-PR nextcloud/app-certificate-requests#1552 wartet auf Merge; App-Registrierung, Signierung (`occ integrity:sign-app`) und Store-Upload sind manuelle offene Schritte (Punkte 1-4). Erst ab erstem freigegebenen Store-Release gilt ADR 0005 (Production) (store-readiness.md, docs/architecture-decisions/0005-...md). Produkt-Bundles existieren: `dist/flz-product-flzrecruitment-nc35-rc1`, `-nc35-rc20261204-01`, `-ad-suite-nc34-rc7`; Full-Suite-README: FLZ-Menü + vollständiges Suite-Archiv + eigenes Produktpaket (`flz-full-suite/README.md`).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- Vertikaler Durchstich: Stellen, Personen, Bewerbungen, versionierte Interviewvorlagen/-instanzen, kontrollierte Bewerbungsstatus, Vertragsstammdaten, bereichsgebundene Erstbegleitungen, erster manueller BQ-Prozess (`flzrecruitment/README.md`).
- App-privater Bewerbungsposteingang: duplikatfreier Import validierter PDF-Anhänge, manuelle Zuordnung, berechtigungsscoped lesen, PDF-Lightbox, Feldverknüpfung von Textstellen/Bereichen mit Vorerfahrung/Deutschniveau/Geburtsdatum/Geburtsort/Kommentar (`README.md`; `flzrecruitment/lib/Service/MailInboxService.php`, `DocumentFieldLinkService.php`, `DocumentReviewService.php`).
- Statusmail-Workflow: versionierte Mailvorlagen, Textblöcke, Regeln je Statusübergang, bearbeitbarer Entwurf vor Versandfreigabe, Versand sofort/Zukunft/Montag über NC-Mail (`README.md`; `flzrecruitment/lib/Service/StatusMailWorkflow.php`, `DefaultStatusMailTemplateCatalog.php`; `BackgroundJob/DeliverStatusMailJob.php`).
- Lebenslauf-/Namensextraktion aus Mails/PDF (lokal, `LocalPdfTextExtractor`, PDF.js app-lokal gebündelt; ohne Werkzeug „Nicht verfügbar“) (`README.md` Doku + `flzrecruitment/lib/Service/LocalPdfTextExtractor.php`; `THIRD_PARTY.md`).
- Bewerberpool mit Einwilligung (`candidate-pool` Routen, `CandidatePoolService`, `CandidatePoolMaintenanceJob`).
- Zeitlich begrenzter Admin-Vollzugriff: 1/4/8/max. 24 h, nur erteilbar durch `staff_hr`-Rolle + native Gruppe `Datenschutzbeauftragte`, app-lokal protokolliert (`README.md`; lib/Controller/TemporaryAdminAccessController.php, Tabelle `flz_recruitment_permission_audit`; `flzrecruitment/lib/Service/RecruitmentAccessService.php` PRIVACY_OFFICER_GROUP).
- 57 HTTP-Routen (appinfo/routes.php): Bootstrap, Inbox, Applications, Templates/Questions/Bubbles, Interviews, Status, Mail (templates/rules/drafts/settings), Hiring-/Payroll-Daten, First-Guide-Access, Permissions (roles/representatives), Candidate-Pool, Basisqualifikationen, Admin-Full-Access u. a.

## Getestet (Arten/Umfang)
- 99 Dateien unter `tests/`: 58 PHP-Testdateien (script-style, Runner tests/run.php) + 21 `.mjs`-Suiten (`node tests/run-js.mjs`) + DDEV-Smoke (`ddev-smoke.sh`, `integration/`). Contract-Tests u. a.: `AppIdentityContractTest`, `AutoloadContractTest`, `AdminFullAccessContractTest`, `PermissionProviderTest`, `PrivacyProviderTest`, `OrganizationV1PermissionBoundaryTest`, `PdfJsAssetContractTest`, `MigrationContractTest`, `DocumentApiContractTest`, `InboxApiContractTest`.

## Freigegeben/Releases
- CHANGELOG-Versionen: `0.2.2` … `0.9.0`, `0.10.0-rc.1`, `0.11.0-rc.2` … `0.11.0-rc.19` (aktuell `0.11.0-rc.20` in info.xml, Abschnitt `Unreleased` in `flzrecruitment/CHANGELOG.md`). Keine Store-Freigabe; rc-Artefakte in `dist/` (`flzrecruitment-store-nc35-rc20261204-01`, `-nc35-rc20261205-01` + Evidence).

## Geplant (ROADMAP)
- Freigabegates: `RECR-ORGANIZATION-V1-LIFECYCLE` (öffentlicher Organisationsconsumer auf realer Runtime abnehmen), `RECR-POOL-ACTIVATION` (`flzrecruitment/ROADMAP.md`).
- Prozess/UI: Delegate-Scopes, konfigurierbare Prozessstati, Workbench-Filter, manuelle Bewertung, SBV-Beteiligung (ROADMAP.md).
- Dokumente/Eingang: vollständige Bewerbungsakte, Betroffenenrechteprozess, reale Postfächer, OCR (ROADMAP.md).
- Kommunikation, Statusmail-Abnahme, Auto-Assign (ROADMAP.md); BQ: verbleibender lokaler Fallback + Consumer, Ende Erstbegleitung (ROADMAP.md); zurückgestellt: L10N (ROADMAP.md).

## Unbekannt
- Zeitpunkt des Store-Merges (Zertifikats-PR #1552 extern abhängig); Bewerber-Selbstauskunft bis zu einem sicheren authentifizierten Subject-Vertrag ausdrücklich offen (`README.md`); Retention-/Backup-/Mailanbieter-Entscheidungen `PRIVACY-DECISION-REQUIRED`.

## Datenmodell (Tabellen)
- 17 Migrationen (lib/Migration/), u. a. `flz_recruitment_jobs`, `_people`, `_applications`, `_status_log`, `_templates`, `_questions`, `_bubbles`, `_interviews`, `_hiring_data`, `_permission_audit`, `_attachments` (+Content), BQ-, Pool-, Outbox-Tabellen.

## Oeffentliche APIs/Vertraege
- HTTP-API: 57 Routen (s. o.), CSRF-geschützte Schreibpfade (`flzrecruitment/tests/api-csrf.test.mjs`).
- **Provider V1 (öffentlich):** `OCA\FlzRecruitment\PublicApi\V1\ApplicationHiredEvent` (`flzrecruitment/lib/PublicApi/V1/ApplicationHiredEvent.php`) — ZM-07-Minimalvertrag: wird einmalig beim Statusübergang auf `hired` dispatcht (`flzrecruitment/lib/Service/ApplicationStatusService.php`), Datenumfang auf Vorgangs-/Organisationskennungen beschränkt (applicationId, fromStatus, areaKey, actorUid, occurredAt — keine Namen/Kontaktdaten), No-Op ohne Listener.
- Provider an zentrale Apps: PersonalData-/ProcessingMetadata-Provider + PermissionProvider registriert mit `class_exists`-Guards (fail-closed, lib/AppInfo/Application.php).

## Berechtigungen
- Fachliche Rollen- und Berechtigungszuordnungen liegen im Recruitment-Einstellungstab und werden ausschließlich durch `Datenschutzbeauftragte` gepflegt (`README.md`); Rollen-Keys aus dem flz_organization-Organigramm (z. B. `staff_hr`), Gruppen erst beim Zugriff aus dem öffentlichen V1-Snapshot aufgelöst (`flzrecruitment/lib/Organization/OrganizationSnapshotService.php`).
- Routen-Berechtigungen wie globale Posteingangsberechtigung und `edit_applications` serverseitig geprüft (`CHANGELOG.md` 0.11.0-rc.19). Temporärer Admin-Vollzugriff s. o. `RecruitmentPermissionProvider` → flz_permission_matrix V1.

## Datenschutz
- resources/privacy-processing.json: 7 Processings (`application_case_management`, `interview_and_basis_qualification`, `recruitment_inbox_and_documents`, `hiring_master_data_release`, `status_mail_communication`, `candidate_pool_management`, `temporary_admin_full_access`). Provider: `RecruitmentPersonalDataProvider` (nur interne NC-UID-Bezüge), `RecruitmentProcessingMetadataProvider`. Offene Rechtsgrundlagen/Retention/Backup/Mailanbieter/Betroffenenrechte als `PRIVACY-DECISION-REQUIRED` sichtbar (`README.md`).
- Drittanbieter: **PDF.js** — `THIRD_PARTY.md` + resources/third-party-components.cdx.json (CycloneDX 1.6, `pdfjs-dist@6.2.108`, kryptografisch gebundener Dateibaum, app-lokal unter js/vendor/pdfjs/, keine CDN-Abhängigkeit). coverage/tmp/ vorhanden (V8-Coverage-Artefakte).

## Cross-App-Integrationen
- **flzbqplanung (Consumer):** `ApplicationHiredEvent` V1 → `bq_hiring_event_inbox` (ZM-07, `docs/zukunftsplan.md`; Consumer `flzbqplanung/lib/Listener/ApplicationHiredListener.php`).
- **flz_organization:** OrganizationSnapshot V1 (Rollen→Gruppen), keine zweite Organisationsquelle.
- **flz_kapazitaet (geplant):** Einstiegsdatum-Hinweis (`plannedStartDate` einer `hired`-Bewerbung) über `AssistantContextQueryEvent`, sobald Bewerber→NC-User-Mapping entschieden (`flz_kapazitaet/ROADMAP.md`).
- **flzbqplanung (Richtung):** eigener manueller BQ-Prozess; spätere Anbindung nur über kleinen optionalen versionierten Vertrag (`flzbqplanung/README.md`).
- **orgsuite/flz_shared:** Navigation FLZ-Menü; Vendor-Bundle `flz_shared` 0.5.0 + Browser-Bundle js/shared (`@filzmann/shared-browser` 0.4.0, Lock js/shared/flz-shared.lock.json).

## UI/Navigation
- Templates `index.php`, `admin.php`; JS 3.987 LOC: js/main.js, `admin.js`, Module (`application-workbench`, `rich-text-editor`, `pdf-lightbox`, `dialog-overlay`, …) + js/shared/* (Browser-Bundle) + js/vendor/pdfjs/*. Haupt-Navigation bewusst knapp; Einstellungen capability-abhängig mit Unter-Navigation; Admin-Grundkonfiguration unter NC-Einstellungen→Verwaltung (`README.md`).

## Portierbarkeit (Plattformabhaengigkeit)
- 42 distinct OCP-Imports (u. a. `OCP\Files\IAppData`, `OCP\Mail\IMailer`, `OCP\Lock\ILockingProvider`); eigene DB-Tabellen (17 Migrationen); NC 33–35 / PHP 8.3; PDF.js app-lokal (kein CDN); Vendor-Bundle vendor/flz-shared 0.5.0; LocalBase im Code nicht mehr als Fallback geführt (README-Staginghinweis s. Identitaet — teils veraltet nach FR-01).

## Umfang (LOC, Klassen, Tests)
- lib/: 91 PHP-Klassen, 10.295 LOC. `tests/`: 99 Dateien (58 PHP + 21 mjs + Support). JS (ohne Vendor): 3.987 LOC. LOC gesamt lib+tests PHP: 18.427. l10n: 8 Dateien.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: bei weitem reifstes der vier Repos (0.11.0-rc.20, 20+ CHANGELOG-Releases, Store-Kandidat gebaut, Zertifikats-PR offen) — nächster Kandidat für Store-Production (ADR 0005 greift dann automatisch).
- Kernwert/USP: strukturierter, nachvollziehbarer Bewerbungsprozess inkl. Posteingang mit PDF-Feldverknüpfung, Statusmail-Workflow mit Entwurfs-Prüfung, Bewerberpool mit Einwilligung, zeitlich begrenzter Admin-Vollzugriff mit DSB-Kontrolle — alles über öffentliche V1-Verträge angebunden (ZM-07-Event an flzbqplanung).
- Lücken/Komplexität: Bewerber-Selbstauskunft (Subject-Vertrag) offen; Retention/Backup/Mailanbieter `PRIVACY-DECISION-REQUIRED`; viele ROADMAP-Gates (Org-V1-Lifecycle auf realer Runtime, Pool-Aktivierung, reale Postfächer, OCR); größtes Repo (10,3 kLOC lib) = höchste Wartungskomplexität.
