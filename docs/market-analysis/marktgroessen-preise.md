# Marktgrößen, Preise und Wirtschaftlichkeit

Analysestand 2026-12-06 (UTC). Vollständige Belege und Rechenwege: `recherche/marktgroessen-de-eu.md`, `recherche/preismodelle-plattformen.md`, `recherche/kaufkriterien-wechselbarrieren.md`, recherche/wettbewerber-*.md; konsolidierte Quellen: `quellenverzeichnis.md` / `data/quellen.csv`. Maschinenlesbar: `data/marktgroessen.csv`.

**Lesart:** TAM = theoretischer Gesamtmarkt (globale Marktvolumen 2026), SAM = tatsächlich adressierbarer Markt (DE/DACH bzw. eigenes Ökosystem), SOM = realistisch erreichbarer Markt in 3–5 Jahren bei begrenzten Ressourcen. Wo keine amtlichen Zahlen existieren, ist der Wert `[EIGENE-ANNAHME]` mit Rechenweg; Marktforschungszahlen sind `[FREMD-SCHAETZUNG]`; Wechselkurs-Annahme 1 USD ≈ 0,92 EUR `[EIGENE-ANNAHME]`.

## 1. TAM/SAM/SOM je Produktsegment

| Segment (Produkt) | TAM 2026 | SAM 2026 | SOM (3–5 J.) | Evidenz |
| --- | --- | --- | --- | --- |
| BR-Software (brtop, brsprechstundenbuch, brstunden) | kein amtliches Volumen `[UNBEKANNT]`; Zielgruppenkalibrierung: ~250 Tsd. Betriebe mit BR (7 % von 3,54 Mio Betrieben), 43 % der Beschäftigten vertreten | Nische: Betriebe mit BR ab ~50 MA (dort 82 % Vertretungsquote) ⇒ ca. 20–60 Tsd. Organisationen × 20–100 €/Mitgl./Jahr ⇒ **SAM geschätzt 2–15 Mio €/Jahr** `[EIGENE-ANNAHME]` | **0,1–1 Mio €/Jahr** `[EIGENE-ANNAHME]` | FACT: Destatis/IAB; SAM/SOM eigene Annahme |
| Dienst-/Schichtplanung, Urlaub, Akut, Kapazität (flzcalendar, flzplaner, flzurlaub, flz_akut, flz_kapazitaet) | WFM global USD 8,4–13,0 Mrd 2026 `[FREMD-SCHAETZUNG]` | DE WFM ≈ **530–740 Mio €/Jahr** `[EIGENE-ANNAHME]`; Pflege-Segment (32.054 Einrichtungen × Ø 39 MA × 3–8 €/MA/Monat) **60–150 Mio €/Jahr** `[EIGENE-ANNAHME]` | **5–20 Mio €/Jahr** (KMU-Nische, On-Prem) `[EIGENE-ANNAHME]` | Fremdschätzungen Q27–Q30; Destatis Pflege FACT |
| Raumbuchung (flzrooms) | Space/Desk-Booking global USD 3,0–3,9 Mrd 2026; Meeting-Room-Booking allein USD 1,01 Mrd `[FREMD-SCHAETZUNG]` | DE-Anteil 6–8 % ⇒ **210–320 Mio €/Jahr** `[EIGENE-ANNAHME]` | **2–8 Mio €/Jahr** als Plattform-Modul `[EIGENE-ANNAHME]` | Fremdschätzungen Q31–Q34 |
| Recruiting (flzrecruitment) | ATS global USD ~3,5–4,8 Mrd 2026 `[FREMD-SCHAETZUNG]` | DE (5–8 % Anteil) ≈ **150–350 Mio €/Jahr** `[EIGENE-ANNAHME]`; ATS-Durchdringung DE gesamt `[UNBEKANNT]` | **0,5–3 Mio €/Jahr** `[EIGENE-ANNAHME]` | Q25/Q26 |
| BQ/Fortbildung Pflege (flzbqplanung) | Teilmarkt Seminar-/Weiterbildungsverwaltung; Pflege: 64.300 neue Ausbildungsverträge 2025, 157 Engpassberufe `[FACT]`; eigenes Volumen `[UNBEKANNT]` | Pflege-Einrichtungen × BQ-Budget ⇒ **SAM geschätzt 20–60 Mio €/Jahr** `[EIGENE-ANNAHME]` | **0,2–1 Mio €/Jahr** `[EIGENE-ANNAHME]` | Destatis/BA FACTs |
| DSGVO-/Privacy-Plattform (flz_data_protection, flz_permission_matrix, flz_dpa) | Privacy-Software global USD 6,2–7,5 Mrd; GDPR-Tools Europa USD 1,71 Mrd 2026 `[FREMD-SCHAETZUNG]` | DE-Anteil ~4 % ⇒ **SAM Privacy ≈ 250–350 Mio €/Jahr**; IAM+GRC DE ≈ 3,0–4,0 Mrd €/Jahr `[EIGENE-ANNAHME]`; KMU-Kernmodule nur 2.000–12.000 €/Jahr `[FREMD-SCHAETZUNG]` | **1–5 Mio €/Jahr** `[EIGENE-ANNAHME]` | Q35–Q41, Q56 |
| Personalbedarfsprognose / Berichte (flz_prognose, flz_berichte) | Teilmarkt WFM/HR-Analytics (in HR-Software enthalten) | — `[UNBEKANNT]` als eigenes Segment | **<0,5 Mio €/Jahr** `[EIGENE-ANNAHME]` | — |
| HR-Kernmarkt gesamt (Kontext) | HCM global USD 31,5 Mrd 2026 `[FREMD-SCHAETZUNG]` | DE HR-Software ca. **1,2–1,8 Mrd €/Jahr** `[EIGENE-ANNAHME]`; DACH-Top-25 allein 2,93 Mrd € `[FACT]` | — | Q10/Q11/Q16 |
| Öffentlicher Sektor (alle Produkte) | öff. IT-Beschaffung DE ~50 Mrd €/Jahr `[FREMD-SCHAETZUNG]` | Kollaboration/HR-Anteil 1–3 % ⇒ **SAM ≈ 0,5–1,5 Mrd €/Jahr** `[EIGENE-ANNAHME]` | **2–10 Mio €/Jahr**, Beschaffungszyklen Jahre `[EIGENE-ANNAHME]` | Q42–Q49 |
| Nextcloud-App-Ökosystem (alle Apps) | >500.000 Server weltweit `[HERSTELLERANGABE]` | zahlende Organisationen geschätzt 25–50 Tsd. × 500–5.000 €/Jahr ⇒ Plattform-TAM für Apps ca. **12–250 Mio €/Jahr** `[EIGENE-ANNAHME]` | einzelne Nischen-App **0,1–2 Mio €/Jahr** `[EIGENE-ANNAHME]` | Q49 |

## 2. Wettbewerbsintensität je Segment

| Segment | Intensität | Begründung (belegt) |
| --- | --- | --- |
| BR-Software | gering–mittel, fragmentiert | >10 DE-Spezialanbieter, dazu kostenlose Gewerkschafts-Tools (ifb Betriebsrat360) `[FACT]`; keine amtliche Statistik; Nischenlücken bei Sprechstunden/Stunden `[FACT aus Marktscan]` |
| Urlaub/Schicht/Raum im Nextcloud-Store | sehr gering | Nischen-Apps mit 0 Bewertungen, Beta/deprecated (absence, dutycheck, calendar_resource_management, shifts deprecated) `[FACT apps.json 2026-12-06]` |
| Urlaub/Schicht/Raum SaaS | hoch, preisaggressiv | Aplano 0,50–4,50 €/MA/Monat, Crewmeister ab 1,50 €, Connecteam gratis ≤10 Nutzer; M365 Shifts/Places, Exchange-Raumpostfächer, Google-Ressourcen „gratis im Abo" `[FACT Preislisten]` |
| Recruiting | sehr hoch, gesättigt | >78 % der Großunternehmen mit ATS `[FREMD-SCHAETZUNG]`; Top-5 29 % Marktanteil; KI-Screening = AI-Act-Hochrisiko ab 2.12.2027 `[FACT]` |
| DSGVO-Tooling / GRC | hoch, aber KMU-Preise niedrig | 2.000–12.000 €/Jahr Kernmodule `[FREMD-SCHAETZUNG]`; OSS (verinice, eramba, SimpleRisk) kostenlos; Nextcloud-Store-Nische Permission-Audit nur schwach besetzt `[FACT]` |
| Öffentlicher Sektor | hoch, aber souveränitätsgetrieben | EVB-IT neu März 2026, § 58 VgV Souveränitäts-Kriterium seit 1.7.2026, BSI C5, Deutsche Verwaltungscloud, openDesk mit 8.475 produktiven Lizenzen in der Bundesverwaltung `[FACT]` |

## 3. Preisvergleich (offizielle Listenpreise, Abruf 2026-12-06)

| Produkt/Kategorie | Preis | Quelle |
| --- | --- | --- |
| Microsoft 365 DE (ab 1.7.2026) | Business Basic **6,07 €** (6→7 $ +16,7 %), Standard **12,13 €** mit Teams / 9,34 € ohne Teams (12,50→14 $ +12 %), Premium 19,06 € (unv.), E3 37,78 €, E5 58,13 €, F1 +33 %, F3 8,66 €; neuer E7 99 $/N/M; Shifts/Places/Bookings inkl. Lizenz — DE-€-Werte lt. Q441/Q442, US-$-Listenpreise in Klammern | microsoft.com licensing news 2026 + Lizenzberater; [FACT] |
| Google Workspace DE 2026 | Starter 6,80 €, Standard 13,60 €, Plus 21,10 €/N/M (jährlich); Enterprise 26,10/33,80 €; Ressourcen in jedem Tarif | workspace.google.com/pricing?hl=de [FACT] |
| Nextcloud Enterprise | Standard 53,17–71,29 €, Premium 81,99–104,99 €, Ultimate 183,75–204,75 € pro Nutzer/Jahr (ab 100/200 Nutzern) | nextcloud.com/pricing [FACT] |
| Managed Nextcloud DE | Hetzner Storage Share 1 TB 5,11 €/Monat inkl. MwSt. (unbegrenzte Nutzer); IONOS ab 6 €; netcup ab 2,69 € | Hetzner/IONOS/netcup Preislisten [FACT] |
| BR-Spezial-SaaS | BRbase 25/40 € pro BR-Mitglied/Monat; humbee 49,70 €/User/Monat; Sitzungsprofi 18,90 €/Monat; BR Manager 300 €/Jahr (3 Mitglieder, ≤50 AN); ifb Betriebsrat360 gratis | Anbieter-Preisseiten [FACT/HERSTELLER] |
| Schichtplanung SaaS DE | Aplano 0,50–4,50 €/MA/Monat; Crewmeister ab 1,50 €; Staffomatic 2–7 €; Papershift 9 €+39 € | aplano.de/preise, Vergleichsportale [FACT] |
| Urlaubsverwaltung | Personio ab 7,60 €/MA/Monat; Clockodo 4/6 €/Nutzer/Monat; Timetastic ab £1,20; Factorial ab 8 $ | Anbieter-Preisseiten [FACT] |
| Raumbuchung SaaS | deskbird Business 2,75 €/User/Monat (EU-Infrastruktur, SOC 2); Flexopus ab 1,59 €/Ressource/Monat + Plattformgebühr (Hetzner DE); Robin Desks 5 $/Ressource/Monat; Envoy Visitors 362 $/Standort/Monat | Anbieter-Preisseiten [FACT] |
| ATS | softgarden Core ab 199 €/Monat; Workable ab 299 $/Monat; StepStone Pro ab 1.449 €/30 Tage; Greenhouse/Personio ohne Listenpreis | Anbieter/Portale [FACT/FREMD-SCHAETZUNG] |
| DSGVO-Tools KMU | heyData ab 59 €/Monat; 2b Advice/Ailance 49,90–1.490,90 €/Monat; Proliance ab 118 €/Monat; Kernmodule pauschal 2.000–12.000 €/Jahr | Anbieter/Studien [FACT/FREMD-SCHAETZUNG] |
| Unser Portfolio | **0 € Lizenz (AGPL)**; Store-Publikation gratis, keine Provision; Monetarisierung nur über Support/Installation/Hosting | apps.nextcloud.com Doku [FACT] |

## 4. Vertriebs- und Geschäftsmodell-Optionen (bewertet)

| Modell | Erlösquelle | Passt zu | Evidenz/Beispiel |
| --- | --- | --- | --- |
| App-Store-Präsenz (gratis, AGPL) | Reichweite, kein direkter Erlös | alle Apps | Store gratis, keine Provision, AGPL-Pflicht [FACT]; Nextcloud Blog Ziel 6.000 Apps [HERSTELLER] |
| Support-/Installations-Verträge | Einmal-/Jahrespauschalen | KMU ohne eigene IT, Behörden | AGPL-Business-Model-Muster: Collabora Business 3 €/N/M, Mattermost Pro 10 $/N/M, ONLYOFFICE EE ab 1.500 $ [FACT] |
| Managed Hosting über Partner | Hosting-Marge (pauschal 3–20 €/Monat) | Kleinstorganisationen, BR-Gremien | Hetzner Storage Share 5,11 €/Monat [FACT]; Nextcloud-Partnerprogramm [FACT] |
| Enterprise-/Behörden-Vertrieb (EVB-IT, DVC, openDesk-Partner) | Lizenz+Support via Rahmenverträge | öffentlicher Sektor | openDesk-Partnerprogramm seit 23.09.2026 (STACKIT, govdigital, B1 Systems, DACHS IT) [FACT]; § 58 VgV Souveränität seit 1.7.2026 [FACT] |
| Bundle/Suite (Full Suite) | ein Preis für 7 Apps | Organisationen, die alles wollen | eigenes flz-full-suite Delivery-Modell; Store kennt keine App-Abhängigkeiten → Bundle als tar.gz + install.sh [FACT eigene Architektur] |
| Spenden/Community | freiwillig | OSS-Apps | Store-Spenden gehen zu 100 % an Entwickler [FACT] |

**Zahlungsbereitschaft (belegt):** KMU-HRSaaS üblich 3–10 €/MA/Monat `[FACT Preislisten]`; 86 % der Unternehmen ≥20 MA nutzen Cloud, aber 64 % mit steigenden Kosten `[FACT Bitkom]`; Lock-in 59 % Wechselhemmnis, <1 % Wechselquote `[FACT CMA]` → Bestandskunden sind wertvoll, Neukundenakquise teuer. DSGVO 88 % Erschwernis, 60 % stoppten Pläne; 53 % bevorzugen deutsche Anbieter `[FACT Bitkom 2026]`. EU Data Act: ab 12.01.2027 keine Wechselentgelte, ab 12.09.2027 volle Switching-Pflichten → **Portabilität/Export wird zum regulatorischen Muss** und zum Verkaufsargument `[FACT]`.

## 5. Wirtschaftliches Potenzial des Portfolios (Einschätzung)

- **Realistisch adressierbar (SOM gesamt, 3–5 Jahre, begrenzte Ressourcen):** ca. **8–35 Mio €/Jahr** `[EIGENE-ANNAHME]` — Summe der Segment-SOMs bei gleichzeitigem Fokus auf 3–4 Kernprodukte; ohne Fokus <5 Mio €/Jahr. Ehrliche Einschränkung: Store-Downloads unserer Apps sind `[UNBEKANNT]` (API liefert keine Zahlen), die Store-Präsenz ist daher aktuell ein Reichweiten- aber kein Erlösinstrument.
- **Organisation vs. Nutzer-bezogene Preise:** BR-Apps: pro BR-Mitglied oder Gremien-Paket (Marktstandard 18,90 €/Monat–40 €/Mitgl./Monat) `[FACT]`; Planungs-Apps: pro Mitarbeiter/Monat (Marktstandard 0,50–10 €) `[FACT]`; Governance-Apps: pauschal pro Instanz (KMU-DSGVO-Tools 2.000–12.000 €/Jahr) `[FREMD-SCHAETZUNG]`. Empfehlung: für On-Prem-Support Verträge **pro Instanz/Jahr** (unabhängig von Nutzerzahl) anbieten — das unterscheidet uns von SaaS und passt zu Managed-Hosting-Pauschalen.
- **Wechselbarrieren zu unseren Gunsten:** eigene Tabellen + Migrationen (Daten liegen lokal), Export-Lücken bei flzurlaub/flzrooms/flzplaner jedoch schwächen Art. 20/Data Act — siehe `nextcloud-vs-standalone.md` und `roadmap-empfehlungen.md`.

## Änderungshistorie

- 2026-12-06: Erstfassung aus `recherche/marktgroessen-de-eu.md`, `recherche/preismodelle-plattformen.md`, `recherche/kaufkriterien-wechselbarrieren.md` (Abrufdatum aller Quellen 2026-12-06).
