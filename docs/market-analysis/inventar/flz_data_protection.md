# Inventar: flz_data_protection

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `ed7df7d`, 2026-12-05, „chore(skills): work-in-nextcloud-app an Parent nach localbase-Aufloesung synchronisieren"; Working Tree clean.
- **Identitaet:** App-ID `flz_data_protection`, Name „Datenschutz-Center" (en: „Data Protection Center"), Version `0.1.5`, Lizenz AGPL, Kategorie `tools`, Autor „Simon Filzmann", Namespace `FlzDataProtection` (`flz_data_protection/appinfo/info.xml`). NC 33–35 (info.xml, min-version 33 seit 2026-11-25 nach EOL von NC 29–32, `CHANGELOG.md` Unreleased). Background-Job `RetentionExecutionJob`; Admin- + Personal-Settings; App-Navigation „Datenschutz" order 85 (info.xml). Keine deklarierten App-Abhängigkeiten in `info.xml`; optionaler Consumer des `flz_organization` V1 (Gruppenauswahl der Datenschutzrechte, fail-closed, kein LocalBase-Fallback — `README.md`, lib/Contract/OrganizationSnapshotSource.php). Bundelt vendor/flz-shared (AdminAccess, SuiteNavigation, Browser-Tabs 0.4.0).
- **Status:** dev (0.1.5, CHANGELOG nur „Unreleased“). Standalone-Kategorie-B-Zielruntime nach ADR 0002; Provider-APIs „pre-release and not yet approved for external releases“ (`README.md`). Store-Kandidat `dist/flz_data_protection-store-nc35-rc20261204-01.tar.gz` gebaut, nicht signierbar, kein Upload (`docs/change-report-2026-12-04.md`). Nicht in ADR-0005-Store-Production-Liste.

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- Kanonischer öffentlicher V1-Vertrag `OCA\FlzDataProtection\PublicApi\V1`: DTOs (`ProviderDescriptor`, `DataSubjectRef`, `PersonalDataRequest/Page/Entry`, ProcessingMetadata*, `RetentionPolicy/Provider/Descriptor`, `RetentionCandidate/PreviewPage/PreviewRequest`) + Provider-Interfaces (`PersonalDataProvider`, `ProcessingMetadataProvider`, `RetentionProvider`) + lazy Registrierungs-Events (`RegisterPersonalDataProvidersEvent`, `RegisterProcessingMetadataProvidersEvent`, `RegisterRetentionProvidersEvent`) + Contract-Test-Kits (`PublicApi/V1/Testing/PersonalDataProviderContractTestKit.php`, `ProcessingMetadataProviderContractTestKit.php`) (lib/PublicApi/V1/*; Leitfaden `docs/privacy-provider-guide.md`).
- V2-Vertrag `PublicApi/V2`: `RetentionExecutionProvider` (DELETE) + `RegisterRetentionExecutionProvidersEvent`, Hourly-Coordinator `RetentionExecutionJob`; Execution ab Fresh Install deaktiviert, nur native NC-Administration über revisionsgesicherte V2-Aktivierung (`/api/v2/retention-execution-activation`) umschaltbar; P1Y-Buchung / P6M-Adminhistorie; Backup-/Restore-Prüfzeitpunkte erforderlich, fail-closed (`README.md`; appinfo/routes.php).
- Registry mit Versionshandshake, Duplikat-/Versionsprüfung, Aggregation mit fixed Snapshot, per-Provider Fehlerisolation, Coverage-Status `complete|partial|not_applicable|failed|missing` (`docs/privacy-architecture.md`; lib/Service/*).
- Self-Service Art.-15-Report API (`/api/v1/self-service-report`), Subject serverseitig an Session gebunden; UI nur in persönlicher Settings-Sektion „Datenschutz" (kein App-Menü-Report) (appinfo/routes.php; `README.md`).
- Operatives REVIEW-Dashboard + 8 einzeln vergebbare Datenschutz-Permissions, Default-Gruppe `Datenschutzbeauftragte`, Neuvergabe nur an Gruppen aus flz_organization V1 (`README.md`; Routen risk_scope_authorization#*, `retention_review#report`, `retention_settings#save`, admin_history_retention_policy#*).
- ADR-0004 Admin-Vollzugriff app-lokal via flz_shared `AdminAccess` (Routen temporary_admin_access#* `/api/v1/admin/full-access`), geschützte Pfad-Meldung nur für native Admins ohne aktive Freigabe; bei zusätzlicher `Datenschutzbeauftragte`-Mitgliedschaft Direktlink (`README.md`; appinfo/routes.php).
- Eigenes `PermissionProvider` (Self-Service vs. REVIEW vs. technische Konfiguration), eigener `PersonalDataProvider` (eigene Admin-Access- und DPO-Konfigurations-Auditbezüge), `ProcessingMetadataProvider`, `RetentionProvider` (Preview) (lib/Permission/*, lib/Privacy/*).
- Optionaler, append-only Kunden-Dokumentationsbereich für geschlossene deutsche Rechtsprofile (DPO-geschützt, ohne Einfluss auf Retention-Ausführung) (`README.md`).
- `Capability/DataProtectionCapability.php` (ICapability).
- Isolierte V2-Runtime-Abnahme auf NC 34.0.2 + PostgreSQL 16 grün: Fresh Install/Reinstall, Provider-Discovery, DELETE-Transaktionen, Holds, Job-Restart, Idempotenz, Nebenläufigkeit, Rollback vor Commit, Restore-Quarantäne (`CHANGELOG.md` Unreleased; `README.md`).

## Getestet (Arten/Umfang)
- 83 PHP-Testdateien (`tests/`, inkl. Contract-Tests gegen das Contract-Test-Kit, Provider-/Consumer-Tests, Allow/Deny-Verhaltenstests, DDEV-Providerprobe) + JS-Suite (`README.md`, `tests/`). V2-Runtime-Abnahme isoliert auf NC34/Postgres grün.
- Offen (ROADMAP): RC-Kompatibilitätsgate über alle Majors (FLZ-DP-NC-COMPAT); Dev-Cleanup veralteter `privacy-officer`-Remnants; Lifecycle der Aktivierungs-Revisionen (24 Monate nach Supersession); Provider-/Consumer-Contract-Tests je App vervollständigen (DP-08, Parent-Inventar Zeile 17) (ROADMAP.md; `docs/public-v1-contract-inventory.md`).

## Freigegeben/Releases
- Version `0.1.5`; CHANGELOG nur `## Unreleased` — keine versionierten Releases im Repo. Store-Kandidat gebaut (nc35-rc20261204-01), nicht signiert/hochgeladen.

## Geplant (ROADMAP)
- NC-Kompat-Gate, Dev-Cleanup, Aktivierungs-Revisions-Retention (24 M), Trennung Legal-Profile vs. technischer Aktivierung, Coverage-Gate und Provider-Rollout über alle Fachapps (`ROADMAP.md`).

## Unbekannt
- Store-Veröffentlichung blockiert bis neutrale Benennung/Handshake/Installationsmatrix/Doku/Deinstallationswirkung geklärt (ADR 0002 „Folgen“); Governance/Maintainer-Kreis, min. NC-Version, OCP-Upstream nicht entschieden (ADR 0002 „Nicht entschieden“); erwartete Providerabdeckung, belastbare Beschäftigungsquelle u. a. im Zukunftsplan offen (`docs/privacy-architecture.md`).

## Datenmodell (Tabellen)
- 5 eigene Tabellen (Migrationen lib/Migration/Version000002…000007…): `flz_dp_admin_access`, `flz_dp_retention_profile`, `flz_dp_retention_exec`, `flz_dp_retention_holds`, `flz_dp_risk_scope_auth`. Keine fremden Tabellenzugriffe — zentrales Prinzip „kein Daten-Fallback“ (`docs/privacy-architecture.md`).

## Oeffentliche APIs/Vertraege
- **Kanonischer Owner/Provider:** `OCA\FlzDataProtection\PublicApi\V1` (PersonalDataProvider, ProcessingMetadataProvider, RetentionProvider preview, Contract-Test-Kits) und `PublicApi\V2` (RetentionExecutionProvider DELETE) (lib/PublicApi/; Parent-Inventar Zeile 17). Events Register*ProvidersEvent, `ScopeAuthorizationQueryEvent` V1.
- **Consumer:** flz_organization V1 (Gruppenauswahl; lib/Contract/OrganizationSnapshotSource.php). Alle Fachapps (flzroom, flzplaner, flzcalendar, flzurlaub, flzrecruitment, brstunden, brtop, flzbqplanung, flz_permission_matrix) registrieren Provider lazy (`docs/privacy-provider-guide.md`).
- Eigene HTTP-API: `page#index`, `/api/v1/self-service-report`, `/api/v1/retention-review`, retention settings/policy/execution-profile, `/api/v2/retention-execution-activation`, `/api/v1/risk-scope-authorizations`, /api/v1/admin/full-access* (appinfo/routes.php, 16 Routen).

## Berechtigungen
- 8 app-lokale Datenschutz-Permissions, jede default Gruppe `Datenschutzbeauftragte`, nur an aktuelle orgsuite-/organisations-Gruppen neu vergebbar; native NC-Admins allein kein fachliches Leserecht (`README.md`). ADR 0004: temporärer Admin-Vollzugriff pro Admin ≤ 24 h, erteilen/widerrufen nur `Datenschutzbeauftragte`, deny-by-default, app-lokal auditiert (docs/architecture-decisions/0004-...md). Eigenes `PermissionProvider` unterscheidet Self-Service/REVIEW/technische Konfiguration (`README.md`).

## Datenschutz
- resources/privacy-processing.json (eigener Katalog; offene Punkte als `PRIVACY-DECISION-REQUIRED`). Eigene Provider: `DataProtectionPersonalDataProvider`, `DataProtectionProcessingMetadataProvider`, `AdminHistoryRetentionProvider` + V2 `AdminHistoryRetentionExecutionProvider` (lib/Privacy/*). V1 read-only ohne `execute()`; V2 DELETE nur nach technischer Aktivierung mit Backup-/Restore-Prüfungen, Holds, atomar pro Datensatz (`docs/privacy-architecture.md`). Self-Service serverseitig an Session gebunden; Berichte werden nicht zentral persistiert; Audit datensparsam (`docs/privacy-architecture.md`).

## Cross-App-Integrationen
- Aggregator/Consumer der Privacy-V1/V2-Verträge aller Fachapps (lazy Events; `missing` sichtbar, kein Fallback). Consumer von flz_organization V1 (Gruppen). flz_shared: AdminAccess (ADR 0004), SuiteNavigation, Browser `tabs` 0.4.0. Erster V2-DELETE-Consumer ist `flzrooms` (`README.md`).

## UI/Navigation
- App-Navigation „Datenschutz" (order 85) mit REVIEW/Settings-Tabs (zugänglich, `shared.ui.Tabs`); persönliche Settings-Sektion „Datenschutz" für Self-Service; Admin-Sektion nur technische Retention-Aktivierung (info.xml; `README.md`). JS 1.391 LOC inkl. js/shared/*.

## Portierbarkeit (Plattformabhaengigkeit)
- OCP/OCS; NC 33–35; 5 eigene Tabellen; vendor-Bundle vendor/flz-shared; keine LocalBase-Abhängigkeit; V2-Runtime auf NC 34.0.2/Postgres nachgewiesen. Pre-release-Vertrag, noch kein OCP-Upstream (ADR 0002).

## Umfang (LOC, Klassen, Tests)
- lib/: 5.057 LOC PHP (Verzeichnisse AppInfo, BackgroundJob, Capability, Contract, Controller, Db, Events, Listener, Migration, Model, Permission, Privacy, PublicApi/V1+V1/Testing+V2, Service, Settings). js/: 1.391 LOC. Tests: 83 PHP-Dateien.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: funktional fortgeschritten (V1 + V2 inkl. grüner V2-Runtime-Abnahme), aber pre-release und nicht im Store; Version 0.1.5 dev.
- Kernwert: neutrale Standalone-Datenschutzplattform (ADR 0002) — zentrale Aggregation von Art.-15-Auskunft/Retention über typisierte Provider, strikt ohne Daten-Fallback; „Central governance, decentralized ownership“ (`docs/privacy-architecture.md`).
- USPs laut Doku: kanonischer öffentlicher V1-Namespace + Contract-Test-Kit für beliebige NC-App-Entwickler; sichtbare Coverage (`missing`) statt irreführender Vollständigkeit; V2-DELETE fail-closed mit Backup-Prüfpflicht, Holds, Restore-Quarantäne; Self-Service serverseitig an Session gebunden.
- Luecken: Store-Publikation und Governance offen; V1-APIs pre-release; erwartete Providerabdeckung/Consumer-Contract-Tests lückenhaft (DP-08); kein globaler Lifecycle-Lauf ohne belastbare Beschäftigungsquelle (`docs/privacy-architecture.md`).
