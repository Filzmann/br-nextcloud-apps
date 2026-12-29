# Unverbindliche Learning Candidates

Stand: 23. Dezember 2026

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

### Entscheidete Candidates aus der wordpress.org-Review-Runde 2026-12 (23.12.2026)

Alle fuenf Candidates wurden am 23.12.2026 evaluiert und entschieden
(siehe `docs/change-report-2026-12-23.md`):

- App-ID persistent, nie umbenannt (freigegeben → `docs/app-repository-structure.md`)
- Request-Daten duerfen nie persistierte Objekte mutieren (freigegeben → Root `AGENTS.md`)
- `@NoCSRFRequired`/`@NoAdminRequired` nur mit dokumentierter Begruendung (freigegeben → Root `AGENTS.md`)
- `check-app-store-review`-Erweiterung um Secret-Scan und Signing-Check (als konkrete Task erfasst, kein dauerhaftes Learning)
- Schema-/Config-Migrationen versioniert/idempotent/nicht-destruktiv (verworfen als Duplikat; bereits in AGENTS.md „Zustandsmodelle und Migrationen" und ADR 0005 abgedeckt)

### Entscheideter Candidate 2026-12-23: Migration ohne Versions-Bump (freigegeben und aufgenommen selbigen Tages)

- Ebene: Parent (alle Apps)
- Ziel: Root `AGENTS.md` (Zustandsmodelle und Migrationen) + `scripts/check-migration-bumps` in `check-fast`
- Status: verifiziert (DDEV 2026-12-23: oc_migrations zeigte flz_akut/flzplaner ohne 000002+/000010+, Tabellen fehlten; nach Bump liefen sie)
- Evidenz: In Nextcloud laufen App-Migrationen nur bei Versions-Wechsel; eine Migration ohne info.xml-Bump wird nie ausgeführt.
- Umsetzung: Regel „Jede neue Migration wird im selben Change von einem Versions-Bump in appinfo/info.xml begleitet" in AGENTS.md; WARN-Gate `scripts/check-migration-bumps` vergleicht pro App das letzte info.xml-Bump-Commit mit der neuesten Migration.

Keine weiteren offenen Candidates.

### Offener Candidate 2026-12-29: HTML5-DnD feuert in Chromium kein `drop` trotz gecancetten `dragover` (Stoppschild-Cursor)

- Ebene: App (flz_organization, Organigramm) — Prüfung später app-lokal; ggf. docs-Hinweis für künftige DnD-Features
- Ziel: dieser Candidate-Eintrag (noch unentschieden, keine Regeländerung)
- Status: plausibel (Trace-Evidenz aus Simons Chromium, Ursache nicht abschließend geklärt)
- Evidenz: Konsolen-Trace im echten Browser (2026-12-29): `dragstart|orgs-card-connect|ea=link` (Handler setzt effectAllowed korrekt), aber zur dragover-Zeit liest sich `ea=copy`, obwohl post-Handler `pd=true|de=link` — mutmaßlich clamped der Browser `de=link` gegen `ea=copy` auf `none` → Stoppschild-Cursor überall und kein `drop` auf der Zielkarte, nur `dragend`. lokalem Chrome 159 (CDP/X11) feuert `drop` dagegen zuverlässig. Workaround in flz_organization 0.1.8: `dragend`-Fallback über `document.elementFromPoint` + `dragenter` zusätzlich canceln.
- Grund: Der Fallback macht das Feature robust, aber die Cursor-Rückmeldung (Stoppschild trotz erlaubtem Drop) irritiert und deutet auf ein tieferes effectAllowed/dropEffect-Missverhältnis in manchen Browsern/Umgebungen hin — das sollte vor weiteren DnD-Features verstanden werden (Fragen: bleibt `effectAllowed` nach dragstart stabil? Rennen Text-Selektions-Drag und Element-Drag? Ist `de=link` mit `ea=link` plattformabhängig doch invalid?).
- Nächster Schritt bei Freigabe: gezielter Vergleich Chromium vs. Chrome (jeweils gleicher Drag) mit vollständigem Event-Trace inkl. `dragenter`/`dragleave` und `effectAllowed` zu jedem Zeitpunkt; Entscheidung, ob der Workaround dauerhaft bleibt oder durch eine sauberere Behandlung ersetzt wird.
