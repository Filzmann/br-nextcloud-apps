# Inventar: flz_permission_matrix

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `7092442`, 2026-12-06, „feat(release): Version 0.3.0 – deutsche Matrix-Anzeige, fusionierte App-Zeilen, V1-Operator object-invite"; Working Tree **dirty (33 Dateien uncommitted, u. a. BrSetupController/BrGroupConfigService; Stand 2026-12-06)** — Umfangs-/Testzahlen dieses Inventars = Stand HEAD `7092442` (Review F-1, siehe ../review-2026-12-06.md).
- **Identitaet:** App-ID `flz_permission_matrix`, Name „Berechtigungsmatrix", Version `0.3.0`, Lizenz AGPL, Kategorie `organization`, Autor „Simon Filzmann", Namespace `FlzPermissionMatrix` (`flz_permission_matrix/appinfo/info.xml`). NC 33–35 (kein PHP-Eintrag in dependencies, AGENTS/Readme PHP 8.3-Ära), Background-Job `ScanJob`, 6 occ-Commands (scan/export/baseline set/show/diff/status), Admin-Settings + AdminSection (info.xml). Keine deklarierten App-Abhängigkeiten in `info.xml`. Laufzeit: Kategorie-B-App nach ADR 0003; optionale Provider-Verträge zu `flz_data_protection` (V1 PersonalData/ProcessingMetadata/Retention-preview) und `flz_organization` (V1 OrganizationSnapshot) — alle lazy, fail-closed; bundelt Kategorie-A vendor/flz-shared (Module `AdminAccess`, `SuiteNavigation`, Browser-Bundle js/shared/*) (`flz_permission_matrix/README.md`, vendor/flz-shared/flz-shared.lock.json).
- **Status:** dev/rc, Store-Kandidat aber noch nicht im Store. Store-Candidate `dist/flz_permission_matrix-store-nc35-rc20261204-01.tar.gz` gebaut, aber nicht signierbar (kein Zertifikat) und Store-Upload erfolgte nicht (`docs/change-report-2026-12-04.md`). ADR 0005 nennt als Store-Production nur `flzrooms`/`flzcalendar`/`flzurlaub` (docs/architecture-decisions/0005-...md). Historische ID `br_permission_matrix` wurde 2026-08-23 zugunsten der neutralen ID aufgegeben, Staging-Bestand nicht übernommen (ADR 0003 „Technische Identität").

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- Read-only Berechtigungsmatrix als laufend einsehbare Positivliste: Scan aktivierter Apps, Gruppen, App-Gruppenbeschränkungen, globale Files-/Sharing-/Admin-Policies; optionale native Gruppenfreigaben mit Datei-/Ordnerrechten (`README.md`). Unlesbares wird als `UNKNOWN`/`UNSUPPORTED` geführt, nie als freigegeben (`README.md`).
- Adapter-Katalog: `CoreAdapter`, `FilesAdapter`, `FilesAccessControlAdapter`, `SharingAdapter`, `GenericAppAdapter`, `PermissionMatrixAccessAdapter`, `PermissionProviderAdapter` (lib/Adapter/*); Groupfolders als `UNSUPPORTED` via GenericAppAdapter (22.x-Sonderlogik gegenstandslos seit NC 33+, ADR 0003 datierte Änderung 28.11.2026).
- Snapshots, Baselines, Diffs, Exporte (JSON/CSV/Markdown/HTML) (`flz_permission_matrix/lib/Service/ScannerService.php`, `MatrixBuilder.php`, `BaselineService.php`, `DiffService.php`, `ExportService.php`; API-Routen api#scan|snapshots|setBaseline|diff|export* appinfo/routes.php), occ-Commands äquivalent.
- Schreibender Verwaltungsvertrag DP-10 (ADR 0003 Erweiterung 2026-11-27, freigegeben): `AdminWriteService` + `PublicApi\V1\AdminWriteContract` V1 — versionierte opt-in-API für Domänen config/baseline/scan/admin_grant, explizites Opt-in (HTTP 400 ohne), CSRF, app-lokales Audit mit Alt-/Neuwert; Änderungen nur durch native Gruppe `Datenschutzbeauftragte`; UI-Overlay `flz_permission_matrix/js/manage-overlay.js` (zugänglich, gebündelt) (`CHANGELOG.md` 0.3.0; ROADMAP.md; `docs/architecture.md` Owner-/Source-of-Truth-Matrix).
- Temporärer Admin-Vollzugriff nach ADR 0004 über zentrales flz_shared-Modul `AdminAccess` (seit flz_shared 0.4.0, ADR-0004-Amendment 2026-12-04): Routen `temporary_admin_access#status|activate|revoke` (appinfo/routes.php), Tabelle `flz_pm_admin_access`.
- Art.-15-Selbstauskunft: lazy `PersonalDataProvider` gegen flz_data_protection V1 — nur eigene Snapshot-Erstellungsbezüge, Exportmetadaten (ohne freie Dateinamen/Inhalte), Auditaktionen (ohne Details); serverseitig an Session-UID gebunden; opaque Cursor (`README.md`; `flz_permission_matrix/lib/Privacy/PermissionMatrixPersonalDataProvider.php`).
- Read-only Retention-Preview-Provider (V1, `REVIEW` only) + ProcessingMetadataProvider; resources/privacy-processing.json mit 4 Verarbeitungen (Snapshot/Matrix, Matrixexport, Auditprotokoll, temporäre Adminfreigabe); Prüffristen je 180 Tage für Exportmetadaten/Audit (`README.md`).
- Öffentlicher PermissionProvider V1 (`flz_permission_matrix/lib/PublicApi/V1/PermissionProvider.php`, `BrRoleSnapshotService`/`BrMembershipSnapshot` für brtop/brstunden/brsprechstundenbuch; Doku `flz_permission_matrix/docs/permission-provider-v1.md`); Parent-Inventar `docs/public-v1-contract-inventory.md`.
- Standalone-Navigation: eigener NC-Navigationseintrag ohne OrgSuite (ADR 0003 „Navigation und aufgehobene BR-Kopplung“); `StandaloneNavigationListener` konsumiert flz_shared `SuiteNavigation` 0.5.0 (lib/Listener/StandaloneNavigationListener.php).

## Getestet (Arten/Umfang)
- 64 PHP-Testdateien (u. a. tests/Controller/*, tests/unit/*, Contract-Tests inkl. `AdminWriteContractTest`, `AdminWriteContractRoutesTest`, Provider-Consumer-Tests mit Stubs für FlzDataProtection/FlzOrganization) + 9 JS-Tests (`.cjs/.mjs`, inkl. `manage-overlay-smoke.cjs`) (`tests/`). Art.-15-Allow/Deny/Manipulation/Lifecycle-Tests nach DP-10.
- Offen (ROADMAP): realer Provider-Lifecycle auf NC 34 (Fresh Install mit/ohne flz_organization, Deaktivierung, Entfernung, Reinstall — autorisierter Runtime-Lauf nötig); RC-Kompatibilitätsmatrix über alle deklarierten Majors (ROADMAP.md).

## Freigegeben/Releases
- `0.3.0 (2026-12-06)` — DP-10 Verwaltungsvertrag V1 + deutsche Matrix-Anzeige + V1-Operator object-invite (`CHANGELOG.md:3-...`). Store: Kandidat gebaut (nc35-rc20261204-01), nicht signiert/hochgeladen.

## Geplant (ROADMAP)
- BPM-WRITE-UI ausbauen (DP-10), BPM-ORGANIZATION-V1-LIFECYCLE (Runtime-Matrix gegen flz_organization V1), BPM-NC-COMPAT (RC-Gate), optionale Adapter, öffentliches Store-Ziel + optionaler Portfolioadapter nach stabiler Privacy-V1 (`ROADMAP.md`; ADR 0003 „Migrationsplan und Gates").

## Unbekannt
- Öffentliches Store-Ziel und konkreter optionaler Portfolioadapter noch unentschieden (ADR 0003 „Folgen“); Retention-Ausführungspfad (nur Preview) bewusst offen.

## Datenmodell (Tabellen)
- 8 eigene Tabellen flz_pm_* (Migration `Version000001Date202607050001.php`): `flz_pm_snapshots`, `flz_pm_rows`, `flz_pm_cells`, `flz_pm_diffs`, `flz_pm_exports`, `flz_pm_audit_log`, `flz_pm_adapter_status`; plus `flz_pm_admin_access` (`Version000002Date202608250001.php`) (lib/Migration/*).

## Oeffentliche APIs/Vertraege
- **Provider:** `OCA\FlzPermissionMatrix\PublicApi\V1` — `PermissionProvider`/`RegisterPermissionProvidersEvent`, `PermissionRule`/`PermissionCondition`/`PermissionProviderDescriptor`/`PermissionProviderResult`, `BrRoleSnapshot(Service)` (BrMembershipSnapshot V1), `AdminWriteContract` V1 (opt-in Schreibvertrag) (`flz_permission_matrix/docs/permission-provider-v1.md`; Parent-Inventar Zeile 14: Consumer brtop, brstunden, brsprechstundenbuch).
- **Consumer:** flz_data_protection V1 (PersonalData/ProcessingMetadata/Retention-Preview via Register*ProvidersEvent, lazy); flz_organization V1 `OrganizationSnapshot` (semantische Gruppen, BR-Zugriff fail-closed ohne Provider).
- Eigene HTTP-API: `page#index`, api#state|scan|snapshots|setBaseline|diff|export*, `config#get|save`, temporary_admin_access#* (appinfo/routes.php).

## Berechtigungen
- Eigener `PermissionProvider` V1 (`flz_permission_matrix/lib/Permission/OwnPermissionProvider.php`): beschreibt Matrix-Rechte als gruppenbezogene Bedingungen; Default-Lesende = zuständige Beschäftigtenvertretung (Betriebsrat/Personalrat), IKT-Ausschuss, `Datenschutzbeauftragte`; Admin-/Scan-/Baseline-/Konfig-Rechte auf `IT-Administration` + native NC-Admins begrenzt (ADR 0003 „Technische Identität“). DP-10: Schreibzugriff nur native Gruppe `Datenschutzbeauftragte` (serverseitig geprüft, nicht NC-Admin allein). ADR 0004: temporärer Admin-Vollzugriff app-lokal, ≤24 h, Freigabe nur durch `Datenschutzbeauftragte`, Audit in `flz_pm_admin_access` + `flz_pm_audit_log`.

## Datenschutz
- resources/privacy-processing.json (4 Processings, Root-Schema-konform). Provider: `PermissionMatrixPersonalDataProvider`, `PermissionMatrixProcessingMetadataProvider`, `PermissionMatrixRetentionProvider` (V1 Preview, read-only, `REVIEW` only, keine `execute()`) — alle lazy gegen flz_data_protection (lib/Privacy/*; `README.md`). Reine Projektion: keine zweite Datenwahrheit; Drittpersonen/Dateinamen/Auditdetails bleiben in der App.

## Cross-App-Integrationen
- Consumer: flz_data_protection (alle drei Privacy-V1-Verträge), flz_organization V1 (Snapshot). Provider: PermissionProvider V1 → BR-Apps; AdminWriteContract V1 (opt-in). flz_shared: `AdminAccess` (ADR 0004), `SuiteNavigation` 0.5.0 (Standalone-Navigation über orgsuite `SuiteMenuCapability`), Browser-Bundle js/shared/* inkl. Overlay/Tabs. Keine OrgSuite-Pflicht (ADR 0003: BR-Kopplung aufgehoben 2026-08-23).

## UI/Navigation
- Eigener Navigationseintrag (Settings/Admin-Sektion + Seite `page#index`), Admin-Settings `Settings/Admin.php` + `AdminSection.php`; JS-Module js/main.js, js/admin.js, `flz_permission_matrix/js/manage-overlay.js`, js/admin-access.js, js/shared/* (1.818 LOC JS). Deutsche Anzeige (0.3.0), zugängliches Verwaltungs-Overlay.

## Portierbarkeit (Plattformabhaengigkeit)
- OCP/OCS; NC 33–35; 8 eigene DB-Tabellen; app-lokales Vendor-Bundle vendor/flz-shared (Kategorie A, namespace-isoliert, Lock `flz-shared.lock.json`); Browser-Bundle js/shared/; keine LocalBase-Abhängigkeit; Store-Kandidat gebaut.

## Umfang (LOC, Klassen, Tests)
- lib/: 6.704 LOC PHP (~60 Klassen: Adapter, Db, Service, Privacy, Permission, PublicApi/V1, Controller, Command, Migration, Settings). js/: 1.818 LOC. Tests: 64 PHP + 9 JS.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: reifeste Governance-App im Portfolio (0.3.0, DP-10-Schreibvertrag V1, eigene Tabellen, Audit, Exporte, drei Privacy-Provider), aber noch nicht im Store.
- Kernwert: read-only Berechtigungsmatrix/Positivlisten-Audit als transparente Projektion aller Berechtigungsquellen — „Owner-/Source-of-Truth je Quelle“, keine zweite Datenwahrheit; UNKNOWN/UNSUPPORTED statt Vermutung.
- USPs laut Doku: Art.-15-Provider nur mit eigenen, subjectgebundenen Nachweisen (Snapshot-Bezüge/Exportmetadaten/Audit ohne Inhalte); DP-10 opt-in Schreibvertrag mit CSRF + Audit; ADR-0004-AdminAccess zentral über flz_shared; Groupfolders ohne Sonderlocke (UNSUPPORTED).
- Luecken/Komplexität: hohe Komplexität (Scan/Adapter/Coverage, 8 Tabellen); Runtime-Lifecycle gegen flz_organization noch nicht in autorisierter NC nachgewiesen; Retention nur Preview (kein DELETE); Store-Ziel und Portfolioadapter offen; Groupfolders bewusst ohne öffentlichen OCP-Vertrag (ADR 0003 Grenze).
