# BR Nextcloud Apps

Dieser Parent-Workspace koordiniert die lokale Nextcloud-Entwicklungsumgebung,
gemeinsame App-Verträge und die getrennt versionierten Nextcloud-App-
Repositories. Er enthält selbst keinen deploybaren App-Code.

## Einstieg

- Repository- und DDEV-Überblick: [`docs/workspace.md`](docs/workspace.md)
- App-übergreifende Architektur: [`docs/architecture.md`](docs/architecture.md)
- Kanonischer systemweiter Zukunftsplan für openDesk-/Nextcloud-
  Future-Readiness, Cross-App-Rollouts und Suite-Module:
  [`docs/zukunftsplan.md`](docs/zukunftsplan.md)
- Datenschutzarchitektur und schrittweiser Rollout:
  [`docs/privacy-architecture.md`](docs/privacy-architecture.md)
- Maschinenlesbares Root-Schema für app-eigene Processing-Metadaten:
  [`docs/contracts/privacy-processing-metadata.schema.json`](docs/contracts/privacy-processing-metadata.schema.json)
- App-Handbuch-Vertrag (PDF-Handbuch je App beim Release, Screenshots nur mit
  synthetischen Demo-Daten, Pre-Release-Report via `scripts/check-app-manuals`):
  [`docs/contracts/app-manual-v1.md`](docs/contracts/app-manual-v1.md)
- BSI-IT-Grundschutz-orientierte Security-Scope-, Threat- und Nachweismatrix:
  [`security-compliance/README.md`](security-compliance/README.md)
- Privater Meldeweg und Umgang mit Sicherheitsmeldungen:
  [`SECURITY.md`](SECURITY.md)
- Öffentlicher Leitfaden für Privacy-Provider:
  [`docs/privacy-provider-guide.md`](docs/privacy-provider-guide.md)
- Portfolioentscheidung zur Berechtigungsmatrix:
  [`ADR 0003`](docs/architecture-decisions/0003-permission-matrix-ikt-privacy-portfolio.md)
- Production-Status der Store-Apps — Breaking Changes ausgeschlossen:
  [`ADR 0005`](docs/architecture-decisions/0005-store-apps-in-production-no-breaking-changes.md)
- Verbindliche Codex-Grenzen: [`AGENTS.md`](AGENTS.md)
- Einheitliche App-Repository-Struktur:
  [`docs/app-repository-structure.md`](docs/app-repository-structure.md)
- [Lokaler Markdown- und Abnahme-Viewer](docs/workspace.md#lokaler-markdown--und-abnahme-viewer)
- Wiederholbare Arbeitsabläufe: [`.agents/skills/`](.agents/skills/)
- Kanonisches Repositoryinventar:
  [`config/workspace-repositories.tsv`](config/workspace-repositories.tsv)
- Offene, unverbindliche Learning Candidates:
  [`docs/learning-candidates.md`](docs/learning-candidates.md)

Abgeschlossene Planstände werden nicht als zweite Dokumentwahrheit gepflegt.
Ihr Nachweis liegt in Code, Tests, ADRs und der Git-Historie; offene Arbeit
steht ausschließlich im systemweiten Zukunftsplan oder in der zuständigen
App-Roadmap.

Normale App-Arbeit beginnt im Root des betroffenen App-Repositories. Dort
gelten die lokale `AGENTS.md` und die lokal mitgeführten Skills
`work-in-nextcloud-app` sowie `test-driven-change`.

## Schnelle Prüfungen

Je nach Umfang einen Einstieg wählen:

```bash
scripts/check-fast  # Parent
# oder einschließlich aller registrierten App-Tests:
scripts/check-full  # enthält check-fast bereits
```

`check-full` ist kein Releaseurteil. Das saubere Filzmann-Full-Suite-Delivery-Gate ist
`scripts/check-flz-full-suite-delivery` und wird nur für ausdrücklich beauftragte
Delivery-Arbeit verwendet.
