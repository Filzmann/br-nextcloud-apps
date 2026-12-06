# Priorisierte Handlungsempfehlungen und strategische Roadmap

Analysestand 2026-12-06. Alle Empfehlungen sind `[EMPFEHLUNG]` auf Basis der in `inventar/`, `recherche/` und `produkte/` belegten Fakten. Sie verändern keine bestehende Roadmap/ADR — Umsetzung bedarf der üblichen Freigaben (siehe AGENTS.md Stop-Regeln). Rechts-/Datenschutz-/Haftungsfragen am Ende sind Gate, nicht Fußnote.

## 1. Vermarktungsreihenfolge (Go-to-Market)

| Priorität | Produkt(e) | Aktion | Begründung (belegt) |
| --- | --- | --- | --- |
| P0 | flzurlaub, flzcalendar, flzrooms, brsprechstundenbuch | Aktiv vermarkten (Store-Präsenz nutzen, Hosting-Partner, Positionierung „souveräne On-Prem-Alternative") | bereits Production `[FACT ADR 0005 + Store]`; NC-Store-Lücke in den Domänen `[FACT apps.json]`; DSGVO-Kaufdruck `[FACT Bitkom]` |
| P0 | Lücken vor Vermarktung schließen | flzurlaub/flzrooms: Export/Portabilität (Art. 20, Data Act); flzrooms: RiskScope konfigurieren; flzplaner: Store-RC + PDF-Export | `[FACT Inventare]` + `[FACT Data Act]` |
| P1 | flzrecruitment | Zertifikats-PR #1552 schließen, Store-Release, dann Einzelprodukt + Bundle | reifstes Repo, Kandidat grün `[FACT]`; On-Prem-ATS-Nische `[EIGENE-ANNAHME aus FACTs]` |
| P1 | brstunden | Zertifikats-PR #1544 schließen, Store-Release | Nischenlücke BR-Stunden `[FACT Marktscan]`; BAG-Relevanz `[FACT]` |
| P1 | flzplaner | Zum Store-RC weiterentwickeln — aber nur als Suite-Teil positionieren | Konflikt-Events mit calendar/urlaub sind der Mehrwert `[FACT]` |
| P2 | Full Suite (7 Apps) | Bundle vermarkten sobald Delivery-Gate grün (Store-Uploads, NC-33-Runtime-Nachweise) | `[FACT flz-full-suite Inventar]`; Store kennt keine App-Deps → Bundle als tar.gz `[FACT]` |
| P2 | flz_organization + flz_permission_matrix + flz_data_protection | Store-Uploads (PR #1543), dann Compliance-Bundle für Behörden/KMU | DSGVO-Markt wächst, NC-Store-Nische schwach besetzt, § 58 VgV Souveränität `[FACT]`; Governance-Klärung ADR 0002 vorher `[FACT zukunftsplan]` |
| P3 | flz_akut, flz_kapazitaet | Nur als Suite-/Bundle-Komponenten weiterentwickeln, nicht einzeln | Wert nur über V1-Kopplung `[FACT]`; WFM-Preisdruck `[FACT]` |
| zurückstellen | flzbqplanung | bis Privacy-Gates (PRIVACY.md) gelöst und Bundles aktiviert | `[FACT]` |
| zurückstellen | brtop als Store-Produkt | harte Deps auf optional/fail-closed umbauen, Rechtsgrundlagen klären, dann Suite-Teil | `[FACT Inventar]` |
| zurückstellen | flz_dpa, flz_prognose, flz_berichte | keine Vermarktung; erst fachliche Entscheidungen (ZM-02/03/05) | Piloten, nur Einstiegsseiten `[FACT]` |

## 2. Einzelprodukt vs. Bundle vs. Suite

- **Einzelprodukt (Store):** flzurlaub, flzcalendar, flzrooms, brsprechstundenbuch (schon da), demnächst flzrecruitment, brstunden, flzplaner — jede App ist standalone lauffähig (fail-closed) `[FACT]`.
- **Bundle/Suite:** Full Suite (orgsuite + 6 Produkte) als tar.gz mit install.sh + Delivery-Gate `[FACT]`; zusätzlich Compliance-Bundle (organization + permission_matrix + data_protection) für Behörden `[EMPFEHLUNG]`.
- **Nie als Einzelprodukt:** orgsuite (Hub), flz_shared (Bibliothek), flz_akut/flz_kapazitaet (nur mit Consumern wertvoll), Piloten `[EMPFEHLUNG]`.

## 3. Nextcloud-exklusiv?

**Ja, für alle Fachapps** (siehe `nextcloud-vs-standalone.md`): Portierbarkeit der Codebasis ist gering (OCP, eigene Tabellen, NC 33–35), der Marktvorteil entsteht gerade aus der NC-Integration (Datenhoheit im eigenen NC). Ausnahme: flzrecruitment und langfristig flz_permission_matrix könnten einen portablen Fachkern vertragen — erst nach Nachweis eines Nicht-NC-Marktes mit Budget `[EMPFEHLUNG]`. Statt Standalone-Entwicklung: **Export/Portabilität** ausbauen (Data Act/Art. 20) `[EMPFEHLUNG auf FACT-Basis]`.

## 4. Positionierung gegenüber Wettbewerbern

- Gegen M365/Google/Exchange/Excel: nicht über Funktionsliste, sondern über **Datenhoheit ohne AVV mit US-Cloud, BAG-konforme Verarbeitung, auditierbare Berechtigungen, Portabilität** `[FACT BAG + Bitkom + Store-Regeln]`; M365-Preiserhöhung 1.7.2026 und Souveränitäts-Kriterium § 58 VgV sind unsere Fenster `[FACT]`.
- Gegen BR-SaaS (BRbase 25–40 €/Mitgl./Monat, humbee 49,70 €/User/Monat) und kostenlose Gewerkschafts-Tools: **Nischen mit echter Lücke** (Sprechstunden-Doku, BR-Stunden) + On-Prem `[FACT Marktscan]`; Preisdruck durch Gratis-Tools → Monetarisierung über Support/Hosting, nicht Lizenz `[EMPFEHLUNG]`.
- Gegen WFM-SaaS (Aplano ab 0,50 €/MA/Monat): nur im Suite-Kontext (Konflikt-Events, Abwesenheitsquelle) und im Pflege-Segment mit DSGVO-Argument konkurrenzfähig `[FACT + EIGENE-ANNAHME]`.
- Gegen DSMS/GRC-SaaS (heyData ab 59 €/Monat, OneTrust Enterprise): **Provider-Vertrag mit „kein Fallback" + Permission-Matrix + AdminAccess-Audit** als Paket; Ziel Behörden/KMU mit Souveränitätsanforderung `[FACT + EMPFEHLUNG]`.
- **Bewusst nicht positionieren:** KI-Features (AI Act Hochrisiko Anhang III Nr. 4 ab 2.12.2027; § 87 I Nr. 6 BetrVG) `[FACT]`; Desk-Sharing/Analytics; allgemeine Zeiterfassung; BR-Wahlsoftware `[EMPFEHLUNG aus wettbewerber-Analysen]`.

## 5. Strategische Roadmap (Zeithorizont 3–5 Jahre, ressourcenbewusst)

1. **H1 (kurzfristig):** Store-Uploads der fertigen Kandidaten (Zertifikats-PRs #1543/#1544/#1552 + weitere) nach Freigabe; Export-Lücken schließen (flzurlaub, flzrooms, flzplaner PDF); RiskScope konfigurieren; Vertriebsmaterial „Souveränität" (DSGVO/AVV-Muster, BAG-Argument, Data-Act-Portabilität).
2. **H2 (mittelfristig):** Full-Suite-Delivery-Gate grün (NC-33-Runtime-Nachweise, Handbücher RR-01), Bundle-Vertrieb über Hosting-Partner (Hetzner/IONOS-Pauschalen als Preispunkt `[FACT]`); Compliance-Bundle nach ADR-0002-Governance; openDesk-Partner-Kanal prüfen (NC 33 kompatibel `[FACT]`).
3. **H3 (langfristig):** Compliance-Schicht als eigenständiges Produkt (DSGVO-Auskunft + Berechtigungsmatrix) im Behörden-/KMU-Markt; flzrecruitment ggf. mit portablem Kern (Option C) wenn Nicht-NC-Markt nachgewiesen; Piloten nach ZM-Entscheidungen.

## 6. Offene Gates vor Vermarktung (müssen geklärt werden — nicht technisch defaultbar)

- **Rechtsgrundlagen/Datenschutz:** mehrere Apps mit `PRIVACY-DECISION-REQUIRED` (brtop 6 Verarbeitungen, brstunden 4, flz_kapazitaet Backup/Restore) `[FACT Inventare]`; AVV-Muster für Hosting-Partner; Art.-15-Auskunft über flz_data_protection erst nach Store-Release + Governance (ADR 0002 offen) `[FACT]`.
- **Haftung:** brtop erzeugt Beschlussdokumente — „nicht rechtssicher" laut eigener Doku `[FACT README]`; Haftungsausschluss/Rechtsprüfung vor öffentlicher Vermarktung klären. DSGVO-Auskunft-Plattform (flz_data_protection): Haftung für Vollständigkeit der Provider-Auskünfte.
- **Lizenz/Nutzungsrechte:** AGPL-Pflicht im Store `[FACT]`; pdfjs gebündelt (pinned, CycloneDX bei flzrecruitment) — Lizenzinventare je App prüfen; Rebrand brsprechstundenbuch 0.2.1 uncommitted `[FACT]`.
- **Store-Compliance:** Zertifikate für alle Kandidaten (PRs offen) `[FACT]`; un angekündigte Security-Audits möglich `[FACT Store-Doku]`; ADR 0005 Production-Pflichten ab erstem Store-Release.
- **Ressourcen:** 18 Apps + 3 Piloten + Plattform bei begrenzter Entwicklungskapazität — Priorisierung oben ist notwendig, nicht optional `[EIGENE-ANNAHME aus Umfang]`.

## Umsetzungsstand 2026-12-06 (Sonderlauf „Roadmap-Aktionen")

Die aus dieser Analyse abgeleiteten Aktionen wurden als Abschnitt `## Marktanalyse 2026-12-06` mit `MKT-<APP>-NN`-Einträgen (Status offen/zurückgestellt, Gate Freigabe Simon) an das Ende der `ROADMAP.md` aller 18 App-Repos angehängt — rein additiv, verifiziert per `git diff --stat` (je Repo nur ROADMAP.md, 0 Deletions), keine Commits:

| Repo | Einträge |
| --- | --- |
| flzurlaub | MKT-URL-01 Export/Portabilität (Art. 20/Data Act), -02 Vermarktung/Handbuch (RR-01), -03 Retention-V2 nach DP-09 (zurückgestellt) |
| flzcalendar | MKT-CAL-01 Export als Portabilitäts-USP dokumentieren, -02 ROOM-Consumer (Direktbuchung, Cross-App), -03 Vermarktung Production-App |
| flzroom | MKT-ROOM-01 RiskScope konfigurieren (Fremdeingriff aktiv), -02 Export Buchungsdaten, -03 ROOM_BOOKING_WRITE-Consumer (Cross-App) |
| brsprechstundenbuch | MKT-BSB-01 uncommitted Rebrand 0.2.1 klären, -02 Vermarktung Nische + V1-Vertrag ins Handbuch |
| brstunden | MKT-BRS-01 PR #1544 mergen + Store-Upload, -02 Nischenpositionierung BR-Stunden (BAG) |
| flzrecruitment | MKT-REC-01 PR #1552 mergen + Store-Release, -02 „bewusst ohne KI" dokumentieren (AI Act Anh. III Nr. 4), -03 On-Prem/DSGVO-Positionierung |
| flzplaner | MKT-PLAN-01 Store-RC als Suite-Teil, -02 PDF-Export + maschinenlesbarer Export |
| flz_akut | MKT-AKUT-01 dirty Worktree (25 Dateien) klären, -02 Store-Readiness + DB-Rollback-Test, -03 nur Bundle-Komponente (zurückgestellt) |
| flz_kapazitaet | MKT-KAP-01 Export re-evaluieren (Data Act), -02 Produkt-Bundles nach flz_akut, -03 Backup/Restore-PRIVACY-DECISION-REQUIRED |
| flzbqplanung | MKT-BQ-01 zurückgestellt bis PRIVACY-Gates, -02 ZM-07-Inbox dokumentieren |
| brtop | MKT-BRTOP-01 harte Deps → optional fail-closed, -02 6 PRIVACY-DECISION-REQUIRED klären, -03 Haftung Beschlussdokumente |
| flz_organization | MKT-ORG-01 PR #1543 mergen + Store-Upload, -02 Suite-Pflicht-Provider (FR-02) |
| flz_permission_matrix | MKT-PM-01 dirty Worktree (36 Dateien) klären, -02 Store-Upload + Compliance-Bundle, -03 DP-10/BPM-WRITE-UI |
| flz_data_protection | MKT-DP-01 ADR-0002-Governance klären, -02 Store-Release + Retention-V2 + Art.-15-Haftung, -03 Produktgrenze kein VVT/DSFA/Incident |
| orgsuite | MKT-SUITE-01 Bundle-Infrastruktur (nie Einzelprodukt), -02 Katalog um Governance-Apps (gesonderter Auftrag) |
| flz_dpa | MKT-DPA-01 zurückgestellt bis ZM-02 |
| flz_prognose | MKT-PROG-01 zurückgestellt bis ZM-03 (Leitplanke: keine Scores/Prognosen) |
| flz_berichte | MKT-BER-01 zurückgestellt bis ZM-05; k≥5-Design als Vorgabe |

`flz_shared` (Library) und `flz-full-suite` (product-docs) besitzen keine `ROADMAP.md` — dort keine Eintragung; deren offene Punkte stehen in deren CHANGELOG/Doku bzw. im Parent-Zukunftsplan.

**Nachtrag 2026-12-06 (Sonderlauf „info.xml-Marketing“):** Alle 18 App-Repos erhielten die Marketing-Positionierung aus dieser Analyse in `appinfo/info.xml` + synchronisierten l10n-Katalogen: `summary` mit „DSGVO-konform, self-hosted auf Ihrem eigenen Nextcloud-Server“ (EN Pendant), `description` um Self-Hosted/On-Prem/AGPL-Absatz ergänzt plus Store-Hinweis (nur die 4 Store-Production-Apps) bzw. Suite-Hinweis (Nicht-Store-Apps); Namens-Präfix „Filzmann “ bei Nicht-Store-Apps; `website`/`bugs` ergänzt (brtop: Platzhalter `example.invalid` ersetzt — URL-Muster als Annahme). Unberührt: `id`, `version`, `licence`, `namespace`, `category`, `dependencies` (verifiziert per Diff). Dev-/Pilot-Apps behalten ihren ehrlichen Statushinweis. Verifiziert: alle info.xml well-formed, `php tests/run.php` + `node tests/run-js.mjs` grün in allen 18 Repos (L10nCatalogContractTest inklusive), nur erlaubte Dateien geändert, keine Commits.

Hinweis: `scripts/check-document-references` (Teil von `scripts/check-fast`) ist über `docs/market-analysis/` jetzt grün (app-relative Referenzen repo-qualifiziert); die verbleibende rote Referenz in `docs/change-report-2026-12-04.md` (Zeile 208: tests/localbase-organization-v1-contract.php) ist vorbestehend auf HEAD (localbase-Räumung bc78280) und wurde nicht angefasst.

## Änderungshistorie

- 2026-12-06: Erstfassung; danach Sonderlauf Roadmap-Aktionen in 18 App-Repos (siehe oben).
