# Uebersicht: BR-Apps (brtop, brsprechstundenbuch, brstunden)

Analyse-Datum: 2026-12-06 (UTC). Reiner Lesezugriff. Detailinventare: `brtop.md`, `brsprechstundenbuch.md`, `brstunden.md` in diesem Verzeichnis.

## Statuskontext aus Parent-Doku

- `docs/zukunftsplan.md` (ZM-08): „BR-Sprechstundenbuch … Umgesetzt bis v0.1.0-dev.9 (28.11.2026): Datenmodell, 7 konfigurierbare Bereiche, fail-closed BR-Rechtevertrag, Art. 6 Abs. 1 lit. c + Retention (Amtszeitende + 1 Jahr, RetentionJob) plus manuelles Löschrecht (dev.9), Sprechstundenbericht an brtop (V1); Store-Release manuell durch Simon." ZM-08 wird „im eigenen App-Repository `brsprechstundenbuch` geführt" (zukunftsplan.md:66). brtop und brstunden haben keinen ZM-Eintrag; `docs/architecture.md` nennt ZM-08 nicht (grep ohne Treffer) — zukunftsplan.md ist die kanonische Quelle.
- `docs/architecture.md`: Der Parent ist Meta-/Prüfkontext; jede App ist eigenes Git-Repo („Repository- und Produktgrenzen"). `orgsuite` besitzt die gemeinsamen FLZ-/BR-Einstiege, keine Fachdaten. „Fachapps greifen nicht direkt auf Tabellen, Controller oder JavaScript-Assets anderer Fachapps zu. Optionale Integrationen verwenden kleine flz_shared-Events oder Capability-Verträge. Ein fehlender Provider ist ein gültiger Standalone-Zustand." (architecture.md:29-31). localbase wurde 28.11.2026 aufgelöst; BR-Verträge liegen in `flz_permission_matrix` PublicApi V1 (architecture.md:23-25). Suite-Fallback-Regel: `SuiteMenuCapability` veröffentlicht `menu_enabled` + `menu_apps`; Fachapp registriert eigene Navigation, wenn eigene App-ID im aktiven Suite-Menü fehlt (architecture.md:37-39, Entscheidung Simon 2026-12-01).
- ADR 0005 (docs/architecture-decisions/0005…md): Apps mit freigegebenem Store-Release sind Production, breaking changes ausgeschlossen; „Eine neu im Store freigegebene App ist ab ihrem ersten freigegebenen Release automatisch Production" (Zeile 38-39); „der Store kennt keine App-App-Abhängigkeiten" (Zeile 14). Genannt als Production: flzrooms/flzcalendar/flzurlaub (Zeile 7) — brsprechstundenbuch kam mit v0.1.0 am 04.12.2026 hinzu (deren ROADMAP/store-readiness.md dokumentiert Store-Upload + „Production (ADR 0005)").
- Parent-Inventar öffentlicher V1-Verträge (docs/public-v1-contract-inventory.md:15): `BrMembershipSnapshot` V1, Anbieter `flz_permission_matrix`, Consumer **brtop, brstunden, brsprechstundenbuch**, Status „implementiert".

## Suite-Zugehoerigkeit (orgsuite / Parent)

- `orgsuite/lib/Service/SuiteTargetCatalog.php` — konstanter BR-Zielkatalog: `brtop` („Sitzungen", Route `brtop.page.index`), `brstunden` („Stunden"), `brsprechstundenbuch` („Sprechstunden"). Alle drei BR-Apps sind damit Ziele der **BR-Suite** im gemeinsamen OrgSuite-Menü.
- `orgsuite/AGENTS.md`: „`BR` fuer BRTop und BR-Stunden"; Zeile 36: „`BR` bevorzugt zu BRTop", Fallback erste aktivierte BR-Fachapp. OrgSuite stellt keine Fachrechte und keine Fachdaten (AGENTS.md:30-31).
- `config/workspace-repositories.tsv`: brtop, brstunden, brsprechstundenbuch als registrierte App-Repositories mit Skills work-in-nextcloud-app + test-driven-change.
- `flz-full-suite/docs/HARDCODING-INVENTORY.json`: scope.repositories enthält u. a. `brtop`, `brstunden`; Finding `br-required-groups` (br-required-groups, findings[5]): BrGroupsService in brtop + brstunden „duplicated-and-partially-configurable", Ziel: gemeinsamer BR-Gruppenvertrag (früher localbase, heute flz_permission_matrix V1).
- Jede App bleibt eigenständig installierbar; OrgSuite aktiviert sich ab zwei aktiven Fachprodukten (orgsuite/README.md „Installation“; architecture.md:27-29).

## Cross-App-Verträge zwischen den drei BR-Apps

| Vertrag | Richtung | Form | Nachweis |
| --- | --- | --- | --- |
| `SprechstundenberichtService` PublicApi **V1** (`snapshotSince(requesterUid, sinceDate): SprechstundenberichtSnapshot`) | brsprechstundenbuch → brtop | Klassenvertrag, fail-closed; Metadaten only (Datum, Mitglied, Anzahlen), BR-only, keine Freitextinhalte | Provider: brsprechstundenbuch/lib/PublicApi/V1/SprechstundenberichtService.php:14-60; Consumer: brtop/lib/Service/SprechstundenberichtGateway.php:8-9,27-64 (null bei fehlendem Provider); brtop hängt an `planNextRegular` den TOP „Bericht aus den Sprechstunden“ mit Sub-TOPs an (brtop/lib/Service/SprechstundenberichtService.php, CHANGELOG Unreleased); ZM-08 (zukunftsplan.md:61); Tests: brsprechstundenbuch/tests/PublicApi/SprechstundenberichtServiceTest.php, brtop/tests/Service/SprechstundenberichtServiceTest.php |
| Gemeinsamer BR-Rollen-/Gruppenvertrag `BrMembershipSnapshot` / `BrRoleSnapshotService` V1 (Anbieter flz_permission_matrix, nicht eine der drei Apps) | flz_permission_matrix → alle drei | Snapshot mit Group-IDs + Gültigkeits-/Versioncheck, fail-closed | brtop: hart (info.xml-Dependency; lib/Service/BrRoleGateway.php:8-10,46-64; lib/Permission/NextcloudBrTopPermissionSource.php); brsprechstundenbuch: optional (lib/Service/BrRoleGateway.php:14-21); brstunden: app-lokale Gruppen + flz_organization-V1-Fallback (lib/Service/FlzOrganizationBrRoleFallback.php); Parent-Inventar docs/public-v1-contract-inventory.md:15 |
| `SuiteMenuCapability` (orgsuite) inkl. `menu_apps`-Fallback | orgsuite → brstunden, brsprechstundenbuch (StandaloneNavigationListener); brtop bindet OrgSuite-Menü-Template mit `data-suite="br"` | Capability + Template-Host, Navigation erweitert keine Rechte | brstunden/lib/Listener/StandaloneNavigationListener.php:19; brsprechstundenbuch/lib/Listener/StandaloneNavigationListener.php:18; brtop/AGENTS.md „Verbindliche Suite-Navigation"; architecture.md:37-39 |
| `TagPoolCapability` (`brsprechstundenbuch.tag_pool`) | brsprechstundenbuch → künftige Verbraucher (z. B. Protokolle/Berichte) | ICapability | brsprechstundenbuch/lib/Capability/TagPoolCapability.php:13-30 |
| PermissionProvider / PersonalDataProvider / ProcessingMetadataProvider V1 (Anbieter je BR-App → flz_permission_matrix / flz_data_protection) | alle drei als Provider | Event-Registrierung (`RegisterPermissionProvidersEvent`, `RegisterPersonalDataProvidersEvent`, `RegisterProcessingMetadataProvidersEvent`) | brtop/lib/AppInfo/Application.php:44-46; brsprechstundenbuch + brstunden analog; tests je App (PermissionProviderTest, PersonalDataProviderTest, ProcessingMetadataProviderTest) |

**Direkte fachliche Verträge zwischen den drei Apps:** genau einer — der Sprechstundenbericht V1 von brsprechstundenbuch an brtop. brstunden hat keine direkten Verträge zu brtop/brsprechstundenbuch (grep: keine Referenzen in lib/appinfo). Es gibt keine direkten Tabellen-/Controller-/Asset-Zugriffe zwischen den Apps (architecture.md:29-31; brsprechstundenbuch/docs/architecture.md:202-206).

## Gemeinsamkeiten der drei Apps

- Identitaet/Metadaten: Lizenz AGPL, Kategorie `organization`, Nextcloud 33–35, PHP 8.3 (brtop ohne `<php>`-Element in info.xml), deutschsprachige Quelltexte mit l10n-Katalogen en/en_GB (ZM-06-Suite-Konvention, architecture.md Locale-Absatz; docs/l10n-inventory.md je App).
- Architektur: dünne Controller, Service/Repository/Store-Schichten; eigene DB-Tabellen (brtop_* 17, brsprech_* 5, brs_* 2); Test-Runner tests/run.php + tests/run-js.mjs; Doku-Struktur README/ROADMAP/CHANGELOG/AGENTS + docs/architecture.md, manual-acceptance.md, l10n-inventory.md, store-readiness.md (brsprechstundenbuch, brstunden), Handbuch docs/manual/HANDBUCH.md (RR-01).
- Rechte: fail-closed, native Nextcloud-Gruppen als Rollen-SSOT (`IGroupManager`, keine UID-Listen — architecture.md:69-70), serverseitige Prüfung aller Endpunkte, CSRF bei Schreibzugriff, PermissionProvider V1 an flz_permission_matrix (brtop + brsprechstundenbuch `complete: true` per HEAD-Commit 2026-12-06; brstunden mit Negativvertrag), Navigation erweitert keine Rechte.
- Datenschutz: je App resources/privacy-processing.json (schema 1.0) als einzige Policyquelle + PersonalDataProvider + ProcessingMetadataProvider an flz_data_protection V1; brsprechstundenbuch mit entschiedener Rechtsgrundlage Art. 6 Abs. 1 lit. c DSGVO + Gremiendaten-RetentionJob; brtop/brstunden großteils `PRIVACY-DECISION-REQUIRED`.
- Browser: app-lokale flz_shared-Bundles (js/shared, window.OCA.<App>.Shared) bei brtop (0.4.0) und brstunden (0.3.0/0.4.0); brstunden zusätzlich gebundeltes pdf.js 6.2.108 (js/vendor) mit CycloneDX-Inventar; keine flz_shared-Laufzeit-App nötig.
- Navigation: kein eigener Haupteintrag bei brtop (orgsuite-Host-Template); Standalone-Navigation bei brstunden/brsprechstundenbuch nur wenn OrgSuite-Suite-Menü inaktiv.
- Entwicklungsphase: alle drei im Parent-Governance-Entwicklungsmodus (kein PROD, Reinstall ist Standard — jew. AGENTS.md „Entwicklungsphase"); nur brsprechstundenbuch ist zusätzlich bereits Production im Store.

## Vergleich auf einen Blick

| | brtop | brsprechstundenbuch | brstunden |
| --- | --- | --- | --- |
| Version / Commit | 0.1.35 / 4874ab9 (clean) | 0.2.1 / 6b3fc21 (dirty, 11 files) | 0.4.4 / 06cff97 (clean) |
| Store-Status | Prototyp, nicht store-fähig (harte Deps calendar/flz_permission_matrix/orgsuite) | **Production seit 04.12.2026 (v0.1.0), v0.2.0 seit 06.12.2026** (ADR 0005) | Prototyp, store-fähig, Kandidat nc35-rc20261205-01 gebaut, Zertifikats-PR #1544 offen |
| ZM-Bezug | — | **ZM-08** (zukunftsplan.md:61,66) | — |
| Harte App-Deps | calendar, flz_permission_matrix, orgsuite | keine | keine |
| PHP LOC / JS LOC | 8.952 / 2.291 | 6.777 / 2.000 | 4.707 / 1.070 |
| Tabellen | 17 (brtop_*, brt_*) | 5 (brsprech_*) | 2 (brs_*) |
| Tests (PHP/JS) | 49 / 16 | 40 / 5 | 26 / 11 |
| Eigene PublicApi V1 | keine (nur Consumer) | SprechstundenberichtService (Provider) + TagPoolCapability | keine |
| Fachlicher Cross-App-Vertrag | Consumer: Sprechstundenbericht V1 | Provider: Sprechstundenbericht V1 | — |
| Rechtsgrundlage im Katalog | PRIVACY-DECISION-REQUIRED (6 Verarbeitungen) | Art. 6 Abs. 1 lit. c DSGVO (2 Verarbeitungen) + RetentionJob | PRIVACY-DECISION-REQUIRED (4 Verarbeitungen) |
| Kernfunktion | Sitzungen, TOPs, Ladungen, Protokolle, Beschlussdokumente | Sprechstunden-Dokumentation, Einzelfälle, Berichte | BR-/FoBi-Stunden, Jahresübersicht, Reminder, PDF-Abrechnung |
