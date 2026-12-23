# Änderungsbericht 2026-12-23 – Evaluierung der Learning Candidates

## Anlass
Evaluierung der fuenf offenen Learning Candidates aus der wordpress.org-
Review-Runde 2026-12 (tagore-plugins) gemaess Skill `evaluate-learning-candidate`.

## Entscheidungen

### Freigegeben und umgesetzt
- **App-ID ist persistent und wird nie umbenannt** — aufgenommen in
  `docs/app-repository-structure.md` (Eintrag `appinfo/info.xml`): Die App-ID
  ist der persistenteste Identifier; ein Rename ist ein Breaking Change
  (ADR 0005) und bedarf eines dokumentierten Migrationspfads mit
  ausdruecklicher Freigabe.
- **Request-Daten duerfen nie ein bereits persistiertes Objekt mutieren** —
  aufgenommen im Root `AGENTS.md` (Sicherheitsvertrag): nur neue, aus
  Requestdaten erzeugte und validierte DTOs werden gespeichert; Allow/Deny-
  Testpflicht bei entsprechender Gefahr.
- **`@NoCSRFRequired`/`@NoAdminRequired` nur mit dokumentierter Begruendung** —
  aufgenommen im Root `AGENTS.md` (Sicherheitsvertrag): serverseitige
  Berechtigungspruefung auf jedem schreibenden Pfad; externe Sync-Endpunkte
  mit signierten Requests und datenspar                            samen Logs.

### Als Task erfasst und umgesetzt (kein dauerhaftes Learning)
- **`check-app-store-review` erweitert** um Stufe 0: inhaltsbasierter
  Secret-/Credential-Scan ueber alle getrackten Dateien des App-Repos
  (private Schluessel, hartkodierte Zugangsdaten mit Platzhalter-Ausnahmen)
  sowie App-Signing-Check (`appinfo/certificate.json` gueltig falls
  vorhanden). Als Pflichtstufe in der Komponenten-CI verankert, da der
  bestehende Workflow `.github/workflows/app-store-review.yml` das Skript
  bereits pro App aufruft. Contract-Test `tests/check-app-store-review-contract.sh`
  um die neue Stufe erweitert; Positiv-/Negativ-Scan synthetisch verifiziert.

### Verworfen als Duplikat
- **Schema-/Config-Migrationen versioniert, idempotent, nicht destruktiv** —
  bereits vollstaendig abgedeckt durch AGENTS.md „Zustandsmodelle und
  Migrationen" (versioniert, idempotent, Roll-forward-/Rollbackgrenzen,
  Restbestand-Pruefung) und ADR 0005 („Migrationen nur additiv und
  idempotent").

## Geänderte Dateien
- `AGENTS.md` (Sicherheitsvertrag um zwei Regeln ergaenzt)
- `docs/app-repository-structure.md` (App-ID-Regel bei `info.xml`)
- `docs/learning-candidates.md` (Candidates entfernt, auf diesen Bericht verwiesen)
- `scripts/check-app-store-review` (Stufe 0: Secret-/Credential-Scan + Signing-Check)
- `tests/check-app-store-review-contract.sh` (Vertrag um Stufe 0 erweitert)
- `docs/change-report-2026-12-23.md` (dieser Bericht)

## Checks
- `tests/check-app-store-review-contract.sh`: OK
- `scripts/check-fast`: OK (Returncode 0)
- Secret-Scan-Stufe 0: synthetischer Positivfall (privater Schlüssel + zwei
  hartkodierte Credentials) schlaegt an, Platzhalter nicht.
