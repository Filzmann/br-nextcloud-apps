# Plattform-Uebersicht: Governance-/Plattform-Komponenten des FLZ-Portfolios

Analyse-/Abrufdatum: 2026-12-06 (UTC). Quellbasis: Parent-Docs (`docs/public-v1-contract-inventory.md`, `docs/privacy-architecture.md`, `docs/privacy-provider-guide.md`, docs/architecture-decisions/0001-0005, `docs/parent-governance-contract.md`) sowie die neun Komponenten-Inventare in diesem Verzeichnis (`flz_organization.md`, `flz_permission_matrix.md`, `flz_data_protection.md`, `orgsuite.md`, `flz_shared.md`, `flz_dpa.md`, `flz_prognose.md`, `flz_berichte.md`, `flz-full-suite.md`).

## 1. Rollen der Komponenten im Plattformgeflecht

| Komponente | Rolle (ADR) | Kategorie | Kernaufgabe |
| --- | --- | --- | --- |
| `flz_shared` | Kategorie-A-Quelle (ADR 0001) | Bibliothek (packages/, keine App) | Zentrale, namespace-isoliert gebündelte Bausteine: `AdminAccess` (ADR 0004), `SuiteNavigation`, Browser-Module, pdfjs |
| `flz_organization` | Kategorie-B-Laufzeit-App (ADR 0001) | Runtime/Provider | Kanonische Organisationsdefinition, Kalender-/Feiertagskontext, org-weite V1-Events; Config-only (keine Tabellen) |
| `flz_permission_matrix` | Kategorie-B-App, Portfolio IKT/Datenschutz (ADR 0003) | Governance-App | Read-only Berechtigungsmatrix/Positivlisten-Audit, DP-10-Schreibvertrag, eigener PermissionProvider V1 + Privacy-Provider |
| `flz_data_protection` | Neutrale Standalone-Privacy-Plattform (ADR 0002), Kategorie B | Runtime/Owner des Privacy-Vertrags | Kanonischer `OCA\FlzDataProtection\PublicApi\V1` (+V2 DELETE), Registry/Aggregation/Coverage, Self-Service + Admin-Auskunft, Retention-Koordination |
| `orgsuite` („Filzmann Hub") | Kategorie-B-Infrastruktur der Full Suite | Navigation/Admin-Hub | FLZ-/BR-Navigation, Produktkatalog (`SuiteTargetCatalog`), `SuiteMenuCapability`, Admin-Links/Labels/Icons; keine Fachdaten/Rechte |
| `flz-full-suite` | Delivery-/Produkt-Doku-Repo | kein Code | 7-App-Bundle, Delivery-Gate (4 Stufen), install.sh, Releases |
| `flz_dpa`, `flz_prognose`, `flz_berichte` | Piloten (ZM-02/ZM-03/ZM-05) | dev-Scaffolds | Nur Einstiegsseite + Standalone-Navigation; fachliche Funktionen nach ROADMAP-Entscheidungen |

## 2. Oeffentliche V1-Vertraege: Provider → Consumer (laut `docs/public-v1-contract-inventory.md`)

| Vertrag | Anbieter | Consumer | Status |
| --- | --- | --- | --- |
| `CalendarContextProvider` V1, `HolidayCalendarProvider` V1, `OrganizationSnapshot` V1, `AbsenceQueryEvent`/`ScheduleConflictQueryEvent`/`IntegrationCapabilityQueryEvent` V1 | **flz_organization** | flzcalendar, flzurlaub, flz_kapazitaet, BR-Apps, flz_permission_matrix | dokumentiert (`flz_organization/docs/public-api-v1.md`), Handshake + fail-closed |
| `VacationAuthorizationSnapshot` V1 | flzurlaub | flzcalendar | implementiert |
| `BrMembershipSnapshot` V1 + `PermissionProvider` V1 (`RegisterPermissionProvidersEvent`) | **flz_permission_matrix** | brtop, brstunden, brsprechstundenbuch | implementiert (`flz_permission_matrix/docs/permission-provider-v1.md`) |
| `CapacityQueryEvent` V1 + `AssistantContextQueryEvent` V1 | flz_kapazitaet / **flz_organization** | flz_akut | implementiert, fail-closed |
| `PersonalDataProvider` / `ProcessingMetadataProvider` / `RetentionProvider` V1 (+ V2 DELETE) | jeweilige Fachapp → **flz_data_protection** (kanonischer Owner, ADR 0002) | flz_data_protection aggregiert | implementiert; Contract-Test-Kits in `PublicApi/V1/Testing` |
| `SuiteTargetCatalog` / `SuiteMenuCapability` (`menu_enabled`, `menu_apps`) | **orgsuite** | alle 14 Fachapps via flz_shared `SuiteNavigation` | implementiert; Consumer-Regel verbindlich seit 2026-12-01 (`orgsuite/docs/architecture.md`) |
| DP-10 `AdminWriteContract` V1 (opt-in, CSRF, Audit) | **flz_permission_matrix** | matrix-eigene UI/API | freigegeben 27.11.2026 (ADR 0003 Erweiterung) |

Alle Consumer-Regeln sind **fail-closed**: fehlender/deaktivierter/inkompatibler Provider → sichtbarer `missing`/`UNKNOWN`-Zustand, nie PHP-Fatal, nie Daten-Fallback (ADR 0001 Kategorie B, ADR 0002, `docs/privacy-provider-guide.md`).

## 3. Querschnittsregeln aus den ADRs

- **ADR 0001 (Shared Code / Store):** Kategorie A = gebündelte Bibliothek (`flz_shared`, pro App namespace-isoliert mit Lock, kein Path-Repo); Kategorie B = eigenständige Laufzeit-App mit dokumentiertem öffentlichen Vertrag (`flz_organization`, `flz_permission_matrix`, `flz_data_protection`); Kategorie C = bewusst app-lokal (z. B. AdminAccess-Tabelle/Migration/Policy je App). LocalBase-Rückbau am 28.11.2026 abgeschlossen. Store kennt keine App-App-Abhängigkeiten → optionale Provider immer fail-closed.
- **ADR 0002 (Standalone-Privacy):** `flz_data_protection` ist neutraler, eigenständig installierbarer Kategorie-B-Owner des Privacy-Vertrags; Fachapps bleiben ohne sie funktionsfähig; **kein Daten-Fallback** über SQL/Reflection/Dateien/`IUserMigrator`; V1 read-only, V2 registriert DELETE-Provider lazy, Ausführung ab Install deaktiviert und nur durch native NC-Administration aktivierbar.
- **ADR 0003 (Permission Matrix):** Matrix bleibt eigene Kategorie-B-App im Portfolio IKT/Datenschutz, nicht in Privacy-App verschmolzen; kein gegenseitiger Datenzugriff; eigene Navigation ohne OrgSuite (BR-Kopplung 23.08.2026 aufgehoben); DP-10 (27.11.2026): Schreibzugriff nur native Gruppe `Datenschutzbeauftragte`, Owner-/Source-of-Truth je Berechtigungsquelle, opt-in API + CSRF + app-lokales Audit.
- **ADR 0004 (App-lokaler temporärer Admin-Vollzugriff):** Kategorie C→A: Vertrag seit flz_shared 0.4.0 zentral im Modul `AdminAccess` gebündelt, Tabelle/Migration/Route/Policy bleiben app-lokal; Standard: aus, pro Admin+App, ≤ 24 h serverseitig, Freigabe nur durch `Datenschutzbeauftragte`, deny-by-default, app-eigene Auditquelle; Ausnahmen: flzplaner (EB-Team, nur `plan.admin-grant.manage`), flzcalendar (nativer Admin = Vollzugriff), flzurlaub (Demo-Pack). Parent-Check `tests/check-app-local-admin-full-access-contract.sh` verhindert Re-Duplizierung.
- **ADR 0005 (Store-Production):** Nur `flzrooms` (0.13.x), `flzcalendar` (0.15.x), `flzurlaub` (0.7.x) sind Store-Production → keine breaking changes. Alle neun hier inventarierten Komponenten sind dev/rc/Store-Kandidaten (Store-Candidates dist/*-nc35-rc2026120{4,5}-01, signiert nur Apps mit Zertifikat, Upload noch nicht erfolgt — `docs/change-report-2026-12-04.md`).

## 4. Datenschutz-Architektur (`docs/privacy-architecture.md`, `docs/privacy-provider-guide.md`)

- „Central governance, decentralized ownership“: Root besitzt Schema (`docs/contracts/privacy-processing-metadata.schema.json`), jede Datenowner-App ihren Katalog resources/privacy-processing.json (vorhanden bei flz_organization, flz_permission_matrix, flz_data_protection, orgsuite); die Privacy-Runtime führt keine zentrale Kopie und greift nie auf fremde Tabellen zu.
- Provider-Registry mit Versionshandshake (App-ID, Vertragsversion, Subject-Typen, Fähigkeiten, Paginggrenzen); Status `complete|partial|not_applicable|failed|missing`; Self-Service serverseitig an Session gebunden; Admin-Auskunft nur Gruppe `Datenschutzbeauftragte`; keine zentrale Persistenz von Berichten.
- Retention: V1 read-only Preview (`REVIEW` only, kein `execute()`); V2 DELETE-provider lazy, deaktiviert ab Install, nur native Admins aktivieren (revisionsgesichert, Backup-/Restore-Prüfzeitpunkte Pflicht, 1–365 Tage, Holds, atomar pro Datensatz, Restore-Quarantäne). Produktvorschläge: P1Y ab Buchungsende (flzrooms), P6M ab tatsächlichem Ende (Adminfreigabe-Historie).
- Pilots (flz_dpa/flz_prognose/flz_berichte) haben derzeit **keine** Provider — begründet nicht anwendbar; ZM-05 (flz_berichte) hat ein verbindliches Datenschutzkonzept (k≥5, Wasserzeichen-Export, keine Persistenz).

## 5. SuiteNavigation / orgsuite-Capability-Vertrag

- orgsuite stellt `SuiteMenuCapability` (`menu_enabled`, `menu_apps.flz|br`) bereit; flz_shared 0.5.0 `SuiteNavigation` (`SuiteMenuReader` über öffentliche `ICapabilitiesManager`-API + `StandaloneNavigationListener`) implementiert die verbindliche Consumer-Regel (seit 2026-12-01): eigene Hauptnavigation, wenn orgsuite inaktiv / Menü aus / eigene App-ID nicht in `menu_apps` — kein stilles Verschwinden. 14 Consumer-Apps. Produktkatalog `orgsuite/resources/flz-product-catalog.json` umfasst nur die 8 Suite-Einträge (orgsuite + 7 Produkte); Governance-Apps und Pilots noch nicht katalogisiert.

## 6. Zusammenhangsbild

```
flz_shared (Kat. A, packages/) ── gebündelt (vendor/flz-shared + js/shared) ──► alle 16 FLZ/BR-Apps
        │ AdminAccess = ADR-0004-Vertrag (zentral), SuiteNavigation = orgsuite-Capability-Consumer
        ▼
orgsuite (Filzmann Hub) ── SuiteMenuCapability/SuiteTargetCatalog ──► Fachapps (Navigation, fail-closed-Fallback)
        │  verlinkt Admin auf flz_organization; keine Fachdaten/Rechte
        ▼
flz_organization ── PublicApi V1 (Org-Snapshot, Kalender/Feiertage, Events) ──► flzcalendar, flzurlaub, flz_kapazitaet, BR-Apps, flz_permission_matrix
        ▲                                        │
        │  Gruppenauswahl (fail-closed)          ▼
flz_data_protection ◄── PersonalData/ProcessingMetadata/Retention V1 (+V2) ── alle Fachapps (lazy, kein Fallback)
        ▲
flz_permission_matrix ── PermissionProvider V1 / BrMembershipSnapshot ──► brtop, brstunden, brsprechstundenbuch
        │  DP-10 AdminWriteContract V1 (opt-in, DSB-Gruppe, Audit)
        ▼
flz-full-suite (Doku/Delivery-Gate) bündelt 7 Apps (OrgSuite + 6 Produkte); Pilots flz_dpa/flz_prognose/flz_berichte außerhalb der Suite
```

## 7. Offene Punkte (aus ROADMAPs/ADRs)

- Store-Publikation aller neun Komponenten steht aus (Zertifikats-PRs offen, Upload menschliches Delivery-Ereignis); erst dann greift ADR 0005 Production.
- Provider-/Consumer-Contract-Tests je Vertrag vervollständigen (DP-08); Runtime-Lifecycle-Matrizen (install/remove/reinstall mit und ohne Provider) in autorisierter NC nachweisen.
- ADR 0002 offen: Governance/Maintainer-Kreis, min. NC-Version, OCP-Upstream; Privacy: belastbare Beschäftigungsquelle, erwartete Providerabdeckung.
- flz_shared 0.5.0: AdminAccess-Audit-Logging ergänzen + Re-Roll in 10 Consumer.
- Pilots: fachliche Entscheidungen (ZM-02/ZM-03) bzw. Umsetzung des ZM-05-Datenschutzkonzepts; Suite-Katalog-Aufnahme jeweils gesonderter Auftrag.
