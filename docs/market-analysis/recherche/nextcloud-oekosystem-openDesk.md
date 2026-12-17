# Nextcloud-Ökosystem & openDesk — Marktrecherche Dezember 2026

**Abrufdatum aller Quellen: 2026-12-06 (UTC).**
**Markierung:** [FACT mit Quelle] = belegte Tatsache mit Quellenangabe · [HERSTELLERANGABE] = Selbstauskunft des Herstellers · [FREMD-SCHAETZUNG] = Schätzung Dritter · [EIGENE-ANNAHME] = eigene Annahme · [UNBEKANNT] = nicht recherchierbar.
Quellennummern beziehen sich auf das Quellenverzeichnis am Ende dieses Dokuments.

---

## 1. Übersicht

- Neueste stabile Nextcloud-Hauptversion am 2026-12-06 ist **Nextcloud 35** (latest Patch **35.0.3**, 12.11.2026); unterstützt werden **33, 34 und 35**, Nextcloud 36 ist in Entwicklung [FACT mit Quelle Q2, Q3, Q4, Q5]. Nextcloud 35 erschien am 16.09.2026 („Hub 26 Summer“) [FACT mit Quelle Q2, Q6].
- Nextcloud GmbH vertreibt **Nextcloud Enterprise** als Subscription **ab 100 Nutzern**: Standard 71,29 €/Nutzer/Jahr, Premium 104,99 €/Nutzer/Jahr, Ultimate 204,75 €/Nutzer/Jahr (netto, Jahreszahlung) [FACT mit Quelle Q7, Q8].
- **openDesk** (ZenDiS/Bund) ist per Dezember 2026 bei Version **1.19.1** (06.10.2026), produktiv in der Bundesverwaltung mit **8.475 produktiv genutzten Lizenzen** (April 2026, BT-Drs. 21/5502); bundesweit wurden nach heise-Recherche (Aug 2026) Lizenzen für **~200.000 Nutzer** abonniert [FACT mit Quelle Q30, Q31, Q32, Q33].
- Der Nextcloud App Store listet laut eigener API **740 Apps** (apps.nextcloud.com/api/v1/apps.json; Diskrepanz: derselbe Endpoint lieferte in einer zweiten Abfrage 1.050 Datensaetze inkl. weiterer Kanaele — siehe README-Marktanalyse „Grenzen“; beide Werte [FACT], Aufloesung offen) [Quelle Q15]; das Publizieren ist **gebührenfrei**, Nextcloud behält **keine Provision** an Spenden ein [FACT mit Quelle Q17].
- EU Data Act: seit 12.09.2025 anwendbar; **ab 12.01.2027 keine Wechselentgelte (inkl. Egress)**, volle Switching-Regeln (Kap. VI) ab **12.09.2027** [FACT mit Quelle Q63, Q64].

---

## 2. Nextcloud GmbH — Stand Dezember 2026

### 2.1 Produkt & Versionen

| Merkmal | Stand 2026-12-06 | Quelle |
|---|---|---|
| Neueste stabile Hauptversion | **Nextcloud 35** („Hub 26 Summer“), Release 16.09.2026; letzter Patch 35.0.3 (12.11.2026) | [FACT] Q2, Q3, Q6 |
| Unterstützte Majors | 33, 34, 35 (Stand 25.11.2026); 36 „upcoming“ (Milestone 53 % abgeschlossen) | [FACT] Q3, Q4, Q5 |
| Security-Support NC 35 | bis 30.09.2027; NC 33 endet 28.02.2027 | [FACT] Q2, Q60 |
| Release-Rhythmus 2026 | drei Majors/Jahr: Hub 26 Winter (Februar), Spring (Juni), Summer (September) | [FACT] Q14, Q13 |
| Upgrade-Pfad | nur schrittweise 33 → 34 → 35 möglich (keine Sprünge) | [FREMD-SCHAETZUNG] Q61 |
| Enterprise-Lifecycle | Standard: 1 Jahr Wartung; Premium/Ultimate: 5+ Jahre auf validierter Version | [FACT] Q7, Q14 |
| Lizenz Server | AGPLv3 (Community Edition frei, ohne Nutzerlimit) | [FACT] Q18, Q19 |

### 2.2 Nutzer-, Deployment- und Unternehmenszahlen

- „Über **400.000 Installationen**“ — [HERSTELLERANGABE] nextcloud.com/de [Q12]; De Tijd zitiert „etwa 400.000 Nextcloud-Server im Netz, einige mit Millionen Nutzern“ [Q11]. Linux-Magazin (Feb 2026): „über **500.000 Server** weltweit, einige mit Millionen Nutzern“ [FACT] Q13.
- Pressemitteilung 24.03.2026: **„zwei Millionen neue Nutzer:innen/Seats in 2025“**, Bookings **+50 % ggü. 2024** [HERSTELLERANGABE] Q10.
- Referenzkunden 2025/26: Französisches Bildungsministerium (**400.000** Beschäftigte ausgerollt, Ziel 1,2 Mio.), SURF (NL, **100.000** Nutzer), österreichisches Bundesministerium für Wirtschaft (1.200 Nutzer), französisches Energieministerium (50.000) [HERSTELLERANGABE] Q10.
- November 2025: Selbstverpflichtung, **250 Mio. € bis 2030 in digitale Souveränität** zu investieren [HERSTELLERANGABE] Q11.
- Mitarbeiter: ~148 (Aug 2026, LeadIQ) bzw. 164 (2025) / 189 (2026, Revelio Labs) — [FREMD-SCHAETZUNG] Q20; Umsatzschätzungen Dritter schwanken stark (7,1 Mio $ 2026 — RocketReach; growjo: 3,9 Mio $) [FREMD-SCHAETZUNG] Q20 — als unzuverlässig behandeln.

### 2.3 Nextcloud Enterprise — Preise (offizielle Liste)

[FACT mit Quelle Q7, abgerufen 2026-12-06; konsistent bestätigt Q8 (16.08.2026 live abgerufen), Q9]:

| Tarif | ab 100 Nutzer | ab 200 Nutzer | Wartung | Support |
|---|---|---|---|---|
| **Standard** | 71,29 €/Nutzer/Jahr | 53,17 €/Nutzer/Jahr | 1 Jahr | 2 Werktage, Business Hours |
| **Premium** | 104,99 €/Nutzer/Jahr | 81,99 €/Nutzer/Jahr | 5+ Jahre | 1 Werktag, extended hours |
| **Ultimate** | 204,75 €/Nutzer/Jahr | 183,75 €/Nutzer/Jahr | 5+ Jahre | inkl. mehr Features (z. B. Branding, MDM-Support) |

- Alle Preise **netto, pro Jahr, ab 100 Nutzern** (harte Untergrenze — darunter nicht kaufbar; Verweis auf Nextcloud One) [FACT] Q7, Q9.
-ältere Tarifnamen „Starter/Pro/Premium“ wurden durch **Standard/Premium/Ultimate** ersetzt; zusätzlich existiert eine „Basic“-Subscription (ca. 36 €/Nutzer/Jahr, Drittquelle) [FREMD-SCHAETZUNG] Q21.
- **Nextcloud One** (SaaS der GmbH): 13 €/Seat/Monat (Jahresplan), 500 GB (Single) bzw. 1.000 GB (Teams) inkl., Zusatz-TB 59 €/Monat [FREMD-SCHAETZUNG] Q9.
- Hinweis: Eine Drittquelle nennt Standard mit 68,94 €/Nutzer/Jahr [FREMD-SCHAETZUNG] Q22 — Abweichung zur offiziellen Seite; offizielle Liste (71,29 €) maßgeblich.

### 2.4 Hosting-Partner-Programm (Nextcloud GmbH)

- **Channel Partner Program** mit Leveln **Bronze / Silver / Gold / Platinum** (Partnerverzeichnis-Filter), Kriterien u. a. jährliches Umsatzziel; Partner-Guide (PDF, Stand Juli 2026) [FACT] Q23.
- Partnerarten: Reseller/Integratoren, **Hosting Provider**, OEM; Hosting-Partner arbeiten z. T. in **Tier-IV-, ISO-27001- und HDS-zertifizierten Rechenzentren** (Shared/Dedicated) [HERSTELLERANGABE] Q23.
- Partner earn margins/recurring revenue über Support-Subscriptions (Drittquellen) [FREMD-SCHAETZUNG] Q24.

### 2.5 Nextcloud App Store (apps.nextcloud.com)

- **Anzahl Apps:** API `https://apps.nextcloud.com/api/v1/apps.json` lieferte zuletzt **740 Apps** (31 MB Dump; parallel wurden 1.050 Datensaetze gemessen — Diskrepanz dokumentiert, nicht aufgeloest) [FACT] Q15; Nextcloud-eigener Blog nennt „around 600 apps“ mit Ziel 6.000 [HERSTELLERANGABE] Q15.
- **Spielregeln 2026** (offizielle Doku, abgerufen 2026-12-06) [FACT] Q16:
  - Lizenzpflicht: **AGPL-3.0-or-later oder kompatibel** (SPDX-Liste für Apps ab NC 31: u. a. AGPL-3.0-only/or-later, Apache-2.0, BSD-2-Clause, 0BSD …) [FACT] Q16, Q18.
  - Name darf **„Nextcloud“ nicht enthalten**; nur öffentliche API nutzbar; App darf latest Release +1 nicht überschreiten.
  - **Code-Signing Pflicht:** Entwicklerzertifikat (APP_ID.csr) als PR im Repo `nextcloud/app-certificate-requests` (bzw. `nextcloud/certificates`); Release-Archive werden signiert (SHA512), Server prüft gegen Root-CA [FACT] Q18, Q19.
  - **Review/Prozess:** Guideline-Check vor Genehmigung; unregelmäßige, **ungeplante Security-Audits aller Apps**; bei Malicious Intent mind. **2 Jahre Bann** von Nextcloud-Infrastruktur; Apps können „approved/official“-Status verlieren oder ganz blockiert werden [FACT] Q16.
  - **Release-Kanäle:** Nightly-Flag beim Upload möglich (nightly/beta/RC werden im Store getrennt ausgewiesen und zählen nicht in Stabil-Statistiken) [FACT] Q15, Q18.
  - **Gebühren/Revenue-Share:** Publizieren **kostenlos**; Spenden gehen **zu 100 % an die Entwickler, Nextcloud behält keine Provision** [FACT] Q17. Es gibt **keine Transaktionsgebühr** und kein kostenpflichtiges Listing [FACT] Q17.
  - App Store selbst ist AGPL-3.0-or-later lizenziert (GitHub nextcloud/appstore) [FACT] Q19.

### 2.6 Managed Nextcloud Hosting — typische Preise DE/CH (Dezember 2026)

| Anbieter | Angebot | Preis (inkl. MwSt., sofern angegeben) | Quelle |
|---|---|---|---|
| Hetzner Storage Share | NX11: 1 TB, unbegrenzte Nutzer, managed | **5,11 €/Monat** (netto 4,29 € + 0,50 € IPv4); NX21 5 TB 16,89 €; NX31 10 TB 32,59 €; ohne Mindestlaufzeit; Serverstandort DE | [FACT] Q25, Q26, Q27 |
| IONOS Managed Nextcloud | 500 GB / 5 Nutzer; 1 TB (1 € promo 3 Mon., dann 9 €); 3 TB 20 €; 10 TB 120 €; SSL-Abo +8 €/Monat extra; 1 TB mit Collabora ab 11,50 € (faktisch ~19,50 € mit SSL) | **ab 6 €/Monat** | [FACT] Q26, Q27, Q28 |
| netcup | Nextcloud per 1-Klick-App auf Webhosting/VPS; Webhosting 1000 ab 2,69 € inkl. MwSt.; VPS G12.5 (ab 22.09.2026) | **ab ~2,69 €/Monat** (Selbstinstallation) | [FACT] Q29, Q26 |
| hosttest.de Vergleich | 67 Nextcloud-Hosting-Angebote | **ab 1,00 €/Monat** (Durchschnittspreis) | [FACT] Q29 |
| hosttest.ch | 3 Angebote | ab CHF 12,90/Monat | [FACT] Q30 |
| Hostpoint (CH) | Webhosting (Nextcloud selbst installierbar), größter CH-Hoster (>1 Mio. Domains), RZ Zürich | ab CHF 15,90/Monat | [FACT] Q31 |
| mailbox.org | E-Mail-Fokus; **kein dediziertes Managed-Nextcloud-Produkt** recherchiert | [UNBEKANNT] | Q32 |
| profihost | kein dediziertes Managed-Nextcloud-Angebot gefunden | [UNBEKANNT] | — |
| Spezialisierte Managed-Anbieter | miTT Hosting Business 1 TB; fokus it solutions; website.de-Vergleich | 9 €/Monat; ab 59 €/Monat inkl. 250 GB; ab 9,90 €/Monat | [FACT] Q33, Q34 |

---

## 3. openDesk — Status Dezember 2026

| Merkmal | Stand 2026-12-06 | Quelle |
|---|---|---|
| Name / Anbieter | **openDesk**, entwickelt von **ZenDiS GmbH** (Zentrum für Digitale Souveränität der öffentlichen Verwaltung), Bochum, zu 100 % bundeseigen, gehalten vom BMDS; im Auftrag des BMI | [FACT] Q35, Q36, Q37 |
| Typ | OSS-Suite (Community Edition kostenlos auf **openCode.de**; Enterprise Edition für öffentliche Verwaltung über ZenDiS — SaaS oder Betrieb im eigenen RZ; Preise nicht öffentlich, nur auf Anfrage) | [FACT] Q38, Q39, Q40 |
| Aktuelle Version | **1.19.1** (06.10.2026); v1.0 am 15.–17.10.2024 (Smart Country Convention); Release-Rhythmus: Minor-Releases monatlich, Major 1×/Jahr in Q3 | [FACT] Q30, Q41, Q42 |
| Nextcloud-Version in openDesk | **Nextcloud 33** (33.0.9; Umstieg von 32 auf 33 mit openDesk 1.18, 19.08.2026) | [FACT] Q30, Q43 |
| Komponenten | Nextcloud (Files), Open-Xchange + Dovecot (Mail/Kalender), Collabora Online (Office), Element/Matrix + Element Call + Jitsi (Chat/Video), XWiki (Wissen), CryptPad (2026.5.1), OpenProject, Univention Nubus/Keycloak (SSO/IDM), Thunderbird, LibreOffice; Deployment (Helmfile/Helm-Charts) unter **Apache-2.0** auf gitlab.opencode.de/bmi/opendesk/deployment/opendesk | [FACT] Q43, Q44, Q45, Q36 |
| Release-Matrix | releases.opendesk.eu | [FACT] Q46 |
| Rollout Bundesverwaltung | BT-Drs. 21/5502 (22.04.2026): **8.756 Lizenzen gesamt, 8.475 produktiv** (31.12.2025: 7.696 produktiv), ~280 in Pilotierung; Behörden u. a. RKI, BMG | [FACT] Q47, Q48, Q49 |
| Weiteres Rollout | heise-Recherche Aug 2026: bundesweit **~200.000 Nutzer abonniert** (nur ~40.000 mehr als Okt 2025); Schweiz testet auf 3.000 Arbeitsplätzen (Abschluss Ziel 2027); Deutsche Rentenversicherung & Bundesagentur für Arbeit in Testing seit Anfang 2026 | [FACT] Q32, Q50 |
| Partnerprogramm | Start **23.09.2026** (Open-House-Verfahren, Bewerbungsfrist zunächst bis 31.01.2027); vorher nur öffentliche IT-Dienstleister; erste Partner am 13.10.2026: **B1 Systems, DACHS IT** (Systemintegratoren), **STACKIT** (Schwarz Digits; openDesk als SaaS aus europäischen RZ ab Anfang 2027); govdigital bietet openDesk flächendeckend als SaaS an; sechs Softwarehersteller gründen eigene Vermarktungsfirma; ZenDiS stellt Direktvertrieb wegen Überlastung ein | [FACT] Q30, Q51, Q52, Q53 |
| Roadmap | Regulärer Produktivbetrieb über Partner **Anfang 2027**; **März 2027** gehärtete Version für Betrieb nach BSI IT-Grundschutz erwartet; Roadmap-Seite derzeit „in Koordination“ | [FACT] Q50, Q54, Q38 |
| Historie | Fork/Nachfolge von Dataport Phoenix (dPhoenix); seit Feb 2024 Kooperation mit französischem DINUM (Opdesque/„La Suite numérique“) | [FACT] Q37 |
| Relevanz | Referenz-Stack für souveräne Verwaltungsarbeitsplätze in DE; treibt Nextcloud-33-Adoption im Public Sector; Enterprise-Vertrieb erst ab 2027 über Partnermarkt — relevant für eigene App-/Integrationsangebote | [EIGENE-ANNAHME] |

---

## 4. Collaboration-/Groupware-Markt DE/EU 2026 (Überblick)

- **ITK-Markt Deutschland 2026:** Bitkom-Prognose Januar 2026: **245,1 Mrd. € (+4,4 %)**; Update Juli 2026: **246,4 Mrd. € (+4,1 %)**; darin **Software 58,3 Mrd. € (+10,2 %)** (bzw. 58,1 Mrd. € +9,9 % in der Juli-Fassung) [FACT] Q62, Q63.
- **Office-/Produktivitätssoftware:** Statista: Office Software ist das größte Software-Segment in DE (mehr als ein Drittel des Marktes) [FACT] Q64; weltweit 2026 wächst Bürosoftware auf ~183 Mrd. USD bis 2030, davon nur ~31,6 % Cloud-Office (2025) [FREMD-SCHAETZUNG] Q65.
- **Marktanteile Cloud-Office (nach Domains, inkl. Kleinstunternehmen):** 2025 zusammen >95 % für Google + Microsoft — **Google Workspace 50,34 %, Microsoft 365 45,46 %** [FREMD-SCHAETZUNG] Q66; M365 weltweit **~446 Mio. bezahlte Seats**, „~58 % Enterprise-Marktanteil“ (Drittquelle) [FREMD-SCHAETZUNG] Q67; M365 Copilot **20 Mio. bezahlte Seats** (Q3 FY2026) [FREMD-SCHAETZUNG] Q67.
- **Nextcloud im Marktvergleich:** >400.000 Server [HERSTELLERANGABE] Q11/Q12; Public-Sector-Zugpferde (franz. Ministerien, SURF, openDesk) [Q10]; Anteil am Cloud-Office-Markt nicht in verlässlichen Studien gefunden [UNBEKANNT].
- **EU-Kontext:** Digital-Sovereignty-Programme (openDesk, franz. „La Suite numérique“, 5,4 Mio. franz. Staatsbedienstete auf Visio bis 2027) verschieben Public-Sector-Volumen von M365/Google zu OSS [FACT] Q45.

---

## 5. EU Data Act / DSGVO — Datenportabilität 2026/27

- **DSGVO Art. 20** (seit 2018): Recht auf Datenportabilität in gängigem, maschinenlesbarem Format [FACT, Rechtstext].
- **EU Data Act (VO (EU) 2023/2854):** in Kraft 11.01.2024, anwendbar seit **12.09.2025**; Stand 05.11.2026 **unverändert** (kein Omnibus-Shift der Daten) [FACT] Q68, Q69:
  - seit **12.09.2026**: „access by design“ für neu in Verkehr gebrachte connected products (Art. 3 Abs. 1) [FACT] Q68, Q69;
  - **ab 12.01.2027**: Anbieter von Datenverarbeitungsdiensten dürfen **keine Wechselentgelte mehr erheben** (inkl. Data-Egress), max. direkt wechselbezogene Kosten bis dahin [FACT] Q70, Q71;
  - **ab 12.09.2027**: Kap. VI (Switching: Kündigungsfrist ≤ 2 Monate, Datenabruf ≥ 30 Tage, Funktionsgleichheit während Übergang) und Kap. IV (unfaire Vertragsklauseln) auch für Legacy-Verträge [FACT] Q68, Q72;
  - Nationale Durchsetzung: **Bundesnetzagentur** zuständige Behörde; seit Okt 2026 zertifizierte Schlichtungsstellen [FACT] Q68, Q69;
  - Digital Omnibus COM(2025) 837: Ratsposition (Coreper) beschlossen, Parlament in Ausschussphase — **ändert voraussichtlich keine Data-Act-Daten** [FACT] Q69;
  - freiwillige Selbstverpflichtungen (Stand Okt 2026): Google Cloud ohne Egress-Gebühren für qualifizierenden Multicloud-Traffic in EU/UK, Microsoft zum Selbstkostenpreis, AWS reduzierte Sätze [FREMD-SCHAETZUNG] Q73.
- **Relevanz:** Ab 2027 müssen SaaS-/Cloud-Anbieter (auch Kollaborationsplattformen) standardisierte Export-/Switching-Prozesse nachweisen —Favore für offene Standards (CalDAV/CardDAV, WebDAV, Matrix) und gegen Lock-in [EIGENE-ANNAHME auf Basis FACT Q70–Q73].

---

## 6. Quellenverzeichnis

| Nr. | Titel | Herausgeber | URL | Abrufdatum | Quellentyp | Inhalt |
|---|---|---|---|---|---|---|
| Q1 | Nextcloud changelog | Nextcloud GmbH | https://nextcloud.com/changelog/ | 2026-12-06 | Hersteller | Release-Historie, 12.11.2026 |
| Q2 | Nextcloud – endoflife.date | endoflife.date | https://endoflife.date/nextcloud | 2026-12-06 | Community-Tracker | NC35 released 16.09.2026, latest 35.0.3 (12.11.), Security bis 30.09.2027 |
| Q3 | Nextcloud Releases/EOL | versio.io | https://www.versio.io/en/product-release-end-of-life-eol-nextcloud-nextcloud.html | 2026-12-06 | Community-Tracker | 35.0.3 latest; 33/34/35 supported (25.11.2026) |
| Q4 | Release notes — NC 35 Admin Manual | Nextcloud GmbH | https://docs.nextcloud.com/server/stable/admin_manual/release_notes/index.html | 2026-12-06 | Hersteller-Doku | 36 upcoming, 35 latest, 34/33 stable |
| Q5 | Milestones nextcloud/server | GitHub | https://github.com/nextcloud/server/milestones | 2026-12-06 | Open-Source-Repo | NC36 53 % abgeschlossen |
| Q6 | Nextcloud versions guide | wellkeptcloud.com | https://wellkeptcloud.com/guides/nextcloud-versions/ | 2026-12-06 | Fachmedium | NC35 = Hub 26 Summer, 16.09.2026 |
| Q7 | Nextcloud Enterprise pricing | Nextcloud GmbH | https://nextcloud.com/pricing/ | 2026-12-06 | Hersteller-Preisliste | Standard 71,29 €, Premium 104,99 €, Ultimate 204,75 €/Nutzer/Jahr ab 100 Nutzern, netto; 1 J vs 5+ J Wartung |
| Q8 | Nextcloud-Kosten 2026 (live abgerufen 16.08.2026) | getmind.io | https://getmind.io/blog/nextcloud-costs/ | 2026-12-06 | Fachmedium | 100 N: 71,29/104,99/204,75 €; 200 N: 53,17/81,99/183,75 € |
| Q9 | Nextcloud Pricing 2026 (Hosting & Enterprise) | deploymanage.com | https://deploymanage.com/nextcloud-pricing | 2026-12-06 | Fachmedium | 100-user floor; Nextcloud One 13 €/Seat/Monat, 1 TB Teams, +TB 59 € |
| Q10 | Press release „Sovereign workspace momentum: two million new seats in 2025“ (24.03.2026) | Nextcloud GmbH | https://nextcloud.com/blog/press_releases/sovereign-workspace-momentum/ | 2026-12-06 | Hersteller-Presse | 2 Mio. neue Seats 2025, Bookings +50 %, Referenzkunden |
| Q11 | About Nextcloud | Nextcloud GmbH | https://nextcloud.com/about/ | 2026-12-06 | Hersteller | ~400.000 Server (De Tijd), 250 Mio. € Invest bis 2030 |
| Q12 | Nextcloud Startseite DE | Nextcloud GmbH | https://nextcloud.com/de/ | 2026-12-06 | Hersteller | „über 400.000 Installationen“ |
| Q13 | „Nextcloud Hub 26 Winter“ | Linux-Magazin | https://www.linux-magazin.de/news/nextcloud-hub-26-winter/ | 2026-12-06 | Fachmedium | >500.000 Server weltweit, ADA Engine, Feb 2026 |
| Q14 | Nextcloud Enterprise vs Community Edition | MassiveGRID | https://massivegrid.com/blog/nextcloud-enterprise-vs-community-edition/ | 2026-12-06 | Fachmedium/hoster | 3 Majors/Jahr 2026 (Winter/Frühjahr/Sommer), 5+ J Lifecycle Premium/Ultimate |
| Q15 | Nextcloud for Schools 2026 (App-Store-API-Dump: apps.json 31 MB, 740 Apps); „growing app ecosystem“ (~600 Apps, Ziel 6.000) | getmind.io; Nextcloud Blog | https://getmind.io/blog/nextcloud-for-schools/ ; https://nextcloud.com/blog/nextcloud-platform-growing-app-ecosystem/ | 2026-12-06 | Fachmedium; Hersteller | App-Anzahl 740 via API; Nightly/Pre-Release ausgeschlossen |
| Q16 | The Nextcloud app store rules (NC 35 Developer Manual) | Nextcloud GmbH | https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html | 2026-12-06 | Hersteller-Doku (abgerufen) | AGPL-3.0-or-later Pflicht, Namensregel, Audits, 2-Jahres-Bann, approved/official-Status |
| Q17 | Monetizing your app | Nextcloud GmbH | https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/monetizing.html | 2026-12-06 | Hersteller-Doku | Spenden 100 % an Entwickler, keine Provision durch Nextcloud |
| Q18 | App Developer Guide — AppStore docs (SPDX-Lizenzliste, CSR-Prozess, Nightly-Flag) | Nextcloud App Store docs | https://nextcloudappstore.readthedocs.io/en/latest/developer.html | 2026-12-06 | Doku | Erlaubte Lizenzen, Zertifikatsantrag, Release-Signatur |
| Q19 | nextcloud/appstore; nextcloud/app-certificate-requests | GitHub | https://github.com/nextcloud/appstore ; https://github.com/nextcloud/app-certificate-requests | 2026-12-06 | OSS-Repo | App Store AGPL; Zertifikats-PR-Prozess; Code-Signing Root CA |
| Q20 | Nextcloud Firmenprofil (LeadIQ, Revelio, RocketReach, growjo) | diverse | https://leadiq.com/c/nextcloud/5a1dab5f2300005200a04874 ; https://www.reveliolabs.com/companies/nextcloud/employees ; https://rocketreach.co/nextcloud-profile_b45c21e7fc6fd29d ; https://growjo.com/company/Nextcloud_GmbH | 2026-12-06 | Business-Datenbanken | Mitarbeiter-/Umsatzschätzungen (unsicher) |
| Q21 | „Was kostet Nextcloud?“ | mein-webserver.de | https://mein-webserver.de/nextcloud-kosten/ | 2026-12-06 | Fachmedium | Basic ~36 €, Standard ~65 €/Nutzer/Jahr (ca.-Werte) |
| Q22 | Nextcloud Pricing 2026 (checkthat) | checkthat.ai | https://checkthat.ai/brands/nextcloud/pricing | 2026-12-06 | Aggregator | nennt Standard 68,94 € (Abweichung zu Q7) |
| Q23 | Nextcloud partners; Channel Partner Program; Partner-Guide PDF (07/2026) | Nextcloud GmbH | https://nextcloud.com/partners/ ; https://nextcloud.com/channel-partner-program/ ; https://nextcloud.com/c/uploads/2026/07/Partner-Guide_DE.pdf | 2026-12-06 | Hersteller | Level Bronze/Silver/Gold/Platinum, umsatzbasiert; Hosting in Tier-IV/ISO-27001/HDS-RZ |
| Q24 | Nextcloud Partner Program 2026 | xAmplify | https://xamplify.com/partner-programs/nextcloud/ | 2026-12-06 | Partner-Plattform | Margen/recurring revenue über Subscriptions |
| Q25 | „Nextcloud in Germany: what you pay“ (Okt/Nov 2026) | ssdnodes.com | https://www.ssdnodes.com/learn/lang/de/nextcloud-in-germany-what-you-pay | 2026-12-06 | Fachmedium | Hetzner NX11 1 TB 5,11 € inkl. MwSt.; IONOS 6 €/500 GB/5 Nutzer |
| Q26 | Nextcloud-Hosting 2026 Vergleich (12.10.2026) | benchmarkbuddy.com | https://benchmarkbuddy.com/nextcloud-hosting/ | 2026-12-06 | Fachmedium | Hetzner NX11/NX21/NX31 5,11/16,89/32,59 €; IONOS 6/9/20/120 €; netcup ab 2,69 € |
| Q27 | Nextcloud Hosting Comparison 2026 (19.08.2026) | getmind.io | https://getmind.io/blog/nextcloud-hosting-comparison/ | 2026-12-06 | Fachmedium | Hetzner 4,29 € netto + 0,50 € IPv4; IONOS Aktionsjahr |
| Q28 | „Mein Umstieg auf Managed Nextcloud“ | derschreiben.de | https://derschreiben.de/mein-umstieg-auf-managed-nextcloud/ | 2026-12-06 | Blog | IONOS 1 TB + Collabora ab 11,50 €, SSL +8 €/Monat → ~19,50 € |
| Q29 | Nextcloud-Vergleich (67 Angebote ab 1,00 €); cloudvergleich.net | hosttest.de; cloudvergleich.net | https://www.hosttest.de/vergleich/nextcloud.html ; https://www.cloudvergleich.net/beste/nextcloud-hosting/ | 2026-12-06 | Vergleichsportal | Marktüberblick Preise DE |
| Q30 | Nextcloud Hosting Vergleich CH (3 Angebote ab CHF 12,90) | hosttest.ch | https://www.hosttest.ch/vergleich/nextcloud.html | 2026-12-06 | Vergleichsportal | CH-Markt |
| Q31 | Hostpoint Webhosting (ab CHF 15,90; >1 Mio. Domains; RZ Zürich) | Hostpoint AG | https://www.hostpoint.ch/ ; https://webhostingvergleich24.ch/hostpoint-review | 2026-12-06 | Hersteller/Portal | CH-Webhosting als Nextcloud-Basis |
| Q32 | mailbox.org Preise | mailbox.org GmbH | https://mailbox.org/en/prices/ | 2026-12-06 | Hersteller | E-Mail-Fokus; kein Managed-Nextcloud-Produkt gefunden |
| Q33 | Managed Nextcloud Business 1 TB ab 9 € | miTT Hosting | https://mittl-medien.de/nextcloud-hosting | 2026-12-06 | Anbieter | DE Managed Nextcloud |
| Q34 | Nextcloud Kosten 2026 Vergleich; Managed ab 59 € (250 GB) | website.de; mein-webserver.de | https://website.de/nextcloud/ ; https://mein-webserver.de/nextcloud-kosten/ | 2026-12-06 | Fachmedien | ab 9,90 € bzw. 59 €/Monat inkl. 250 GB |
| Q35 | ZenDiS | ZenDiS GmbH | https://www.zendis.de/en | 2026-12-06 | Hersteller | ZenDiS = 100 % bundeseigene GmbH, Bochum, BMDS |
| Q36 | OpenDesk (Wikipedia) | Wikipedia | https://en.wikipedia.org/wiki/OpenDesk | 2026-12-06 | Enzyklopädie | Historie (dPhoenix-Fork), ZenDiS, DINUM-Kooperation |
| Q37 | openDesk: Open Source Alternative to Microsoft 365 | opentechhub.io | https://www.opentechhub.io/opendesk/ | 2026-12-06 | Fachmedium | Komponentenliste |
| Q38 | openDesk FAQ / Roadmap / Blog | openDesk.eu (ZenDiS) | https://www.opendesk.eu/en/faq ; https://www.opendesk.eu/en/roadmap ; https://www.opendesk.eu/en/blog | 2026-12-06 | Hersteller | Community vs Enterprise Edition; Roadmap „in Koordination“ |
| Q39 | „openDesk selbst hosten“ | ssdnodes.com | https://www.ssdnodes.com/learn/lang/de/what-it-takes-to-self-host-opendesk | 2026-12-06 | Fachmedium | Community Edition kostenlos auf openCode.de; Enterprise-Preise auf Anfrage; Deployment-Repo Apache-2.0 |
| Q40 | openDesk Partner Programme: What It Means for SMEs | wz-it.com | https://wz-it.com/en/blog/opendesk-partner-program-smes-nextcloud/ | 2026-12-06 | Fachmedium | Partnerprogramm-Start, Open-House bis 31.01.2027 |
| Q41 | „Launch von openDesk“ (v1.0, SCC 15.–17.10.2024) | Kommune21 | https://www.kommune21.de/k21-meldungen/launch-von-opendesk/ | 2026-12-06 | Fachmedium | v1.0-Launch |
| Q42 | „openDesk-Partnerprogramm: Souveräner Arbeitsplatz wird Markt“ | everbright-it.de | https://everbright-it.de/blog/opendesk-partnerprogramm-privatwirtschaft/ | 2026-12-06 | Fachmedium | Partnerprogramm 23.09.2026; 1.19.1 vom 06.10.2026 |
| Q43 | Releases BMI/openDesk Deployment (GitLab openCode) | openCode GitLab | https://gitlab.opencode.de/bmi/opendesk/deployment/opendesk/-/releases | 2026-12-06 | OSS-Repo | Nextcloud 33.0.9, CryptPad 2026.5.1, Jitsi 2.0.11146; Apache-2.0 Helm |
| Q44 | openDesk Complete Guide | massivegrid.com | https://massivegrid.com/blog/opendesk-complete-guide-eu-sovereign-suite/ | 2026-12-06 | Fachmedium | Architektur (Keycloak/UCS SSO), Komponenten, Deployment-Optionen |
| Q45 | heise background „openDesk: Who is the community version intended for?“ | heise online | https://www.heise.de/en/background/openDesk-Who-is-the-community-version-intended-for-11403777.html | 2026-12-06 | Fachmedium | Komponenten; franz. 5,4 Mio. Bedienstete auf Visio bis 2027 |
| Q46 | openDesk Release Matrix | openDesk.eu | https://releases.opendesk.eu/ | 2026-12-06 | Hersteller | Komponenten-Images je Release |
| Q47 | BT-Drucksache 21/5502 (Antwort Bundesregierung, 22.04.2026) | Deutscher Bundestag | https://dserver.bundestag.de/btd/21/055/2105502.pdf | 2026-12-06 | Parlament | 8.756 Lizenzen, ~280 Pilotierungen (Stand 07.04.2026) |
| Q48 | Kurzmeldung hib 1170242 | Deutscher Bundestag | https://www.bundestag.de/presse/hib/kurzmeldungen-1170242 | 2026-12-06 | Parlament | 8.475 produktiv; 7.696 zum 31.12.2025 |
| Q49 | „8.475 openDesk-Lizenzen im Produktivbetrieb“ | Vergabeblog | https://vergabeblog.de/2026-05-07/digitale-souveranitaet-8-475-open-desk-lizenzen-im-produktivbetrieb/ | 2026-12-06 | Fachmedium | Details BT-Drs. 21/5502 |
| Q50 | „OpenDesk: Mehr als 200.000 verkaufte Lizenzen…“ | borncity.com; linuxnews.de; ad-hoc-news | https://borncity.com/news/opendesk-mehr-als-200-000-verkaufte-lizenzen-zwingen-zendis-zum-umbau/ ; https://linuxnews.de/opendesk-hohe-nachfrage-ueberfordert-zendis/ | 2026-12-06 | Fachmedien | 200.000 Lizenzen verkauft; regulärer Betrieb Anfang 2027; CH-Test 3.000 Plätze; DRV/BA testing seit Anfang 2026 |
| Q51 | „OpenDesk: ZenDiS verkauft 200.000 Lizenzen und verlagert Vertrieb auf Partner“ | it-boltwise.de | https://www.it-boltwise.de/opendesk-zendis-verkauft-200-000-lizenzen-und-verlagert-den-vertrieb-auf-partner.html | 2026-12-06 | Fachmedium | Partner ab 13.10. (B1 Systems, DACHS IT, STACKIT) |
| Q52 | „openDesk von ZenDiS über govdigital flächendeckend als SaaS beziehbar“ | govdigital | https://govdigital.de/opendesk-von-zendis-ueber-govdigital-flaechendeckend-als-saas-beziehbar/ | 2026-12-06 | Branchenportal | govdigital-SaaS; On-Prem-Subscription seit 2024 |
| Q53 | „OpenDesk unter der Lupe“ | everbright-it.de | https://everbright-it.de/blog/opendesk-souveraener-arbeitsplatz/ | 2026-12-06 | Fachmedium | 7.700 produktiv Ende 2025; ~8.500 April 2026 |
| Q54 | „Vergabebeschleunigungsgesetz und digitale Souveränität 2026“ | cosinex blog | https://blog.cosinex.de/2026/05/21/digitale-souveraenitaet-oeffentliche-beschaffung/ | 2026-12-06 | Fachmedium | gehärtete Version für BSI IT-Grundschutz März 2027 |
| Q55 | Nextcloud Hub 26 Winter Pressemitteilung (18.02.2026) | Nextcloud GmbH | https://nextcloud.com/de/presse/ | 2026-12-06 | Hersteller-Presse | Hub-26-Winter-Release |
| Q60 | Nextcloud Latest Version & Upgrade Path | opsily.com | https://opsily.com/blog/nextcloud-latest-version | 2026-12-06 | Fachmedium | EOL NC33 28.02.2027; Upgrade nur schrittweise |
| Q61 | Nextcloud Latest Version (33→34→35 Pfad) | opsily.com | https://opsily.com/blog/nextcloud-latest-version | 2026-12-06 | Fachmedium | Upgrade-Pfad 33→34→35 |
| Q62 | Bitkom-Pressemitteilungen ITK-Markt 2026 (Jan & Juli 2026) | Bitkom e. V. | https://www.bitkom.org/Presse/Presseinformation/Digitalbranche-weiterhin-stabil | 2026-12-06 | Verband | ITK DE 2026: 245,1 Mrd. € (+4,4 %) bzw. 246,4 Mrd. € (+4,1 %); Software 58,3 Mrd. € (+10,2 %) |
| Q63 | Bitkom-Prognose Software/Cloud (Speicherguide, ecmguide, datacenter-insider) | diverse | https://www.speicherguide.de/datacenter/bitkom-digitalwirtschaft-waechst-2026-auf-245-mrd.-euro-26917.html ; https://www.ecmguide.de/news/2026-erwartet-bitkom-245-milliarden-umsatz/ | 2026-12-06 | Fachmedien | Software-Segment 58,3 Mrd. € 2026 |
| Q64 | Statista Outlook Office Software Deutschland | Statista | https://de.statista.com/outlook/tmo/software/produktivitaetssoftware/office-software/deutschland | 2026-12-06 | Statistikportal | Office Software größtes Software-Segment DE (>1/3) |
| Q65 | Google Workspace vs M365 Vergleich (2025: >95 % Cloud-Office-Anteil; bis 2030 183 Mrd. USD, 31,6 % Cloud) | buero-kaizen.de | https://www.buero-kaizen.de/google-workspace-vs-microsoft-365-vergleich/ | 2026-12-06 | Fachmedium | Marktstruktur global |
| Q66 | Marktanteile nach Domains 2025/26: Google 50,34 %, Microsoft 45,46 % | ad-hoc-news; aboutchromebooks (Bezugsquelle: 6sense-artige Domain-Daten) | https://www.ad-hoc-news.de/wissenschaft/google-workspace-ueberholt-microsoft-365-50-percent-marktanteil-erreicht/ | 2026-12-06 | Fachmedium | Domain-basierte Marktanteile |
| Q67 | M365 Statistics 2026 (446 Mio. paid seats; ~58 % enterprise share; Copilot 20 Mio. seats Q3 FY2026) | medhacloud.com; emnms.com | https://medhacloud.com/blog/microsoft-365-statistics-2026 ; https://emnms.com/microsoft-365-vs-google-workspace-market-share-statistics-2026/ | 2026-12-06 | Drittblogs | [FREMD-SCHAETZUNG] Seat-/Anteilszahlen |
| Q68 | Data Act – Data Access, Cloud Switching and Deadlines; EU Data Act Timeline | regulations-atlas.eu; eudataact.net | https://regulations-atlas.eu/en/regulations/data-act/ ; https://eudataact.net/timeline/ | 2026-12-06 | Regulatorik-Tracker | in Kraft 11.01.2024, anwendbar 12.09.2025; access-by-design ab 12.09.2026; unverändert per 05.11.2026; BNetzA zuständig; Schlichtungsstellen seit Okt 2026 |
| Q69 | EU Data Act — EU Digital Policy; Digital Omnibus COM(2025)837 | euDigitalPolicy; eudataact.net | https://eudigitalpolicy.eu/instruments/data-act/ ; https://eudataact.net/ | 2026-12-06 | EU-Tracker | Status 27.09.2026; Omnibus ändert Daten nicht |
| Q70 | Data Act 2027: Cloud-Wechsel ohne Wechselentgelte | Vincency | https://vincency.com/insights/data-act-cloud-wechsel-2027/ | 2026-12-06 | Kanzlei-Blog | ab 12.01.2027 keine Wechselentgelte; Kap. VI gilt schon |
| Q71 | EU Data Act Cloud Switching: Egress Fees and 2027 | eurokommerz.at | https://eurokommerz.at/blog/eu-data-act-cloud-switching/ | 2026-12-06 | Fachmedium | bis 12.01.2027 Entgelte höchstens Selbstkosten; dann 0; Art. 34(2) |
| Q72 | Cloud switching under the Data Act: scope, process, deadlines | nordialaw.com; eudataact.net | https://nordialaw.com/cloud-switching-data-act/ ; https://eudataact.net/cloud-switching/ | 2026-12-06 | Kanzlei/Guide | Kündigung ≤2 Monate, Datenabruf ≥30 Tage, ab 12.09.2027 volle Geltung; Evaluierung 12.09.2028 |
| Q73 | EU Data Act Switching Charges 2027 (freiwillige Zero-Egress-Angebote Google/Microsoft/AWS, Okt 2026) | wz-it.com | https://wz-it.com/en/blog/data-act-switching-charges-2027/ | 2026-12-06 | Fachmedium | freiwillige Selbstverpflichtungen |

---

## 7. Die 10 wichtigsten Erkenntnisse

1. **Nextcloud 35 (35.0.3) ist am 2026-12-06 die neueste stabile Version**; 33/34/35 werden supported, NC 36 ist „upcoming“ — https://endoflife.date/nextcloud und https://docs.nextcloud.com/server/stable/admin_manual/release_notes/index.html
2. **Nextcloud Enterprise kostet offiziell ab 100 Nutzern 71,29 € (Standard) / 104,99 € (Premium) / 204,75 € (Ultimate) pro Nutzer und Jahr netto** — https://nextcloud.com/pricing/ (abgerufen 2026-12-06)
3. **openDesk steht Dezember 2026 bei v1.19.1 mit Nextcloud 33**, 8.475 produktiv genutzten Lizenzen in der Bundesverwaltung (BT-Drs. 21/5502), ~200.000 bundesweit abonnierte Plätze, Partnerprogramm seit 23.09.2026, regulärer Partnerbetrieb Anfang 2027 — https://www.bundestag.de/presse/hib/kurzmeldungen-1170242 ; https://gitlab.opencode.de/bmi/opendesk/deployment/opendesk/-/releases ; https://www.opendesk.eu/en/blog
4. **Der Nextcloud App Store hat 740–1.050 Apps** (API apps.nextcloud.com/api/v1/apps.json; 740 nach Nightly-Abzug vs. 1.050 Rohdatensaetze — Diskrepanz siehe README); Publizieren ist **gebührenfrei, keine Provision** (Spenden gehen zu 100 % an Entwickler), Lizenzpflicht **AGPL-3.0-or-later oder kompatibel**, Code-Signing-Zertifikat Pflicht, un angekündigte Security-Audits — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html ; https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/monetizing.html
5. **Managed Nextcloud in DE ist extrem günstig**: Hetzner Storage Share 1 TB ab **5,11 €/Monat inkl. MwSt.** mit unbegrenzten Nutzern; IONOS ab 6 €/Monat; Vergleichsportale listen 67 Angebote ab 1,00 € — https://www.hosttest.de/vergleich/nextcloud.html ; https://www.ssdnodes.com/learn/lang/de/nextcloud-in-germany-what-you-pay
6. **Nextcloud skaliert im Public Sector**: 2 Mio. neue Seats 2025, Bookings +50 %, >400.000 Server, franz. Bildungsministerium 400.000 → 1,2 Mio. Nutzer — https://nextcloud.com/blog/press_releases/sovereign-workspace-momentum/
7. **EU Data Act verschärft Portabilität**: ab 12.01.2027 keine Wechselentgelte (inkl. Egress), ab 12.09.2027 volle Switching-Pflichten — offener Standard/Export ist Wettbewerbsvorteil — https://eudataact.net/timeline/ ; https://vincency.com/insights/data-act-cloud-wechsel-2027/
8. **ITK-Markt DE 2026: 245–246 Mrd. €, Software-Segment 58,3 Mrd. € (+10,2 %)** — Bitkom-Prognosen — https://www.bitkom.org/Presse/Presseinformation/Digitalbranche-weiterhin-stabil
9. **Cloud-Office-Markt ist ein Duopol**: Google 50,34 % / Microsoft 45,46 % (domainbasiert, 2025) — Platz für souveräne OSS-Alternativen wächst aber im Public Sector (openDesk, DINUM) — https://www.ad-hoc-news.de/wissenschaft/google-workspace-ueberholt-microsoft-365-50-percent-marktanteil-erreicht/
10. **openDesk-Partnerprogramm (ab 23.09.2026) öffnet den Markt für private Anbieter** (STACKIT, govdigital, B1 Systems, DACHS IT) — Enterprise-Edition-Preise nicht öffentlich, nur auf Anfrage — https://wz-it.com/en/blog/opendesk-partner-program-smes-nextcloud/ ; https://www.opendesk.eu/en/faq
