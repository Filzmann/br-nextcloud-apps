# App-Handbuch-Vertrag (V1)

Jede im Workspace-Inventar registrierte App (`config/workspace-repositories.tsv`,
`kind=app`) exportiert beim Release ein PDF-Handbuch mit einfachen Erklärungen
für normale Nutzerinnen/Nutzer und für Administratorinnen/Administratoren.
Vor dem Release listet `scripts/check-app-manuals` je App die noch fehlenden
Screenshots und Textabschnitte auf. Alle Screenshots zeigen ausschließlich
synthetische Demo-Daten.

## Ablage im App-Repository

| Pfad | Inhalt |
| --- | --- |
| `<app>/docs/manual/HANDBUCH.md` | Handbuchquelle in Markdown, einfache Sprache |
| `<app>/docs/manual/screenshots/` | Screenshot-Dateien (nur synthetische Demo-Daten) |
| `<app>/docs/manual/screenshots.tsv` | Screenshot-Manifest (Pflichtspalten siehe unten) |

## Pflichtaufbau von `HANDBUCH.md`

- Eine H1-Überschrift mit dem App-Namen.
- Abschnitt `## Für Anwenderinnen und Anwender` mit mindestens einem
  eingebetteten Screenshot (Markdown-Bildverweis auf `screenshots/<datei>`)
  zu einem Manifest-Eintrag mit `zielgruppe=nutzer`.
- Abschnitt `## Für Administratorinnen und Administratoren` mit mindestens
  einem eingebetteten Screenshot zu einem Eintrag mit `zielgruppe=admin`.
- Ein Satz, der festhält, dass alle Screenshots ausschließlich synthetische
  Demo-Daten zeigen (Stichwort `synthetische Demo-Daten`).
- Jeder im Text referenzierte Screenshot (Pfad `screenshots/...`) muss
  existieren und im Manifest deklariert sein; jeder Manifest-Eintrag muss im
  Text referenziert werden und als Datei existieren.

## Screenshot-Manifest `screenshots.tsv`

Tab-getrennte Kopfzeile, exakt:

```
id	kategorie	zielgruppe	datei	beschreibung	synthetische_daten
```

- `id`: eindeutige Kennung des Screenshots.
- `kategorie`: fachliche Kategorie. Jede App deckt mindestens die
  Basiskategorien `hauptansicht` und `bedienung` (Nutzer) sowie `admin`
  (Administrator) ab; app-spezifische Kategorien sind zusätzlich erlaubt.
- `zielgruppe`: `nutzer` oder `admin`.
- `datei`: Pfad relativ zu `<app>/docs/manual/`, muss unter `screenshots/` liegen,
  darf kein `..` enthalten und muss eine Bilddatei sein
  (`png`, `jpg`, `jpeg`, `webp`). SVG ist bewusst nicht zugelassen: Der
  PDF-Export läuft über lualatex, das SVG ohne zusätzliches Paket nicht
  einbetten kann; das Release-Gate ist hier maßgeblich.
- `beschreibung`: für liefernde Personen verständlich, was der Screenshot
  zeigen muss (Ansichten, Bedienschritte, Einstellungen).
- `synthetische_daten`: muss `ja` sein. Screenshots mit realen oder
  realitätsnahen personenbezogenen Daten sind unzulässig.

## Release-Export des PDF

- `scripts/render-app-manual-pdf.sh` rendert `HANDBUCH.md` mit pandoc und
  lualatex (Template `scripts/assets/manual-template.tex`) nach
  `<app>/docs/manual/HANDBUCH.pdf`.
- Beide Release-Wege betten das PDF in das App-Archiv ein:
  - Filzmann-Full-Suite-/Produkt-Build:
    `scripts/build-flz-full-suite-release.sh` legt `<app>/docs/manual/HANDBUCH.pdf`
    in jedes App-Archiv und zusätzlich `manuals/<app>-handbuch.pdf` in das
    Release-Verzeichnis (in `SHA256SUMS` erfasst).
  - App-Store-Kandidat: `scripts/build-app-store-candidate.sh` legt
    `<app>/docs/manual/HANDBUCH.pdf` in das Kandidatenarchiv.
- `scripts/verify-flz-full-suite-delivery.sh` prüft je App die
  Vollständigkeit des Handbuchs und das Vorhandensein des PDF im Archiv.

## Vorab-Report vor dem Release

`scripts/check-app-manuals` (optional `--app <id>`, `--workspace <root>`)
scannt alle registrierten Apps und meldet je App: fehlende Handbuchquelle,
fehlende Abschnitte, fehlende Screenshot-Dateien und ungültige
Manifest-Einträge. Exit-Code 1 bei jeder Lücke oder Verletzung; die Release-
Gates rufen denselben Check je App auf und blockieren damit den Release, bis
alle Handbücher vollständig sind.

## Build-Voraussetzungen

Release-Maschinen brauchen `pandoc` und `lualatex` (TeX-Pakete `graphicx`,
`geometry`, `fancyhdr`, `longtable`; das Template verzichtet bewusst auf
`xcolor`/`booktabs`, damit minimale TeX-Installationen ausreichen).
