# Änderungsbericht 2026-12-19 – Workspace-Konsolidierung

## Merges
- Alle lokalen Branches nach `main` gemergt (flz_permission_matrix,
  flzrecruitment, filzmann-ai-harness). Konflikte in Code/Doku zugunsten
  der Sicherheitsfixes bzw. durch inhaltliche Vereinigung aufgelöst.
- Bewusst nicht gemergt (unzusammenhängende Historien):
  `flz_data_protection:bootstrap-main` (verwaister Bootstrap-Commit, obsolet),
  `filzmann-ai-evidence:teamcloud-v2` (separate Evidence-Epoche).

## Aufgelöste Dokument-Widersprüche
- Governance: Klarstellung in `parent-governance-contract.md` und allen
  23 App-AGENTS.md (byte-identischer Block): „Kein PROD" bezieht sich auf
  die Workspace-Entwicklungsphase; Store-Apps sind gemäß ADR 0005 Production.
- Veraltete `localbase`-Verweise (als aktiv) ersetzt durch
  flz_shared/flz_organization/OrgSuite in brtop, brstunden, flzplaner,
  flzrecruitment, flzbqplanung, flz_akut, orgsuite, flz_organization.
- App-ID/Slug korrigiert: `flzroom` → `flzrooms` (Parent-docs, staging),
  `adplaner` → `flzplaner` (brtop, brstunden), `docker-compose.flzrooms.yaml`
  (workspace.md), fehlende Repos `flz_organization/`/`flzibf/` im
  workspace.md-Baum ergänzt.
- Verweis korrigiert: AGENTS.md → Entwicklungsphasenregel liegt kanonisch in
  `parent-governance-contract.md`.
- ADR 0001/0002: datierte Klarstellungen zum Store-Status bzw. LocalBase-Retirement.
- Straffung: 11 veraltete `verify-nextcloud-future-compatibility`-Skill-Kopien
  synchronisiert; doppelte `## Unreleased`-Header in 7 CHANGELOGs entfernt;
  doppelte Bedienungsbeständigkeit-Abschnitte in flzrecruitment entfernt.

## Evidence
- `filzmann-ai-evidence`: 8 v2-Evidenz-JSONs aus `teamcloud-v2` per
  Datei-Übernahme in `main` eingefügt; Branch lokal gelöscht. Historien
  bleiben getrennt (kein --allow-unrelated-histories-Merge).

## Offene, freigegebene Aufgaben (nächster Lauf, je App TDD)
- CSV-Export in flzroom, flzplaner, flzurlaub, flz_kapazitaet auf
  Formel-Neutralisierung + leeres Escapezeichen angleichen (SEC-02/03).
- flz_prognose: eigenen StandaloneNavigationListener auf flz_shared-Vendor-Modul
  migrieren.
- flz_kapazitaet: CSV-Export-Route + erzwingenden Test entfernen (KAP-24).
- Retention-Defaults auf 180 Tage vereinheitlichen (flz_kapazitaet 30,
  brsprechstundenbuch 365; flz_akut/flz_permission_matrix bereits 180),
  fachliche Begründung je App dokumentieren.
- localbase-Test-Stubs in flzrecruitment, flz_data_protection, flzbqplanung
  bereinigen.
