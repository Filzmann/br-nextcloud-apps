# Produktanalyse: flz_prognose („Personalbedarfsprognose")

Analysedatum: 2026-12-06 (UTC). Quellbasis: `inventar/_plattform-uebersicht.md` + `inventar/flz_prognose.md`; Recherche-Kürzel: **[RC-Q..]** = `recherche/wettbewerber-recruiting-bildung.md`, **[ECO-Q..]** = `recherche/nextcloud-oekosystem-openDesk.md`, **[STORE]** = `recherche/nextcloud-app-store-planung.md`. Markierungen übernommen.

## Steckbrief (aus inventar/flz_prognose.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `flz_prognose` / „Personalbedarfsprognose" | appinfo/info.xml |
| Version | `0.1.0-dev.1` (Pilot; CHANGELOG „Unreleased") | inventar „Status" |
| Status / Store | Pilot/dev für Vormerkung ZM-03 (beauftragt 28.11.2026); Store-Kandidat gebaut, nicht signierbar, **kein Upload**; **nur Einstiegsseite**, keine fachlichen Funktionen | inventar „Status"; README:3 |
| Lizenz | AGPL | `info.xml` |
| NC-Support | NC 33–35, PHP 8.3 | `info.xml` |
| LOC | lib/ **136 LOC PHP, 3 Klassen** (Application, PageController, StandaloneNavigationListener); js/ 501 LOC; Tests: 8 PHP + JS-Runner | inventar „Umfang" |
| Tabellen | **keine** („der Pilot legt keine Datenbankstruktur an") | README:17 |
| Deps | keine deklarierten; Consumer orgsuite `SuiteMenuCapability` via flz_shared `SuiteNavigation` 0.5.0 (Order 88); vendor/flz-shared + Browser-Bundle | inventar |

## Domäne, Zielgruppe, Kernproblem

- **Domäne (geplant, ZM-03):** Personalbedarfsprognose (Workforce Forecasting) innerhalb der eigenen Nextcloud — mit expliziter ethischer Leitplanke: **keine** Leistungs-/Vermittlungsscores, Rankings, Blacklists, Diagnosen, individuellen Ausfallprognosen oder automatischen Personalentscheidungen (`docs/zukunftsplan.md`, inventar).
- **Zielgruppe (geplant):** Personalabteilung/BR in Betrieben mit Schichtplanung (Portfolio-Kontext: Ergänzung zu flzplaner/flz_kapazitaet/flz_akut).
- **Kernproblem (geplant):** KMU brauchen eine grobe Bedarfsprognose aus vorhandenen Planungsdaten, ohne in Enterprise-WFM-Suiten (Quinyx, ATOSS) oder KI-gestützte individuellen Prognosen zu investieren. Marktseitig zerfällt Workforce Planning 2026 in WFM-Suiten mit KI-Demand-Forecasting (Quinyx: 15-Minuten-Intervalle, Gartner MQ Leader [RC-Q49/Q50][FACT/FREMD]; ATOSS: Bedarf aus Umsatz-/Maschinenauslastung, Cloud **und On-Prem** [RC-Q51/Q52/Q54]) und Headcount-Szenarioplanung (Deel, Orgvue, Visier [RC-Q47/Q48][FREMD-SCHAETZUNG]); reine Prognose-Software ohne Dienstplan ist im DACH-KMU-Segment kaum als eigenständiges Produkt mit öffentlichem Preis zu finden [RC §1.3][UNBEKANNT/EIGENE-ANNAHME]. KMU-Dienstplaner mit Preisen: Aplano 0,50–4,50 €/MA/Monat, Papershift Professional 9 €/MA + 39 €/Monat [RC-Q53][FACT/FREMD]. KI-CV-Screening/-Prognosen im HR-Kontext sind AI-Act-Hochrisiko (Anhang III Nr. 4, Pflichten ab 2.12.2027) [RC-Q18/Q19/Q20][FACT] — die eigene Leitplanke gegen individuelle Prognosen ist regulatorisch begründet.

## Implementierter Kernumfang (kurz, mit Nachweis)

- **Nur Pilot-Einstiegsseite** (`GET /`) + Standalone-Navigation Order 88 + l10n (inventar).
- Keine fachlichen Funktionen; keine Provider (begründet nicht anwendbar); Neubewertung vor Scopeerweiterung verbindlich (inventar).
- Getestet: 8 PHP-Struktur-/L10N-/Vertragstests + JS-Runner (inventar).

## Funktionsvergleichsmatrix

| Kriterium | flz_prognose (heute) | Quinyx (WFM + KI-Demand-Forecasting) | ATOSS (Enterprise-WFM, On-Prem) | KMU-Dienstplaner (Aplano, Papershift) | HR-Suiten (Personio, rexx) | Forecast-App im NC Store |
| --- | --- | --- | --- | --- | --- | --- |
| Fachlicher Umfang (Bedarfsprognose) | nein — nur Einstiegsseite [INV] | ja — Prognose bis 15-Minuten-Intervalle, KI-Assistent „Ava" [RC-Q49/Q50][HERSTELLERANGABE/FACT] | ja — Personalbedarf aus Umsatz-/Maschinenauslastung [RC-Q54][HERSTELLERANGABE] | teil — meist kein Kernfeature reine Prognose [RC-Q55][FREMD] | teil — Headcount-Reports, keine echte Prognose [HERSTELLERANGABE RC-Q2] | unbekannt — Keyword-Scan fand keine Forecast-App [STORE][UNBEKANNT] |
| Bedienbarkeit/Einrichtung | nein [INV] | ja — SaaS [RC-Q49] | ja [RC-Q51] | ja [RC-Q53] | ja | unbekannt |
| Rollen/Berechtigungen | nein implementiert [INV] | ja [HERSTELLERANGABE] | ja | ja | ja | unbekannt |
| Datenschutz/Datenhoheit | ja (by design) — Self-Hosted, Leitplanke gegen Scores/individuelle Prognosen [INV]; heute keine Daten | nein — SaaS [RC-Q49] | ja/teil — On-Prem verfügbar [RC-Q52][FACT] | nein — SaaS | nein — SaaS (EU-Server laut Anbieter [RC-Q31c][HERSTELLERANGABE]) | unbekannt |
| Integrationen/Schnittstellen | nein — nur orgsuite-Navigation [INV] | ja — WFM-Ökosystem [HERSTELLERANGABE] | ja — ERP-Konnektoren [HERSTELLERANGABE RC-Q54] | ja — Kalender/HR [HERSTELLERANGABE] | ja — HR-Suite-APIs [UNBEKANNT] | unbekannt |
| Automatisierung/Dokumenterzeugung | nein [INV] | ja — KI-Forecast [RC-Q50] | ja [RC-Q54] | teil [RC-Q55] | teil | unbekannt |
| Portabilität/Export | nein [INV] | Data Act ab 2027 [ECO-Q70][FACT] | ja (On-Prem) [RC-Q52] | Data Act | Data Act | unbekannt |
| Betrieb/Wartung | ja — keine Tabellen [INV] | ja — SaaS | ja — SaaS/On-Prem | ja — SaaS | ja — SaaS | unbekannt |
| Preismodell | ja — AGPL, Store kostenlos [ECO-Q16/Q17][FACT] | nein — Preise nicht öffentlich [RC-Q49][UNBEKANNT] | nein — auf Anfrage [RC-Q51][UNBEKANNT] | nein — Aplano 0,50–4,50 €/MA/Monat, Papershift 9 €/MA + 39 €/Monat [RC-Q53][FACT] | nein — Abo ~5–8 €/MA/Monat geschätzt [FREMD-SCHAETZUNG RC-Q31a] | unbekannt |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** Quinyx/ATOSS liefern echte, datengetriebene Prognosen mit Enterprise-Reifegrad (Gartner/IDC Leader [RC-Q49/Q50][FACT/FREMD]); ATOSS bietet On-Prem für Souveränitätsanforderungen [RC-Q52][FACT]. KMU-Dienstplaner haben öffentliche, niedrige Preise [RC-Q53][FACT].
- **Schlechter:** Alle SaaS-Lösungen verlagern Planungsdaten an externe Anbieter; KI-Prognosen auf Individualebene kollidieren mit AI Act Anhang III Nr. 4 (Hochrisiko ab 2.12.2027) [RC-Q18/Q19/Q20][FACT] — die eigene Leitplanke (keine individuellen Prognosen/Scorings) ist hier ein datenschutzrechtlich begründeter Vorteil, den SaaS-KMU-Tools nicht adressieren [EIGENE-ANNAHME auf Basis RC-Q18–Q20 + zukunftsplan.md:70-71].

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

- Heute **keine** im Markt — belegt ist nur die Design-Leitplanke (keine Scores/Rankings/individuellen Prognosen/automatischen Personalentscheidungen) [INV; zukunftsplan.md:70-71], die mit dem AI-Act-Hochrisiko-Status individueller HR-KI [RC-Q18/Q19][FACT] konform geht. Das ist ein potenzieller USP, solange er in Produktfunktionen umgesetzt wird.

## Was ist laengst Marktstandard (kein USP)?

- Demand Forecasting in WFM-Suiten (15-Minuten-Intervalle) [RC-Q50][FACT]; KI-Einsatz im Bewerbungs-/HR-Prozess bei 12 % der Unternehmen (Bitkom 28.09.2026) mit AI-Act-Hochrisikoklassifikation [RC-Q21/Q18][FACT]; Self-Hosting/AGPL kostenlos [ECO-Q16/Q17][FACT].

## Relevante fehlende Funktionen

- **Alles Fachliche:** Kennzahlen, Quelle, Zeitbezug, Mindestmengen, Fehlinterpretationsschutz (ZM-03, beauftragt 28.11.2026) [INV ROADMAP]; Produktgrenze, Owner, Daten, Rechte, Datenschutz, Runtimegrenze, Releaseweg [INV].
- Suite-Katalog-Aufnahme gesonderter Auftrag [INV].

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Keine Leistungs-/Vermittlungsscores, Rankings, Blacklists, Diagnosen, individuellen Ausfallprognosen oder automatischen Personalentscheidungen** — explizite produktweite Leitplanke (zukunftsplan.md:70-71); zudem AI-Act-Hochrisiko (Anhang III Nr. 4) für KI-gestützte individuelle Beschäftigtenscorings [RC-Q18/Q19][FACT] [INV].
- **Keine eigenständige Prognose-KI** gegen Quinyx/ATOSS — Enterprise-WFM-Markt gesättigt, Preise intransparent aber Enterprise-Budgets vorhanden [RC-Q49/Q51][UNBEKANNT]; stattdessen Anbindung an vorhandene Planungsdaten (flzplaner/flz_kapazitaet) read-only [EIGENE-ANNAHME auf Basis Portfolio-Struktur _plattform-uebersicht.md §2].

## Unnoetige Komplexitaet (aus Inventar)

- Minimal: 136 LOC + 501 LOC JS-Bundle-Setup für eine Einstiegsseite — der JS-Anteil (Bundle-Setup/l10n) ist relativ groß für den Funktionsstand; 8 Tests für 3 Klassen. Geringes absolutes Gewicht [INV].

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 1/5** — 0.1.0-dev.1, nur Einstiegsseite, keine fachlichen Entscheidungen getroffen [INV].
- **Marktattraktivität: 2/5** — Workforce Forecasting ist Enterprise-gesättigt (Quinyx/ATOSS, Preise unbekannt) [RC-Q49/Q51][UNBEKANNT]; reine Prognose-Software im DACH-KMU ohne Dienstplan kaum als Produkt mit öffentlichem Preis zu finden [RC §1.3][UNBEKANNT/EIGENE-ANNAHME] — Nische existiert, ist aber klein; NC Store ohne Forecast-App [STORE][UNBEKANNT]. WFM-Markt wächst (Segment Schichtplanung/WFM in marktgroessen-de-eu.md §5), aber der souverän-datenschutzkonforme KMU-Ansatz (keine individuellen Prognosen) ist die einzig erkennbare Differenzierung [EIGENE-ANNAHME auf Basis RC-Q18–Q20 + INV].

## Empfehlung

- **Zurueckstellen** (Pilot-Scaffold behalten; keine Vermarktung, kein Store-Ziel). Erst nach ZM-03-Entscheidungen (Kennzahlen, Quelle, Mindestmengen, Fehlinterpretationsschutz) und nur als **Nextcloud-exklusive Ergänzung** der Planungs-Apps (flzplaner/flz_kapazitaet read-only konsumieren), nie als standalone Enterprise-WFM-Konkurrent. Form später: Einzelprodukt im BR/FLZ-Suite-Kontext oder Bundle mit flzplaner — Entscheidung offen [INV]. Vorher: Leitplanke (keine individuellen Prognosen/Scorings) verbindlich in Spezifikation halten [INV; RC-Q18][FACT].
- Begründung: Inventar belegt reinen Scaffold ohne fachliche Funktionen und offene Entscheidungen [INV]; Marktrecherche zeigt gesättigtes Enterprise-Segment und kaum eigenständige KMU-Prognose-Produkte [RC §1.3][UNBEKANNT] — also keine Zugkraft, nur Nischenpotenzial mit Souveränitätsargument.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Quinyx — https://www.quinyx.com/ (Preise nicht maschinenlesbar) (2026-12-06) [RC-Q49]; KI-Demand-Forecasting — [RC-Q50]
- ATOSS — https://www.atoss.com/ (2026-12-06) [RC-Q51]; On-Prem — [RC-Q52]; Bedarf aus Umsatz/Maschinenauslastung — [RC-Q54]
- KMU-Dienstplaner-Preise (Aplano, Papershift) — [RC-Q53]; reine Prognose kein Kernfeature — [RC-Q55] (recherche/wettbewerber-recruiting-bildung.md §2.C.3, 2026-12-06)
- Headcount-Planning (Deel, Orgvue, Visier) — [RC-Q47/Q48] (2026-12-06)
- AI Act Anhang III Nr. 4 / Hochrisiko ab 2.12.2027 — [RC-Q18/Q19/Q20] (2026-12-06); Bitkom-Umfrage KI im Bewerbungsprozess — [RC-Q21/Q22]
- Nextcloud App Store API (keine Forecast-App) — https://apps.nextcloud.com/api/v1/apps.json (2026-12-06) [STORE]
- App Store Rules / Monetarisierung — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html ; .../monetizing.html (2026-12-06) [ECO-Q16/Q17]
- Interne Nachweise: inventar/flz_prognose.md, inventar/_plattform-uebersicht.md (2026-12-06)
