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

## B2 — StandaloneNavigationListener / SuiteMenuGateway auf flz_shared 0.5.0 (SuiteNavigation)

- flz_shared 0.5.0: neues Modul `SuiteNavigation` (`SuiteMenuReader` liest die
  orgsuite-Capability defensiv über die öffentliche
  `OCP\Capabilities\ICapabilitiesManager`-API; `StandaloneNavigationListener`
  implementiert die verbindliche Consumer-Regel Simon 2026-12-01: eigene Nav
  wenn orgsuite nicht aktiv ODER `menu_enabled === false` ODER eigene App-ID
  fehlt in `menu_apps` der eigenen Suite). Korrekte NC-Schnittstelle ist
  `OCP\INavigationManager` (`TYPE_APPS === 'link'`), verifiziert gegen
  `nextcloud-dev/html/lib/public/INavigationManager.php`.
- Alle 14 Apps migriert (je Commit `refactor(suite-navigation)`): dünne Subklasse
  pro App (app-lokal nur App-ID, Suite, exakter Navigationseintrag mit Order —
  Menue-Werte unveraendert), app-lokaler `SuiteMenuGateway` entfällt
  (brstunden, brsprechstundenbuch), private `OCP\Server::get(\OC\CapabilitiesManager)`-Nutzung
  entfällt ueberall. Apps ohne bisherigem `menu_apps`-Eintrag gewinnen die
  Fallback-Regel hinzu (verbindlicher Vertrag 2026-12-01).
- 6 Apps ohne bisheriges Vendor-Bundle haben eines neu erhalten
  (brsprechstundenbuch, flz_akut, flz_kapazitaet, flz_berichte, flz_prognose,
  flz_dpa): `.gitignore`-Negationen, Bundle-Autoloader in der app-lokalen
  Test-Bootstrap und in `Application::__construct`, Lock 0.5.0.
- Guard: `tests/check-flz-full-suite-standalone-contract.sh` weiterhin gruen;
  `env -u CI -u GITHUB_ACTIONS bash scripts/check-full` gruen.

**Commits:** flz_shared `8304f34` (0.5.0), `e7bd2de`/`cb9ffe6` (Interface-/Stub-Fix),
`357f009` (README-Consumerliste); Apps: brsprechstundenbuch `2179898`, flzroom
`6f0c20c`, brstunden `daae8a8`, flzurlaub `bef18ed`, flzplaner `9b58015`,
flzcalendar `919395a`, flzrecruitment `295830b`, flzbqplanung `157dfb6`,
flz_permission_matrix `1310e91`, flz_akut `8beb950`, flz_kapazitaet `d5b6153`,
flz_berichte `7fc8eb9`, flz_prognose `86d6976`, flz_dpa `6523794`.

**Nachweise:** pro App `php tests/run.php` + `node tests/run-js.mjs` gruen
(Verhaltensszenarien inkl. menu_apps-Fallback und exaktem Entry-Vergleich);
Parent `tests/check-app-local-admin-full-access-contract.sh` und
`tests/check-flz-full-suite-standalone-contract.sh` gruen; `scripts/check-full`
gruen. Keine Menue-Aenderung (id/order/name/route unveraendert), daher keine
Bedienungsregression.

## B3 — l10n-Adapter auf flz_shared-Browser-Modul l10n (0.2.0)

- flz_shared Browser-Paket 0.2.0 (Commit `bc2a08e`): neues Modul `l10n.js`; der
  Bundle-Build ersetzt `__APP_ID__` app-spezifisch. Export als
  `window.OCA.<NS>.Shared.l10n` und bewahrtes App-Global `window.<NS>.l10n` —
  App-Code unveraendert, Verhalten byte-identisch (t/n/date/time/lower, Fallback
  ohne window.t/n), im flz_shared-Browser-Runtime-Test verankert.
- Alle 5 Apps mit app-lokaler Adapter-Kopie migriert: `flzcalendar` `a897a90`,
  `flz_prognose` `79358a7`, `brsprechstundenbuch` `a7ebffb`, `flz_berichte`
  `f72771f`, `flz_dpa` `21d2ca6`. App-Datei (js/l10n.js bzw.
  js/modules/localization.js) geloescht, Template laedt `shared/l10n` an derselben
  Position; 4 Apps haben ein neues js/shared-Browser-Bundle erhalten.
- README-Consumerliste in flz_shared aktualisiert (`56ec290`).

**Nachweise:** flz_shared `php tests/run.php` gruen; pro App `php tests/run.php`
+ `node tests/run-js.mjs` gruen (localization-smoke gegen das gebündelte File).

## B7 — pdfjs-Loader auf flz_shared-Browser-Modul pdfjs-loader (0.3.0)

- flz_shared Browser-Paket 0.3.0 (Commit `bc8ca80`): neues Modul `pdfjs-loader.js`;
  `shared.pdfjs.load()` laedt die app-lokale pdfjs-Kopie `js/vendor/pdfjs/pdf.min.mjs`
  inkl. workerSrc/standardFontDataUrl/cMapUrl/cMapPacked. Export
  `window.OCA.<NS>.Shared.pdfjs`.
- Beide pdfjs-Apps migriert: `brstunden` `77c7953` (admin-form.js), `flzrecruitment`
  `1f888dc` (modules/pdf-lightbox.js). Direkter `import(pdf.min.mjs)` im App-Code
  entfaellt; js/vendor/pdfjs-Asset bleibt app-lokal; Worker-/Font-/CMap-URLs und
  Fehlermeldungen identisch.
- README-Consumerliste aktualisiert (`cb35c6c`).

**Nachweise:** flz_shared `php tests/run.php` gruen; brstunden + flzrecruitment je
`php tests/run.php` + `node tests/run-js.mjs` gruen (inkl. pdfjs-loader-smoke /
shared-pdfjs-loader-Test gegen das echte Bundle).

## B4–B13 — Weitere Vereinheitlichungen auf flz_shared-Browser-Module (0.3.0/0.4.0)

- **B-api (Transport):** flz_permission_matrix `92af3e9` und flzrecruitment
  `6ae397b` stellen den hand-rolled fetch-Transport auf `shared.api.ApiClient`
  um; app-spezifische Endpoint-Fassaden, `ok===false`-Pruefung bei 200,
  form-urlencoded-POSTs, CSRF-Token-Kette und clientKey/jobKey bleiben erhalten.
- **B-esc:** flz_permission_matrix `92af3e9` — lokale `esc()`-Kopie durch
  `shared.ui.esc` ersetzt.
- **B-tabs:** Neues Browser-Modul `tabs.js` (`shared.ui.Tabs`, flz_shared
  `aca1b83`, Paket 0.4.0). Sechs Apps mit ARIA-Tablist umgestellt: brtop
  `0e4e2e5`, flz_data_protection `8adbdd4`, flz_permission_matrix `92af3e9`,
  flzbqplanung `cff7f80`, flzrecruitment `3c685a9` (dynamische Tablists via
  `refresh()`), flzroom `6aa6ace` (inkl. Hash-Initialwahl). ARIA-Verhalten
  identisch; Home/End in flzrecruitment-Haupttabs neu belegt (Accessibility).
  Button-Switcher ohne tablist-Markup (flzcalendar, flzplaner, brsprechstundenbuch)
  bleiben bewusst app-lokal.
- **B-tz:** flzrecruitment `6ae397b` — Statusmail-`now`-Anker von hardcoded
  `Europe/Berlin` auf UTC (Codebase-Konvention); Konsum geprueft, in CHANGELOG
  dokumentiert. flzcalendar-Demopack `Europe/Berlin` bleibt als Demo-Wandclock
  lokal sichtbar und ist dort fachlich begruendet.
- **B-css:** Tote `admin-grant-warning`-CSS-Kopien (Fremdprefixe) entfernt in
  flzrecruitment `6ae397b`, flzroom `6aa6ace`, flz_data_protection `8adbdd4`,
  flzbqplanung `cff7f80`; das Live-Styling kommt aus den injizierten
  `.flz-shared-warn-trigger`-Styles in `shared/overlay.js`.
- flz_shared README-Consumerliste aktualisiert (`084e069`).

**Nachweise:** pro App `php tests/run.php` + `node tests/run-js.mjs` gruen;
flz_shared `php tests/run.php` gruen; finaler `scripts/check-full`-Lauf siehe
Abschlussbericht.

## NC-35-Kompatibilität: CapabilitiesManager-Migration + Scanner-Fixes (Audit-Follow-up)

- **NC-35 Login-500 behoben:** `OCP\Capabilities\ICapabilitiesManager` existiert in
  keiner stabilen Nextcloud-Version; NC 35 injiziert `OC\CapabilitiesManager`.
  `SuiteMenuReader` (kanonisch in flz_shared `packages/php-runtime`, plus 14
  vendored Kopien) nimmt jetzt `?OC\CapabilitiesManager`, fail-closed. 14
  Listener, 9 `Application.php` und ~37 Testdateien migriert; Contract-Tests
  verlangen `OC\CapabilitiesManager` und verbieten das nicht existente Interface.
  Commits in 16 Repos (flz_shared `e7075f4`, u. a. brtop `4135489`, brstunden
  `ec5d0ef`, flzurlaub `39f68a6`).
- **flzurlaub `MigrationSchemaSmoke`** an NC-35-`SchemaWrapper`-Signaturen
  angepasst (`39f68a6`); flz_organization Browser-Smoke-Flow korrigiert
  (`f0a02cb`); parent `scripts/browser-ddev-smoke.sh` Cleanup-Race behoben
  (`d881aa1`).
- **Security-Scanner:** semgrep-Exception SEMGREP-FP-2026-12-04-057
  (pdfjs-loader-smoke `new Function`, Fingerprint `36a6966b...`) in
  `security-compliance/analysis-exceptions.json`; Dependency-Overrides im
  test-harness-Coverage-Lockfile (cross-spawn `^7.1.0`, minimatch `>=11.0.10`),
  osv-clean verifiziert (`1c4791c`, `88faf97`). Branch
  `chore/workspace-audit-nc35-fixes` als PR #42 gegen `main`.

**Nachweise:** PHP+JS-Suiten grün in 18 Apps + flz_shared; Browser-Smoke 18/18 OK
gegen nextcloud-dev (NC 35.0.3); Delivery-Gate grün inkl. DDEV-/HTTP-/Access-
Matrix-/Integrations-Smokes; unsigned Release-Artefakte Label
`nc35-rc20261204-01` (Full-Suite-RC + 18 Store-Candidates, sha256-verifiziert).
**NC-Kompatibilitätsmatrix 33–35 grün (5/5 Stages: fresh 33/34/35, Upgrade
33→34, 34→35)**, Evidence `/tmp/nc-compat-evidence-20261204-04` (19 Apps je
Stage inkl. pre/post-grant Permission-Probes, Provider-, API- und
Object-Storage-Smokes). Signing/Publishing der Store-Candidates erfolgt nicht
ohne separate Freigabe + SIGNING_KEY_DIR.

## Auflösung von localbase im Workspace (2026-12-05)

- **Inventar:** `localbase`-Zeile aus `config/workspace-repositories.tsv`, `.gitignore`
  und `br-nextcloud-apps.code-workspace` entfernt; lokales Repo-Verzeichnis entfernt
  (clean auf `3ce99e9`; das GitHub-Remote `Filzmann/nextcloud-localbase` bleibt als
  Archiv erhalten). Keine App referenziert `OCA\LocalBase` mehr; die Verträge liegen
  in `flz_shared` (Browser-Module/PHP-Runtime, vendored) und
  `flz_organization`/`flz_permission_matrix`/`flz_data_protection` (PublicApi V1).
- **Compat-Driver:** alle localbase-Sonderlocken entfernt; stattdessen seeden
  `flz_organization`-Default-Definition, BR-Vorsitz und DPO-Bestätigung den
  Runtime-Baseline. Parent-`test-harness/` wird in die Stage kopiert (App-Bootstraps
  erwarten es als Nachbarn), `nodejs_version: "24"` in beiden DDEV-Varianten.
- **Staging:** `localbase` aus br-staging/teamcloud-Allowlists, Candidate-Contract,
  Input-Validator, `candidate-staging.yml` und der Harness-Allowlist entfernt;
  Gate-Tests verwenden `orgsuite` als Mirror-Fixture.
- **Umbenennung:** `tests/organization-provider-v1-contract.php` (historischer
  Vorgängername ohne Backticks: localbase-organization-v1-contract.php, mit
  bc78280 entfernt) inkl. security-compliance-Referenzen.
- Doku (`workspace.md`, `architecture.md`, `public-v1-contract-inventory.md`,
  `staging-deployment.md`), `AGENTS.md` und Skills aktualisiert; App-Repos erhielten
  die synchronisierte Skill-Kopie (je ein Commit auf ihrem Arbeitsbranch).

**Nachweise:** `scripts/check-fast` und `scripts/check-full` grün (inkl. Harness-
Pytest 58 passed), `check-workspace-structure` OK, betroffene Gate-/Runner-/Staging-
Tests einzeln OK. **NC-Kompatibilitätsmatrix 33–35 erneut 5/5 grün ohne localbase**
(fresh 33/34/35, Upgrade 33→34, 34→35; 18 Apps je Stage), Evidence
`/tmp/nc-compat-evidence-20261205-02`.

## Signierung der Store-Candidates (Freigabe Simon, 2026-12-05)

- Mit `SIGNING_KEY_DIR=/home/filzmann/.nextcloud/certificates` und
  `occ integrity:sign-app` (Nextcloud 35.0.3, im nextcloud-dev-Container, da
  host-php keinen DB-Treiber hat) wurden die Store-Candidates aller Apps mit
  vorhandenem Schlüssel+Zertifikat signiert: **brsprechstundenbuch, flzcalendar,
  flzurlaub, flzrooms** (inkl. aller drei Production-Store-Apps; flzrooms mit
  `flzroom.key`/`flzrooms.crt`). Artefakte:
  `dist/<app>-store-nc35-rc20261204-01-signed.tar.gz` + `.sha256` +
  `<app>-store-nc35-rc20261204-01-signed.evidence.json` (`signed: true`);
  `appinfo/signature.json` im Archiv; `integrity:check-app` rc=0 je App
  (Negativtest mit manipulierter Datei schlägt mit INVALID_HASH fehl).
  Unsigned Originale und deren Evidence bleiben unverändert.
- **Nicht signierbar:** 14 Apps ohne Schlüssel+Zertifikat-Paar in
  SIGNING_KEY_DIR (brtop, brstunden, flz_akut, flz_berichte, flz_data_protection,
  flz_dpa, flz_kapazitaet, flz_organization, flz_permission_matrix, flz_prognose,
  flzbqplanung, flzplaner, flzrecruitment, orgsuite). Full-Suite-RC bleibt
  daher unsigned (die Suite würde alle 18 Zertifikate benötigen).
- Store-Upload nach apps.nextcloud.com ist ein weiteres menschliches
  Delivery-Ereignis (Store-API-Credentials liegen nicht im Workspace) und
  erfolgte nicht.

## Nächste Store-Kandidaten: brstunden, flz_organization, flzrecruitment (2026-12-06)

- Kandidaten frisch gebaut aus den aktuellen HEADs, Gate grün, Label
  `nc35-rc20261205-01`: brstunden `599be0e` (SHA-256 `0729d8a0…`),
  flz_organization `3a319f9` (`74bb4a99…`), flzrecruitment `5e533e9`
  (`9759610d…`) — Artefakte + Evidence unter `dist/`.
- Zertifikats-Stand (Issuer der vorhandenen certs: Nextcloud Code Signing
  Intermediate Authority, d. h. store-seitig): brstunden key+CSR vorhanden,
  PR nextcloud/app-certificate-requests#1544 OPEN; flz_organization key+CSR
  vorhanden, PR #1543 OPEN; key↔CSR-Pubkey-Match beider lokal verifiziert.
  **flzrecruitment**: RSA-2048-Key + CSR (CN=flzrecruitment) neu generiert
  unter `~/.nextcloud/certificates/flzrecruitment.{key,csr}` (0600),
  Zertifikats-PR **#1552** angelegt (Branch `cert-flzrecruitment` im Fork).
- Signierung dieser drei Kandidaten daher noch nicht möglich — sie wartet auf
  den Merge der Zertifikats-PRs und den Cert-Download; danach
  `occ integrity:sign-app` + `integrity:check-app` wie bei Welle
  nc35-rc20261204-01. Store-Readiness-Doku in allen drei App-Repos gepflegt
  und gepusht (brstunden `06cff97`, flz_organization `71d7542`,
  flzrecruitment `a402511`).
