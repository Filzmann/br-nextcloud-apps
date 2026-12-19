# Unverbindliche Learning Candidates

Stand: 19. Dezember 2026

Diese Datei enthält ausschließlich offene, noch nicht entschiedene Learning
Candidates. Nach einer Entscheidung wird der Candidate entfernt.
Freigegebene Umsetzungsaufgaben werden ausschließlich im tatsächlich
zuständigen Repository gepflegt. Relevante abgeschlossene Entscheidungen
werden in einem datierten Änderungsbericht dokumentiert. Bewertung und
Verschiebung folgen dem Skill `evaluate-learning-candidate`.

## Offene Candidates

### 2026-12-19: Template-Partials-Pflicht (aus flz_organization)

- Ebene: Parent (künftig ggf. Root-AGENTS.md / architecture.md)
- Ziel: zunächst dieser Candidate; bei Freigabe Parent-Regel plus Sync in die App-Skill-Kopien
- Status: unbestätigt — bisher nur in einer App-Skill-Kopie (`flz_organization/.agents/skills/work-in-nextcloud-app/SKILL.md`, uncommittet) behauptet als „decided 2026-12-19"; workspace-weit nicht verifiziert, und die Behauptung „existing ones have been split retroactively" ist ein massiver Eingriff, der so nicht bestätigt ist
- Evidenz: uncommittete Änderung an `flz_organization/.agents/skills/work-in-nextcloud-app/SKILL.md` (Bullet im Abschnitt „UI and accessibility contract")
- Grund: wiederverwendbare Strukturregel für alle Apps (menschenlesbarer, wartbarer Template-Code); muss aber workspace-weit geprüft werden, bevor sie verbindlich wird
- Vorgeschlagener Inhalt: Oberflächen über semantisch benannte Partials unter `templates/partials/<area>/<name>.php` rendern (Areas z. B. `frontend`, `backend`, `shared`; Suffixe `*-overlay`, `*-form`, `*-panel`, `*-list`, `*-table`); Daten nur über Template-Variablen (`$_['...']`), Include via `require __DIR__ . '/partials/...'`; monolithische Multi-Sektions-`templates/index.php` nicht neu bauen; Bestand nur on touch. Offene Frage: Gilt die „retroaktive Aufspaltung" wörtlich oder nur on touch?

Keine weiteren offenen Candidates. Der CDP-Browser-Smoke-Candidate wurde am
27.11.2026 freigegeben und als opt-in-Testbaustein im Parent umgesetzt
(`scripts/browser-ddev-smoke.sh` + `scripts/js/cdp-browser.mjs`, siehe
`docs/change-report-2026-11-27.md`). Der Candidate 2026-12-08
(appconfig-Cache-Lag nach `occ app:enable/disable`) wurde am 09.12.2026
freigegeben und als Notiz in `docs/workspace.md` (DDEV-Abschnitt) umgesetzt
(siehe `docs/change-report-2026-12-09.md`).
