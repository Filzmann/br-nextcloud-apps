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
