# Inventar: orgsuite

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `e308966`, 2026-12-05, „chore(skills): work-in-nextcloud-app an Parent nach localbase-Aufloesung synchronisieren"; Working Tree clean.
- **Identitaet:** App-ID `orgsuite`, Produktname „Filzmann Hub", Version `0.4.0-rc.1`, Lizenz AGPL, Kategorie `organization`, Autor „Filzmann Software", Namespace `OrgSuite` (`orgsuite/appinfo/info.xml`). NC 33–35, PHP min 8.3 (info.xml). Keine deklarierten App-Abhängigkeiten. Keine Hintergrundjobs, keine DB-Tabellen (keine Migration); AppConfig + AppData (`icons/{suite}.svg|png`). Admin-Settings + AdminSection; keine statische Navigation (dynamisch via Listener).
- **Status:** rc (`0.4.0-rc.1`, CHANGELOG nur „Unreleased“). Mitgelieferte Infrastruktur der Filzmann Full Suite, kein separat vermarktetes Fachprodukt; Produktinstaller aktiviert sie automatisch ab zwei aktiven FLZ-Fachprodukten (`orgsuite/README.md`; `flz-full-suite/docs/ARCHITECTURE.md`). Store-Kandidat gebaut (`dist/`-Welle nc35-rc20261204-01), nicht signierbar, kein Upload (`docs/change-report-2026-12-04.md`). Nicht in ADR-0005-Store-Production.

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- Gemeinsame FLZ-/BR-Navigation: Einstiegsseiten `entry#flz` (`/flz`), `entry#br` (`/br`), horizontales Quermenü (Top Bar) innerhalb der Apps; App-Menüeintrag mit konfigurierbarer Bezeichnung (Default „Filzmann“) (appinfo/routes.php; `orgsuite/lib/Listener/NavigationListener.php`, `SuiteAssetsListener.php`; `docs/architecture.md`).
- Versionierter Produktkatalog `orgsuite/resources/flz-product-catalog.json` (kanonische Quelle für Produkt-ID, Typ, Reihenfolge, Route, Standalone/Menu/Bundle-Flags): Einträge orgsuite (infrastructure), flzcalendar, flzplaner, flzurlaub, flzrooms, flzrecruitment, flzbqplanung (Bundle-Flags false bis Release-Reife), flz_akut (`orgsuite/resources/flz-product-catalog.json`; `orgsuite/lib/Catalog/FlzProductCatalog.php`, `Service/SuiteTargetCatalog.php`). Governance-Apps (flz_organization/flz_permission_matrix/flz_data_protection) und Pilots (flz_dpa/flz_prognose/flz_berichte) sind nicht katalogisiert — Aufnahme jeweils gesonderter Cross-App-Auftrag (`flz_prognose/ROADMAP.md`, `flz_berichte/ROADMAP.md`).
- Suite-Menü-Schalter + Capability-Vertrag: AppConfig `menu_enabled` (Default 1, nur Admin mit CSRF), Capability `OCA\OrgSuite\Capability\SuiteMenuCapability` meldet `{orgsuite: {menu_enabled: bool, menu_apps: {flz: [...], br: [...]}}}`; verbindliche Consumer-Regel seit 2026-12-01 (Fachapp registriert eigene Navigation, wenn orgsuite inaktiv ODER `menu_enabled===false` ODER eigene ID fehlt in `menu_apps`) — umgesetzt in flz_shared `SuiteNavigation` (`orgsuite/docs/architecture.md`; `orgsuite/lib/Capability/SuiteMenuCapability.php`; Parent-Inventar `docs/public-v1-contract-inventory.md` SuiteTargetCatalog).
- Admin-Bereich: externe HTTPS-Links pro Suite (anlegen/aktivieren/entfernen, neuer Tab oder selbiger, gemeinsame Drag-and-drop-/Tastatur-Reihenfolge mit internen Zielen), Suite-Bezeichnungen (FLZ/BR, BR z. B. „Personalrat“), Suite-Icons (Monogramm-SVG dynamisch via `GET /apps/orgsuite/icon/{suite}.svg` oder Upload SVG/PNG ≤256 KB, sanitär validiert, CSP `default-src 'none'`) (appinfo/routes.php; lib/Controller/*, lib/Service/*; `CHANGELOG.md` Unreleased; `README.md`).
- Verlinkung auf die eigenständige Administration von `flz_organization` (Organisation liegt dort, nicht in OrgSuite) (`README.md`).
- `ProcessingMetadataProvider` (lazy, optional gegen flz_data_protection) + resources/privacy-processing.json (lib/Privacy/*; docs/architecture.md:112-...).

## Getestet (Arten/Umfang)
- 37 PHP-Testdateien (`tests/`) inkl. `SuiteMonogramServiceTest`, `SuiteIconServiceTest`, `IconControllerTest`, Label-/Navigations-/Admin-Tests; JS-Suite (js/: 739 LOC) + JS-Smokes (`CHANGELOG.md` Unreleased). Manuelle Abnahme docs/manual-acceptance.md prüft ausdrücklich, dass OrgSuite keine Fachrechte erteilt und keine Fachdaten hält (`README.md`).
- Offen (ROADMAP): Abnahme auf realitätsnahem Staging (Haupteinstiege, Quermenüs, Adminadapter, Standalone-/Mehrproduktzustände, BQ-Planer, externe Links) (ROADMAP.md).

## Freigegeben/Releases
- `0.4.0-rc.1` (rc); CHANGELOG nur „Unreleased“. Bundle-Artefakte im Full-Suite-RC (`dist/`, Welle nc35-rc20261204-01 unsigned). Kein Store-Release.

## Geplant (ROADMAP)
- Staging-Abnahmen; neue Navigationsziele nur mit tatsächlich vorhandener Fachapp; Adminbereich wächst nur mit freigegebenen app-übergreifenden Verträgen; BR-Suite für andere Gremien Produktentscheidung offen (Label-/Icon-Ebene umgesetzt) (`orgsuite/ROADMAP.md`).

## Unbekannt
- Welche Gremien die BR-Suite künftig abbildet und ob eigene Zielkataloge nötig sind; konkretes Store-Ziel (Infrastruktur-App, vermutlich nicht separat im Store vermarktet).

## Datenmodell (Tabellen)
- Keine DB-Tabellen. Persistenz: AppConfig (Labels, `menu_enabled`, externe Links, Menü-Reihenfolge) + AppData `icons/{suite}.{svg|png}` (Upload) (`orgsuite/lib/Service/SuiteIconUploadService.php`).

## Oeffentliche APIs/Vertraege
- **Provider:** `SuiteMenuCapability` (OCP `ICapability`, `menu_enabled`/`menu_apps`) — Consumer: alle Fachapps via flz_shared `SuiteNavigation` 0.5.0 (`SuiteMenuReader` liest defensiv über öffentliche `ICapabilitiesManager`-API); `SuiteTargetCatalog` (FLZ-/BR-Ziele) für Navigation (Parent-Inventar `docs/public-v1-contract-inventory.md`). Contract: orgsuite `docs/architecture.md`.
- **Consumer:** flz_data_protection V1 `ProcessingMetadataProvider` (lazy). Keine Consumer von flz_organization zur Laufzeit — Verlinkung auf dessen Admin (`README.md`).
- Eigene HTTP-API (Admin): `external_link_admin#settings|save`, `suite_label_admin#settings|save`, `suite_menu_admin#settings|save`, `suite_icon_admin#save|delete`, `icon#show` (appinfo/routes.php).

## Berechtigungen
- Navigation erteilt keine Rechte (ausdrücklich, `docs/architecture.md`, README); Admin-Änderungen nur native NC-Admins mit CSRF + serverseitiger Validierung (`menu_enabled`-Schalter). Keine fachlichen Berechtigungen in OrgSuite; Zielberechtigungen bleiben in den Fachapps serverseitig (`flz-full-suite/docs/ARCHITECTURE.md`).

## Datenschutz
- resources/privacy-processing.json + lazy `OrgSuiteProcessingMetadataProvider` (lib/Privacy/*). Keine Fachdaten, keine personenbezogenen Verarbeitungen über Konfiguration hinaus; AppData nur Icons (sanitär validiert).

## Cross-App-Integrationen
- Provider: SuiteMenuCapability/SuiteTargetCatalog → alle 14 FLZ/BR-Fachapps (via flz_shared `SuiteNavigation`). Consumer: flz_data_protection V1 (ProcessingMetadata). Verlinkt auf flz_organization-Admin. Teil jedes Produktbundles der Full Suite (`flz-full-suite/README.md`). flz_permission_matrix führt OrgSuite nicht mehr als Ziel (ADR 0003).

## UI/Navigation
- FLZ/BR-Hauptnavigation + horizontales Quermenü; App-Menüeintrag mit konfigurierbarem Label; Admin-Abschnitt mit Links/Labeln/Icons-Verwaltung; dynamische Suite-Icons (`icon#show`). JS 739 LOC.

## Portierbarkeit (Plattformabhaengigkeit)
- OCP/OCS (`ICapabilitiesManager`, `INavigationManager` — private APIs entfernt, `flz_shared/CHANGELOG.md` 0.5.0 / `flz_dpa/CHANGELOG.md`); NC 33–35, PHP 8.3; keine DB-Tabellen; keine LocalBase-Abhängigkeit; Teil des Full-Suite-Bundles.

## Umfang (LOC, Klassen, Tests)
- lib/: 1.895 LOC PHP, 24 Klassen (AppInfo, Capability, Catalog, Controller, Http, Listener, Privacy, Service, Settings). js/: 739 LOC. Tests: 37 PHP-Dateien.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: rc (0.4.0-rc.1), leichtgewichtige Infrastruktur ohne eigene Daten; Staging-Abnahme noch offen.
- Kernwert: gemeinsame FLZ-/BR-Navigation + Admin-Hub und kanonischer Produktkatalog — „keine Fachdaten, keine Fachrechte“; Installer aktiviert sie ab zwei Fachprodukten.
- USPs laut Doku: Capability-basierter SuiteMenu-Vertrag mit verbindlicher Consumer-Fallback-Regel (kein stilles Verschwinden von Menüzielen); konfigurierbare Suite-Labels/Icons (BR-Suite für andere Gremien öffnbar); externe Links mit gemeinsamer Reihenfolge.
- Luecken: Governance-Apps und Pilots noch nicht im Katalog; Staging-Abnahmen offen; BR-Suite-Produktentscheidung offen; kein eigenes Store-Ziel geklärt.
