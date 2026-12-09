# Änderungsbericht 2026-12-08 (Store-Upload-Tag)

Dokumentiert Entscheidungen und Umsetzungen vom 8. Dezember 2026.

## Store: alle 7 Apps live (HTTP 201), inkl. 3 Registrierungen und 3 Versions-Bumps

- **Registrierung per API** (`POST /api/v1/apps` mit `id` + `certificate` PEM +
  `signature` = ID-Signatur aus lokalem Key): flzrecruitment, brstunden,
  flz_organization — je **HTTP 201**.
- **Release-POSTs** (`POST /api/v1/apps/releases`, `download` + `signature`):
  - brsprechstundenbuch **0.2.1** → 201 (Simon); Store-Seite listet 0.2.1.
  - flzrecruitment **0.11.0-rc.20** → 201; Store-Seite listet 0.11.0-rc.20.
  - brstunden **0.4.4** → 201; Store-Seite listet 0.4.4.
  - flz_organization **0.1.0** → erster POST 400 (Store-XSD-Verstoß in
    `appinfo/info.xml`: `navigations` braucht `<navigation role="admin">`,
    `scripts`/`styles` sind im Store-Schema nicht vorgesehen) → Fix
    `5154c26` in flz_organization (Templates laden JS/CSS bereits selbst via
    `script()`/`style()`; xmllint gegen Store-XSD validiert, PHP/JS-Tests
    grün) → Kandidat neu gebaut + signiert (`ab100b41…a978`), GitHub-Asset
    v0.1.0 ersetzt, erneuter POST → **201**; Store-Seite listet 0.1.0.
- **Versions-Bumps** (Store überschreibt bestehende Versionen nicht — POST
  für 0.13.4/0.15.5/0.8.2 war HTTP 200 = No-Op; Entscheidung Simon: Bump):
  flzrooms **0.13.5** (`ea8bace`), flzcalendar **0.15.6** (`9a7c908`),
  flzurlaub **0.8.3** (`298f322`) — Kandidaten `nc35-rc20261208-03` gebaut,
  in DDEV signiert (sha512-Verifikation + Tamper-Negativtest bestanden,
  Release-Signaturen gegen crt Verified OK), GitHub-Releases v0.13.5 /
  v0.15.6 / v0.8.3, Store-POSTs je **HTTP 201**; Store-Seiten listen die
  neuen Versionen. Signierte Archive in `dist/` mit Evidence.
- **Account-API-Token rotiert** (Simon) — der im Chat geteilte alte Token
  liefert 302; Uploads liefen danach mit dem neuen Token.
- Ab sofort sind alle 7 Apps **Production (ADR 0005)**: keine Breaking
  Changes an öffentlichen APIs, Verträgen, Schema, Berechtigungen,
  Store-Metadaten. store-readiness.md + ROADMAP in allen 7 Apps
  aktualisiert und committed.

## PR-Hygiene Filzmann-Org

- PR #42 (Parent, chore: workspace audit + NC-35 fixes) gemerged.
- PR #18 (nextcloud-brsprechstundenbuch, feat/store-auftritt) gemerged — nach
  CI-Fix `50e5f06` auf dem Branch: `brsprechstundenbuch/tests/bootstrap.php` mappt
  `OCA\FlzPermissionMatrix\…` auf app-lokalen Stub
  (`brsprechstundenbuch/tests/stubs/FlzPermissionMatrix/`, Kopie der PublicApi V1) statt auf das
  Workspace-Sibling (CI checkt den Vertrags-Repo separat aus; dort fehlte
  `objectInvite()` → Fatal in CI, lokal nicht). Außerdem
  `js/shared/**` (vendored flz_shared-Bundle, Coverage im flz_shared-Repo)
  aus dem c8-Lauf exkludiert — app-eigener Code 91,65 % Lines ≥ 85 %.
  Alle 4 Checks danach grün; Standalone-Simulation (nur test-harness daneben)
  lokal grün. Keine offenen PRs mehr im Org.

## Weiterhin offen (unverändert)

- Zertifikats-PRs nextcloud/app-certificate-requests **#1571/#1572/#1573**
  (flz_permission_matrix, flz_kapazitaet, flz_data_protection) — warten auf
  Nextcloud-Team; danach Kandidaten bauen/signieren/registrieren/releasen
  (Rezepte in `store-upload-runbook-20261208.md` im Session-Scratchpad).
