# Inventar: brsprechstundenbuch

Analyse-Datum: 2026-12-06 (UTC). Reiner Lesezugriff; Quellen sind Datei:Zeile bzw. URL.

- Repo/Stand: `git -C brsprechstundenbuch log -1` → Commit `6b3fc21`, 2026-12-06, „feat(permission-provider): write-invited-Regel mit object-invite, complete=true"; Arbeitsbaum **dirty** (11 modified: CHANGELOG.md, appinfo/info.xml, docs/store-readiness.md, l10n/de*, en* — Rebrand 0.2.1 + Unreleased).
- Identitaet: App-ID `brsprechstundenbuch`, Name „Filzmann BR-Sprechstundenbuch" (info.xml:5; Rebrand von „BR-Sprechstundenbuch" mit 0.2.1, CHANGELOG 0.2.1), Version `0.2.1`, Lizenz AGPL, Autor „Filzmann Software", Kategorie `organization`, Nextcloud 33–35 + PHP min 8.3 (info.xml:26-28), **keine App-Abhaengigkeiten** (store-faehig), Background-Job `RetentionJob` (info.xml:29-31), Admin-Settings MembershipSection.
- Status: **Production im Nextcloud App Store** — erstes Store-Release v0.1.0 am 04.12.2026 (signiert hochgeladen, HTTP 201, apps.nextcloud.com listet 0.1.0; ROADMAP.md „Store-/Releaseweg": „Damit ist die App Production (ADR 0005)"); v0.2.0 am 06.12.2026 hochgeladen (docs/store-readiness.md:94-121: Kandidaten-Gate exit 0, Signierung, GitHub-Release v0.2.0, Store-Upload HTTP 201, RC-Kompatibilitaetsgate Majors 33–36 RC=0). 0.2.1 (Rebrand, PATCH nach ADR 0005) vorbereitet, aber noch uncommitted. ZM-08: „BR-Sprechstundenbuch … Umgesetzt bis v0.1.0-dev.9 (28.11.2026) … Store-Release manuell durch Simon" (docs/zukunftsplan.md:61) und „wird im eigenen App-Repository brsprechstundenbuch gefuehrt" (zukunftsplan.md:66). ADR 0005 nennt als Geltungsbereich „alle … Apps mit freigegebenem Release im offiziellen Store" und „Eine neu im Store freigegebene App ist ab ihrem ersten freigegebenen Release automatisch Production" (0005…md:7,38-39).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)

- Drei Tabs: „Sprechstunden“ (rueckwaerts sortierte Tabelle + „Ich habe jetzt Sprechstunde"), „Einzelfaelle“, „Einstellungen“ (Admin: Bereiche anlegen/umbenennen/loeschen) — README „Aktueller Stand"; templates/index.php + js/app.js (2.000 LOC Single-Page); In-Tab-Detailansicht, Dialoge lazy (README).
- Sprechstunde: pro BR-Mitglied und Datum genau eine (unique), Anlass `regel`/`br_sitzung`/`sonstiges`, Zeiten + Vor-/Nachbereitung; regulaere Slots Mo/Fr 10–13, Mi 12–15 (docs/architecture.md:25-31; Tabelle `brsprech_sp`; Routes `api#list/create/delete/close_sprechstunde`, routes.php).
- Bearbeiter: nur Ersteller laedt weitere BR-Mitglieder ein (`POST/DELETE /api/sprechstunden/{id}/bearbeiter[/{uid}]`, Tabelle `brsprech_sp_editoren`, `can_edit` in Liste/UI; ROADMAP „Bearbeiter … v0.1.0-dev.10").
- Eintraege je konfigurierbarem Bereich (7 Defaults: Post, Telefon, E-Mail, Fax, Kopano, Besuch, TODOs; Admin-Setting, Deaktivierung mit 422 fuer Neueintraege), Absender/Beteiligte/Tags, Kurzinhalt, Aktion/Ablage digital/analog, Wichtig-Markierung, Autosave, additive Korrekturen (`POST /api/eintraege/{id}/korrektur`), Abschluss-Sperre (`POST /api/sprechstunden/{id}/abschluss`) — docs/architecture.md:32-36; CHANGELOG 0.1.0 (Gremiendaten-Lebenszyklus 02.12.2026); lib/Service/SprechstundenService.php, CaseWorkflowTest.
- Anhaenge: AppData-Ablage, max 25 MB / 10 pro Eintrag, Upload/Delete nur Schreibberechtigte, Download alle BR-Mitglieder (docs/architecture.md:37-39; lib/Repository/AppDataAnhangStorage.php, lib/Service/AnhangService.php; Tabelle `brsprech_anhaenge`; Tests AppDataAnhangStorageTest, AttachmentLockTest).
- Kalendertermine: Eintragstermine als VEVENT (RFC 5545, UTC) ueber oeffentliche OCP-Calendar-API in gewaehlten beschreibbaren Kalender, Event-UID am Eintrag (`kalender_event_uid`); lib/Service/CalendarGateway.php, KalenderTerminService.php.
- Einzelfaelle: explizit aus Eintrag (nie automatisch), Statusmaschine mit Uebergangspruefung, Fall-Vorlage (Notiz, Kontakt, Status, Betriebszugehoerigkeit, Einsaetze, Buero, Thema, bisherige Mass nahmen, Mass nahmen, weiterleiten/uebergeben, Tags), Verknuepfung ueber `sprechstunden_ids` (Migration Version000009), Sektionen per Stift entsperrbar — docs/architecture.md:40-45; Tabelle `brsprech_faelle`; lib/Service/EinzelfallService.php (tests/Service/EinzelfallServiceTest.php).
- Suche + Vorschlaege (`api#suche`, `api#vorschlaege`), PDF-Export pro Sprechstunde (`api#export_pdf`, lib/Pdf/SimplePdfWriter.php, lib/Service/SprechstundenPdfService.php).
- Gremiendaten-Retention: admin-konfigurierbar (Frist ab Gremiumsende, Default 1 Jahr, unbegrenzt zulaessig), automatische Pseudonymisierung nach Frist durch taeglichen `RetentionJob`; Recheck gegen Gruppenmanager-Cache vor Loeschung (ROADMAP „Lebenszyklus der Gremiendaten“; lib/BackgroundJob/RetentionJob.php, lib/Service/RetentionService.php, GremiendatenRetentionSettings.php; docs/retention-scope-2026-12-02.md; Tests RetentionJobTest, RetentionServiceTest, RetentionBackendRecheckTest). Manuelles Loeschen eigener Sprechstunde durch Ersteller (`DELETE /api/sprechstunden/{id}`, CSRF, serverseitige Eigentuemerpruefung; umgesetzt v0.1.0-dev.9, ROADMAP).
- Sprechstundenbericht als oeffentlicher V1-Vertrag fuer brtop (siehe unten).

## Getestet (Arten/Umfang)

- 40 PHP-Testdateien (find tests -name "*Test.php" | wc -l = 40) + 5 JS/mjs-Skripte; Runner tests/run.php, tests/run-js.mjs; eigene Unit-Runner tests/unit/run.php; Stubs fuer flz_data_protection-V1-Vertraege (tests/stubs/).
- Arten: Service-Regressionstests (CaseWorkflowTest, Einzelfaelle, FallVerknuepfung, ChildMutationConcurrency, Anhang-Parallelitaet AttachmentLockTest), Contract-Tests (ApiCsrfContractTest, AppStructureContractTest, StandaloneNavigationListenerCapabilityTest, L10nCatalogContractTest), Migration-Test (InitialSchemaTest), Retention-Tests inkl. Backend-Recheck, PublicApi-Vertragstest (tests/PublicApi/SprechstundenberichtServiceTest.php), DDEV-Browser-Smoke (tests/js/browser-ddev-smoke.mjs), nextcloud-compatibility-smoke.php. DDEV-Abnahmen SB-06..SB-30 + Parallelitaetslauf + Fresh-Reinstall dokumentiert in ROADMAP/docs/manual-acceptance.md.

## Freigegeben/Releases

- CHANGELOG-Koepfe: Unreleased (PermissionProvider complete=true, Regel `brsprechstundenbuch.sprechstunde.write-invited` mit `object-invite`), 0.2.1 (2026-12-06, Rebrand), 0.2.0 (2026-12-06, UI-Ausbau), 0.1.2 / 0.1.1 (2026-12-04), 0.1.0 (2026-12-03). Store: v0.1.0 (04.12.2026) und v0.2.0 (06.12.2026) freigegeben; signierte Pakete `dist/brsprechstundenbuch-store-v0.2.0-signed.tar.gz` (docs/store-readiness.md:105-115). GitHub-Release v0.2.0 mit signiertem Asset (store-readiness.md:110-111).

## Geplant (ROADMAP)

- Store-/Releaseweg 0.2.1: Kandidat bauen, signieren, GitHub-Release, Store-Upload (menschliche Freigaben; docs/store-readiness.md:55 „Offen vor erstem Store-Release" analog — fuer 0.2.1: sauberer Commit, Zertifikat steht bereits).
- Manuelle Gesamtloeschung gegen Gremienownership und verknuepfte laufende Faelle pruefen (ROADMAP „Lebenszyklus der Gremiendaten“).
- Konfigurierbare Bereichs-Vorgaben und Sprechstundenberichte waren offen, inzwischen umgesetzt (ROADMAP „Noch offen“-Liste als erledigt markiert).
- Private Retention persoenlicher Ordner/Kalender/Notizen ausdruecklich **kein** Appumfang (ROADMAP; docs/retention-scope-2026-12-02.md).

## Unbekannt

- Backend-eigene Caches und das Pruef-/Loeschzeitfenster des Retention-Rechecks bleiben ausdruecklich offen (CHANGELOG 0.1.0: „Backend-eigene Caches und das Prüf-/Löschzeitfenster bleiben ausdrücklich offen").
- Ob 0.2.1 (Rebrand) bereits im Store ist — store-readiness.md dokumentiert Upload nur bis 0.2.0; 0.2.1 ist uncommitted (git status).
- Vollstaendige NC-Kompatibilitaetsmatrix zuletzt 05.12.2026 5/5 gruen; erneuter Lauf vor Veroeffentlichung offen (store-readiness.md:121-122).

## Datenmodell (Tabellen)

5 Tabellen (lib/Migration/Version000001…000009): `brsprech_sp`, `brsprech_eintraege`, `brsprech_faelle`, `brsprech_anhaenge`, `brsprech_sp_editoren`. 9 Migrationen (inkl. `sprechstunden_ids`-Verknuepfung Version000009Date202612090009).

## Oeffentliche APIs/Vertraege

- HTTP-Routen: 32 Eintraege in appinfo/routes.php (page, api CRUD fuer Sprechstunden/Eintraege/Faelle/Bearbeiter/Anhaenge/Kalender/Suche/PDF, admin#list/set_bereiche, admin#list/set_tags, membership_admin#save/resume/save_retention).
- **Provider PublicApi V1**: `OCA\BrSprechstundenbuch\PublicApi\V1\SprechstundenberichtService::snapshotSince(requesterUid, sinceDate): SprechstundenberichtSnapshot` — BR-only, fail-closed, Metadaten only (Datum, Mitglied, Anzahlen; keine Freitextinhalte) fuer die (Sub-)TOPs „Bericht aus den Sprechstunden" in brtop (lib/PublicApi/V1/SprechstundenberichtService.php:14-60; SprechstundenberichtSnapshot.php; Test tests/PublicApi/SprechstundenberichtServiceTest.php).
- Capability: `TagPoolCapability` — `['brsprechstundenbuch' => ['tag_pool' => list<string>]]` (lib/Capability/TagPoolCapability.php:13-30; Test tests/Capability/TagPoolCapabilityTest.php).
- Provider: `BrSprechstundenbuchPermissionProvider` (flz_permission_matrix V1, complete=true; Regeln inkl. `write-invited` mit `object-invite`-Operator; lib/Permission/BrSprechstundenbuchPermissionProvider.php:36-120); `BrSprechstundenbuchPersonalDataProvider` + `BrSprechstundenbuchProcessingMetadataProvider` (flz_data_protection V1; Tests tests/Privacy/*, tests/ProcessingMetadataProviderTest.php).

## Berechtigungen

- App-lokal gewaehlte native Nextcloud-Gremiengruppe (MembershipAdmin, `POST /admin/mitgliedschaft`), fail-closed: ohne gueltige Gruppenwahl keine Fachrechte (README „Sprechstunden“; lib/Service/SprechstundenAccessService.php, BrMembershipSnapshot.php, MembershipLock.php). Berechtigungsmatrix ist optional und keine Rollenquelle (README).
- Sichtbarkeit: alle BR-Mitglieder sehen alle Sprechstunden/Eintraege/Anhaenge/Bearbeiter; Schreiben nur eigene Sprechstunde oder als eingeladener Bearbeiter (Entscheidung 28.11.2026; ROADMAP). Manuelles Loeschen nur Ersteller.
- PermissionProvider projiziert objektbezogene Bearbeiter-Einladung als `object-invite` (in Matrix `-`), complete=true (CHANGELOG Unreleased).

## Datenschutz

- resources/privacy-processing.json (schema 1.0): 2 Verarbeitungen — `sprechstundenbuch_eintraege`, `einzelfaelle`. Rechtsgrundlage **Art. 6 Abs. 1 lit. c DSGVO** (rechtliche Verpflichtung BetrVG/Mitbestimmung; Entscheidung Simon 28.11.2026, eingetragen im Katalog; ROADMAP „Datenschutz"). Retention: Policy `gremiendaten_retention_konfigurierbar`, Trigger „Gremiumsende + Frist (Standard P1Y, admin-konfigurierbar)", Aktion `anonymize`; Ausscheiden einer Person ist kein Trigger. `PRIVACY-DECISION-REQUIRED` fuer Gremiendaten geschlossen (ROADMAP).
- PersonalDataProvider: oeffentliche Provider bleiben `partial` (ROADMAP „Datenschutz"); Tests tests/Privacy/PersonalDataProviderTest.php.
- Kein RetentionProvider in lib/Privacy (Retention laeuft ueber eigenen BackgroundJob; RetentionProvider-V1 laut Parent-Inventar DP-09 noch im Aufbau).

## Cross-App-Integrationen

- → brtop (Provider): PublicApi V1 `SprechstundenberichtService` — brtop konsumiert fail-closed ueber `SprechstundenberichtGateway` (brtop/lib/Service/SprechstundenberichtGateway.php:8-9); umgesetzt v0.1.0-dev.8, brtop-Consumer PR #11 (ROADMAP „Sprechstundenbericht an brtop"); ZM-08: „Sprechstundenbericht an brtop (V1)" (docs/zukunftsplan.md:61). Keine direkten Tabellen-/Controller-Zugriffe (docs/architecture.md:202-206 „Cross-App-Grenzen").
- → flz_permission_matrix (Consumer, optional): `BrMembershipSnapshot` V1 (lib/Service/BrRoleGateway.php:14-21); Parent-Inventar listet `BrMembershipSnapshot` V1 mit Consumern brtop, brstunden, brsprechstundenbuch (docs/public-v1-contract-inventory.md:15).
- → flz_permission_matrix / flz_data_protection (Provider): PermissionProvider- und Privacy-Provider-Registrierung via Events.
- → orgsuite (Navigation): StandaloneNavigationListener konsumiert oeffentlichen `SuiteMenuCapability`-Vertrag inkl. `menu_apps`-Fallback (lib/Listener/StandaloneNavigationListener.php:18; orgsuite PR #14: BR-Menue-Eintrag „Sprechstunden“, Route `brsprechstundenbuch.page.index` — orgsuite/lib/Service/SuiteTargetCatalog.php:17).
- Keine Vertraege zu brstunden.

## UI/Navigation

- Single-Page templates/index.php + js/app.js (2.000 LOC): 3 Tabs, In-Tab-Detail (`#brsprech-detail-host`), lazy Dialoge, `[hidden]`-Tab-Schaltung mit CSS-Guard (README „Aktueller Stand"). Einstieg ueber orgsuite-BR-Menue oder eigenen Standalone-Eintrag wenn Suite-Menue inaktiv (StandaloneNavigationListener).

## Portierbarkeit (Plattformabhaengigkeit)

- Keine App-Abhaengigkeiten in info.xml (store-faehig); OCP-APIs (IDBConnection, IGroupManager, Calendar-API `IManager`/`ICreateFromString`, AppData, IL10N); Nextcloud 33–35 (RC-Gate 33–36 am 06.12.2026 gruen, store-readiness.md:113-116), PHP 8.3; eigene 5 Tabellen; JS als eine app.js; kein flz_shared-Bundle noetig (js/app.js only); AppData fuer Anhaenge. Signierung/Zertifikat CN=brsprechstundenbuch vorhanden (store-readiness.md).

## Umfang (LOC, Klassen, Tests)

- PHP: 6.777 LOC, 49 Klassen in lib/ (Controller 4, Service 20, Repository 4, PublicApi 2, Migration 9, Permission 2, Privacy 4, Capability 1, BackgroundJob 1, Listener 1, Settings 2, Pdf 1, AppInfo 1).
- JS: 2.000 LOC (js/app.js).
- Tests: 40 PHP + 5 JS/mjs.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet

- Reife: **einzige Production-App der drei** (Store v0.1.0 seit 04.12.2026, v0.2.0 seit 06.12.2026; ADR 0005 gilt), store-faehige Metadaten, signierte Releases, RC-Kompatibilitaetsgate 33–36, Handbuch V1 mit echten Screenshots, DDEV-Abnahmen; ZM-08 umgesetzt.
- Kernwert laut Doku: „Dokumentation von BR-Sprechstunden zentral und nachvollziehbar" (info.xml summary/description) — Anliegen je Bereich, Aktionen/Ablage, Einzelfaelle, Berichte fuer die folgende Sitzung.
- USPs: fail-closed BR-Rechtevertrag auf app-lokal gewaehlter Gremiengruppe; Gremiendaten-Retention mit admin-konfigurierbarer Frist + Pseudonymisierung (Art. 6 Abs. 1 lit. c als Rechtsgrundlage entschieden); oeffentlicher V1-Sprechstundenbericht an brtop (einziger fachlicher Cross-App-Vertrag der BR-Suite); TagPoolCapability; Anhänge mit Parallelitaets-Lock; additive Korrekturen + Abschluss-Sperre (revisionssicher).
- Luecken/Komplexitaet: PersonalDataProvider/ProcessingProvider nur `partial`; Retention-Recheck-Zeitfenster offen; 0.2.1-Rebrand noch uncommitted; 11 dirty files am Stichtag.
