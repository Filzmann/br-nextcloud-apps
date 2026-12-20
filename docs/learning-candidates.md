# Unverbindliche Learning Candidates

Stand: 19. Dezember 2026

Diese Datei enthält ausschließlich offene, noch nicht entschiedene Learning
Candidates. Nach einer Entscheidung wird der Candidate entfernt.
Freigegebene Umsetzungsaufgaben werden ausschließlich im tatsächlich
zuständigen Repository gepflegt. Relevante abgeschlossene Entscheidungen
werden in einem datierten Änderungsbericht dokumentiert. Bewertung und
Verschiebung folgen dem Skill `evaluate-learning-candidate`.

## Offene Candidates

Der Candidate 2026-12-19 (Template-Partials-Pflicht) wurde am selben Tag
verifiziert und entschieden: Die Regel steht verbindlich in
`docs/architecture.md` („Template-Partials sind verbindlich“, beschlossen am
2026-12-19) und im Skill `work-in-nextcloud-app` (Parent plus bytegleiche
Kopien in allen App-Repos). Die rückwirkende Aufspaltung gilt wörtlich und ist
erfolgt (17 Apps mit `templates/partials/<bereich>/<name>.php`; bestehende
`templates/index.php` sind schlanke Dispatcher mit Template-Variablen und
`require __DIR__ . '/partials/...'`). Siehe `docs/change-report-2026-12-19.md`.

Keine weiteren offenen Candidates. Der CDP-Browser-Smoke-Candidate wurde am
27.11.2026 freigegeben und als opt-in-Testbaustein im Parent umgesetzt
(`scripts/browser-ddev-smoke.sh` + `scripts/js/cdp-browser.mjs`, siehe
`docs/change-report-2026-11-27.md`). Der Candidate 2026-12-08
(appconfig-Cache-Lag nach `occ app:enable/disable`) wurde am 09.12.2026
freigegeben und als Notiz in `docs/workspace.md` (DDEV-Abschnitt) umgesetzt
(siehe `docs/change-report-2026-12-09.md`).
