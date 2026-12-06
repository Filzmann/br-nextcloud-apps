# Produktanalyse: flz_berichte („Aggregierte Berichte")

Analysedatum: 2026-12-06 (UTC). Quellbasis: `inventar/_plattform-uebersicht.md` + `inventar/flz_berichte.md`; Recherche-Kürzel: **[RC-Q..]** = `recherche/wettbewerber-recruiting-bildung.md`, **[ECO-Q..]** = `recherche/nextcloud-oekosystem-openDesk.md`, **[STORE]** = `recherche/nextcloud-app-store-planung.md`. Markierungen übernommen.

## Steckbrief (aus inventar/flz_berichte.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `flz_berichte` / „Aggregierte Berichte" | appinfo/info.xml |
| Version | `0.1.0-dev.1` (Pilot; CHANGELOG „Unreleased") | inventar „Status" |
| Status / Store | Pilot/dev für Vormerkung ZM-05; Store-Kandidat gebaut, nicht signierbar, **kein Upload**; **nur Einstiegsseite**; **Datenschutzkonzept verbindlich entschieden (28.11.2026, Freigabe Simon)** | inventar; `flz_berichte/docs/datenschutzkonzept.md` |
| Lizenz | AGPL | `info.xml` |
| NC-Support | NC 33–35, PHP 8.3 | `info.xml` |
| LOC | lib/ **129 LOC PHP, 3 Klassen**; js/ 501 LOC; Tests: 9 PHP + JS-Runner; zusätzlich `flz_berichte/docs/datenschutzkonzept.md` | inventar „Umfang" |
| Tabellen | **keine**; Konzept: keine Persistenz von Berichten (pro Aufruf neu berechnet), Audit nur Berichtstyp + Empfängergruppe | inventar; ROADMAP |
| Deps | keine deklarierten; Consumer orgsuite `SuiteMenuCapability` via flz_shared `SuiteNavigation` 0.5.0 (Order 88); vendor/flz-shared + Browser-Bundle | inventar |

## Domäne, Zielgruppe, Kernproblem

- **Domäne (geplant, ZM-05):** Aggregierte Berichte aus den FLZ-/BR-Fachapps (HR-/BR-Reporting) innerhalb der eigenen Nextcloud — mit verbindlichem Datenschutzkonzept: **k≥5-Mindestschwelle je Aggregationszelle, Jahresscheiben, keine Persistenz** (pro Aufruf neu berechnet), Export nur PDF/CSV direkt im Browser **mit Wasserzeichen** (kein Massenexport/E-Mail), Audit-Log nur Berichtstyp + Empfängergruppe; Empfänger = Gruppen mit Berichtspflicht (inventar; `flz_berichte/docs/datenschutzkonzept.md`).
- **Zielgruppe (geplant):** Gruppen mit Berichtspflicht (z. B. BR/Personalrat nach BetrVG § 87 Abs. 1 Nr. 6 — Mitbestimmung bei technischen Überwachungseinrichtungen [RC-Q56][FACT]), Geschäftsführung, DSB.
- **Kernproblem (geplant):** HR-/BR-Dashboards in SaaS (Personio, rexx, HRlab) werten personenbezogene Daten zentral aus; k-Anonymität ist dort Feature-Frage, k≥5 verbreiteter Ankerwert aber **kein gesetzlicher Wert** — die Grenze wird mit Datenschutzstelle/Betriebsvereinbarung festgelegt [RC-Q57/Q58][FACT/FREMD]. Reine BI-Tools (Power BI/Tableau) bieten keine eingebaute k-Anonymität [RC §1.4][EIGENE-ANNAHME]. Spezialisierte People-Analytics (anymize: k≥5, l-Diversity, ESRS-S1-Metriken, tokenbasierte Preise [RC-Q56/Q63][HERSTELLERANGABE]) adressieren Enterprise/CSRD. Die Nische: **BR-konformes Reporting mit Schwellenwert-Unterdrückung on-prem** — wenige spezialisierte Anbieter [RC §2.D.2][EIGENE-ANNAHME auf Basis Q56–Q61]. Regulatorischer Druck: CSRD/ESRS S1 (>30 People-Metriken), EU Pay Transparency Directive [RC-Q56][FACT].

## Implementierter Kernumfang (kurz, mit Nachweis)

- **Nur Pilot-Einstiegsseite** + Standalone-Navigation Order 88 + l10n (inventar).
- **Verbindliches Datenschutzkonzept** (das weiter ist als der Code): k≥5, Jahresscheiben, transiente Berechnung, Wasserzeichen-Export PDF/CSV im Browser, Audit nur Berichtstyp+Empfängergruppe (inventar; `flz_berichte/docs/datenschutzkonzept.md`, ROADMAP:3-4).
- Keine Provider (begründet nicht anwendbar); keine Tabellen; 9 PHP-Struktur-/L10N-/Vertragstests + JS-Runner (inventar).

## Funktionsvergleichsmatrix

| Kriterium | flz_berichte (heute) | anymize (People Analytics, k≥5/l-Diversity) | HR-Suiten-Dashboards (HRlab, Personio, rexx) | BI-Tools (Power BI, Tableau) | Reporting-Apps im NC Store |
| --- | --- | --- | --- | --- | --- |
| Fachlicher Umfang (aggregierte Berichte mit k-Anonymität) | nein — nur Konzept + Einstiegsseite; k≥5 + Wasserzeichen + keine Persistenz **entschieden**, nicht umgesetzt [INV] | ja — k≥5, l-Diversity, ESRS-S1 >30 Metriken, Pay-Equity, Headcount-Forecast [RC-Q56][HERSTELLERANGABE] | teil — HRlab: Altersstrukturanalyse mit Mindestgruppengröße ≥5 [RC-Q57][FACT/HERSTELLER]; Personio/rexx Dashboards [RC §2.D.2] | nein — keine eingebaute k-Anonymität [RC §1.4][EIGENE-ANNAHME] | unbekannt — Keyword-Scan fand keine BR-Reporting-App mit Schwellenwert [STORE][UNBEKANNT] |
| Bedienbarkeit/Einrichtung | nein [INV] | ja — SaaS [RC-Q56] | ja [RC-Q62] | ja — aber Konfiguration nötig [EIGENE-ANNAHME] | unbekannt |
| Rollen/Berechtigungen | nein implementiert; Konzept: Empfänger = Gruppen mit Berichtspflicht [INV] | ja [HERSTELLERANGABE] | ja | ja | unbekannt |
| Datenschutz/Datenhoheit | ja (by design) — Self-Hosted, keine Persistenz, k≥5, Wasserzeichen [INV]; Rechtsanker BetrVG §87 I Nr.6, DSGVO Art. 5/9/22/35, EuGH C-203/22 [RC-Q56][FACT] | nein — SaaS (tokenbasierte Preise [RC-Q63]) | nein — SaaS (HRlab ab 6 €/Nutzer/Monat [RC-Q62][FACT]) | ja (Self-Hosted möglich) aber ohne Anonymisierung | unbekannt |
| Integrationen/Schnittstellen | nein — nur orgsuite-Navigation [INV] | ja — People-Analytics-APIs [HERSTELLERANGABE] | ja — HR-Suite-APIs [UNBEKANNT] | ja — BI-Konnektoren [UNBEKANNT] | unbekannt |
| Automatisierung/Dokumenterzeugung | nein — Konzept: Export PDF/CSV mit Wasserzeichen, kein Massenexport [INV] | ja — Dashboards, Berichte [RC-Q56] | ja — Reports [RC §2.D.2] | ja — Reports | unbekannt |
| Portabilität/Export | nein (nicht umgesetzt) [INV] | Data Act ab 2027 [ECO-Q70][FACT] | Data Act | ja | unbekannt |
| Betrieb/Wartung | ja — keine Tabellen, keine Persistenz [INV] | ja — SaaS | ja — SaaS | ja | unbekannt |
| Preismodell | ja — AGPL, Store kostenlos [ECO-Q16/Q17][FACT] | nein — token-/creditbasiert [RC-Q63][HERSTELLERANGABE] | nein — HRlab ab 6 €/MA/Monat [RC-Q62][FACT]; Personio ~5–8 €/MA/Monat geschätzt [FREMD-SCHAETZUNG RC-Q31a] | nein — Lizenz [UNBEKANNT] | unbekannt |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** anymize und HR-Suiten liefern fertige Dashboards mit >30 Metriken, ESRS-S1/CSRD-Reporting und Pay-Equity [RC-Q56/Q57][HERSTELLERANGABE/FACT]; BI-Tools haben mächtige Visualisierung [EIGENE-ANNAHME].
- **Schlechter:** SaaS-Reporting verlagert personenbezogene Daten an externe Anbieter; k≥5 ist dort Feature-Frage, nicht Produktgrundlage, und „kein gesetzlicher Wert" — lokal kippende Filter bei globaler Mindestgruppengröße müssen in die Betriebsvereinbarung [RC-Q58/Q60][FACT]. BI-Tools ohne eingebaute k-Anonymität erzeugen Reidentifikationsrisiko genau im BR-Kontext [RC §1.4][EIGENE-ANNAHME]. Die geplante Kombination (on-prem + k≥5 by design + Wasserzeichen + keine Persistenz) ist bei keinem recherchierten Wettbewerber belegt [RC-Q56–Q61][EIGENE-ANNAHME].

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

- Heute **keine umgesetzte** — aber das **verbindlich freigegebene Datenschutzkonzept** (k≥5 je Aggregationszelle, Jahresscheiben, transiente Berechnung, Wasserzeichen-Export, Audit nur Berichtstyp+Empfängergruppe) ist ein dokumentierter, freigegebener Design-USP, den SaaS-Wettbewerber strukturell nicht bieten (Datenhoheit on-prem) [INV; docs/datenschutzkonzept.md; RC-Q56–Q58][FACT]. k≥5 als Ankerwert ist marktüblich, aber „kein gesetzlicher Wert" [RC-Q58][FACT] — die Umsetzung als harte Produktgrenze mit Wasserzeichen ist nicht marktüblich belegt [RC-Q56–Q61][EIGENE-ANNAHME].

## Was ist laengst Marktstandard (kein USP)?

- k≥5-Mindestgruppengröße als verbreiteter Ankerwert in HR-Dashboards (kein gesetzlicher Wert) [RC-Q57/Q58][FACT/FREMD]; Wasserzeichen bei sensiblen Exporten ist Basis-Hygiene; AGPL-Store-Apps kostenlos [ECO-Q16/Q17][FACT].

## Relevante fehlende Funktionen

- **Die gesamte fachliche Umsetzung:** Empfänger, Granularität, Export, Aufbewahrung, Reidentifikationsrisiko; Produktgrenze, Owner, Daten, Rechte, Datenschutz-Umsetzung, Runtimegrenze, Releaseweg (ROADMAP:5-11) [INV].
- Umsetzung des Datenschutzkonzepts in Produktfunktionen (k≥5-Unterdrückung, Wasserzeichen-Rendering, transiente Berechnung) [INV].
- Suite-Katalog-Aufnahme gesonderter Auftrag [INV].

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Keine Persistenz von Berichten, kein Massenexport/E-Mail-Versand** — verbindliches Konzept (docs/datenschutzkonzept.md) [INV].
- **Keine Auswertungen unterhalb k≥5 und keine individuellen Auswertungen** — Konzept + BetrVG §87 I Nr. 6 / EuGH C-203/22-Rechtsrahmen [RC-Q56][FACT] [INV].
- **Kein ESRS/CSRD- oder Pay-Equity-Reporting** gegen anymize/HR-Suiten — Enterprise-SaaS-Nische mit tokenbasierten Preisen [RC-Q56/Q63]; stattdessen BR-Berichtspflicht on-prem [EIGENE-ANNAHME auf Basis RC §2.D].

## Unnoetige Komplexitaet (aus Inventar)

- Minimal: 129 LOC + 501 LOC JS-Bundle-Setup für eine Einstiegsseite; das Datenschutzkonzept-Dokument ist umfangreicher als der Code — Komplexität liegt im Konzept, nicht im Scaffold [INV].

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 1/5** — 0.1.0-dev.1, nur Einstiegsseite; Konzept reifer als Code [INV].
- **Marktattraktivität: 3/5** — BR-konformes People-Reporting mit Schwellenwert-Unterdrückung ist eine Nische mit wenigen spezialisierten Anbietern [RC §2.D.2][EIGENE-ANNAHME]; Regulatorik (CSRD/ESRS S1, Pay Transparency, BetrVG §87) treibt Bedarf [RC-Q56][FACT]; NC-Store-Konkurrenz nicht identifiziert [STORE][UNBEKANNT]. Aber: SOM für reine Reporting-Apps klein; Wert primär als Compliance-/BR-Mehrwert innerhalb der Suite (Betriebsvereinbarungs-Nachweis), nicht als Massenprodukt [EIGENE-ANNAHME auf Basis RC §1.4 + marktgroessen-de-eu.md §7 SOM-Einschätzung].

## Empfehlung

- **Zurueckstellen als Einzelprodukt; das Datenschutzkonzept priorisiert als Design-Vorgabe für alle künftigen Auswertungen im Portfolio übernehmen.** Form später: **Bundle** mit den BR-Apps (brtop/brstunden/brsprechstundenbuch) und flz_data_protection, Nextcloud-exklusiv ja. Kein Store-Ziel vor fachlicher Umsetzung + Katalogaufnahme [INV]. Monetarisierung indirekt (BR-Compliance-Nachweis im Suite-Vertrieb), App selbst AGPL kostenlos [ECO-Q16/Q17][FACT].
- Begründung: Inventar belegt reinen Scaffold [INV], aber ein verbindlich freigegebenes, marktseitig nicht belegtes Schutzkonzept (k≥5 + Wasserzeichen + keine Persistenz) [INV; RC-Q56–Q61]; Marktrecherche zeigt Nische ohne Store-Konkurrenz [STORE][UNBEKANNT] und regulatorischen Rückenwind [RC-Q56][FACT]. Umsetzung erst nach ROADMAP-Entscheidungen (Empfänger/Granularität/Reidentifikation) [INV].

## Quellen (URLs mit Abrufdatum 2026-12-06)

- anymize (k≥5, l-Diversity, ESRS-S1, tokenbasiert) — https://anymize.ai/ (2026-12-06) [RC-Q56/Q63]
- HRlab (ab 6 €/Nutzer/Monat, Mindestgruppengröße ≥5) — [RC-Q57/Q62] (recherche/wettbewerber-recruiting-bildung.md §2.D.2, 2026-12-06)
- k≥5 kein gesetzlicher Wert; Filter-Kippen; Betriebsvereinbarung — [RC-Q58/Q60] (2026-12-06)
- Rechtsrahmen BetrVG §87 I Nr.6, BAG 1 ABR 20/21, EuGH C-203/22, CSRD/ESRS S1, Pay Transparency — [RC-Q56] (2026-12-06)
- Nextcloud App Store API (keine BR-Reporting-App mit Schwellenwert) — https://apps.nextcloud.com/api/v1/apps.json (2026-12-06) [STORE]
- App Store Rules / Monetarisierung — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html ; .../monetizing.html (2026-12-06) [ECO-Q16/Q17]
- EU Data Act — https://eudataact.net/timeline/ (2026-12-06) [ECO-Q70]
- Interne Nachweise: inventar/flz_berichte.md, inventar/_plattform-uebersicht.md (2026-12-06)
