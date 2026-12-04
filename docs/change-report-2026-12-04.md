# Änderungsbericht 2026-12-04

Dokumentiert Entscheidungen und Umsetzungen vom 4. Dezember 2026.

## Auslagerung des Admin-Vollzugriffs-Vertrags (ADR 0004) nach flz_shared 0.4.0

**Auslöser:** Cross-App-Konsistenz-Audit (Bericht im Session-Scratchpad): Acht
Apps (`brtop`, `flzplaner`, `flzurlaub`, `flzroom`, `flzrecruitment`,
`flzbqplanung`, `flz_data_protection`, `flz_permission_matrix`) plus
`flzcalendar` (nur Repository) trugen eigene Kopien des app-lokalen
Admin-Vollzugriffs-Stacks (Service, Controller, Checker, Exception,
Repository, Interface; zusammen ~1.000 Zeilen mit Drift in Methodennamen,
Tabellennamen und Manager-Ermittlung). Das widerspricht ADR 0001 Kategorie A
(≥2 semantisch gleiche Consumer → zentrale Kategorie-A-Bibliothek).

**Entscheidung (Simon, 2026-12-04):** Auslagerungsplan freigegeben und umgesetzt
("genau so umsetzen").

**Umsetzung:**
- `flz_shared/packages/php-runtime/src/AdminAccess/` (neu, Paket-Version 0.4.0):
  `TemporaryAdminAccessService` (implementiert `TemporaryAdminAccessChecker` +
  `TemporaryAdminAccessManager`), generischer `TemporaryAdminAccessController`,
  `DbTemporaryAdminAccessRepository` (Tabellenname als Konstruktor-Parameter,
  QueryBuilder mit gebundenen Parametern, Transaktion, UTC-Mapping),
  `TemporaryAdminAccessRepositoryInterface`, `TemporaryAdminAccessManagerPolicy`
  inkl. `GroupTemporaryAdminAccessManagerPolicy` (native Gruppe
  „Datenschutzbeauftragte“), `TemporaryAdminAccessDeniedException`.
- `flz_shared/scripts/build-app-bundle.php` kopiert `src/` rekursiv statt über
  eine feste Dateiliste. Provider-Tests in `flz_shared/tests/admin-access-test.php`
  (mit `flz_shared/tests/php-stubs.php`), Red–Green-Nachweis in `flz_shared/tests/run.php`.
- Pro App: Vendor-Bundle neu gebaut (Lock 0.4.0), lokale Stack-Dateien gelöscht,
  dünner Controller-Adapter (`extends` Vendor-Controller, reicht nur die appId),
  DI-Registrierung in `Application.php` (eigene Tabelle, Manager-Policy),
  Konsumenten (PageController, AccessService, Privacy-Provider) auf Vendor-Interfaces
  umgebogen, Tests auf Vendor-Namespaces umgestellt. HTTP-Vertrag (Routen,
  JSON-Shapes, Statuscodes) und DB-Schemata unverändert; keine Migration angefasst.
- App-lokale Ausnahmen bleiben Kategorie C und sind als Policy gekapselt:
  `brtop` (`BrAdminAccessManagerPolicy`: BR-Vorsitz/DPO), `flzplaner`
  (`PlanerTemporaryAdminAccessManagerPolicy`: Datenschutzbeauftragte oder EB mit
  gültigem ASN-Team — exakt die bisherige Fachregel inkl. Testnachweis),
  `flz_data_protection` (History-Read-Permission bleibt app-lokal; asOf-/Retention-
  Abfragen in `DataProtectionAdminAccessHistoryRepository`), `flzroom`
  (analog `RoomAdminAccessHistoryRepository`), `flz_permission_matrix`
  (Opt-in-Override `assertOptIn` im Controller bleibt erhalten).
- Guard: `tests/check-app-local-admin-full-access-contract.sh` (Parent) prüft künftig, dass
  keine App eigene `TemporaryAdminAccess`-Vertragsklassen unter `lib/` hält und
  Apps mit `full-access`-Routen das Vendor-Bundle registrieren.
- ADR 0004 per Amendment fortgeschrieben (Duplikations-Absatz durchgestrichen,
  Kategorie-A-Implementierung in flz_shared als neuer kanonischer Stand).

**Nachweise:** `php tests/run.php` in `flz_shared` grün (inkl. neuer
AdminAccess-Provider-Tests); pro App `php tests/run.php` + `node tests/run-js.mjs`
grün (flzurlaub, flzroom, flzplaner, flzrecruitment, flzbqplanung,
flz_permission_matrix, flz_data_protection, brtop, flzcalendar). HTTP-Verträge
unverändert (Routen/JSON-Shapes), daher keine Bedienungsregression. Keine
Commits/Pushes — Arbeitsbäume liegen zur Freigabe vor.

**Verbleibend:** DDEV-/occ-Kompatibilitätssmokes (`nextcloud-compatibility-smoke.php`)
laufen nur in der DDEV-Stage; brtop `grantManagerGroups` bleibt `['br_dpo']`
(app-eigene Policy), alle übrigen `['Datenschutzbeauftragte']` wie zuvor.
