# Inventar: flz_shared

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `e7075f4`, 2026-12-04, „fix(nav): NC 35 CapabilitiesManager statt nicht existenter OCP\Capabilities\ICapabilitiesManager"; Working Tree clean.
- **Identitaet:** Kein Nextcloud-App-Repo, sondern eigenständig versioniertes Quell-Repository für Kategorie-A-Pakete nach ADR 0001 — „keine Nextcloud-App … nicht als gemeinsame Laufzeit installiert“ (`flz_shared/README.md`). Version 0.5.0 (unreleased, CHANGELOG). Lizenz AGPL-3.0-or-later. Pakete: `flz_shared/packages/php-runtime` (Composer `filzmann/shared-runtime`, PSR-4 `Filzmann\Shared\`, PHP >= 8.3), `flz_shared/packages/browser` (`@filzmann/shared-browser`), `flz_shared/packages/pdfjs` (gepinnte Quelle `pdfjs-dist@6.2.108` mit `dist-manifest.json` Baumhash + sha512) (`README.md`; `flz_shared/packages/php-runtime/composer.json`).
- **Status:** Zentrale Quelle (Kategorie A); wird pro Consumer app-lokal namespace-isoliert gebündelt (z. B. `OCA\FlzUrlaub\Vendor\Filzmann\Shared`, `window.OCA.FlzUrlaub.Shared`) mit Lock (`flz-shared.lock.json`); kein Composer-Path-Repository, kein gemeinsames vendor/ als Liefermodell (ADR 0001 Kategorie A, docs/architecture-decisions/0001-...md). Nicht im Store.

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- `flz_shared/packages/php-runtime/src` (16 PHP-Klassen, 1.060 LOC):
  - `AdminAccess/` (ADR-0004-Vertrag, seit 0.4.0 zentral; ADR-0004-Amendment 2026-12-04): `TemporaryAdminAccessService`, `TemporaryAdminAccessManager` + `...ManagerPolicy` (injizierbare Gruppen-Policy, z. B. `GroupTemporaryAdminAccessManagerPolicy` für `Datenschutzbeauftragte`), `TemporaryAdminAccessChecker`, generischer `TemporaryAdminAccessController`, `DbTemporaryAdminAccessRepository` (Tabellenname injiziert), `TemporaryAdminAccessRepositoryInterface`, `TemporaryAdminAccessDeniedException`.
  - `SuiteNavigation/` (0.5.0): `SuiteMenuReader` (liest orgsuite `SuiteMenuCapability` defensiv über öffentliche `OCP\CapabilitiesManager`/`ICapabilitiesManager`-API) + `StandaloneNavigationListener` (verbindliche Consumer-Fallback-Regel 2026-12-01: eigene Navigation, wenn orgsuite inaktiv / `menu_enabled===false` / eigene App-ID fehlt in `menu_apps.flz|br`); ersetzt 14 app-lokalen Listener-Kopien.
  - `Controller/ApiResponder.php`, `Model/ModelApiTrait.php`, `Service/AppLogger.php`, `Service/DemoAccountProvisioningService.php`, `Service/GroupProvisioningService.php`.
- `flz_shared/packages/browser/src` (8 JS-Module, 633 LOC): `api-client.js`, `model.js`, `repository.js`, `ui.js`, `overlay.js`, `tabs.js` (0.4.0, `shared.ui.Tabs` ARIA-Tablist), `l10n.js` (0.2.0, ersetzt 5 app-lokale l10n-Kopien, `__APP_ID__`-Ersetzung), `pdfjs-loader.js` (0.3.0).
- `flz_shared/packages/pdfjs`: kuratierte pdfjs-dist-Teilmenge, byte-identisch per `--component=pdfjs` gebündelt.
- Build: `flz_shared/scripts/build-app-bundle.php` (`--app-id`, `--app-namespace`, `--target`, `--browser-target`, `--component=php|browser|pdfjs`), schreibt stabilen Lock mit Paketname/Version/Quell-Digest/Zielnamespace, überschreibt bestehende Ziele nicht (`README.md`).

## Getestet (Arten/Umfang)
- 6 Testdateien (`tests/`): `run.php` + `admin-access-test.php`, `suite-navigation-test.php`, `demo-account-provisioning-test.php`, `php-stubs.php`, `browser-runtime.mjs` — beweisen deterministische Ausgabe, isolierte PHP-/Browser-Namen, Paketdigests, Lizenzmetadaten, Auflösung über genau einen app-lokalen Autoloader; keine NC-DI-/Installationsmatrix (Aufgabe jedes Consumers) (`README.md`). Plus `composer validate --strict`, `node --check` je JS-Modul.
- Parent-Check `tests/check-app-local-admin-full-access-contract.sh` verhindert Re-Duplizierung der AdminAccess-Vertragsklassen (ADR-0004-Amendment).
- Offen (CHANGELOG 0.5.0): AdminAccess-Audit-Logging im PHP-Paket ergänzen (strukturierter Log-Kontext actor/UID/Zeitraum; DB-Audit bleibt autoritativ), danach Re-Roll in 10 vendored Consumer-Bundles.

## Freigegeben/Releases
- Version 0.5.0 unreleased; released Bundles 0.2.0 (l10n), 0.3.0 (pdfjs-loader), 0.4.0 (tabs, AdminAccess-Zentralisierung) in Consumern ausgerollt (`CHANGELOG.md`). Kein Store-Release (Library).

## Geplant (ROADMAP)
- Kein eigenes ROADMAP-File; offene Tasks im CHANGELOG (AdminAccess-Logging, Re-Roll). Bedienungsbeständigkeit: jede sichtbare UI-Änderung nennt die 14/10 Consumer und wird je Consumer gegen „Bedienungsregression" geprüft (`README.md`).

## Unbekannt
- Ob/wann 0.5.0 als Paket versioniert released wird (CHANGELOG „unreleased“); Langfriststrategie bei neuem gemeinsamem Bedarf (Kategorie-A-Regel: erst ab zwei semantisch gleichen Verwendungen, ADR 0001 Workflow).

## Datenmodell (Tabellen)
- Keine eigenen Tabellen. `AdminAccess`-Repository erwartet einen app-lokal injizierten Tabellennamen (z. B. `flz_pm_admin_access`, `flz_dp_admin_access`) — die Tabelle und Migration bleiben Kategorie C app-lokal (ADR-0004-Amendment).

## Oeffentliche APIs/Vertraege
- Interne Vertragsbausteine (keine Nextcloud-Store-API): Filzmann\Shared\AdminAccess\* (HTTP-Vertrag + Datenmodell app-pro-Consumer unverändert), `Filzmann\Shared\SuiteNavigation\SuiteMenuReader` konsumiert orgsuite `SuiteMenuCapability` (öffentlicher OCP-Capability-Vertrag); Browser-Globals window.OCA.<NS>.Shared.*.

## Berechtigungen
- `AdminAccess`-Modul implementiert den ADR-0004-Vertrag zentral: default aus, pro Admin+App, ≤24 h serverseitig gesetztes Ende, Freigabe nur durch konfigurierte Manager-Policy-Gruppe (Standard `Datenschutzbeauftragte`), deny-by-default, Audit in app-eigener Tabelle. Die app-spezifische Policy (z. B. flzplaner EB-Team-Ausnahme) bleibt app-lokal.

## Datenschutz
- Keine eigenen personenbezogenen Daten; AdminAccess-Auditdatensätze bleiben in der jeweiligen Consumer-App (deren PersonalDataProvider weist sie aus, ADR 0004 „Daten-, Provider- und Testvertrag"). Kein Processing-Katalog nötig (keine App).

## Cross-App-Integrationen
- Consumer (PHP-Runtime, 16 Apps): brsprechstundenbuch, brstunden, brtop, flz_akut, flz_berichte, flz_dpa, flz_kapazitaet, flz_prognose, flzcalendar, flzplaner, flzroom, flzurlaub, flzrecruitment, flzbqplanung, flz_data_protection, flz_permission_matrix. Davon `AdminAccess`: 9 Apps; `SuiteNavigation` 0.5.0: 14 Apps. Browser-Consumer: 14 Apps (davon l10n: 5, pdfjs-loader: 2, tabs: 6) (`README.md`).

## UI/Navigation
- Browser-Paket stellt UI-Primitives (Overlay, Tabs, ApiClient, Model, Repository, l10n) als `window.OCA.<NS>.Shared`; `StandaloneNavigationListener` registriert den app-eigenen NC-Navigationseintrag als OrgSuite-Fallback.

## Portierbarkeit (Plattformabhaengigkeit)
- Reine PHP-/JS-Bibliothek ohne NC-Laufzeit; PHP >= 8.3; Build per `flz_shared/scripts/build-app-bundle.php` erzeugt app-isolierte Kopien — portabel in jede NC-Version der Consumer (33–35); pdfjs als ES-Modul ohne globalen Namen.

## Umfang (LOC, Klassen, Tests)
- PHP: 1.060 LOC / 16 Klassen; Browser: 633 LOC / 8 Module; pdfjs: gepinnte dist-Teilmenge. Tests: 5 PHP + 1 mjs.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: produktiv im Einsatz als gebündelte Kategorie-A-Quelle (16 Consumer), Version 0.5.0 unreleased.
- Kernwert: beendet die achtfache app-lokale AdminAccess-Duplikation (ADR-0004-Amendment) und die 14 Navigation-Listener-Kopien; zentrale, namespace-isolierte, gelockte Build-Artefakte je App.
- USPs laut Doku: reproduzierbarer Build mit Lock + Quell-Digest; strikte Kategorie-A-Disziplin (kein Path-Repo, kein gemeinsames vendor/); Bedienungsbeständigkeits-Gate für alle Consumer.
- Luecken: AdminAccess-Log-Audit noch offen; jede sichtbare UI-Änderung erfordert Re-Roll + Regression-Gate bei bis zu 16 Consumer (Änderungskosten); keine zentrale Auslieferung — Update der Bibliothek erfordert neue Releases aller betroffenen Apps (ADR 0001 Kategorie A).
