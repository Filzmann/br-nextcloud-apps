# Unverbindliche Learning Candidates

Stand: 25. November 2026

Diese Datei enthält ausschließlich offene, noch nicht entschiedene Learning
Candidates. Nach einer Entscheidung wird der Candidate entfernt.
Freigegebene Umsetzungsaufgaben werden ausschließlich im tatsächlich
zuständigen Repository gepflegt. Relevante abgeschlossene Entscheidungen
werden in einem datierten Änderungsbericht dokumentiert. Bewertung und
Verschiebung folgen dem Skill `evaluate-learning-candidate`.

## Offene Candidates

Keine offenen Candidates. Der CDP-Browser-Smoke-Candidate wurde am
27.11.2026 freigegeben und als opt-in-Testbaustein im Parent umgesetzt
(`scripts/browser-ddev-smoke.sh` + `scripts/js/cdp-browser.mjs`, siehe
`docs/change-report-2026-11-27.md`).

## Candidate 2026-12-08: appconfig-Cache-Lag nach occ app:enable/disable (web vs CLI)

- Beobachtung (reproduziert, DDEV NC 35.0.3.2): `occ app:enable/disable` invalidiert nur den APCu-Cache
  des CLI-Prozesses (`cache_app_config`, pro Prozess). Web-FPM-Requests spiegeln den App-Status erst nach
  Cache-TTL — Lifecycle-Smokes müssen nach enable/disable pollern (siehe
  `flzrecruitment/tests/organization-lifecycle-ddev-smoke.sh`).
- Ebene: Cross-App (betrifft jeden Lifecycle-Smoke gegen DDEV). Noch unentschieden.
