# SWOT und strategische Bewertung

Analysestand 2026-12-06. Stärken/Schwächen basieren auf `inventar/` (Code/Doku/Tests) und `produkte/` (Wettbewerbsvergleich); Chancen/Risiken auf `recherche/`. Bewertungen 1 (schwach) – 5 (stark) sind `[EIGENE-ANNAHME]` auf Basis der dort belegten Fakten. Maschinenlesbar: `data/swot.csv`.

## Bewertungsmatrix je Produkt

| Produkt | Reife | Marktattraktivität | Differenzierung | Wirtschaftlichkeit (3–5 J.) | Entwicklungsaufwand (nächste Stufe) | Wartungs-/Supportaufwand | Zukunftsfähigkeit |
| --- | --- | --- | --- | --- | --- | --- | --- |
| flzurlaub (Production) | 5 | 4 | 3 | 3 | 2 (nur additive, ADR 0005) | 3 | 4 |
| flzcalendar (Production) | 5 | 4 | 3 | 3 | 2 | 3 | 4 |
| flzrooms (Production) | 5 | 3 | 3 | 3 | 2 | 3 | 4 |
| brsprechstundenbuch (Production) | 4 | 3 | 4 | 2 | 3 | 3 | 4 |
| flzrecruitment (rc, Kandidat) | 4 | 4 | 4 | 3 | 3 | 4 | 4 |
| brstunden (Kandidat) | 3 | 3 | 4 | 2 | 3 | 2 | 4 |
| flzplaner (rc) | 4 | 4 | 3 | 3 | 4 | 4 | 4 |
| flz_akut (dev) | 2 | 3 | 3 | 2 | 4 | 4 | 3 |
| flz_kapazitaet (dev) | 2 | 3 | 3 | 2 | 3 | 3 | 3 |
| flzbqplanung (dev) | 2 | 3 | 3 | 1 | 4 | 3 | 3 |
| brtop (Prototyp) | 2 | 3 | 4 | 1 | 5 | 4 | 3 |
| flz_organization | 3 | 4 | 4 | 2 | 3 | 3 | 5 |
| flz_permission_matrix | 4 | 4 | 4 | 3 | 3 | 3 | 5 |
| flz_data_protection | 3 | 4 | 5 | 3 | 4 | 4 | 5 |
| orgsuite | 3 | 2 | 3 | 1 | 2 | 3 | 4 |
| flz_shared | 4 (intern) | 1 (extern) | 5 (intern) | 1 | 2 | 2 | 5 |
| Piloten (dpa/prognose/berichte) | 1 | 2 | 2 | 1 | 5 | 2 | 2 |
| Full Suite (Bundle) | 3 | 4 | 4 | 3 | 4 | 4 | 4 |

## SWOT je Produktgruppe

### 1. Planungs-Apps (flzcalendar, flzplaner, flzurlaub, flzrooms)

- **Stärken:** 3 davon Production im Store `[FACT]`; einziges echtes Export-Feature im Portfolio (flzcalendar ICS/CalDAV, export-only, SSRF-geschützt) `[FACT]`; zentrales Abwesenheitsmodell (genehmigt blockiert / geplant Hinweis / Discovery nur UIDs — keine Notizen) `[FACT]`; bidirektionale Konflikt-Events calendar↔planer `[FACT]`; auditierter Sekretariats-Fremdeingriff in flzrooms mit RiskScope + Notify-Queue + Retention V1/V2 `[FACT]`; im NC-Store nur Nischen-Apps mit 0 Bewertungen als Konkurrenz `[FACT apps.json]`.
- **Schwächen:** Export/Portabilität fehlt bei flzurlaub/flzrooms/flzplaner (Art. 20 DSGVO / EU Data Act ab 12.09.2027 wird das relevant) `[FACT Inventar + FACT Data Act]`; flzplaner noch nicht im Store; ROOM_BOOKING_WRITE ohne Consumer (geplante Direktbuchung ungenutzt) `[FACT]`; flzrooms RiskScope lokal `configuration_missing` → Fremdeingriff de facto inaktiv `[FACT produkte/flzroom.md]`.
- **Chancen:** M365-Preiserhöhung 1.7.2026 (Basic +16,7 %, F1 +33 %, F3 +25 %) und Shifts/Places in allen Plänen → Wechseldruck bei Frontline-Zielgruppen `[FACT]`; DSGVO-Sensibilität (88 % erschwert, 53 % bevorzugen DE-Anbieter) `[FACT Bitkom]`; openDesk/Bundesverwaltung als Kanal (NC 33 in openDesk v1.19.1) `[FACT]`; NC-Store-Lücke `[FACT]`.
- **Risiken:** M365/Google/Exchange-Features sind „gratis im Abo" `[FACT]`; SaaS mit EU-Hosting (deskbird 2,75 €/User/Monat, Flexopus ab 1,59 €/Ressource/Monat) `[FACT]`; BAG-Rechtsprechung zu Zeiterfassung erhöht Compliance-Druck allgemein — auch für uns (ArbZG-Prüfung fehlt in Excel-Konkurrenz, nicht bei uns) `[FACT]`; ADR 0005 friert APIs ein → Innovationstempo begrenzt.

### 2. BR-Apps (brtop, brsprechstundenbuch, brstunden)

- **Stärken:** brsprechstundenbuch Production mit entschiedener Rechtsgrundlage (Art. 6 I lit. c) + RetentionJob `[FACT]`; echte Marktlücken: keine dedizierte Sprechstunden-Doku / BR-Stundenerfassung bei >10 DE-Anbietern `[FACT Marktscan]`; BAG-Urteil: Beschäftigtendaten auf US-Servern unzulässig → On-Prem ist rechtlich motiviertes Differenzierungsmerkmal `[FACT]`; Sprechstundenbericht V1 → brtop als einziger fachlicher BR-Cross-App-Vertrag `[FACT]`.
- **Schwächen:** brtop nicht store-fähig (harte Deps) und 6 Verarbeitungen `PRIVACY-DECISION-REQUIRED` `[FACT]`; brstunden noch nicht im Store (PR #1544 offen) `[FACT]`; Nischenmarkt klein (~250 Tsd. Betriebe mit BR) `[FACT]`; kostenlose Gewerkschafts-Tools (ifb Betriebsrat360) setzen Preisdruck auf 0 `[FACT]`.
- **Chancen:** überarbeitete EWC-Richtlinie (EP 9.10.2025, Rat 27.10.2025, 2 Jahre Umsetzung) erhöht Dokumentationsbedarf in EU-Konzernen `[FACT]`; § 40 Abs. 2 BetrVG (AG trägt Kosten) ist vermarktbares Argument `[FACT]`; hybride Sitzungen/KI-Transkription sind mitbestimmungspflichtig (§ 87 I Nr. 6) — wir bleiben bewusst ohne KI `[EMPFEHLUNG]`.
- **Risiken:** SaaS-Spezialanbieter mit Funktionsvorsprung (Ersatzmitglieder-Nachladung, Fristen, Wahlen) `[FACT wettbewerber-betriebsrat.md]`; Rechtsunsicherheit bei Beschlussdokumenten (brtop selbst als „nicht rechtssicher" deklariert) → Haftungsfrage ungeklärt `[FACT README brtop]`.

### 3. Operative Apps (flzrecruitment, flzbqplanung, flz_akut, flz_kapazitaet)

- **Stärken:** flzrecruitment reifstes Repo (10,3 Tsd. LOC, 99 Tests, Store-Kandidat grün) mit On-Prem-USP (kein AVV), PDF-Inbox mit lokaler PDF.js + CycloneDX `[FACT]`; flz_akut dokumentierte Akutkette mit Audit `[FACT]`; flz_kapazitaet expliziter Excel-Ersatz mit Einwilligungs-Rechtsgrundlage `[FACT]`; ZM-07-Vertrag recruitment→BQ-Inbox `[FACT]`.
- **Schwächen:** keine davon im Store; flzbqplanung nicht releasefähig (PRIVACY.md) und nicht in Bundles `[FACT]`; flz_kapazitaet ohne CSV-Export (Portabilität) und ohne Produkt-Bundles `[FACT]`; WFM-SaaS ab 0,50 €/MA/Monat (Aplano) und M365 Shifts inkludiert → Preisdruck extrem `[FACT]`.
- **Chancen:** Pflege-Segment groß (32.054 Einrichtungen, 1,26 Mio Beschäftigte, 157 Engpassberufe) und digitalisierungsbedürftig `[FACT Destatis/BA]`; AI Act macht KI-Screening zum Hochrisiko (Pflichten ab 2.12.2027) → "keine KI" wird zum Compliance-Argument `[FACT]`; ATS-Markt gesättigt, aber On-Prem/DSGVO-Nische frei `[EIGENE-ANNAHME aus FACTs]`.
- **Risiken:** ATS-Markt Top-5 halten 29 %, >78 % der Großunternehmen mit ATS `[FREMD-SCHAETZUNG]`; Seminarverwaltungs-Software (Pflegecampus >11.000 Einrichtungen) etabliert `[FACT]`; Excel als kostenlose Baseline überall `[FACT]`.

### 4. Governance-/Plattform-Schicht (flz_organization, flz_permission_matrix, flz_data_protection, orgsuite, flz_shared)

- **Stärken:** echte USPs: kanonischer Privacy-Vertrag V1/V2 mit Contract-Test-Kits und „kein Daten-Fallback" (ADR 0002) `[FACT]`; read-only Berechtigungsmatrix mit UNKNOWN-statt-Vermutung + DP-10-Schreibvertrag (DSB-only, CSRF, Audit) `[FACT]`; AdminAccess ≤24 h zentral in flz_shared (ADR 0004) `[FACT]`; NC-Store-Nische Permission-Audit nur schwach besetzt `[FACT]`; DSGVO-Compliance-Markt wächst (Privacy global CAGR 23–30 %) `[FREMD-SCHAETZUNG]`; DSGVO-Bußgelder DE 2025: 46,9 Mio € in 249 Verfahren `[FACT]`.
- **Schwächen:** alles dev/Store-Kandidaten (keine Production außer über Fachapps) `[FACT]`; ADR-0002-Governance (Maintainer-Kreis, min. NC-Version) offen `[FACT zukunftsplan]`; orgsuite als Einzelprodukt wertlos (Hub ohne Apps) `[EIGENE-ANNAHME]`; Monetarisierung bei AGPL nur über Support `[FACT Store-Regeln]`.
- **Chancen:** öffentlicher Sektor: § 58 VgV Souveränitäts-Kriterium seit 1.7.2026, EVB-IT neu März 2026, BSI C5:2026, Deutsche Verwaltungscloud, openDesk-Partnerprogramm `[FACT]` — Compliance-Apps sind dort gefragte Bausteine; KMU-DSGVO-Tools 2.000–12.000 €/Jahr zeigen Zahlungsbereitschaft `[FREMD-SCHAETZUNG]`.
- **Risiken:** DSMS-Markt (heyData ab 59 €/Monat, 2b Advice, OneTrust Enterprise) ist dicht besetzt `[FACT]`; OSS-Konkurrenz (verinice, eramba, SimpleRisk, Keycloak) kostenlos `[FACT]`; ohne Store-Release und Delivery-Freigabe keine Vermarktung möglich `[FACT flz-full-suite Inventar]`.

### 5. Portfolio gesamt (SWOT)

- **Stärken:** 4 Production-Apps im Store `[FACT]`; kohärente Architektur (Kategorie A/B/C nach ADR 0001, fail-closed V1-Verträge, Privacy-Provider-Konzept) — schwer kopierbar `[FACT Inventare]`; AGPL + On-Prem = rechtlich belastbares Souveränitätsversprechen `[FACT + BAG-Rechtsprechung]`; 76.485 LOC PHP in lib/ + 612 Testklassen mit umfangreicher Test-/Contract-Abdeckung `[FACT gemessen 2026-12-06]`.
- **Schwächen:** begrenzte Ressourcen (1 Entwickler) vs. 18 Apps + 3 Piloten + Plattform → Wartungslast hoch `[EIGENE-ANNAHME aus Repo-Umfang]`; kein Erlösmodell über Store (gratis, keine Provision) `[FACT]`; Export/Portabilität lückenhaft `[FACT]`; mehrere `PRIVACY-DECISION-REQUIRED`-Punkte offen `[FACT Inventare]`; Store-Reichweite unbekannt (keine Download-Zahlen) `[UNBEKANNT]`.
- **Chancen:** EU-Regulierung (Data Act Switching ab 2027, DSGVO-Enforcement, § 58 VgV Souveränität, AI Act) spielt On-Prem/DSGVO-Anbietern zu `[FACT]`; M365-Preiserhöhung 1.7.2026 `[FACT]`; openDesk/Bundesverwaltung `[FACT]`; NC-Store-Lücken in unseren Domänen `[FACT]`; BR-Nischen ohne Angebot `[FACT]`.
- **Risiken:** Plattform-Features (Shifts/Places/Bookings/Exchange/Google-Ressourcen) sind gratis im Abo `[FACT]`; SaaS-Preise ab 0,50 €/MA/Monat `[FACT]`; kostenlose OSS-Konkurrenz `[FACT]`; eigene Production-Pflichten (ADR 0005) verlangsamen 4 Apps; Zertifikats-PRs offen blockieren Store-Uploads `[FACT]`.

## Strategische Stoßrichtungen (abgeleitet)

1. **Fokus auf 3–4 Kernprodukte** (flzurlaub, flzcalendar, flzrooms, brsprechstundenbuch + flzrecruitment als nächstes) statt breiter Vermarktung aller 18 — Ressourcen sind der Engpass `[EMPFEHLUNG]`.
2. **Positionierung: „souveräne On-Prem-Alternative"** — nicht „billiger", sondern „DSGVO-konform ohne US-Cloud/AVV, portabel, mit auditierbarem Berechtigungsmodell" `[EMPFEHLUNG auf FACT-Basis]`.
3. **Suite verkaufen, Einzel-Apps im Store** — Bundle (tar.gz + install.sh + Delivery-Gate) für Organisationen, Store für Einzel-Apps `[EMPFEHLUNG aus eigener Architektur + Store-Regeln FACT]`.
4. **Compliance-Schicht als zweites Standbein** (flz_data_protection + flz_permission_matrix + flz_organization) — nach Store-Release und Governance-Klärung `[EMPFEHLUNG]`.
5. **Piloten und brtop nicht vermarkten**, Ressourcen sparen; flzbqplanung bis Privacy-Gates zurückstellen `[EMPFEHLUNG]`.

## Änderungshistorie

- 2026-12-06: Erstfassung.
