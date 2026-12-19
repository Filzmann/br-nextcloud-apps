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
- ~~CSV-Export in flzroom, flzplaner, flzurlaub, flz_kapazitaet auf
  Formel-Neutralisierung + leeres Escapezeichen angleichen (SEC-02/03).~~
  **Erledigt 2026-12-19:** flzroom/flzplaner/flzurlaub mit csvText +
  leerem Escape-Zeichen (TDD, Red–Green); flz_kapazitaet: CSV ganz entfernt,
  JSON-Export (Art. 20) bleibt (Simon-Entscheidung).
- ~~flz_prognose: eigenen StandaloneNavigationListener auf flz_shared-Vendor-Modul
  migrieren.~~ **Erledigt 2026-12-19** inkl. menu_apps-Fallback-Verhaltenstest.
- ~~flz_kapazitaet: CSV-Export-Route + erzwingenden Test entfernen (KAP-24).~~
  **Erledigt 2026-12-19** (Route auf `json` beschränkt, CSV-Code/-Test entfernt).
- ~~Retention-Defaults auf 180 Tage vereinheitlichen~~ **Erledigt 2026-12-19:**
  flz_kapazitaet 30→180, brsprechstundenbuch 365→180 (flz_akut/flz_permission_matrix
  bereits 180); Doku jeweils mitgeführt.
- ~~localbase-Test-Stubs in flzrecruitment, flz_data_protection, flzbqplanung
  bereinigen.~~ **Erledigt 2026-12-19:** durch neutrale Fremd-App (`other_app`)
  ersetzt; Suiten grün.

## Neue verbindliche Regel (2026-12-19, Simon-Entscheidung)
- Shared-Inventar-Regel: Vor jedem neuen Feature und jeder neuen App wird
  geprüft, ob `flz_shared` bereits ein passendes Element bereitstellt; gleiche
  Funktionen werden identisch und sparsam genau einmal in `flz_shared`
  umgesetzt, nicht pro App dupliziert. Kanonisch in Root `AGENTS.md` und
  `docs/architecture.md`, operativ im Skill `work-in-nextcloud-app`
  (Feature-Arbeit) und `create-nextcloud-app` (neue App); die bytegleichen
  lokalen Skill-Kopien aller 19 App-Repos wurden synchronisiert.
  `tests/check-codex-structure.sh` erzwingt die Regel mechanisch.

## Ausnahmen (2026-12-19, Simon-Entscheidungen)
- Fremde uncommittete Änderung an
  `flz_organization/.agents/skills/work-in-nextcloud-app/SKILL.md`
  (Template-Partials-Pflicht) bleibt uncommittet und unangetastet; als
  offener, unbestätigter Candidate in `docs/learning-candidates.md`
  gespiegelt.
- Lokale Dev-Artefakte unter `nextcloud-dev/` (`docker-compose.wp-sync-host.yaml`,
  `collect-cov.php`, `nc-event-resp.txt`) werden nicht committet und per
  `.gitignore` als lokale-only markiert.
