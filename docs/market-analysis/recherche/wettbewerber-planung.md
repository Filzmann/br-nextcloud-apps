# Wettbewerbsanalyse — Dienstplanung/Schichtplanung, Urlaubsverwaltung, Raumbuchung
**SaaS (DE/EU/intl.) · Open Source On-Prem · Plattform-Features (M365, Google Workspace, Exchange) · Excel/Sheets**

**Recherche-Datum (Abruf aller Quellen):** 2026-12-06 (UTC)
**Sprache der Recherche:** Deutsch/Englisch, kategoriesprachliche Queries (keine internen Projektnamen an externe Suchdienste übermittelt).

## Legende (Evidenzgrade)

- **[Belegt]** — mit URL-Quellenangabe (siehe Quellenverzeichnis, Nr. in eckigen Klammern).
- **[Herstellerangabe]** — vom Anbieter selbst publiziert, als solche markiert.
- **[Fremdschätzung]** — Marktforscher/Portal, als solche markiert.
- **[Eigene Schätzung]** — eigene Einschätzung des Autors.
- **[unbekannt]** — nicht öffentlich dokumentiert.

---

# 1. Dienstplanung / Schichtplanung (Roster/Scheduling)

## 1a. Kommerzielle SaaS — Deutschland/EU

### Aplano (aplano GmbH, Berlin) — SaaS, Marktführer KMU Deutschland
- **Typ/URL:** SaaS; https://www.aplano.de/ , Preisseite https://www.aplano.de/preise/ [14]
- **Funktionen (Herstellerangabe/Portal):** Echtzeit-Schichtplaner, Zeiterfassung, Abwesenheitsmanagement, Regelprüfungen, mobile App. [14][15]
- **Preise:** Core 0,50 €, Basic 2,00 €, Pro 4,50 € **pro Mitarbeiter/Monat**, zzgl. MwSt., monatlich kündbar, 14 Tage kostenlos; keine Grundgebühr, kein Gratis-Tarif. [14][15] (Vergleichsportale nennen Spanne 0,50–4,50 €/MA/Monat, Stand Juli 2026 [16][17])
- **Zielgruppe:** KMU, Handel, Gastro, Pflege. **Relevanz:** in mehreren DE-Vergleichen 2026 auf Platz 1 (Capterra 4,8/5, 113 Bewertungen laut Vergleichsportal [17]).

### Crewmeister (Crewmeister GmbH, München) — SaaS
- Preise: ab 1,50 €/Nutzer/Monat, Schichtplaner-Modul ab 2 €/Nutzer/Monat [15][18]. Funktionen: Dienstplanung + Zeiterfassung kombiniert. Zielgruppe: KMU/Handwerk.

### shyftplan (shyftplan GmbH, Berlin) — SaaS, Enterprise/Industrie
- Algorithmische Schichtplanung (>20 Faktoren laut Anbieter), SAP-Integration (SuccessFactors/HCM/APO), Referenzen Siemens Energy, ZF, Bosch, Miele. **Preise nicht öffentlich**; Drittquelle nennt Mindestpreis ~700 €/Monat (Stand 2026). [19]

### Weitere DE-Anbieter (aus Vergleichsportalen 2026 [15][16][20][21])
- **Staffomatic:** 2,00–7,00 €/Nutzer/Monat. **TIMEOS Business Cloud:** 4,50–6,00 €/Nutzer/Monat. **Papershift, Planovo, Smartplan, Planerio, Personizer, Ordio, Teamhero, MeinSchichtplan, E2N** (E2N 99 €/Monat Flatrate laut Portal [20]). Systemhaus-Ranking Top 10: Papershift, Planday, Aplano, Planovo, Smartplan, Planerio, Personizer, Ordio, Teamhero, MeinSchichtplan — Excel/Google Sheets auf Platz 13, Workday auf 14 [21].

### Planday (Planday A/S, Kopenhagen, DK) — SaaS EU
- Shift-Scheduling für Retail/Hospitality; Starter ~£2,99/User/Monat (ca. 62 €/Monat für 5+10-User-Beispiel laut Portal [20]). [20][22]

### Branchenspezifisch Pflege (Deutschland)
- **Connext Vivendi PEP** (Connext GmbH, Paderborn): Dienstplan- und Zeitwirtschafts-Modul; Betrieb in Connext Cloud im ISO-27001-zertifizierten Rechenzentrum Paderborn (Herstellerangabe); **Preise nicht öffentlich**, Enterprise-Systeme typischerweise mehrere hundert bis >1.000 € je Einrichtung/Monat (Fremdschätzung). [23][24]
- Weitere Pflegesoftware mit Dienstplanung: MEDIFOX DAN, myneva, .snap, DMRZ; TI-Pflicht (Telematikinfrastruktur), ITSG-zertifiziert März 2026. [24][25]

## 1b. Kommerzielle SaaS — international

- **When I Work:** ab 2,50 $/User/Monat (niedrigster Per-User-Preis; Zeiterfassung als Add-on). [22][26]
- **Deputy:** 5–9 $/User/Monat (Pro 9 $), Mindestumsatz 30 $/Monat. [22][26][27]
- **Connecteam:** gratis bis 10 Nutzer (1 Schichtplan), danach ab 29 $/Monat für 30 Nutzer. [19][27]
- **Sling:** Premium ab 2 $/User, gratis bis 30 Nutzer (ohne Zeiterfassung). **Homebase:** gratis für 1 Standort. [27]
- **7shifts, Quinyx, Shiftboard:** Enterprise; Quinyx/Shiftboard **Preise nicht öffentlich** (Angebotspreis). [28]
- Preisspanne gesamt (Fremdschätzung Portal): typischerweise **2,50–9 $/User/Monat** [28].

## 1c. Open Source On-Prem — Schichtplanung
- **Kein reifes dediziertes OSS-Schichtplanungstool identifiziert** (Stand 2026-12-06; Recherchen zu "open source shift scheduling software 2026" landen bei SaaS-Anbietern oder bei Zeiterfassung wie Kimai). **[Belegt durch Suchergebnisse, Negativbefund]** — Lücke, die Nextcloud-Apps (shiftsnext/dienstplan/dutycheck, siehe separates Dokument) adressieren. Zeiterfassung OSS siehe Urlaubsabschnitt (Kimai).

## 1d. Plattform-Features & Eigenbau

- **Microsoft 365 Shifts:** in allen Plänen mit Microsoft Teams enthalten (F1, F3, E1, E3, E5, Business with Teams) — Schichtpläne, Tausch, Zeiterfassung in Teams. [29][30] Lizenz/Preise siehe Abschnitt 4.
- **Excel / Google Sheets:** kostenlose Dienstplan-Vorlagen (z. B. Microsoft-eigene Templates, shiftjuggler, sieda). **[Belegt]** Nachteile laut Fachquellen: hohe Fehleranfälligkeit bei manuellen Eingaben, keine automatische ArbZG-/Ruhezeit-Prüfung, kein mobiler Zugriff, Versionschaos, keine Echtzeit-Transparenz, keine automatische Tausch-/Krankmeldungs-Prüfung. [31][32][33][34][35] — Google Sheets wird in DE-Vergleichen als kostenlose "außer Konkurrenz"-Baseline geführt [19].

---

# 2. Urlaubsverwaltung / Leave Management

## 2a. Kommerzielle SaaS — Deutschland/EU/intl.

| Produkt | Anbieter | Preise (mit Quelle) | Hosting/Datenschutz |
|---|---|---|---|
| **Personio** (HR-Suite inkl. Time Off) | Personio SE, München | Preisseite nennt „HR-Lösungen ab 7,60 € pro Mitarbeitendem/Monat" (Stand Okt. 2026);Median über Anbieter mit Listenpreis: 6,25 €/MA/Monat [36][37] | EU-Cloud (Herstellerangabe); AVV üblich |
| **Clockodo** (Zeiterfassung + Urlaub) | Clockodo GmbH, DE | **Offizielle Preisseite (Abruf 2026-12-06):** Basic 4 €/Nutzer/Monat (3,80 € bei jährlicher Zahlung), Pro 6 € (5,70 €), weitere Stufen 10 €/9,50 € und 12 €/11,40 € [38]; Portale nennen Einstieg ab 1,75 €/MA (Rabatt ab 50 MA) bzw. 4,75 € [39][40] | DE-Anbieter |
| **Timetastic** (Urlaubsplaner) | Timetastic Ltd., UK | ab £1,20/User/Monat; Business £1, Pro £2/User/Monat; Gratisplan vorhanden [41][42] | UK; DSGVO-Infos auf Website |
| **Factorial HR** (inkl. Time Off) | Factorial, ES | „starts at $8 per month, per user" (factorial.com/pricing-plans, Okt. 2026) [43] | EU (Barcelona) |
| **Calamari** (Leave + Attendance) | Calamari, PL | ab ~2 $/Modul, 10-Sitzer-Minimum (Portal) [44] | EU |
| Weitere genannte: BambooHR, HiBob, Rippling, Gusto (Leave-Modul in HR-Suiten), Kenjo, absentify, Timebutler, Shiftbase, Ordio [39][45] | | | |

- **Markt-Maßstab:** Anbieter mit Listenpreis 4,00–20,00 €/Beschäftigtem/Monat, Median 6,25 € (find-your-hr, 2026) [37].

## 2b. Open Source On-Prem (Selbst-Hosting, DSGVO-konform ohne AVV mit US-Cloud)

| Produkt | Lizenz | Preis | Funktionen | Quelle |
|---|---|---|---|---|
| **Jorani** | ursprünglich AGPLv3; laut Release-Hinweis Umstellung auf **MIT** | kostenlos, self-hosted (PHP/MySQL) | Leave- und Überstunden-Management, Genehmigungsworkflow, E-Mail-Benachrichtigung, Salden-/Anwesenheitsberichte, Export | [46][47] |
| **Odoo Community — App „Time Off" (hr_holidays)** | LGPLv3 | **0 €/User/Monat** self-hosted; Odoo Online/Enterprise kostenpflichtig pro User (Preise nicht im Free-Tier) | Leave-Typen, Genehmigungen, Salden, Reporting; HR-Apps in Community enthalten | [48][49] |
| **ERPNext — Leave Management** | GPLv3 | selbst gehostet kostenlos; Frappe Cloud ab 5 $/Monat | Leave Allocation/Application/Balance, Genehmigungs-Workflows, Holiday Lists,828 Gehaltsabrechnung u. a. | [50][51] |
| **OrangeHRM Starter** | GPLv3 (v5.9, 28.6.2026) | kostenlos, self-hosted | Core HR, **Leave**, Time & Attendance, Recruitment | [52][53] |
| **IceHrm** | Open Source (Community) | OSS gratis self-hosted; **IceHrmPro from $99/Monat oder $999/Jahr**; Cloud $2/Employee/Monat (icehrm.com/compare) | Leave, Attendance, Mitarbeiterakten, Payroll-Add-on | [54][55] |
| **Kimai** (Zeiterfassung) | **AGPL v3** (github.com/kimai/kimai/blob/main/LICENSE, Abruf 2026-12-06) | kostenlos self-hosted; Cloud gegen Gebühr | Timesheets, Projekte, Reports, ArbZG-nahe Auswertungen | [56] |

- **DSGVO/On-Prem-Kontext:** Selbst-Hosting vermeidet AVV nach Art. 28 DSGVO mit dem Softwareanbieter; verbleibende Pflichten: techn./org. Maßnahmen, euhosting. Fachquellen: reine Stundenübersicht reicht nicht — Arbeitszeitgesetz verlangt manipulationssichere Dokumentation von Beginn/Ende/Pausen. [57]

## 2c. Plattform-Features

- **Microsoft 365 / Exchange:** Abwesenheiten über Outlook-Kalender (Status „Abwesend"), Urlaubsplanung in reinen M365-Standardmitteln nur rudimentär (Kalender-Freigaben, Excel-Listen); dediziertes Tool = **Shifts** (siehe 4) bzw. Drittanbieter-Apps (z. B. Vacation Tracker in Teams). [29]
- **Google Workspace:** geteilte Abwesenheitskalender („Out of office"), Urlaubsantrag per Google Forms + Calendar; keine dedizierte Leave-Workflow-Funktion im Standard. [58]

---

# 3. Raumbuchung / Ressourcenbuchung / Desk Booking

## 3a. Kommerzielle SaaS — international & DE/EU

| Produkt | Anbieter | Preise (Quelle) | Hosting/Datenschutz |
|---|---|---|---|
| **deskbird** | deskbird GmbH, München (DE) | Business **€2,75 pro aktivem User/Monat (jährlich) bzw. €3,50 monatlich**; weitere Pakete ab 2,50 €/User/Monat; USD-Variante $3,75/User/Monat (deskbird-Eigenvergleich, 13.11.2026) [59][60] | „Infrastruktur in der EU", SOC 2 Type 2 (Herstellerangabe/Drittquelle) [61] |
| **Flexopus** | Flexopus GmbH, DE | **Abrechnung pro Ressource (Arbeitsplatz/Raum/Parkplatz), nicht pro User**: Starter 1,59 €/Asset/Monat (OMR Reviews); Plattformgebühr €100/Jahr (annual) bzw. €10/Monat + €10 Setup (monatlich); Display-App 5 €/Monat (flexopus.com/en/pricing, Abruf 2026-12-06) [62][63] | **Hosting bei Hetzner (DE)**, AVV nach Art. 28 DSGVO zum Download, ISO 27001 ISMS (Herstellerangabe) [64][65] |
| **Robin** | Robin Powered, US | Per-User-Preise **nicht öffentlich** (Angebotspreis); G2 4,4/5 (~220 Bewertungen) [66][67] | US-Cloud |
| **Envoy** | Envoy, US | **Desks 5 $/bookable resource/Monat; Reservations Standard 60 $/resource/Jahr; Visitors Premium $362/location/Monat** (envoy.com/pricing, Abruf 2026-12-06; Portal-Snippets Aug. 2026) [68][66][69] | US-Cloud |
| **Condeco, OfficeSpace, YAROOMS, AppSpace, Skedda** | UK/US/NL | Preise überwiegend nicht öffentlich bzw. pro Resource/User; Skedda ab ~2,80 $/Desk/Monat (Portal) [66][70] | gemischt |
| **Calendly** (Terminbuchung) | US | Free $0; Standard 10 $, Teams 16 $/Seat/Monat (jährlich) [71] | US-Cloud |
| **meetergo** (Terminbuchung, DE) | meetergo GmbH | ab 12,90 €/User/Monat (jährlich); Suite 29,90 €/User/Monat im 1. Jahr, Premium 49,90→59,90 € (meetergo.com/preise, Abruf 2026-12-06) [72] | DE-Anbieter, DSGVO-Fokus |

## 3b. Open Source On-Prem — Raumbuchung

| Produkt | Lizenz | Preis | Status/Funktionen | Quelle |
|---|---|---|---|---|
| **MRBS (Meeting Room Booking System)** | GPL (v2 laut Sekundärquelle; Lizenztext siehe mrbs.sourceforge.io) | kostenlos, PHP + MySQL/PostgreSQL | **letztes Release 1.12.2 vom 26.5.2026**, aktiv gepflegt; Multi-Site, Räume nach Gebäude/Bereich, Side-by-Side-Übersicht, Rechte | [73][74] |
| **Booked Scheduler / LibreBooking** | GPLv3 | kostenlos | Booked Scheduler (letzte OSS-Version 2020) → Community-Fork **LibreBooking** (GPL-3.0, aktiv) | [75][76] |
| **Cal.com** | AGPLv3 | self-hosted kostenlos (Infra ~10–25 $/Monat, Fremdschätzung); Cloud-Tiers inkl. Free/Teams | Termin-/Ressourcen-Buchung, Routing-Formulare, Round-Robin, API | [77][78] |

## 3c. Plattform-Features (kostenlos im bestehenden Abo)

- **Exchange Online / Outlook / Teams:** Raum- und Ressourcenpostfächer sind **ohne Zusatzlizenz im Exchange-Online-Abonnement enthalten**; Buchung über Outlook-Raumsuche/Teams; automatische Annahme/Ablehnung konfigurierbar (Microsoft Learn). [79][80]
- **Microsoft Places:** seit **1. April 2026** sind Kernfunktionen (Raum- und Desk-Pool-Buchung via Places Finder/Explorer, Auto-Release bei Nichterscheinen) **in jedem M365-Plan mit Teams enthalten**; erweiterte Funktionen (individuelle Desk-Buchung, Analytics) weiterhin pro Space lizenziert (~2 $/Desk/Monat laut Anbieter-Schätzung) oder über Teams Premium. [81][82][83]
- **Google Workspace Calendar:** **Ressourcen (Räume, Equipment) in jedem kostenpflichtigen Workspace-Tarif enthalten**; Buchung durch Hinzufügen der Ressource zum Termin; Ressourcenmanager mit Genehmigungs-Workflow (Admin-Konsole). [84][85]
- **Preise Google Workspace DE (Nov. 2026):** Business Starter 6,80 €, Standard 13,60 €, Plus 21,10 € pro Nutzer/Monat (jährliche Zahlung, abzgl. MwSt.); flexibler Monatstarif Starter 8,10 €. [86][87]

---

# 4. Plattform-Features Microsoft 365 im Detail (Preise 2026)

- **Preiserhöhung zum 1. Juli 2026** (angekündigt von Microsoft; US-Listenpreise, jährliche Zahlung): **Business Basic 6 $→7 $, Business Standard 12,50 $→14 $, Business Premium unverändert 22 $**; Office 365 E1 unverändert 10 $; E3 36 $→39 $, E5 57 $→60 $; **F1 2,25 $→3 $, F3 8 $→10 $** (+33 %/+25 %). Deutsche EUR-Preise siehe offizielle Preisseite microsoft.com/de-de (Abruf 2026-12-06); Reseller nennen für DE netto ca. Basic ~7 €, Standard ~14 €, Premium ~22 € (Reseller-Angaben, z. T. inkl. Rundung). [88][89][90][91][92]
- **Shifts:** in allen Plänen mit Microsoft Teams enthalten (F1/F3/E1/E3/E5/Business with Teams); Funktionen: Schichtpläne, Schichttausch, Stempeln/Zeiterfassung, Time-Off-Requests in Teams. [29][30]
- **Microsoft Bookings:** in **Business Basic, Business Standard, Business Premium** sowie E1/E3/E5, A3/A5, F1/F3, Teams Essentials/Premium enthalten (Microsoft Learn). [93]
- **Exchange-Raumpostfächer:** inklusive Exchange Online, keine eigene Lizenz nötig; Auto-Accept konfigurierbar. [79][80]
- **Microsoft Places:** Lizenzumstellung 1.4.2026 — Raumbuchung (Core) in allen Plänen; Premium-Features pro Space/Teams Premium. [81][82]

---

# 5. Marktübersicht (Größe, Intensität, Trends)

- **Workforce Management Software (weltweit):** 9,76 Mrd. $ in 2026 → 12,04 Mrd. $ 2031 (CAGR 4,29 %) [94]; alternative Schätzungen: 11,77 Mrd. $ 2026 → 20,84 Mrd. $ 2035 (CAGR 6,55 %) [95]; MarketsandMarkets: 10,6 Mrd. $ 2026 → 15,67 Mrd. $ 2030 (CAGR 10,4 %) [96]. → **[Fremdschätzungen, divergierend]**
- **HR-Software (weltweit):** 20,5 Mrd. $ 2025 → 23,0 Mrd. $ 2026 → 56,3 Mrd. $ 2033 (Grand View Research) [97].
- **DACH HR-Software:** Top-25-Anbieter **2,93 Mrd. € Umsatz 2025, +10,5 %** (Worktech Advisory/Haufe) — zweistelliges Wachstum. [98][99]
- **Desk Booking Software:** 181,15 Mio. $ 2026 → 286,08 Mio. $ 2032 (CAGR 8,2 %, Research and Markets) [100]; breiteres Resource-Booking-Markt 2,81 Mrd. $ 2025 [101]; Meeting-Room-Booking-Systeme >2,5 Mrd. $ bis 2032 (CAGR 6,2 %, SkyQuest) [102]. → **[Fremdschätzungen]**
- **Deutschland SaaS gesamt:** >15 Mrd. € 2025 (Statista, zitiert von Drittquelle) [103]; 54 % der Unternehmen ab 10 Beschäftigten nutzten 2025 kostenpflichtige Cloud-Dienste (Destatis, zitiert) [104].
- **Trends 2026 (belegt):** (1) Microsoft-Preiserhöhung Juli 2026 inkl. Frontline-Tarifen F1/F3 (Shifts-Zielgruppe) [88][89]; (2) Places-Lizenzwechsel April 2026 (Raumbuchung inklusive, Analytics kostenpflichtig) [81]; (3) HR-Anbieter liefern 2026 "agentenbasierte KI-Plattformen" aus (Haufe) [99]; (4) Nextcloud ISV-Programm Juli 2026 zum Ausbau des App-Ökosystems [105]; (5) DSGVO/EU-Hosting als Differenzierungsmerkmal (Flexopus Hetzner-DE, deskbird EU) [61][64].
- **Wettbewerbsintensität:** **[Eigene Schätzung]** hoch im SaaS-Massensegment (Aplano/Planday/Deputy/Connecteam mit 0,50–9 €/MA/Monat bzw. Gratis-Tarifen), mittleres Segment (HR-Suiten 6–20 €/MA/Monat), Nische On-Prem/OSS (Nextcloud-Apps, Odoo/ERPNext/MRBS) mit Preisvorteil 0 € Lizenz, aber Betriebsaufwand.

---

# 6. Quellenverzeichnis

| Nr. | Titel | Herausgeber | URL | Abrufdatum | Quellentyp | Was daraus hervorgeht |
|---|---|---|---|---|---|---|
| 14 | Preise (Core/Basic/Pro 0,50–4,50 €/MA) | aplano GmbH | https://www.aplano.de/preise/ | 2026-12-06 | Herstellerangabe | Aplano-Preise, monatlich kündbar |
| 15 | Die 11 besten Schichtplanung Softwares 2026 im Vergleich | aplano GmbH (Eigenvergleich) | https://www.aplano.de/schichtplanung/beste-schichtplanung-software | 2026-12-06 | Portal/Hersteller | Aplano 0,50/2/4,50 €; Crewmeister ab 1,50 € |
| 16 | Dienstplan-Software im Vergleich 2026: Preise & Funktionen | dienstplan-apps.de | https://dienstplan-apps.de/vergleich/ | 2026-12-06 | Vergleichsportal | Aplano Platz 1, Planday, Shyftplan; Google Sheets kostenlos |
| 17 | Dienstplan Software Vergleich 2026 (Top 20) | dienstplan-software-vergleich.de | https://dienstplan-software-vergleich.de/vergleich/ | 2026-12-06 | Vergleichsportal | Aplano 0,50–4,50 €/MA, Capterra 4,8/5 (113 Bew.), Stand Juli 2026 |
| 18 | Dienstplan Software Vergleich 2026: Die Top 20 | drweb.de | https://www.drweb.de/dienstplan-software-schichtplaner-vergleich/ | 2026-12-06 | Fachmedium/Portal | Aplano 0,50–4,50 €; Crewmeister ab 1,50 €; Staffomatic 2–7 €; TIMEOS 4,50–6 € |
| 19 | Schichtplan-App Vergleich 2026: Top 20 mit Preisen | beste-schichtplan-app.de | https://beste-schichtplan-app.de/vergleich/ | 2026-12-06 | Vergleichsportal | shyftplan ~700 €/Monat Mindest (Drittquelle trusted.de); Connecteam gratis ≤10; Google Sheets Platz 1 "außer Konkurrenz" |
| 20 | Dienstplan-Software im Vergleich 2026: Tools mit Preisen | schichtplan-digital.de | https://www.schichtplan-digital.de/dienstplanung/ | 2026-12-06 | Portal | Monatskosten-Beispiele: Aplano Core 12,50 €/Pro 112,50 €; Staffomatic ab 45 €; Planday Starter ~62 €; E2N 99 € Flatrate |
| 21 | Top 5 von 38 Dienstplan-Software 2026 | systemhaus.com | https://systemhaus.com/dienstplan-software | 2026-12-06 | Portal | Ranking: Papershift, Planday, Aplano, Planovo, Smartplan, Planerio, Personizer, Ordio, Teamhero, MeinSchichtplan; Excel/Google Sheets Platz 13 |
| 22 | Best Employee Scheduling Software 2026 | sameteampartners.com | https://sameteampartners.com/software/employee-scheduling-software | 2026-12-06 | Portal | Planday £2,99, When I Work $2.50, Deputy $9 Pro |
| 23 | Pflegesoftware Vergleich ambulante Dienste | pflegesoftware-vergleich.com | https://pflegesoftware-vergleich.com/ambulante-pflegedienste/ | 2026-12-06 | Portal | Connext Cloud ISO-27001 RZ Paderborn; ITSG-Zertifizierung März 2026 |
| 24 | Connext Vivendi — ambulante Pflege / Vivendi PEP | connext.de / vivendi.de | https://www.connext.de/einsatzfelder/altenhilfe/ambulante-pflege.aspx | 2026-12-06 | Herstellerangabe | Vivendi PEP = Dienstplan-/Zeitwirtschafts-Modul; Preise nicht öffentlich |
| 25 | Pflegesoftware im Vergleich 2026 | ki-syndikat.de | https://www.ki-syndikat.de/pflegesoftware-vergleich/ | 2026-12-06 | Portal | MEDIFOX DAN, myneva, Vivendi, .snap, DMRZ; Vivendi-Preise nicht veröffentlicht |
| 26 | 12 Best Employee Scheduling Apps 2026 | vecosys.com | https://www.vecosys.com/best-employee-scheduling-apps-shift-work-2026/ | 2026-12-06 | Portal | Deputy $5–9/User/Monat |
| 27 | Best Deputy Alternatives 2026 | resources.rework.com | https://resources.rework.com/tools/workforce-management/best-deputy-alternatives | 2026-12-06 | Portal | Connecteam free ≤10; Sling free ≤30; Homebase free 1 Standort |
| 28 | Shift scheduling software comparison 2026 (Preise) | rankite.com | https://rankite.com/ | 2026-12-06 | Portal | Preisspanne $2.50–$9/User/Monat; When I Work $2.50, Deputy Pro $9 |
| 29 | Shifts in Microsoft Teams — Licensing | ITTA | https://www.itta.net/en/blog/shifts-in-microsoft-teams-how-to-schedule-your-teams-effectively/ | 2026-12-06 | Fachportal | Shifts inkl. in allen Plänen mit Teams (F1/F3/E1/E3/E5/Business) |
| 30 | Understand frontline worker licensing | Microsoft Learn | https://learn.microsoft.com/en-us/microsoft-365/frontline/flw-licensing-options | 2026-12-06 | Hersteller Doku | F1/F3 Frontline-Pläne, Shifts-Funktionen |
| 31 | Excel Schichtplan: Warum smarte Teams 2026 umsteigen | job.rocks | https://www.job.rocks/excel-schichtplan-umsteigen/ | 2026-12-06 | Fachportal | Excel-Nachteile: fehleranfällig, keine mobile Ansicht |
| 32 | Schichtplan-Vorlage: Möglichkeiten + Grenzen von Excel | GFOS | https://www.gfos.com/de/blog/schichtplan-vorlage-einfache-planung/ | 2026-12-06 | Hersteller (WFM) | Excel fehleranfällig, zeitaufwendig, filialübergreifend ungeeignet |
| 33 | Kostenlose Excel Dienstplan Vorlage — Nachteile | shiftjuggler.com | https://shiftjuggler.com/wissen/dienstplan/excel-dienstplan-vorlage-zum-kostenlosen-download/ | 2026-12-06 | Fachportal | hohe Fehleranfälligkeit manueller Eingaben |
| 34 | WHK Controlling: Schichtplan in Excel — Nachteile | whk-controlling.de | https://www.whk-controlling.de/wissen/schichtplan-excel-erstellen | 2026-12-06 | Fachportal | keine automatische ArbZG-Warnung in Excel |
| 35 | Dienstplan Excel: wann Tabelle reicht | shiftfy.de | https://www.shiftfy.de/blog/dienstplan-excel | 2026-12-06 | Fachportal | Tausch/Krankmeldung manuell prüfen; schichtplan-digital.de: keine ArbZG-Prüfung, Versionschaos (https://www.schichtplan-digital.de/ratgeber/dienstplan-excel-vorlage/) |
| 36 | Personio Preise (Preisseite) | Personio SE | https://www.personio.de/preise/ | 2026-12-06 | Herstellerangabe | „ab 7,60 € pro Mitarbeitendem/Monat" (laut ki-syndikat, Okt. 2026) |
| 37 | Personio Kosten und Preise 2026; HR-Software-Markt DE 2026 | find-your-hr.de | https://find-your-hr.de/de/personio-kosten-und-preise/ ; https://find-your-hr.de/de/hr-software-markt-deutschland-2026/ | 2026-12-06 | Portal (mit Destatis-Zitat) | Listenpreis-Spanne 4–20 €/MA/Monat, Median 6,25 €; 54 % Cloud-Nutzung (Destatis 2025) |
| 38 | clockodo Preisseite (offiziell) | clockodo GmbH | https://www.clockodo.com/de/preise/ | 2026-12-06 | Herstellerangabe | Basic 4 € (3,80 €/Jahr), Pro 6 € (5,70 €), 10 €/9,50 €, 12 €/11,40 € pro Nutzer/Monat |
| 39 | Digitale Urlaubsverwaltung — Tools | digital-affin.de | https://www.digital-affin.de/blog/digitale-urlaubsverwaltung | 2026-12-06 | Portal | Clockodo ab 1,75 €/MA (Rabatt ab 50 MA) |
| 40 | Beste Urlaubsplanung Software 2026 | trusted.de | https://trusted.de/abwesenheits-und-urlaubsverwaltung | 2026-12-06 | Portal | Clockodo ab 4,75 €/Nutzer |
| 41 | Timetastic Pricing | Timetastic Ltd. | https://timetastic.co.uk/pricing | 2026-12-06 | Herstellerangabe | Business £1, Pro £2/User/Monat; £1,20 Einstieg (Capterra) |
| 42 | Timetastic Pricing Explained 2026 | leavewizard.com | https://www.leavewizard.com/timetastic-pricing/ | 2026-12-06 | Portal | £1,20/User/Monat, 30 Tage Trial |
| 43 | Factorial Pricing | Factorial | https://factorial.com/pricing-plans | 2026-12-06 | Herstellerangabe | „starts at $8 per month, per user" |
| 44 | Best Leave Management Software 2026 | time-out.zone | https://time-out.zone/compare/best-leave-management-software | 2026-12-06 | Portal | Calamari ab ~$2/Modul, 10-Sitzer-Minimum |
| 45 | Urlaubsplanung Tool Vergleich 2026 | ordio.com | https://www.ordio.com/insights/ratgeber/urlaubsplanung-tool-vergleich | 2026-12-06 | Portal | absentify, Kenjo, Timebutler, Ordio, Papershift, Shiftbase |
| 46 | Jorani — Open Source Leave Management | jorani.org | https://jorani.org/ | 2026-12-06 | Herstellerangabe (OSS) | Leave+Overtime, AGPLv3 (urspr.), PHP/MySQL |
| 47 | Jorani Releases (Lizenzwechsel AGPL→MIT) | GitHub jorani/jorani | https://github.com/jorani/jorani/releases | 2026-12-06 | OSS-Repo | „License changed from AGPL to MIT" |
| 48 | Best Open-Source Leave Management 2026 (Odoo hr_holidays) | icehrm.com/blog | https://icehrm.com/blog/best-open-source-leave-management-software-2026 | 2026-12-06 | Portal | Odoo Community LGPL-3.0, hr_holidays enthalten |
| 49 | Odoo Community vs Enterprise 2026 | oec.sh | https://oec.sh/blog/odoo-community-vs-enterprise | 2026-12-06 | Portal | Community: keine Per-User-Gebühr, LGPLv3, self-hosted |
| 50 | ERPNext Pricing / GPL | Frappe | https://frappe.io/erpnext/pricing | 2026-12-06 | Herstellerangabe | GPL-3.0, self-hosted kostenlos |
| 51 | ERPNext Pricing Explained 2026 | ecosire.com | https://ecosire.com/blog/erpnext-pricing-explained-2026 | 2026-12-06 | Portal | Frappe Cloud ab $5/Monat; Implementation $2.000–100.000+ (Schätzung) |
| 52 | OrangeHRM Starter (Open Source) | OrangeHRM | https://orangehrm.com/open-source/register-to-download | 2026-12-06 | Herstellerangabe | GPLv3, Leave + Time & Attendance + Recruitment |
| 53 | OrangeHRM v5.9 (28.6.2026) GPL-3.0 | icehrm.com/blog (s. 48) | https://icehrm.com/blog/best-open-source-leave-management-software-2026 | 2026-12-06 | Portal | Version/Lizenz |
| 54 | IceHrm Compare (Preise) | icehrm.com | https://icehrm.com/compare | 2026-12-06 | Herstellerangabe | OSS free; Pro from $99/Monat oder $999/Jahr; Cloud $2/Employee/Monat |
| 55 | IceHrm Open Source | GitHub gamonoid/icehrm | https://github.com/gamonoid/icehrm | 2026-12-06 | OSS-Repo | HRMS mit Leave/Attendance |
| 56 | Kimai LICENSE (AGPL v3) | GitHub kimai/kimai | https://github.com/kimai/kimai/blob/main/LICENSE | 2026-12-06 | OSS-Repo | GNU Affero GPL v3 |
| 57 | DSGVO-konforme HR-Software aus der EU | teamonehq.com | https://teamonehq.com/blog/dsgvo-konforme-hr-software-eu-was-wirklich-wichtig-ist | 2026-12-06 | Fachportal | ArbZG: manipulationssichere Dokumentation nötig |
| 58 | Google Kalender Out-of-office/Ressourcen | Google Support | https://support.google.com/a/answer/7046439?hl=de ; https://support.google.com/a/answer/1034381?hl=de | 2026-12-06 | Hersteller Doku | Ressourcenkalender freigeben/buchen/genehmigen |
| 59 | deskbird — beste Desk-Sharing-Software (Preise) | deskbird | https://www.deskbird.com/de/beste-desk-sharing-software | 2026-12-06 | Herstellerangabe | Pakete ab 2,50 €/User/Monat; Business €2,75/active user (jährl.) / €3,50 (monatl.) |
| 60 | deskbird plans & pricing | deskbird | https://www.deskbird.com/best-desk-booking-software | 2026-12-06 | Herstellerangabe | Business $3.75/active user/Monat (jährl.), desk+room+parking inkl. |
| 61 | DSGVO-konforme Workplace-Plattformen für M365 (2026) | yoffix.com | https://yoffix.com/de/resources/guides/best-gdpr-compliant-workplace-platforms-for-microsoft-365 | 2026-12-06 | Portal | deskbird: Infrastruktur in der EU, SOC 2 Type 2 |
| 62 | Flexopus Preise und Kosten | Flexopus | https://www.flexopus.com/flexopus-preise-und-kosten | 2026-12-06 | Herstellerangabe | Abrechnung pro Ressource |
| 63 | Flexopus Pricing (en) + OMR Reviews Pricing | flexopus.com / omr.com | https://www.flexopus.com/en/pricing ; https://omr.com/de/reviews/product/flexopus/pricing | 2026-12-06 | Herstellerangabe/Portal | Plattformgebühr €100/Jahr (annual) bzw. €10/Monat + €10 Setup; Starter 1,59 €/Asset/Monat; Display 5 €/Monat |
| 64 | Flexopus Datenschutz/AVV | Flexopus | https://www.flexopus.com/legal-page/auftragsverarbeitungsvertrag ; https://www.flexopus.com/legal-page/datenschutz-privatsphare | 2026-12-06 | Herstellerangabe | AVV Art. 28 DSGVO; Hosting bei Hetzner (DE) |
| 65 | Flexopus Datensicherheit ISO 27001 | Flexopus | https://www.flexopus.com/legal-page/datensicherheit | 2026-12-06 | Herstellerangabe | ISMS, Hosting Hetzner, DSGVO |
| 66 | Best Space Management Software 2026 / Meeting Room Booking 2026 | skedda.com | https://www.skedda.com/blog/best-space-management-software ; https://skedda.com/insights/best-meeting-room-booking-software | 2026-12-06 | Portal | Per-User vs per-Resource; Envoy Reservations $60/resource/yr; Robin G2 4,4/5 (~220) |
| 67 | Robin G2 | skedda (s. 66) | https://skedda.com/insights/best-meeting-room-booking-software | 2026-12-06 | Portal | Robin: per user/month (unpublished), G2 4,4/5 |
| 68 | Envoy Pricing | Envoy | https://envoy.com/pricing/ | 2026-12-06 | Herstellerangabe | Visitors Premium $362/location/month (jährl.) |
| 69 | Desk booking software 2026 (Guideflow) | guideflow.com | https://www.guideflow.com/blog/desk-booking-software | 2026-12-06 | Portal | Envoy Desks $5/resource/Monat; Archie $2,80/Desk; Tactic $3 |
| 70 | Best Desk Booking Software 2026 (Officely) | getofficely.com | https://getofficely.com/best-desk-booking-software | 2026-12-06 | Portal | deskbird ab $3.75/active user/Monat (13.11.2026) |
| 71 | Calendly Pricing 2026 | meetergo.com/en/magazine/calendly-plans | https://meetergo.com/en/magazine/calendly-plans | 2026-12-06 | Portal (Preise geprüft 01.09.2026) | Free $0, Standard $10, Teams $16/Seat/Monat (jährl.), Enterprise ab $15k/Jahr |
| 72 | meetergo Preise | meetergo GmbH | https://meetergo.com/preise | 2026-12-06 | Herstellerangabe | ab 12,90 €/User/Monat (jährl.); Suite 29,90 € (1. Jahr) |
| 73 | MRBS — Meeting Room Booking System | SourceForge | https://sourceforge.net/projects/mrbs/ ; https://mrbs.sourceforge.io/ | 2026-12-06 | OSS-Projekt | PHP/MySQL/PostgreSQL, GPL, Multi-Site |
| 74 | Open-Source Meeting Room Booking Systems 2026 (MRBS 1.12.2, 26.5.2026) | opencals.com | https://opencals.com/blog/open-source-room-booking-system | 2026-12-06 | Portal | MRBS 1.12.2 Mai 2026, aktiv; GPLv2 (vizitorapp.com) |
| 75 | LibreBooking (Fork of Booked Scheduler) | GitHub LibreBooking | https://github.com/LibreBooking/librebooking | 2026-12-06 | OSS-Repo | GPL-3.0; letzter OSS-Release von Booked 2020 |
| 76 | Booked Scheduler / LibreBooking Vergleiche | koalendar.com | https://koalendar.com/blog/free-meeting-room-booking-system | 2026-12-06 | Portal | LibreBooking = Community-Fork |
| 77 | Cal.com — open source scheduling | cal.com (via Portale) | https://livemy.app/blog/self-host-cal-com ; https://dev.to/beton/calcom-pricing-teardown-2026-4j40 | 2026-12-06 | Portal/OSS | AGPLv3/MIT (Quellen differieren — AGPL laut mehreren Portalen); self-hosted ~$10–25/Monat Infra |
| 78 | Cal.com Pricing | appscribed.com | https://appscribed.com/software/cal-com-review/ | 2026-12-06 | Portal | OSS kostenlos; Cloud-Tiers |
| 79 | Raumpostfächer erstellen/verwalten | Microsoft Learn | https://learn.microsoft.com/de-de/exchange/recipients/room-mailboxes ; https://learn.microsoft.com/de-de/exchange/recipients-in-exchange-online/manage-resource-mailboxes | 2026-12-06 | Hersteller Doku | Raumpostfächer in Exchange Online inkl.; Auto-Accept |
| 80 | Raumpostfächer ohne Aufpreis | theroroomdisplay.com | https://www.theroomdisplay.com/de/blog/microsoft-365-room-mailbox-setup/ | 2026-12-06 | Fachportal | Raumpostfächer ohne Aufpreis in Exchange Online enthalten |
| 81 | Microsoft Places Licensing 2026 | Microsoft Learn / virtuosftware.com | https://learn.microsoft.com/en-us/microsoft-365/places/what-is-places/license-requirements ; https://www.virtosoftware.com/microsoft-365-guides/microsoft-places-licensing/ | 2026-12-06 | Hersteller Doku/Portal | Seit 1.4.2026 Kernfunktionen in allen Plänen; Teams Premium/Space-Lizenz für Premium; ~$2/Desk/Monat |
| 82 | Places Premium Is Now Free (1.4.2026) | meetingroom365.com | https://www.meetingroom365.com/blog/microsoft-places-premium-free/ | 2026-12-06 | Portal | Raum-/Desk-Pool-Buchung ohne Zusatzkosten seit 1.4.2026 |
| 83 | Places Licensing Changes April 2026 | hybridhero.com / elia.io | https://hybridhero.com/blog/it/microsoft-places-licensing ; https://www.elia.io/blog/microsoft-places-overview | 2026-12-06 | Portal | per-space licensing; Quick book teils Copilot-Lizenz |
| 84 | Meeting Room Booking in Google Workspace 2026 | theroomdisplay.com | https://www.theroomdisplay.com/blog/google-workspace-meeting-room-booking-guide-2026/ | 2026-12-06 | Portal | Ressourcenbuchung in jedem kostenpflichtigen Workspace-Tarif inkl. |
| 85 | Share room and resource calendars | Google Workspace Help | https://knowledge.workspace.google.com/admin/calendar/share-room-and-resource-calendars | 2026-12-06 | Hersteller Doku | Ressourcenbuchung durch Hinzufügen zum Termin |
| 86 | Google Workspace Preise DE | seibert.group | https://googlecloud.seibert.group/produkte/google-workspace/preise | 2026-12-06 | Reseller (Google Partner) | Starter 6,80 €, Standard 13,60 €, Plus 21,10 €/Nutzer/Monat (jährl.) |
| 87 | Google Workspace Kosten 2026 | letsbecrazy.de / workspaceradar.com / najar.ai | https://letsbecrazy.de/google-workspace-kosten/ ; https://workspaceradar.com/google-workspace-pricing | 2026-12-06 | Portale | 6,80/13,60/21,10 €; Monatstarif Starter 8,10 € (copa-webservices.de); offizielle Seite workspace.google.com/pricing?hl=de |
| 88 | M365 Pricing and Packaging Updates (July 2026) | Microsoft Licensing | https://www.microsoft.com/en-us/licensing/news/2026-m365-packaging-pricing-updates | 2026-12-06 | Herstellerangabe | Ankündigung 4.12.: Business Premium unverändert $22; weitere Pläne erhöht |
| 89 | M365 Price Increase 2026 (US-Preise) | briansgagne.com / team-data.de / globevm.com | https://briansgagne.com/blog/microsoft-365-price-increase ; https://team-data.de/microsoft-365-business-preise-seit-juli-2026/ | 2026-12-06 | Fachportale | Basic $6→$7, Standard $12.50→$14, Premium $22, F1 $2.25→$3, F3 $8→$10 ab 1.7.2026 |
| 90 | M365 Preiserhöhung Juli 2026 (DE) | hagel-it.de / mt-computerservice.de / aurum-consulting.de / ad-hoc-news.de | https://www.hagel-it.de/microsoft-365-insights/microsoft-365-preiserhoehung-2026 ; https://mt-computerservice.de/blog/microsoft-365-preiserhoehung-juli-2026 ; https://aurum-consulting.de/en/2026/microsoft-365-price-increase-2026/ | 2026-12-06 | Fachportale | +12 % Business Standard (→14,00), Premium unverändert, F1 +33 %, F3 +25 %, E3 +8 % |
| 91 | M365 Business Preise DE 2026 | microsoft.com / kostenfrage.com / nbs.gmbh | https://www.microsoft.com/de-de/microsoft-365/business/microsoft-365-plans-and-pricing ; https://kostenfrage.com/microsoft-365-kosten-2026/ | 2026-12-06 | Hersteller/Portal | Offizielle DE-Preisseite (JS); Reseller: Basic ~7 €, Standard ~14 €, Premium ~22 € netto jährl. |
| 92 | F1/F3 Frontline Preise Juli 2026 | itsupporthub.ca / aguidetocloud.com | https://www.itsupporthub.ca/microsoft-365-f1-vs-f3-warehouse-staff/ ; https://www.aguidetocloud.com/licensing/microsoft-365-frontline/ | 2026-12-06 | Portale | F1 $3, F3 $10 ab 1.7.2026; Shifts in Frontline-Plänen |
| 93 | Microsoft Bookings — Übersicht/Lizenzen | Microsoft Learn | https://learn.microsoft.com/de-de/microsoft-365/bookings/bookings-overview | 2026-12-06 | Hersteller Doku | Bookings inkl. in Business Basic/Standard/Premium, E/A, F1/F3, Teams Essentials/Premium |
| 94 | Workforce Management Software Market 2026–2031 | Mordor Intelligence / Research and Markets | https://www.mordorintelligence.com/industry-reports/workforce-management-software-market ; https://www.researchandmarkets.com/reports/4535792/ | 2026-12-06 | Marktforscher (Fremdschätzung) | 9,76 Mrd. $ 2026 → 12,04 Mrd. $ 2031, CAGR 4,29 % |
| 95 | Workforce Management Software Market 2026–2035 | GMInsights | https://www.gminsights.com/industry-analysis/workforce-management-software-market | 2026-12-06 | Marktforscher (Fremdschätzung) | 11,77 Mrd. $ 2026 → 20,84 Mrd. $ 2035, CAGR 6,55 % |
| 96 | Workforce Management Market 2026–2030 | MarketsandMarkets | https://www.marketsandmarkets.com/Market-Reports/workforce-management-market-27548173.html | 2026-12-06 | Marktforscher (Fremdschätzung) | 10,6 Mrd. $ 2026 → 15,67 Mrd. $ 2030, CAGR 10,4 % |
| 97 | HR Software Market 2026–2033 | Grand View Research | https://www.grandviewresearch.com/industry-analysis/hr-software-market | 2026-12-06 | Marktforscher (Fremdschätzung) | 23,0 Mrd. $ 2026 → 56,3 Mrd. $ 2033 |
| 98 | DACH HR Software Market 2025 (+10,5 %) | Worktech Advisory | https://www.worktech-advisory.com/post/65f1eeaa | 2026-12-06 | Studie (Fremdschätzung) | Top-25 DACH HR-Software: 2,93 Mrd. € 2025 |
| 99 | HR-Software-Ranking 2026 Top 25 / Marktüberblick | Haufe | https://www.haufe.de/personal/hr-management/hr-software-die-groessten-anbieter_80_437646.html ; https://www.haufe.de/personal/hr-management/marktuebersicht-hr-software_80_554182.html | 2026-12-06 | Fachmedium | DACH-Markt wächst zweistellig; KI-Agenten-Plattformen 2026 |
| 100 | Desk Booking Software Market 2026–2032 | Research and Markets | https://www.researchandmarkets.com/reports/5868491/desk-booking-software-market-global-forecast | 2026-12-06 | Marktforscher (Fremdschätzung) | 181,15 Mio. $ 2026 → 286,08 Mio. $ 2032, CAGR 8,2 % |
| 101 | Resource booking software market 2025 (2,81 Mrd. $) | Research and Markets (via archieapp.co) | https://archieapp.co/blog/meeting-room-booking-software-guide/ | 2026-12-06 | Marktforscher/Portal | breiteres Resource-Booking-Marktvolumen |
| 102 | Meeting Room Booking System Software Market | SkyQuest | https://www.skyquestt.com/report/meeting-room-booking-system-software-market | 2026-12-06 | Marktforscher (Fremdschätzung) | >2,5 Mrd. $ bis 2032, CAGR 6,2 % |
| 103 | German SaaS Market 2026 (>15 Mrd. € 2025) | quotaengine.com (zitiert Statista) | https://www.quotaengine.com/blog/german-saas-market-2025-complete-guide-to-software-as-a-service-landscape-in-germany/ | 2026-12-06 | Portal/Statista (Fremdschätzung) | DE-SaaS-Marktgröße |
| 104 | HR-Software-Markt Deutschland 2026 (Destatis 54 % Cloud) | find-your-hr.de | https://find-your-hr.de/de/hr-software-markt-deutschland-2026/ | 2026-12-06 | Portal (Destatis-Zitat) | 54 % der UN ≥10 MA nutzten 2025 kostenpfl. Cloud-Dienste |
| 105 | Nextcloud Presseinformationen (ISV-Programm 2.7.2026) | Nextcloud | https://nextcloud.com/press/ ; https://nextcloud.com/blog/nextcloud-hub26-winter/ | 2026-12-06 | Herstellerangabe | >500.000 Server; App-Ökosystem soll verzehnfacht werden |
| 106 | Nextcloud App Store API v1 | Nextcloud | https://apps.nextcloud.com/api/v1/apps.json ; https://apps.nextcloud.com/api/v1/categories.json | 2026-12-06 | API (offiziell) | 1.050 Apps; Details siehe nextcloud-app-store-planung.md |

*Hinweis:* Einzelne Vergleichsportale (rankite, sameteampartners, guideflow u. a.) veröffentlichen Preisstände zu unterschiedlichen Zeitpunkten (teilweise Juni–Nov. 2026); wo sie divergieren, ist die Spanne angegeben und die Quelle als Portal gekennzeichnet. Nicht öffentlich verfügbare Preise (Robin, Quinyx, shyftplan, Personio-Detailkonditionen, Vivendi) sind als „nicht öffentlich" markiert.
