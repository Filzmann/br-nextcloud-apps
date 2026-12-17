# ADR 0005: Im App Store veröffentlichte Apps sind Production — Breaking Changes ausgeschlossen

- Status: angenommen
- Entscheidung: 2026-12-01
- Geltungsbereich: alle von Simon verantworteten Nextcloud-Apps mit freigegebenem Release im offiziellen Nextcloud App Store — aktuell `flzrooms`, `flzcalendar`, `flzurlaub`

## Kontext

Seit 2026-11-30 sind `flzrooms` (0.13.1), `flzcalendar` (0.15.0) und `flzurlaub`
(0.7.0) im offiziellen Nextcloud App Store freigegeben; seit 2026-12-01 folgen die
Patch-Releases 0.13.2 / 0.15.1 / 0.7.1. Produktive Instanzen (z. B.
teamcloud.simonbeyer.de) installieren und aktualisieren diese Apps über den Store.
Eine nicht rückwärtskompatible Änderung würde produktive Daten, öffentliche Verträge,
Berechtigungen oder Installationen brechen — der Store kennt keine App-App-Abhängigkeiten
und verteilt Pakete sofort.

## Entscheidung

Jede App mit mindestens einem freigegebenen (nicht-nightly) Store-Release gilt als
**Production**. Für Production-Apps sind breaking changes ausgeschlossen:

- **Öffentliche API:** bestehende Routen, Request-Parameter, Antwortfelder und
  Statuscodes bleiben unverändert; Erweiterungen nur additiv.
- **Cross-App-Verträge:** `PublicApi\V1`-Verträge (Events, Snapshots, Capabilities)
  bleiben kompatibel. Erweiterungen sind additiv und versioniert; Consumer müssen
  weiterhin mit fehlenden oder älteren Providern fail-closed arbeiten
  (Provider-Missing-Guards, siehe ADR-Umsetzung 2026-12-01).
- **Datenbank:** nur additive, idempotente Migrationen (neue Tabellen, Spalten,
  Indizes). Drops, Renames oder semantische Änderungen bestehender Strukturen sind
  unzulässig ohne Expand–Migrate/Backfill–Contract gemäß `docs/architecture.md`
  und ausdrückliche Freigabe.
- **Berechtigungsmodell:** bestehende Rechte und deren Semantik bleiben erhalten;
  Abschwächungen sind unzulässig, Erweiterungen nur additiv und documented.
- **Store-Metadaten:** `max-version` wird nur nach bestandener Kompatibilitätsprüfung
  (Skill `verify-nextcloud-future-compatibility`) angehoben; `min-version` wird nie
  automatisch angehoben. Der deklarierte Supportbereich darf nicht einseitig
  verkürzt werden.
- **Dateiformate, Exporte, l10n-Schlüssel:** bestehende Formate und Schlüssel bleiben
  kompatibel.

Erlaubt sind: Bugfixes, additive Features, nicht sichtbare interne Refactors und neue
optionale Provider-Integrationen (fail-closed, den Provider als optionalen Standalone-
Zustand behandeln).

**Versionierung:** PATCH für Fixes, MINOR für additive Features. MAJOR ist für
Production-Apps ausgeschlossen; ein MAJOR entfernt die App faktisch aus dem
Store-Produktionsstatus und bedarf einer ausdrücklichen, begründeten Entscheidung
von Simon.

Der Production-Status wird pro App durch Simon gesetzt und endet nur durch seine
ausdrückliche Entscheidung. Kanonische technisch prüfbare Quelle für freigegebene
Store-Releases ist die Store-API
(`https://apps.nextcloud.com/api/v1/apps.json`); dieser ADR nennt den aktuellen Stand.
Eine neu im Store freigegebene App ist ab ihrem ersten freigegebenen Release
automatisch Production.

## Folgen

- Jeder PR an einer Production-App begründet im PR-Text die Rückwärtskompatibilität
  (betroffene Verträge, Migrationen, API, Berechtigungen).
- Migrationen in Production-Apps folgen strikt dem Expand–Migrate/Backfill–Contract
  inklusive Bestandsdaten-Tests.
- Cross-App-Consumer von Production-Apps dürfen nicht auf breaking Contract-Änderungen
  angewiesen werden; Provider- und Consumer-Contract-Tests bleiben Pflicht.
- Interne Entwicklungsstände (dev/rc) sind von dieser Regel nicht betroffen, solange
  kein freigegebener Store-Release sie produktiv ausliefert; rc-Releases im Store
  (`isNightly` bzw. Pre-Release-Kanal) gelten als Production, sobald sie nicht mehr
  als Nightly markiert sind.
