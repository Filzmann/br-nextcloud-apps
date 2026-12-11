# Änderungsbericht 2026-12-09

Dokumentiert Entscheidungen und Umsetzungen vom 09. Dezember 2026.

## Learning-Candidate 2026-12-08 entschieden: appconfig-Cache-Lag als docs-Notiz

Der Candidate „appconfig-Cache-Lag nach `occ app:enable/disable` (web vs CLI)“
(reproduziert auf DDEV NC 35.0.3.2) wurde von Simon am 09.12.2026 freigegeben und
als Notiz in `docs/workspace.md` umgesetzt (DDEV-Abschnitt „App-Status-Cache nach
`occ app:enable`/`app:disable` (APCu pro Prozess)“): `occ app:enable/disable`
invalidiert nur den APCu-Cache des CLI-Prozesses (`cache_app_config`); Web-FPM
spiegelt den App-Status erst nach Cache-TTL, daher müssen Lifecycle-Smokes nach
enable/disable pollern (Vorbild `poll_areas()` in
`flzrecruitment/tests/organization-lifecycle-ddev-smoke.sh`). Der Candidate ist
aus `docs/learning-candidates.md` entfernt.

## Workflow-Hinweis (Simon, 09.12.2026)

Vorerst keine Store-Uploads/Releases: massive Weiterentwicklung läuft lokal,
größere Schritte werden gebündelt upg.datet. Bis zur ausdrücklichen Freigabe keine
Upload-/Release-Aktionen.

## brsprechstundenbuch: PR #19 gemerged + Follow-ups (PR #21)

- PR #19 (Mobile Kartenansicht <=720px) nach DDEV-Acceptance (Desktop 1280 +
  mobil 390 emuliert, 45+9 CDP-Checks grün) gemerged (`067465f`).
- PR #21 (Follow-ups) gemerged (`9c58188`): Acceptance-Doku SB-53/R7
  (`e5c6941`), Kalender-Abbrechen-Icon als inline SVG statt `icon-close` +
  mobil 44px mit Test-Block 28c2 (`81a9193`), Edit-Textarea mobil 16px gegen
  iOS-Zoom (`5b9b45a`). CI jeweils 4/4 grün, lokale PHP-/JS-Suiten grün,
  DDEV-Browser-Verifikation desktop/mobil bestanden.

## Batch 09.12.2026 (Nachmittag): PR-Catch-up workspace-weit, 15 PRs gemerged

**P1 Security:** flz_shared PR #2 (`8bc7eb3`), flz_akut PR #7 (`8c79a8a`), orgsuite PR #22 (`c51d055`) — inkl. PHP-8.3-Coverage-Gate-Fix: zwei unabgedeckte Zeilen in `SuiteIconUploadService::hasExternalCssReference` (lokales `url(#…)` in style-Elementen, CSS ohne url()) per Test abgedeckt (`c8072bd`); danach CI 4/4 grün. Antwort auf „warum nicht PHP aktualisieren“: Code ist 8.3-kompatibel (lokale 8.3.13-Suite grün, CI-Tests grün) — das Gate ist die 100%-Line-Coverage auf dem 8.3-Job, kein Versionsproblem; min-version wird laut Workspace-Regeln nie automatisch angehoben.

**P2 Datenschutz:** flz_data_protection PR #11 (`130c3a7`) — enthielt 6 bisher lokale Commits + Restore-Quarantäne-Nachweis (DP-09): simulierter Backup-Restore gegen echte MariaDB (DDEV, NC 35.0.3.2) — wiederhergestellte Adminfreigabe wird nicht reaktiviert, Datensatz wird erneut geplant und gelöscht; überfällige `verification_due_at` erzeugt Blocker `technical_verification_due`, Koordinator fail-closed. 0 Restzeilen. DP-10 war bereits via PR #13 gemerged; stale Branch gelöscht.

**P3 flz_shared 0.4.0 Demo-Registry V2 (6 Repos):** flzrooms #44 (`e58da0f`), flzcalendar #38 (`73d8e96`), flzurlaub #33 (`3f1727f`), flzplaner #22 (`a1ebfd9`), brstunden #15 (`0da1dfa`), brtop #17 (`13ba1fb`). Fixes: flzrooms/brstunden — `l10n.js`/`pdfjs-loader.js` des Bundles 0.4.0 im Bundle-Smoke ausführen (JS-Coverage wieder über Gate: 70.02%≥69.37 bzw. 79.67%≥79.19); flzroom/flzplaner — CI-Workflow checkt jetzt den jeweiligen Provider-Sibling (flz_data_protection `130c3a7`, flzrooms `e58da0f`) für die Contract-Drift-Tests aus; flzcalendar — `Application::register()` per Execution-Test abgedeckt (neues tests/AppInfo in run.php-Discovery), PHP-Coverage wieder ≥85%.

**P4 browser-smoke navigateTo + kleine Branches (7 Repos):** flzrecruitment #19 (`28b2664`, inkl. PHP-8.3-Syntaxfix `(new …)->` in CandidatePoolService) + #20 (`9db87eb`, lokal vorhandener RECR-MAIL-INBOX-Commit rebased), flz_organization #6, flz_dpa #6 (`03961bb`, js/shared-Exclude im c8-Gate + neuer Bundle-Runtime-Smoke; App-Code 100%), flz_permission_matrix #15, flzbqplanung #11 (js/shared-Exclude, App-Code 100%≥86.89), flz-full-suite #7, flz_kapazitaet #7.

**MKT-SUITE-02:** orgsuite PR #23 (`2aff64c`) — Governance-Apps (flz_organization 90 menü-frei, flz_permission_matrix 91, flz_data_protection 92) im kanonischen FLZ-Produktkatalog; Parent-Markenvertrag + Katalogvertrag + Standalone-Vertrag grün; PR #24 Doku-Nachtrag. `scripts/check-full`: exit 0. Verwaiste 0-Byte-Datei `nextcloud-dev/s*\K[^]*"` entfernt.

**Stand nach Batch:** 0 offene PRs, keine unpushed Commits, alle Branches nach Merge gelöscht, `check-full` grün. Store-Uploads bleiben zurückgehalten (Workflow-Hinweis oben).

## P5 DP-08: PDR-Cluster produktseitig aufgelöst (21 PRs, alle gemerged)

- Cluster `temporary_admin_full_access` (9 Apps: brtop, flz_data_protection, flz_permission_matrix, flzbqplanung, flzcalendar, flzplaner, flzrecruitment, flzroom, flzurlaub — PRs #18 #12 #16 #12 #39 #23 #21 #45 #34): `backup.restore_handling`, `data_subject_rights.rectification` und `restriction` gemäß ADR 0004 (append-only) und Retention-V2-Hold-Vertrag als deklarierter Text. Kundenlokale PDRs (legal_basis, backup.relevance, business_owner) bleiben `PRIVACY-DECISION-REQUIRED`.
- Klasse `backup.restore_handling` (12 Apps, 31 PDRs — PRs #16 #19 #8 #8 #7 #17 #13 #40 #24 #22 #35 #25): Restore-Verhalten gemäß DP-09-Restore-Vertrag (DDEV-Smoke 09.12.) deklariert.
- PDR-Bilanz: 205 → 146 Marker. Verbleibend: 92 kundenlokale (legal_basis 39, backup.relevance 47, business_owner 6) + 54 fachliche Einzelfall-PDRs (restriction 25, erasure 12, international_transfers 7, recipients 4, retention 3, article_15 2, rectification 1), die laut DP-08-Gate sichtbar bleiben und kundenlokale Entscheidungen erfordern.
- `check-full` exit 0, 0 offene PRs.
