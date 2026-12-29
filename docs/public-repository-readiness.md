# Public Repository Readiness Standard (PRR-05)

Wiederverwendbarer Standard für öffentliche App-Repositories, abgeleitet aus dem
Readiness-Lauf von `flzrooms` (Referenzimplementierung, Review 2026-12-20
abgeschlossen). App-spezifische Ausprägungen bleiben im jeweiligen
App-`ROADMAP.md`; dieser Standard ist die gemeinsame Grundlage.

## Dokumentstruktur (de/en)

- `README.md` (Englisch) und `README.de.md` (Deutsch) mit gegenseitigem
  Sprachverweis als Blockzitat (`> English:` mit Verweis auf die englische
  README, `> Deutsch:` mit Verweis auf die deutsche README).
- Abschnitte: Produktnutzen, Funktionen, Screenshots (nur synthetische
  Demo-Daten), Installation, Rollen/Berechtigungen, Datenschutzhinweis,
  Entwicklung/Tests, Lizenz.
- `CONTRIBUTING.md`: Beitragswege, Entwicklungs-Setup, Test- und Prüfaufrufe.
- `SECURITY.md`: Meldeweg für Sicherheitslücken (keine öffentlichen Issue-Tracker-Meldungen mit Details).
- `.github/ISSUE_TEMPLATE/`: mindestens `bug_report.md` und `feature_request.md`.

## Store-Metadaten

- `appinfo/info.xml` trägt realistische, präzise Metadaten (Name, Summary,
  Description) ohne pauschale Rechtsversprechen oder Garantien.
- Versionskonsistenz zwischen `info.xml`, Git-Tag und `CHANGELOG.md` wird durch
  das zentrale Gate `scripts/check-version-consistency` (PRR-04) sichtbar geprüft.

## Hygiene-Regeln (zentral durchgesetzt in `scripts/check-fast`)

- **PRR-01** `scripts/check-l10n-catalogs`: `node --check` über alle
  `l10n/*.js` plus JSON/JS-Schlüsselkonsistenz pro Locale.
- **PRR-02** `scripts/check-asset-references`: jede via `addScript`/`addStyle`
  referenzierte Datei muss existieren.
- **PRR-03** `scripts/check-public-docs-hygiene`: relative Markdown-Links in
  öffentlichen Dokumenten müssen auflösbar sein; keine absoluten lokalen
  Maschinenpfade (`/home/…`) in öffentlichen Dateien.

## Community-Dateien

Neben `CONTRIBUTING.md` und `SECURITY.md` mindestens die beiden
Issue-Templates. Weitere Community-Dateien (CODE_OF_CONDUCT, SUPPORT) sind
zulässig, wenn sie einen echten Zweck haben.
