# Inventar: flz_akut

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `8d349be`, 2026-12-05, „chore(skills): work-in-nextcloud-app an Parent nach localbase-Aufloesung synchronisieren“; Working Tree **dirty (25 Dateien uncommitted, u. a. FirstStart-Feature; Stand 2026-12-06)** — Umfangs-/Testzahlen dieses Inventars = Stand HEAD `8d349be` (Review F-1, siehe ../review-2026-12-06.md).
- **Identitaet:** App-ID `flz_akut`, Name „Akutschichtvermittlung“, Version `0.1.0-dev.1`, Lizenz AGPL, Kategorie `organization`, Autor „Filzmann Software" (`flz_akut/appinfo/info.xml`). NC-Support: min 33 / max 35; PHP min 8.3 (info.xml). Keine deklarierten App-Abhaengigkeiten in `info.xml` (der Store kennt keine App-App-Abhaengigkeiten, ADR 0005); Laufzeitvoraussetzungen laut Doku: `flz_organization` (Organisation/Feiertage, hart — kein LocalBase-Fallback) und `flzplaner` (ASN-Team, Einzelbuero, Team-AS, Schichtvorlagen) (`flz_akut/README.md`); `flz_kapazitaet` ist optionaler read-only Provider (`README.md`). Background-Job `RetentionJob`, Admin- und Personal-Settings (info.xml).
- **Status:** dev (`0.1.0-dev.1`). Nicht im offiziellen NC App Store — ADR 0005 nennt als Store-Production nur `flzrooms`/`flzcalendar`/`flzurlaub` (docs/architecture-decisions/0005-...md). Produkt-Bundles existieren aber bereits in `dist/` (`flz-product-flz_akut-nc35-rc1`, `-nc35-rc20261204-01`, `-ad-suite-nc34-rc7` + Release-Evidence), Full-Suite-Archiv laut `flz-full-suite/README.md` („vollständiges Suite-Archiv … eigenes Produktpaket“). Kein Store-Release dokumentiert.

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- Manuelle Anlage offener Schichten mit veränderlichen FlzPlaner-Schichtvorschlaegen, lückenfreie Teilung, genau eine vermittelte Assistenz je Teil (inline AS-Suchfeld mit Team-/Vertretungsvorschlägen und Freitext), Sperre nach HyCare-/Akteneintrag; Kürzel/Kommentar je Schichtzeile; mehrere Telefon-/SMS-Kontaktversuche; Wiedereroeffnung; HyCare-/Papieraktenbestaetigung; Mail-Overlay je ASN mit adminseitig bearbeitbarer Vorlage; SZ-/Wochenhinweise (`flz_akut/README.md`; Domain `flz_akut/lib/Domain/ShiftWorkflow.php`, `flz_akut/lib/Domain/UrgencyClassifier.php` — SZ = Schichttag bis nächster Bürotag, UrgencyClassifier.php).
- Live-Aktualisierung per Polling von `GET /api/state` alle 10 s, pausiert bei verstecktem Tab/offener Dialog/Feld-Fokus (`flz_akut/CHANGELOG.md`, js/app.js).
- Atomare Schichtmutation + Audit, Serialisierung bestehender Schichten vor Lesen/Validierung; AS-Metadaten-Endpunkt mit 400 bei kombinierten Requests, Unicode-Limits (`flz_akut/CHANGELOG.md`; Tests `flz_akut/tests/Controller/AssistantMetadataValidationTest.php`, `flz_akut/tests/Repository/DbShiftStoreTransactionTest.php`).
- Gateways (fail-closed, sichtbarer nicht-berechtigender Zustand): `flz_akut/lib/Service/PlanerCatalogGateway.php` (FlzPlaner V1, Status MISSING/INCOMPATIBLE/UNAVAILABLE, `contractVersion()==='1.0'`-Prüfung, Zeile 16), `flz_akut/lib/Service/CapacityGateway.php` (flz_kapazitaet `CapacityQueryEvent`, read-only), `flz_akut/lib/Service/OrganizationGateway.php`, `HolidayGateway.php`, `AbsenceGateway.php` (alle OCA\FlzOrganization\PublicApi\V1\*, `class_exists`-Guards, z. B. OrganizationGateway.php).
- Automatische Selbstauskunft hält ungeprüfte AS-Freitext-/Kürzel-Inhalte zurück und weist `partial` aus (`README.md`, CHANGELOG.md).

## Getestet (Arten/Umfang)
- Script-style PHP-Testsuiten (assert-basiert, Runner tests/run.php): 27 *Test.php (Domain, Controller, Contract, Service, Migration, Ui, Integration), plus tests/run-js.mjs mit 7 `.mjs`-Suiten (Smoke/Runtime gegen gemockte DOM-/fetch-Umgebung) und opt-in DDEV-Browser-Smoke tests/browser-ddev-smoke.sh (`README.md`). 41 Dateien unter `tests/`. Contract-Tests: `flz_akut/tests/Contract/AppProviderContractsTest.php` (flz_data_protection-V1), `CapacityGatewayContractTest.php`, `ProviderCompatibilityTest.php`, `OcpImportContractTest.php`.
- Noch nicht nachgewiesen (ROADMAP): echte DB-Rollback-/Konkurrenzprüfung der Schichttransaktion (`flz_akut/ROADMAP.md`).

## Freigegeben/Releases
- Version `0.1.0-dev.1`; CHANGELOG nur mit `## Unreleased` (`flz_akut/CHANGELOG.md`) — keine versionierten Releases im Repo. Produkt-Bundle-Artefakte in `dist/` (s. Status). Store: nicht freigegeben.

## Geplant (ROADMAP)
- `PRIVACY-DECISION-REQUIRED`: Wirkung späterer DSB-Friständerungen auf gespeicherte Ablaufzeitpunkte (ROADMAP.md).
- Schichttransaktion mit echter DB auf Rollback + zwei konkurrierende Änderungen prüfen (ROADMAP.md).
- Optionale versionierte Verknüpfung offener Schicht mit konkretem FlzPlaner-Planobjekt (ROADMAP.md).
- LocalBase-Produktkatalog/Standalone-Navigationsdienst im eigenen Kategorie-B-Migrationsschritt ablösen (ROADMAP.md); Organisations-/Feiertags-Gateways bereits ausschließlich flz_organization.

## Unbekannt
- Ob/wann ein erster Store-Release geplant ist (keine Store-Readiness-Doku wie bei flzrecruitment).
- Ob `flz_akut` in `menu_apps.flz` des Produktkatalogs geführt ist, ist konfigurativ; Standalone-Fallback ist implementiert (`README.md`).

## Datenmodell (Tabellen)
- `flz_akut_shifts`, `flz_akut_contacts`, `flz_akut_audit` (Migration `flz_akut/lib/Migration/Version000001Date202610270001.php`; Index `flz_akut_audit_shift`, AppConfig-Keys `flz_akut_bureau_start`, `flz_akut_retention`, `flz_akut_parent`).

## Oeffentliche APIs/Vertraege
- Eigene HTTP-API (nicht-OCS, appinfo/routes.php): `page#index`, `page#search` (`/suchbogen`), `shift#state|create|split|accept|update|reopen|contact|confirm|mail_sent`, `assistants meta`, `profile#save_kuerzel`, `retention#show|save`, `permission_settings#save`, `admin_settings#save_mail_template|save_office_day_start`.
- Consumer-Verträge: `OCA\FlzPlaner\PublicApi\V1\AcuteShiftCatalogProvider::teamsForBureaux()` (Provider-seitig `flzplaner/lib/PublicApi/V1/AcuteShiftCatalogProvider.php`, Contract 1.0 AcuteShiftTeam.php); `OCA\FlzKapazitaet\PublicApi\V1\CapacityQueryEvent`; flz_organization V1 (`Contract`, `OrganizationSnapshotService`, `HolidayCalendarProvider`, `AbsenceQueryEvent`).
- Provider-Verträge an zentrale Apps: `RegisterPersonalDataProvidersEvent`/`RegisterProcessingMetadataProvidersEvent`/`RegisterRetentionProvidersEvent` (flz_data_protection V1) und `RegisterPermissionProvidersEvent` (flz_permission_matrix V1) — Registrierung in lib/AppInfo/Application.php.

## Berechtigungen
- Acht getrennte Permissions (`flz_akut/lib/Service/AkutCapability.php`): `acute.shift.read|create|split|assign|reopen`, `acute.contact.manage`, `acute.documentation.hycare.confirm`, `acute.documentation.paper.confirm` — plus `acute.retention.manage` (Gruppe `Datenschutzbeauftragte`) und `acute.permissions.manage` (NC-Admin) im PermissionProvider (`flz_akut/lib/Permission/AkutPermissionProvider.php`).
- Standardrollen Büroorganisation, Einsatzbegleitung, Büroleitung, Stellv. Büroleitung — jeweils AND-verknüpft mit der aktuellen Bürobereichs-Gruppe aus dem flz_organization-Snapshot; adminseitig rollenbasiert anpassbar, freie Gruppennamen werden nicht gespeichert (`README.md`; `flz_akut/lib/Permission/AkutPermissionProvider.php`). Fail-closed bei fehlendem/incompatible Snapshot (Zeile 21-24). Native Admins erhalten keinen fachlichen Vollzugriff implizit.

## Datenschutz
- resources/privacy-processing.json: 1 Processing `acute_shift_mediation`. Provider: `flz_akut/lib/Privacy/AkutPersonalDataProvider.php`, `AkutProcessingMetadataProvider.php`, `AkutRetentionProvider.php` (V1 gegen flz_data_protection); Retention: konfigurierbare Frist, täglicher `BackgroundJob/RetentionJob` (info.xml). Selbstauskunft: Freitext/Kürzel als `partial` zurückgehalten (`README.md`).

## Cross-App-Integrationen
- **flzplaner:** Schichtvorschläge/Team-AS/Schichtvorlagen read-only über `AcuteShiftCatalogProvider` V1 (`PlanerCatalogGateway.php`).
- **flz_kapazitaet:** Kapazitäts-Badges im Suchbogen read-only über `CapacityQueryEvent` (`CapacityGateway.php`; Badge-Regel F/S/T/N/`•`, `README.md`).
- **flz_organization:** Organisation-Snapshot (Bürobereiche → Rechte), Feiertage (Dringlichkeit SZ/Woche, `UrgencyClassifier`), Abwesenheiten (`AbsenceGateway`).
- **orgsuite/flz_shared:** Navigation über Vendor-Bundle `flz_shared` 0.5.0, Modul `SuiteNavigation` (vendor/flz-shared/flz-shared.lock.json, PHP-Runtime `filzmann/shared-runtime` 0.5.0), Standalone-Eintrag Order 86.

## UI/Navigation
- Templates templates/index.php, `search.php` (Suchbogen), `admin.php`, `profile-personal.php`; JS js/app.js, `admin-settings.js`, `profile-personal.js` (766 LOC). Standalone-Navigationseintrag „Akutschichtvermittlung“ Order 86, Route `flz_akut.page.index`; mit aktiver OrgSuite FLZ-Menü über `SuiteMenuCapability` (`README.md`; lib/Listener/StandaloneNavigationListener.php).

## Portierbarkeit (Plattformabhaengigkeit)
- Ausschließlich OCP/OCS-Standards (35 distinct OCP\*-Imports, u. a. `OCP\Server` in PlanerCatalogGateway — im CHANGELOG für Navigation auf öffentliche `ICapabilitiesManager` umgestellt, CHANGELOG.md); eigene DB-Tabellen (3); keine LocalBase-Datenabhängigkeit mehr für Org/Feiertage (`README.md`); NC 33–35, PHP 8.3; app-lokales Vendor-Bundle vendor/flz-shared (Kategorie-A-Bundle gemäß ADR 0001).

## Umfang (LOC, Klassen, Tests)
- lib/: 44 PHP-Klassen, 1.975 LOC. `tests/`: 41 Dateien (27 PHP-Testdateien, 7 JS-Testdateien + Runner). JS (ohne Vendor): 766 LOC. LOC gesamt lib+tests PHP: 4.597. l10n: 8 Dateien.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: früher dev-Stand (0.1.0-dev.1), aber mit vollständigem Vertrags-/Provider-/Privacy-Gerüst (fail-closed Gateways, Contract-Tests, Permission-/Privacy-Provider) und Produkt-Bundles in `dist/`.
- Kernwert/USP: bürobezogene Akutvermittlung mit 8 granularen Rechten, bürobereichsgebunden, Live-Polling, dokumentierte Kontaktversuche und HyCare-/Papierakten-Nachweise; eng angebunden an FlzPlaner-Schichtvorlagen und (optional) Kapazitätsmeldungen.
- Lücken/Komplexität: LocalBase-Produktkatalog noch nicht migriert (ROADMAP.md); DB-Rollback-/Konkurrenznachweis fehlt; DSB-Frist-Wirkung auf Bestandsdaten offen (`PRIVACY-DECISION-REQUIRED`); optionale Planobjekt-Verknüpfung zu FlzPlaner später.
