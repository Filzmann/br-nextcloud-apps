# Produktinventar — BR-/FLZ-Nextcloud-Portfolio

Analysestand 2026-12-06 (UTC). Maschinenlesbare Fassung: `data/produktinventar.csv`. Detailinventare mit Datei:Zeile-Nachweisen: inventar/*.md.

**Status-Legende:** `Production (Store)` = freigegebenes nicht-nightly Store-Release → ADR 0005 (keine Breaking Changes). `Store-Kandidat` = signiertes/fertiges Paket gebaut, Zertifikats-PR offen, Upload = menschliche Freigabe, noch nicht Production. `rc`/`dev` = nicht im Store. `Pilot` = nur Einstiegsseite. `Library` = kein Store-Produkt.

## Übersicht

| App-ID | Name | Version | Status | Store-Production | Kernfunktion | Suite-Rolle |
| --- | --- | --- | --- | --- | --- | --- |
| flzrooms | Filzmann Rooms | 0.13.4 | Production (Store seit 30.11.2026) | **ja** | Kollisionsfreie Raumbuchung | FLZ-Planung |
| flzcalendar | Filzmann Kalender | 0.15.5 | Production (Store seit 30.11.2026) | **ja** | Dienst-/Terminplanung + Export | FLZ-Planung |
| flzurlaub | Filzmann Urlaubsplanung | 0.8.2 | Production (Store seit 30.11.2026) | **ja** | Urlaubsplanung, zentrale Abwesenheitsquelle | FLZ-Planung |
| brsprechstundenbuch | Filzmann BR-Sprechstundenbuch | 0.2.0 im Store (0.2.1 in Arbeit) | Production (Store seit 04.12.2026) | **ja** | BR-Sprechstunden-Doku, Einzelfälle, Bericht V1 → brtop | BR-Suite |
| flzplaner | Wunschdienstplanung | 0.7.0-rc.3 | rc, nicht im Store | nein | Monatliche Wunschdienstpläne (ASN) | FLZ-Planung |
| flzrecruitment | Recruitment | 0.11.0-rc.20 | rc, Store-Kandidat grün (PR #1552 offen) | nein | ATS: Stellen/Bewerbungen/Interviews/PDF-Inbox | FLZ-operativ |
| brstunden | BR-Stunden | 0.4.4 | dev, Store-Kandidat gebaut (PR #1544 offen) | nein | BR-Stundenerfassung + PDF-Abrechnung | BR-Suite |
| flz_akut | Akutschichtvermittlung | 0.1.0-dev.1 | dev, Produkt-Bundles in dist/ | nein | Akutvermittlung ← flzplaner/flz_kapazitaet | FLZ-operativ |
| flz_kapazitaet | Kapazitätsmeldungen | 0.1.0-dev.3 | dev, Excel-Ersatz | nein | Kapazitätsmeldungen → flz_akut | FLZ-operativ |
| flzbqplanung | BQ-Planer | 0.5.0-dev.3 | dev, nicht releasefähig, nicht in Bundles | nein | Basisqualifizierungs-Planung ← flzrecruitment | FLZ-operativ |
| brtop | BR TOP-/Sitzungsverwaltung | 0.1.35 | dev-Prototyp, harte Deps (store-inkompatibel) | nein | Ladungen/TOPs/Protokoll/Beschlussdokumente | BR-Suite |
| flz_organization | Organisationsdienste | 0.1.0 | dev, Store-Kandidat (PR #1543 offen) | nein | Org-Snapshot/Feiertage/V1-Events (Config-only) | Plattform (Kat. B) |
| flz_permission_matrix | Berechtigungsmatrix | 0.3.0 | dev, Store-Kandidat | nein | Read-only Berechtigungsmatrix + DP-10-Schreibvertrag | Plattform/Governance |
| flz_data_protection | Datenschutz-Plattform | 0.1.5 | dev, pre-release | nein | Art.-15-Auskunft/Retention V1+V2 (ADR 0002) | Plattform/Privacy |
| orgsuite | Filzmann Hub | 0.4.0-rc.1 | rc | nein | Suite-Navigation/-Admin (keine Fachdaten) | Plattform/Infrastruktur |
| flz_shared | Shared Packages | 0.5.0 unreleased | Library | nein | Kategorie-A-Bundles (ADR 0001) | Plattform (Kat. A) |
| flz_dpa / flz_prognose / flz_berichte | Piloten ZM-02/03/05 | 0.1.0-dev.1 | Pilot (nur Seite) | nein | DPA-Fallsteuerung / Prognose / Berichte | Pilot |
| flz-full-suite | Full Suite | — | Doku-/Delivery-Repo, keine Delivery-Freigabe | nein | 7-App-Bundle + Delivery-Gate | Produkt/Delivery |

## Statusunterscheidung (implementiert / getestet / freigegeben / geplant / unbekannt)

- **Implementiert + getestet:** jeder App-Eintrag in `inventar/` nennt pro Feature Datei und Test. Portfolio-Umfang (18 App-Repos, gemessen 2026-12-06): **76.485 LOC PHP in lib/** (183.246 LOC PHP inkl. gebündelter vendor-Kopien), **30.814 LOC JS** (ohne vendor/node_modules), **612 Testklassen** (*Test.php) in 1.099 Dateien unter `tests/`; Security-/Privacy-Invarianten laut eigener Doku vollständig abgedeckt (Contract-Tests je V1-Vertrag). Store-Kandidaten-Artefakte (dist/*.tar.gz) sind laut docs/store-readiness.md/Change-Reports dokumentiert, liegen aber nicht in den Checkouts.
- **Freigegeben (Store/Production):** nur die 4 oben markierten Apps (ADR 0005 + CHANGELOG + apps.nextcloud.com, Abruf 2026-12-06).
- **Geplant:** ausschließlich in den app-lokalen `ROADMAP.md` und im systemweiten `docs/zukunftsplan.md` (ZM-02/03/05, DP-09/DP-10, RR-01) — nicht doppelt gepflegt.
- **Unbekannt:** z. B. Store-Download-Zahlen (API liefert keine), amtliche Marktvolumina einzelner Nischen, Funktionsumfang von Wettbewerbern ohne öffentliche Doku — jeweils `[UNBEKANNT]` in den Recherche-Dateien.

## Abhängigkeiten und app-übergreifende Integrationen (aus inventar/_*-uebersicht.md)

- **Keine harten App-Abhängigkeiten** bei allen store-fähigen Apps (Store kennt keine App-App-Abhängigkeiten, ADR 0005) — `brtop` ist die Ausnahme (harte Deps `calendar`, `flz_permission_matrix`, `orgsuite`).
- **Öffentliche V1-Verträge (fail-closed, `docs/public-v1-contract-inventory.md`):** flz_organization (Org-Snapshot, Feiertage, Absence/ScheduleConflict/Capability-Events) → alle Fachapps; flzplaner `AcuteShiftCatalogProvider` → flz_akut/flz_organization; flz_kapazitaet `CapacityQueryEvent` → flz_akut; flzrecruitment `ApplicationHiredEvent` → flzbqplanung-Inbox (ZM-07, einseitig); brsprechstundenbuch `SprechstundenberichtService` → brtop; flz_permission_matrix `PermissionProvider`/`BrMembershipSnapshot` → BR-Apps; alle Fachapps → flz_data_protection (PersonalData/Processing/Retention V1, V2 DELETE); orgsuite `SuiteMenuCapability` → 14 Apps via flz_shared `SuiteNavigation`.
- **Gemeinsame Kategorie-A-Bibliothek:** `flz_shared` (php-runtime inkl. AdminAccess nach ADR 0004, browser-Module, gepinntes pdfjs), pro Consumer namespace-isoliert gebündelt mit Lock.

## Änderungshistorie

- 2026-12-06: Erstfassung (Analyseauftrag), Repo-Stände siehe CSV.
