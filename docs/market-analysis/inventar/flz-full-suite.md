# Inventar: flz-full-suite

Analyse-/Abrufdatum: 2026-12-06 (UTC). Alle Pfadangaben relativ zu `/home/filzmann/projects/br-nextcloud-apps/`.

- **Repo/Stand:** Commit `9d474a2`, 2026-12-04, „docs(ui): Bedienungsregression als Abschnitt des Delivery-Gates"; Working Tree clean.
- **Identitaet:** Reines Produkt-/Delivery-Dokumentations-Repo „Filzmann Full Suite für Nextcloud“ — kein App-Code, keine appinfo/. Lizenz AGPL (`README.md`; `LICENSE`, `SECURITY.md`, `AGENTS.md`). Dateien: `README.md` + docs/{ARCHITECTURE,INSTALLATION,OPERATIONS,ACCEPTANCE,DELIVERY-GATE,LDAP-UNIVENTION}.md + `flz-full-suite/docs/HARDCODING-INVENTORY.json`.
- **Status:** Produkt-Marke/Delivery-Gate, kein Store-Release. „Der nächste Release Candidate bündelt die sechs lieferbaren Produkte mit OrgSuite, insgesamt sieben Apps. Erforderliche Kategorie-B-Provider wie `flz_organization` müssen zusätzlich vor Auslieferung über den geprüften Installationsvertrag nachgewiesen werden. … derzeit besteht deshalb keine neue Delivery-Freigabe“ (`README.md`). Store-Only-Production-Apps bleiben `flzrooms`/`flzcalendar`/`flzurlaub` (ADR 0005).

## Implementierter Funktionsumfang (Nachweis: Datei, Test)
- Produktkatalog/Doku: 7 gebündelte Apps — OrgSuite (Infrastruktur) + flzcalendar, flzplaner, flzurlaub, flzrooms, flzrecruitment, flz_akut (6 lieferbare Fachprodukte); flzbqplanung katalogisiert mit deaktivierten Bundle-Flags (`README.md`; `flz-full-suite/docs/ARCHITECTURE.md`).
- Bundle-Modell: jedes Produktbundle enthält OrgSuite + genau ein Fachprodukt; ab zwei aktiven Fachprodukten aktiviert der geprüfte Installer OrgSuite; Full-Suite-Bundle = 6 Fachprodukte + OrgSuite; Recruitment und Akutschichtvermittlung erhalten eigene Produktpakete (`README.md`; `flz-full-suite/docs/ARCHITECTURE.md`).
- Gemeinsame Verträge (Doku): Rollen/Bereiche/Teams/Hierarchie aus `flz_organization` (`FlzOrganizationDefinition`); optionale Integrationen über read-only Events / öffentliche V1-Capability-Verträge in flz_organization; Urlaubsquelle = flzurlaub, flzcalendar konsumiert read-only; Kalenderkontext/Feiertage read-only Jahresvertrag aus flz_organization (`flz-full-suite/docs/ARCHITECTURE.md`).
- Delivery-Gate: 4 Stufen — (1) lokale Pflichtprüfungen, (2) NC-Container, (3) authentifizierte HTTP-Smokes, (4) Rechtematrizen + Bedienungsregression; plus PHP-Abdeckung und TDD-Vertrag; Releaseentscheidung durch Simon (`flz-full-suite/docs/DELIVERY-GATE.md`).
- Artefakte: `flz-product-<app-id>-<release>.tar.gz`, Full-Suite-Bundle, Versionsmanifeste, SHA-256-Prüfsummen in GitHub-Releases; Installation über `install.sh`, nicht rohe App-Archive (`README.md`). Store-Candidates liegen im Parent unter `dist/` (Welle nc35-rc20261204-01, signiert nur die 4 Apps mit Zertifikat; Full-Suite-RC unsigned; kein Store-Upload) (`docs/change-report-2026-12-04.md`).
- Kein eigene Roadmap: „Dieses Delivery-Repository führt keine unabhängige systemweite Roadmap … maßgeblich sind der Root-Zukunftsplan und die App-Roadmaps“ (`README.md`).

## Getestet (Arten/Umfang)
- Gate-basiert: lokale Pflichtprüfung, Container-Prüfung, HTTP-Smokes, Rechtematrizen, Bedienungsregression (`flz-full-suite/docs/DELIVERY-GATE.md`); Abnahmeprotokoll `flz-full-suite/docs/ACCEPTANCE.md`; HARDCODING-INVENTORY.json maschinenlesbar. Konkrete Testläufe liegen in den App-Repos und im Parent (dist/*-evidence.json, docs/change-report-*.md).

## Freigegeben/Releases
- Keine versionierten Releases im Repo; Release-Artefakte werden in GitHub-Releases der App-Repos bzw. als dist-Wellen im Parent bereitgestellt (z. B. `nc35-rc20261204-01`, `nc35-rc20261205-01` Kandidaten). Store-Production: nur flzrooms/flzcalendar/flzurlaub (ADR 0005).

## Geplant (ROADMAP)
- Liegt ausschließlich im Parent `docs/zukunftsplan.md` (ZM-02…ZM-08 etc.); nächster RC muss openDesk-Boden NC 33 + Zielmajor enthalten, Runtime-Nachweise noch nicht vollständig → keine Delivery-Freigabe (`README.md`; `docs/zukunftsplan.md`).

## Unbekannt
- Zeitpunkt der nächsten Delivery-Freigabe; Store-Strategie der Suite als Ganzes (einzelne Apps statt Suite im Store, da der Store keine App-App-Abhängigkeiten kennt — ADR 0001 Store-Vertrag).

## Datenmodell (Tabellen)
- Keine — Doku-Repo. App-eigene Tabellen liegen in den Fachapps.

## Oeffentliche APIs/Vertraege
- Dokumentiert die plattformweiten V1-Verträge (flz_organization PublicApi V1, Privacy-V1/V2, PermissionProvider V1, SuiteMenuCapability) als Suite-Vertrag (`flz-full-suite/docs/ARCHITECTURE.md`); kein eigener Code-Vertrag.

## Berechtigungen
- Doku-Regel: „Navigation erteilt keine Rechte; schreibende und lesende Zugriffskontrollen werden serverseitig in den jeweiligen Apps durchgesetzt“ (`README.md`; `flz-full-suite/docs/ARCHITECTURE.md`); Rechtematrizen als Gate-Stufe 4.

## Datenschutz
- verweist auf Parent `docs/privacy-architecture.md` / `privacy-provider-guide.md` und app-lokale resources/privacy-processing.json; Suite selbst verarbeitet keine Daten.

## Cross-App-Integrationen
- Beschreibt das gesamte Integrationsgeflecht: orgsuite Navigation/Katalog, flz_organization als Kategorie-B-Provider (Pflicht vor Auslieferung), flz_data_protection als Privacy-Runtime, flz_permission_matrix als IKT/Datenschutz-Governance, flz_shared als Kategorie-A-Bundles in allen Apps.

## UI/Navigation
- Doku: gemeinsame FLZ-/BR-Navigation via OrgSuite; Standalone-Einstieg je Fachapp (`flz-full-suite/docs/ARCHITECTURE.md`).

## Portierbarkeit (Plattformabhaengigkeit)
- Zielkorridor NC 33–35 (openDesk-Boden NC 33 + benannte Zielmajor), PHP ≥ 8.3 (`README.md`); LDAP/Univention-Betriebsvertrag (`flz-full-suite/docs/LDAP-UNIVENTION.md`).

## Umfang (LOC, Klassen, Tests)
- Reine Doku: 10 Dateien (README, AGENTS, SECURITY + 7 docs + 1 JSON). Kein Code, keine Tests im Repo.

## Einschaetzung: Reife, Kernwert, USPs laut Doku, Luecken/Komplexitaet
- Reife: Delivery-Gate etabliert (4 Stufen + Bedienungsregression), aber keine aktuelle Delivery-Freigabe (Runtime-Nachweise NC 33/Zielmajor fehlen).
- Kernwert: vermarktbares Gesamtpaket „sieben Apps unter einer Navigation und Organisationskonfiguration“, Fachapps einzeln verkauf-/installierbar; OrgSuite als mitgelieferte Infrastruktur.
- USPs laut Doku: geprüfter Installer (OrgSuite-Aktivierung ab 2 Produkten), SHA-256/Versionsmanifeste, install.sh statt roher Archive, fehlende Integrationspartner führen zu dokumentiertem Standalone-Weg statt Installationsfehler.
- Luecken: Kategorie-B-Provider (flz_organization) müssen zusätzlich über geprüften Installationsvertrag nachgewiesen werden; Full-Suite-RC unsigned (18 Zertifikate nötig); Store-Upload steht aus; Pilots (flz_dpa/flz_prognose/flz_berichte) nicht Teil der Suite.
