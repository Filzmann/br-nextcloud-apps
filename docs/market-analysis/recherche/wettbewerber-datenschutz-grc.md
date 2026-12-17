# Markt- und Wettbewerbsrecherche: DSGVO-Compliance-Tooling (VVT, DSAR, DPIA, Incident) sowie IAM/GRC (Berechtigungsmanagement, Access Review, Audit) — DE & Europa

- **Abruf-/Analysedatum:** 2026-12-06 (UTC)
- **Rechercheur:** Markt- und Wettbewerbs-Recherche (automatisierte Websuche + manuelle Seitenprüfung)
- **Konfidenzschema dieser Datei:**
  - **[FACT]** = belegte Tatsache mit Quelle (Quellen-Nr. siehe Quellenverzeichnis, z. B. [Q1])
  - **[HERSTELLERANGABE]** = Hersteller-/Anbieterangabe, als solche gekennzeichnet, nicht unabhängig verifiziert
  - **[FREMD-SCHAETZUNG]** = Schätzung Dritter (Portal/Studie/Blog), als solche gekennzeichnet
  - **[EIGENE-ANNAHME]** = eigene Annahme/Schätzung des Rechercheurs
  - **[UNBEKANNT]** = nicht öffentlich dokumentiert
- **Vertraulichkeit:** Alle Suchanfragen wurden kategoriesprachlich/generisch formuliert; keine internen Projekt-, Repo-, App- oder Kundennamen wurden an externe Suchdienste gesendet. (Hinweis: In den Suchergebnissen tauchte ein öffentliches GitHub-Repo eines Nextcloud-App-Entwicklers auf; es wird hier bewusst **nicht** namentlich aufgeführt.)

---

## 1. Uebersicht

### 1.1 DSGVO-Compliance-Tooling (VVT Art. 30, DSAR Art. 15–22, DPIA Art. 35, Datenpannen Art. 33/34)

- **Preisbandbreiten 2026 (KMU 20–250 MA):** EU-Plattform mit den drei Kernmodulen VVT + DSFA + Betroffenenanfragen: **2.000–12.000 €/Jahr**; Kleinstunternehmen 500–2.000 €/Jahr; Enterprise-Suiten (OneTrust) **ab ~30.000 €/Jahr** (40.000 € genannt) [Q1] [FREMD-SCHAETZUNG/Portal]. Reine Einstiegs-Software ab **~79 €/Monat**, Einstiegsbündel mit externem DSB ab **~89 €/Monat**; externe DSB solo 300–1.500 €/Monat [Q1] [FREMD-SCHAETZUNG]. Modul-Bandbreiten: VVT Art. 30: 600–3.000 €/Jahr; DSFA Art. 35: 500–2.500 €/Jahr; AVV Art. 28: 400–2.000 €/Jahr [Q1] [FREMD-SCHAETZUNG]. Manuelle Alternative: 300–800 Stunden Handarbeit/Jahr für VVT/AVV/DSFA [Q1] [FREMD-SCHAETZUNG].
- **Marktstruktur:** (a) **US-Enterprise-Plattformen** (OneTrust, Osano, TrustArc, Securiti/Veeam, Transcend, BigID, DataGrail, Ketch, Ethyca) — **publizieren keine Einstiegspreise**, gemeldete Käufer-Medianen deutlich höher; DSAR-Automatisierung + Data Mapping sind die Kernfunktionen [Q8][Q9] [FREMD-SCHAETZUNG]; (b) **deutsche/europäische DSMS** mit teils öffentlichen Preisen: heyData **ab 59 €/Monat**, 2b Advice (Marke **Ailance**) **Starter 49,90 €/Monat, Essential 199,90 €, Premium 599,90 €, Professional 1.490,90 €** (jährlich, Pay-per-use-Credits), Proliance 360 **ab 118–199 €/Monat**, caralegal, DataGuard (Beratung + Tool), Kertos, SECJUR, activeMind, Kopexa, CIVAC, frag.hugo (Hugo DSB **ab 149 €/Monat inkl. DSAR-Portal**) [Q2][Q3][Q5][Q6][Q7] [FACT/FREMD]; (c) **OSS/Self-Hosted**: verinice (Open-Source-ISMS/DSMS, GPLv3, SerNet — deckt DSGVO/VVT ab), CISO Assistant, eramba Community, SimpleRisk Core [Q24][Q25][Q28][Q29] [FACT]; (d) **Status quo: Excel/Word + externe DSB** [Q1][Q21].
- **DSAR (Art. 15):** Frist **1 Monat + 2 Monate Verlängerung** (Art. 12 Abs. 3) [Q3] [FACT]; 9 Anbieter mit DSAR als Produktfunktion identifiziert (6 DACH: Kertos, caralegal, DataGuard, heyData, Proliance, secjur; 3 global: BigID, OneTrust, Osano); nur heyData (ab 59 €) und Proliance (ab 118 €) veröffentlichen Preise; 5 von 9 bieten zusätzlich externen DSB [Q3] [FACT]. CMPs (Usercentrics) bearbeiten **keine** DSARs [Q3] [FACT].
- **DPIA (Art. 35):** dynamische DPIA-Workflows bei BigID, DataGuard, proliance, Dastra, PwC (Store-Produkt) [Q11][Q12][Q13] [FACT/HERSTELLER].
- **Incident/Datenpannen (Art. 33):** 72-Stunden-Frist; Tools mit EDSA-konformer Risikobewertung + Melde-Workflow: Priverion, SimpleAct (Open-Source-Ansatz auf GitHub) [Q14][Q15]; NIS2 verlangt zusätzlich Frühwarnung binnen 24 h (§ 32 BSIG-E) [Q16] [FACT].
- **Regulatorischer Druck:** Bitkom-Umfrage 09/2026: **9 von 10 Unternehmen in DE wollen Datenschutz-Reform; 76 % finden die Aufsichtsbehörden wenden die DSGVO zu streng an** [Q26, AFP] [FACT]. 18 deutsche Aufsichtsbehörden, koordinierte Prüfaktionen [Q1] [FACT/FREMD].

### 1.2 IAM / GRC (Berechtigungsmanagement, Rezertifizierung, Access Review, Audit)

- **Zwei Produktlager [Q34] [FACT]:** (a) **Identity Provider/SSO** (Microsoft Entra ID, Okta, Keycloak OSS, ZITADEL, authentik, Ory, Authelia, Auth0, JumpCloud, Ping, OneLogin) und (b) **Identity Governance & Administration (IGA)** für Berechtigungsmanagement/Rezertifizierung: SailPoint, Saviynt, Okta Identity Governance, **Microsoft Entra ID Governance**, Omada (Kopenhagen), **tenfold (Wien)**, One Identity, IBM, Oracle, RSA, CyberArk/Idira, C1 [Q35].
- **Preise:** Microsoft-Liste: **Entra ID P1 7 $/Nutzer/Monat, P2 10 $/Nutzer/Monat**; Entra Suite 12 $/Nutzer/Monat (erfordert P1) [Q38][Q39] [FACT]. Okta Workforce Identity: Published Plans, Governance additiv [Q40] [FACT/FREMD]. Enterprise-IGA allgemein: häufig **ab ~6–10 $/Nutzer/Monat**, meist nur auf Anfrage [Q37][Q41] [FREMD-SCHAETZUNG]. **Keycloak: OSS, kostenlos, Self-Hosted** (kein Per-User-Preis; Betriebsaufwand) [Q37][Q44] [FACT]. Auth0 B2C Essentials ab 35 $/Monat [Q47] [FACT].
- **Access Review / Rezertifizierung:** dedizierte Tools: SailPoint, Saviynt, Veza, Omada, Lumos, One Identity, Zenphi, Zluri, Okta, Entra; geschlossene Remediation (automatisches Revoke + Audit-Log) als Unterscheidungsmerkmal [Q42][Q43] [FACT/FREMD]. Deutsche Anbieter für Berechtigungsmanagement: **tenfold** (automatische Rezertifizierung durch Dateneigentümer, Self-Service, AD/Azure-AD-Connector) [Q48][Q49], **FSP ORG** (Rezertifizierung ad hoc + turnusmäßig, SoD-Prüfung, Azure-AD-Konnektor) [Q50] [FACT/HERSTELLER].
- **GRC (allgemein, inkl. DSGVO/ISO 27001/NIS2):** OSS/Self-Hosted: **eramba Community (kostenlos, Enterprise gegen yearly flat fee)**, **SimpleRisk Core (free OSS, unlimited users; Extras flat-rate)**, MONARC, CISO Assistant, GovReady; Enterprise: Archer, ServiceNow IRM, OneTrust [Q28][Q29][Q30][Q31][Q32][Q33] [FACT]. Achtung: eramba-Lizenz erlaubt Modifikation nur für eigenen Gebrauch, keine Weitergabe [Q31] [FACT].
- **Bedrohungskontext:** Verizon DBIR 2026: missbrauchte Zugangsdaten in **39 % der Datenlecks** [Q51] [FACT] — treibt NIS2-getriebenes Berechtigungsmanagement.
- **Nextcloud-Ökosystem (Self-Hosted-Plattform):** App-Store-/GitHub-Angebote für Permission-Audit: **Share Review** (nextcloud/sharereview: aggregiert Shares aus Files, Talk, Deck, Teams, Federation; Review, Export, Audit-Reports) [Q53], **Share Audit Dashboard** [Q54], **User Rights Overview** [Q55], **access-matrix** (SIDEZRU: Admin-Zugriffsmatrix pro Gruppe, über appconfig) [Q56]; Nextcloud Enterprise wirbt mit Compliance-Features (AVV, Audit-Logs) [Q57]. DSGVO-Apps für Nextcloud sind laut Fachblogs **technische Hilfsmittel, kein Ersatz für VVT/DPIA** externer Systeme [Q58][Q59] [FACT/FREMD].

---

## 2. Wettbewerber / Produkte

### 2.A DSGVO-Compliance-Tooling

#### 2.A.1 US-Enterprise-Plattformen: OneTrust, Osano, TrustArc, Securiti, Transcend, BigID, DataGrail, Ketch
- **Typ:** SaaS (US) | **URLs:** onetrust.com, osano.com, trustarc.com, securiti.ai (seit Übernahme durch Veeam [Q9]), transcend.io, bigid.com, datagrail.io, ketch.com
- **Funktionsumfang [HERSTELLERANGABE]:** Data Mapping, DSAR-Automatisierung (Art. 12–23), Consent, DPIA/PIA-Workflows (BigID: dynamische PIA [Q11]), Cookie-Banner, Vendor-Risk [Q8][Q9][Q11].
- **Preise:** **keine veröffentlichten Einstiegspreise**; laut buyersreports "reported buyer data" mit Medianen deutlich über den EU-Anbietern; OneTrust Enterprise-Suiten **ab ~30.000 €/Jahr** [Q1][Q8] [FREMD-SCHAETZUNG]. Osano wird in Vergleichen als günstigste Alternative der Gruppe geführt [Q8].
- **Relevanz:** Enterprise-Standard; für KMU preislich meist über Budget [EIGENE-ANNAHME auf Basis Q1/Q8].

#### 2.A.2 heyData — DSGVO-Einstieg DE
- **Anbieter:** heyData GmbH (Berlin) | **Typ:** SaaS | **URL:** https://heydata.de/
- **Preise [FACT]:** **Starter ab 59 €/Monat** (Preisseite, zitiert in [Q2][Q3][Q6]); DSB-Bündel verfügbar [Q3][Q6]. Hosting DE/EU-Server laut Anbieter [Q7]. VVT, TOM, DSAR, KI-Inventar [Q5][Q6].
- **Relevanz:** günstigster dokumentierter Einstieg im deutschen DSMS-Markt.

#### 2.A.3 2B Advice (Produktmarke Ailance)
- **Anbieter:** 2B Advice GmbH | **Typ:** SaaS | **URL:** https://2b-advice.com/de/datenschutz-software/
- **Preise [FACT, zitiert in Q2]:** Pay-per-use-Credits, jährliche Zahlung: **Starter 49,90 €, Essential 199,90 €, Premium 599,90 €, Professional 1.490,90 €/Monat** zzgl. MwSt.; Enterprise/Ultima auf Anfrage.
- **Funktionen [HERSTELLERANGABE]:** TOM über Data Lifecycle, PrIME® beobachtet kritische Datenströme und zeigt bei Panne Meldepflichten [Q19].

#### 2.A.4 Proliance 360 — Tool + externer DSB aus einer Hand
- **Anbieter:** Proliance GmbH (datenschutzexperte.de) | **Typ:** SaaS + Service | **URL:** https://www.proliance.ai/
- **Preise [FACT]:** Software **ab 118 €/Monat** (Kertos) bzw. ab 199 € (teamazing) [Q3][Q5]; **externer DSB ab ~125–199 €/Monat** [Q2][Q5]. DSFA-Modul mit Vorlagen inkl. KI-Systemen [Q13].

#### 2.A.5 DataGuard / caralegal — Beratung + Plattform (DE)
- **DataGuard:** DSFA/Risk-Assessments mit Vorlagen [Q12]; Tool+DSB; Preise auf Anfrage [Q2][Q5][Q22]. **caralegal:** Enterprise-Plattform DE, DSGVO + ISO 27701, Preise auf Anfrage [Q4][Q22]. Beide auf DE/EU-Servern [Q7].

#### 2.A.6 Kertos / SECJUR / activeMind / Kopexa / CIVAC / frag.hugo — weitere DACH-DSMS
- **Kertos:** Multi-Framework (DSGVO + ISO 27001 + AI Act) [Q4]; DSAR-Funktion [Q3]; Preise auf Anfrage [Q3]. **SECJUR:** plattformgetrieben, Preise auf Anfrage [Q2]. **activeMind.cloud:** TOM-Vorschläge pro Themenbereich, Reifegrad-Dashboard [Q18]; Preise [UNBEKANNT]. **Kopexa:** DSAR-Workflows (Identitätsprüfung, Vorlagen, PDF-Export) [Q3b]; Preise [UNBEKANNT]. **frag.hugo (Hugo DSB):** DSAR-Portal **ab 149 €/Monat** inkl. Workflow für 18 DACH-Aufsichtsbehörden + KI-Auto-Response [Q7]. **CIVAC:** Compliance-Plattform + Officer-as-a-Service für alle bestellpflichtigen Beauftragten-Rollen; NIS2-24h-Frühwarnung [Q16].
- Vergleichsübersichten: 12–16 Anbieter im DACH-Markt [Q2][Q4][Q22]; KMU-Preise 2026 ab ~59 €/Monat [Q6].

#### 2.A.7 eRecht24 / Dr. Datenschutz — Rechtstexte-Generatoren + DSMS
- **eRecht24:** Datenschutz-Management-Software (Dokumentationen, AV-Verträge, VVT, TOM) [Q20]; Preise [UNBEKANNT]. Positionierung eher für Webseiten/Online-Shops + KMU [Q20].

#### 2.A.8 OSS / Self-Hosted: verinice, CISO Assistant, eramba Community, SimpleRisk Core
- **verinice (SerNet):** Open-Source-ISMS/DSMS (GPLv3), deckt ISO 27001, BSI IT-Grundschutz, **DSGVO/VVT**, NIS2, BCM ab [Q25][Q26] [FACT]; Community kostenlos; PRO kommerziell; klassische Version Verkauf endet 31.12.2026, Nachfolger verinice.cloud / verinice.onprem [Q25] [FACT/HERSTELLER].
- **eramba Community:** kostenlose Open-GRC-Plattform; Enterprise gegen yearly flat fee, keine Per-User-Limits [Q28]; Lizenz: Modifikation nur für eigenen Gebrauch [Q31] [FACT].
- **SimpleRisk Core:** free OSS GRC, unlimited users, produktiv einsetzbar; Extras (API, AI, BCM, SSO) flat-rate [Q29] [FACT/HERSTELLER].
- **CISO Assistant Community, MONARC, GovReady:** weitere OSS-GRC-Optionen [Q24][Q30][Q33].
- **Kostenfalle Self-Hosting:** Betrieb, Updates, Backups eigene IT [EIGENE-ANNAHME auf Basis Q24/Q32]. Generischer Open-Source-Stack auf EU-Servern als DSGVO-Basis beschrieben [Q23].

#### 2.A.9 Incident-/Datenpannen-Management
- **Priverion:** GDPR-Incident-Management: Erkennung → EDSA-konforme Risikobewertung → Meldung < 72 h, Multi-Entity [Q14] [HERSTELLERANGABE]; Preise [UNBEKANNT].
- **SimpleAct:** DSGVO-Modul mit VVT, DSFA, TOM, AVV, Betroffenenanfragen, **Datenpannen**, Löschfristen, Einwilligungen, Drittlandtransfers, KI-Inventar; Open-Source-Ansatz auf GitHub [Q15] [FACT/HERSTELLER].
- **Rechtsrahmen [FACT]:** Art. 33: Meldung binnen **72 h** an Aufsichtsbehörde; Art. 34: Benachrichtigung Betroffener bei hohem Risiko; Ausnahmen (z. B. verschlüsselte Daten) [Q17]; NIS2: zusätzliche 24-h-Frühwarnung [Q16]. 16 Landesbehörden + BfDI; Meldewege je Behörde unterschiedlich (LDI-Warnung: zu niedrige Risikoeinschätzung = keine Weiterleitung) [Q16b] [FREMD].

### 2.B IAM / GRC / Berechtigungsmanagement

#### 2.B.1 Microsoft Entra ID / Entra ID Governance
- **Anbieter:** Microsoft | **Typ:** SaaS | **URL:** https://www.microsoft.com/security/business/identity-access/microsoft-entra-id
- **Preise [FACT, Listenpreise]:** **Entra ID Free / P1 7 $/Nutzer/Monat / P2 10 $/Nutzer/Monat**; **Entra Suite 12 $/Nutzer/Monat** (setzt P1 voraus; enthält Identity Governance, Lifecycle Workflows, Private/Internet Access) [Q38][Q39] [FACT]. P2 enthält Access Reviews, Entitlement Management, Lifecycle Workflows [Q39] [FACT].
- **Funktionen [FACT]:** Access Reviews/Zertifizierungskampagnen, Lifecycle Workflows (Onboarding/Offboarding), risk-based Conditional Access (P2) [Q39][Q40].

#### 2.B.2 Okta Workforce Identity / Okta Identity Governance
- **Preise:** Published Plans; Governance-Features (Access Certification, Lifecycle Management) additiv/auf Anfrage [Q40] [FACT/FREMD]; Enterprise-IAM-Branchenbenchmark ~6–10 $/Nutzer/Monat [Q41] [FREMD].
- **Relevanz:** Standard in nicht-Microsoft-Stacks [Q40].

#### 2.B.3 SailPoint / Saviynt / Omada / One Identity / Veza / Zluri / Lumos / C1
- **SailPoint Identity Security Cloud:** IGA-Kategorie-Leader für Enterprise (20.000+ Identities) [Q35][Q36]; Saviynt als cloud-native Alternative mit PAM [Q36]; **Omada** (Kopenhagen) als EU-SaaS für Mittelstand mit GDPR/NIS2/SOX-Evidence-Fokus [Q34][Q36]; Preise alle auf Anfrage **[UNBEKANNT]**; IGA-Einstieg allgemein ab ~8 $/Nutzer/Monat genannt [Q37] [FREMD].
- **Access-Review-Spezialisten:** Veza, Zluri, Lumos, C1, Zenphi — SaaS-App-Governance mit Zertifizierungskampagnen und closed-loop Remediation [Q42][Q43] [FACT/FREMD]; Preise **[UNBEKANNT]**. Google Cloud IAM Recommender für GCP [Q42a].

#### 2.B.4 Keycloak (+ OSS-Alternativen) — Self-Hosted IAM
- **Anbieter:** Keycloak-Community (Red Hat) | **Typ:** OSS, Self-Hosted | **URL:** https://www.keycloak.org/
- **Funktionen [FACT]:** OIDC/SAML, SSO, MFA, User Federation, Identity Brokering, Admin-Console; **kein Per-User-Preis** [Q37][Q44] [FACT]. Betriebsaufwand (HA, Updates, Sicherheit) liegt beim Betreiber [Q46] [FREMD].
- **Alternativen 2026 [FACT]:** ZITADEL (Multi-Tenant, SCIM), authentik (full IdP), Ory (headless/API-first), Authelia (Reverse-Proxy-Apps), Gluu, FusionAuth, SuperTokens, Logto, Casdoor [Q44][Q45]. Auth0 (Okta) B2C Essentials ab 35 $/Monat als hosted Gegenpol [Q47] [FACT].

#### 2.B.5 tenfold — Berechtigungsmanagement DACH (Wien)
- **Anbieter:** tenfold security GmbH | **Typ:** SaaS/On-Prem | **URL:** https://www.tenfold-security.com/
- **Funktionen [HERSTELLERANGABE]:** automatisches Berechtigungsmanagement (AD/Azure AD), Rezertifizierungsprozess: Dateneigentümer bestätigt/entzieht Rechte turnusmäßig, Self-Service für Fachbereiche, Reportings [Q48][Q49]. Preise **[UNBEKANNT]**. Mitbewerber: FSP ORG (SoD-Prüfung, Ad-hoc-Rezertifizierung) [Q50].

#### 2.B.6 GRC-Plattformen (allgemein)
- **SaaS:** OneTrust, Vanta, Drata, Sprinto, Secureframe, ISMS.online, Cyberday, Responsum, Dastra, Witik, Cerivo, GlobalSuite [Q4][Q32]; **Self-Hosted/OSS:** eramba, SimpleRisk, MONARC, CISO Assistant, GovReady, verinice; **Enterprise On-Prem:** Archer, ServiceNow IRM; **SECORA** (im eigenen M365-Tenant) [Q32] [FACT]. Treiber: NIS2 + DORA [Q33] [FACT].

#### 2.B.7 Nextcloud-Ökosystem: Permission-Audit-Apps (Self-Hosted-Kollaborationsplattform)
- **Share Review** (offizielle Nextcloud-App, github.com/nextcloud/sharereview): aggregiert Shares aus Files, Talk, Deck, Teams, Federation; Review, Verwaltung, **Export von Audit-Reports** [Q53] [FACT].
- **Share Audit Dashboard** (App Store): visueller Audit-Überblick aller Shares einer Instanz [Q54]; **User Rights Overview** [Q55]; **access-matrix** (SIDEZRU, GitHub): Admin-Zugriffsmatrix pro Gruppe in einer Tabelle, Bulk-Operationen, Speicherung über Standard-appconfig [Q56] [FACT].
- **Nextcloud Enterprise:** Compliance-Paket (AVV-/Subprocessor-Tracking, Audit-Logs, Verschlüsselung) laut Hersteller [Q57] [HERSTELLERANGABE].
- **Grenze:** DSGVO-Apps in Nextcloud sind technische Hilfsmittel und ersetzen kein VVT/DPIA für externe Systeme; VVT für Nextcloud-Nutzung selbst muss Kategorien (Beschäftigte, Kunden, Bewerber) und Löschfristen pro Kategorie erfassen [Q58][Q59] [FACT/FREMD].
- **Relevanz:** Permission-Audit in self-hosted Umgebungen ist 2026 eine App-Store-Nische mit wenigen, aber etablierten Apps; Enterprise-Anlass für sharereview-artige Funktionen (externe Link-Shares, Federation) [EIGENE-ANNAHME auf Basis Q53–Q56].

---

## 3. Marktuebersicht

| Segment | Marktreife 2026 | Preisniveau (öffentlich) | Wettbewerbsintensität | Trends |
|---|---|---|---|---|
| DSMS US-Enterprise (OneTrust, Osano, TrustArc, Securiti, Transcend, BigID) | reif | keine Listenpreise; OneTrust ab ~30.000 €/Jahr, KMU-Kernmodule 2.000–12.000 €/Jahr [Q1] | hoch im Enterprise, Preisdruck durch EU-KMU-Tools | DSAR-Automatisierung, Data Mapping, KI-Verordnung-Module [Q5] |
| DSMS DACH (heyData, 2b Advice/Ailance, Proliance, DataGuard, caralegal, Kertos, SECJUR, activeMind, frag.hugo) | wachsend, fragmentiert | heyData ab 59 €/Monat; 2b Advice 49,90–1.490,90 €/Monat; Proliance ab 118 €; Rest auf Anfrage [Q2][Q3][Q5][Q6] | mittel-hoch; viele 12–16 Anbieter [Q2][Q4] | DSB-Bundles, KI-Inventar (AI Act), 18 Behörden-Meldewege [Q7][Q16] |
| DSAR-Spezialisten | Nische innerhalb DSMS | nur 2 von 9 mit öffentlichem Preis [Q3] | gering | Art. 12 Abs. 3 Frist-Timer + Identitätsprüfung als Standard [Q3] |
| DPIA/DSFA-Tools | Teilmodul | 500–2.500 €/Jahr Bandbreite [Q1] | gering | KI-System-DSFA wegen AI Act [Q13] |
| Incident-Management (Art. 33) | Pflichtprogramm, teils in DSMS integriert | Priverion/SimpleAct Preise [UNBEKANNT] | gering | 72-h-Workflows; NIS2 24-h-Frühwarnung zusätzlich [Q16] |
| DSMS OSS/Self-Hosted (verinice, eramba, SimpleRisk, CISO Assistant) | etabliert in Behörden/ISMS-Umfeld | kostenlos (Community); eramba Enterprise flat fee [Q25][Q28][Q29] | Nische | Souveränität; verinice classic endet 31.12.2026 → cloud/onprem [Q25] |
| IAM/IdP SaaS (Entra, Okta, Auth0) | reif | Entra P1 7 $, P2 10 $/Nutzer/Monat; Auth0 ab 35 $/Monat [Q38][Q39][Q47] | hoch | AI-Agent-Identitäten als neues Thema [Q39b] |
| IAM OSS (Keycloak, ZITADEL, authentik, Ory, Authelia) | Keycloak De-facto-Standard self-hosted [Q44] | kostenlos [Q37] | OSS-Community | Betrieb = eigener Aufwand [Q46] |
| IGA / Access Review (SailPoint, Saviynt, Omada, tenfold, Veza, Zluri, C1…) | reif Enterprise, EU-Mittelstand mit Omada/tenfold | meist auf Anfrage; Benchmark 6–10 $/Nutzer/Monat [Q41] | hoch | Rezertifizierung closed-loop; SoD; NIS2-Evidence [Q33][Q51] |
| GRC OSS (eramba, SimpleRisk, MONARC, CISO Assistant) | wachsend wg. NIS2/DORA [Q33] | Core free [Q28][Q29] | Nische | Lizenzfallen (eramba) [Q31] |
| Permission-Audit in self-hosted Plattformen (Nextcloud-Apps) | App-Store-Nische | kostenlos (Community-Apps) [Q53]–[Q56] | gering | externe Shares/Federation als Audit-Fokus [Q53] |

---

## 4. Quellenverzeichnis (Abrufdatum aller Quellen: 2026-12-06)

| Nr. | Titel | Herausgeber | URL | Quellentyp | Was daraus hervorgeht |
|---|---|---|---|---|---|
| Q1 | Was kostet DSGVO-Software? Preise im Überblick 2026 | Legiscope | https://www.legiscope.com/blog/dsgvo-software-kosten-preise.html | Fachblog (direkt abgerufen 2026-12-06) | KMU 20–250 MA: 2.000–12.000 €/Jahr Kernmodule; Kleinst 500–2.000 €; Enterprise ab 40.000 €; OneTrust ab ~30.000 €; Software ab ~79 €/Monat; DSB-Bundle ab 89 €/Monat; Modul-Bandbreiten VVT 600–3.000 €, DSFA 500–2.500 €, AVV 400–2.000 €/Jahr; 300–800 h manuelle Arbeit/Jahr; ext. DSB 300–1.500 €/Monat; 18 Aufsichtsbehörden |
| Q2 | Datenschutz-Software Vergleich 2026: 12 DSGVO-Tools im Check | suitApp | https://suitapp.de/kategorien/datenschutz-software/ | Vergleichsportal (direkt abgerufen 2026-12-06) | heyData Starter ab 59 €/Monat; Proliance DSB ab ~125 €/Monat; 2b Advice/Ailance: 49,90 / 199,90 / 599,90 / 1.490,90 €/Monat (jährlich); Usercentrics CMP; ISO 27001/NIS2-Erweiterbarkeit |
| Q3 | Betroffenenanfragen-Software im Vergleich 2026 | Kertos | https://www.kertos.io/compliance-hub/betroffenenanfragen-software (direkt abgerufen 2026-12-06) | Anbieter-Blog | 9 DSAR-Anbieter (6 DACH + BigID/OneTrust/Osano); nur heyData (59 €) und Proliance (118 €) mit öffentlichem Preis; Art. 12 Abs. 3: 1 Monat + 2 Monate; CMPs bearbeiten keine DSARs; 5 von 9 mit ext. DSB |
| Q3b | DSAR Software für DSGVO-Auskunftsanfragen | Kopexa | https://kopexa.com/de/dsar | Hersteller | DSAR-Workflows: Identitätsprüfung, Vorlagen, Fristen, PDF-Export |
| Q4 | Compliance-Software im Vergleich: 16 Anbieter, Preise | Kertos | https://www.kertos.io/compliance-hub/beste-compliance-software-deutschland | Anbieter-Blog | 16 Anbieter; DSGVO+ISO 27001 u. a.: Kertos, DataGuard, Proliance, activeMind, heyData, CIVAC, Kopexa; ISO 27701: Kertos, caralegal |
| Q5 | DSGVO + KI-VO-Compliance-Software: 8 Anbieter 2026 | teamazing | https://www.teamazing.de/blog/dsgvo-ki-vo-compliance-software-vergleich/ | Fachblog | caralegal, DataGuard, OneTrust, TrustArc mit kombinierten DSGVO+KI-Modulen; Proliance ab 199 €, heyData ab 89 €; Band 1 ab 49–290 €/Monat |
| Q6 | DSGVO-Software für KMU: 5 Anbieter im Vergleich 2026 | Certiscan | https://certiscan.de/blog/dsgvo-software-kmu-vergleich | Fachblog | KMU-DSGVO 2026 ab ~59 €/Monat (heyData); Anbieter: DataGuard, Proliance 360, heyData, Keyed, audatis MANAGER |
| Q7 | DSAR-Portal-Vergleich 2026 + Datenschutz-Software-Vergleich | frag.hugo | https://www.fraghugo.de/dsar-portal-vergleich-2026/ ; https://www.fraghugo.de/datenschutz-software-vergleich-dataguard-caralegal-kmu/ | Anbieter-Blog | Hugo DSB Standard ab 149 €/Monat inkl. DSAR-Portal, 18 DACH-Behörden, KI-Auto-Response; DataGuard/caralegal/heyData/Proliance/frag.hugo auf DE/EU-Servern |
| Q8 | Osano / OneTrust Pricing 2026; How much does DSAR software cost | Obtainer | https://obtainer.ai/blog/osano-pricing ; https://obtainer.ai/blog/onetrust-pricing ; https://obtainer.ai/blog/how-much-does-dsar-software-cost | Fachblog (reported buyer data) | Vergleichsgruppe OneTrust/DataGrail/Transcend/Ketch/TrustArc/Securiti/BigID/Osano/Ethyca; keine veröffentlichten Einstiegspreise; buyer-reported Medians; Osano als günstigste der Gruppe |
| Q9 | GDPR & CCPA Compliance Automation Tools Compared 2026 + DSAR Blog | Secure Privacy | https://secureprivacy.ai/blog/gdpr-and-ccpa-compliance-automation-6-platforms-compared-for-2026 | Fachblog | 60+ Regulatoren, Data Map, DSAR-Workflow; Securiti jetzt Teil von Veeam; Konkurrenz mit Cyera/Varonis |
| Q10 | DSGVO-Compliance-Software 2026 bewerten | Sprinto | https://sprinto.com/de/gdpr/compliance-software/ | Hersteller-Blog | Transcend setzt Art. 12–23 um (DSAR-Automatisierung) |
| Q11 | Privacy Impact Assessment Automation | BigID | https://bigid.com/de/privacy-impact-assessment-app/ | Hersteller | Dynamische PIA/DPIA-Workflows, Datenflüsse, Maßnahmen, revisionssicher |
| Q12 | DSFA / Risk Assessments | DataGuard | https://www.dataguard.de/product/datenschutz-folgenabschaetzung-dsfa-risk-assessments | Hersteller | DSFA-Vorlagen inkl. KI-Systeme, Interessenabwägung, Drittanbieterbewertungen |
| Q13 | DSFA-Modul | Proliance | https://www.proliance.ai/plattform/datenschutz-folgenabschaetzung-dsfa | Hersteller | DSFA/DPIA nach Art. 35 als Modul |
| Q14 | GDPR Incident Management Software | Priverion | https://pages.priverion.com/de/gdpr-incident-management-software-priverion | Hersteller | Datenpannen-Lebenszyklus < 72 h, EDSA-konforme Risikobewertung, Multi-Entity |
| Q15 | DSGVO-Modul (VVT, DSFA, TOM, AVV, Betroffenenanfragen, Datenpannen, Löschfristen, KI-Inventar) + Datenpannen-Leitfaden | SimpleAct | https://simpleact.de/dsgvo ; https://simpleact.de/datenpanne-melden | Hersteller (Open Source auf GitHub) | Register + Fristen in einem System; Art. 33/34-Ablauf mit Vorlagen |
| Q16 | DSGVO Datenpanne 2026: Meldepflicht, Fristen, Behörden | Beauftragten-Finder | https://beauftragten-finder.de/dsgvo-datenpanne-melden-frist-behoerde-2026 | Fachportal | 5 Schritte, 72-h-Frist; NIS2: Frühwarnung < 24 h (§ 32 BSIG-E) |
| Q16b | Datenpanne melden: alle 16 Behörden | Lukas Wiens | https://wienstechnology.com/datenpanne-melden | Fachblog | LDI: zu niedrige Risikoeinschätzung = Meldung wird nicht weitergeleitet |
| Q17 | Datenpanne melden 2026 — 72 Stunden (Art. 33) | Amtsdeutschland | https://amtsdeutschland.de/datenschutzbehoerde/datenpanne/ | Fachportal | Art. 33/34; Ausnahmen (z. B. verschlüsselte Daten) |
| Q18 | Datenschutz-Software (TOM-Modul) | activeMind.cloud | https://www.activemind.cloud/module/datenschutz/ | Hersteller | TOM-Vorschläge pro Themenbereich; Reifegrad-Dashboard für Verantwortliche/Auditoren |
| Q19 | Datenschutz-Software PrIME | 2B Advice | https://2b-advice.com/de/datenschutz-software/ | Hersteller | TOM über Data Lifecycle; Pannen-Meldepflichten bei kritischen Datenströmen |
| Q20 | Datenschutz-Management-Software | eRecht24 | https://www.e-recht24.de/datenschutz/11424-datenschutz-management-software.html | Anbieter | Dokumentationen, AV-Verträge, Verfahrensverzeichnis, TOM; Fokus Webseiten/Shops |
| Q21 | Datenschutz-Software / DSMS-Marktübersicht | BvD (Berufsverband der Datenschutzbeauftragten) | https://www.bvdnet.de/de/software/kategorie/datenschutz/ ; https://www.bvdnet.de/de/software/kategorie/datenschutzmanagementsysteme/ | Verband | Marktübersicht DSMS; Definition: VVT-Datenbanken etc. |
| Q22 | Die 5 besten Datenschutz-Tools aus Deutschland 2026 | fuentis | https://fuentis.com/de/blog/die-5-besten-datenschutz-tools-aus-deutschland-fuer-das-jahr-2026 | Anbieter-Blog | Nachweispflichten Art. 30/32/28/33; DataGuard/Proliance/heyData mit ext. DSB; caralegal/fuentis mit Entity-Strukturen |
| Q23 | DSGVO-konform arbeiten mit Open-Source-Tools | server.camp | https://server.camp/blog/dsgvo-konform-arbeiten-mit-open-source-ein-praktischer-leitfaden | Hoster-Blog | Open-Source-Stack auf EU-Servern, Checkliste |
| Q24 | Kostenlose ISMS-Software: Open Source und Free im Vergleich | fuentis | https://fuentis.com/de/blog/kostenlose-isms-software-open-source-im-vergleich | Anbieter-Blog | verinice, CISO Assistant Community, eramba Community, fuentis Free (Stand 21.10.2026) |
| Q25 | verinice Produktseite | SerNet / verinice | https://verinice.com/ ; https://verinice.com/en/products/verinice/about-verinice ; https://eu.verinice.shop/ | Hersteller | Open-Source GRC/ISMS/DSMS/BCM; classic-Verkauf endet 31.12.2026; verinice.cloud / verinice.onprem |
| Q26 | Open Source ISMS (verinice) | Security-Insider | https://www.security-insider.de/open-source-information-security-management-system-a-498935/ | Fachportal | verinice unter GPLv3 kostenlos; ISO 27001 + IT-Grundschutz + DSGVO |
| Q28 | eramba — Free Open GRC | eramba.org | https://www.eramba.org/ ; https://www.eramba.org/eramba-software | Hersteller | Community kostenlos; Enterprise yearly flat price, keine User-/Datenlimits |
| Q29 | SimpleRisk Core / Pricing | SimpleRisk | https://www.simplerisk.com/deployment/open-source ; https://www.simplerisk.com/pricing | Hersteller | Core free OSS, unlimited users, produktiv; Extras (API, AI, BCM, SSO) flat-rate |
| Q30 | Self-Hosted GRC: SimpleRisk vs MONARC vs Eramba 2026 | Pi Stack | https://www.pistack.xyz/posts/2026-06-08-self-hosted-grc-platforms-simplerisk-monarc-eramba/ | Fachblog | OSS-GRC-Vergleich, Sicherheitshinweise (Sessions, Segmentierung) |
| Q31 | Open-Source SOC 2 Software Reviewed (Self-Hosted 2026) | soc2auditors.org | https://soc2auditors.org/open-source-soc-2-compliance-software/ | Fachblog | eramba-Lizenz: Modifikation nur für eigenen Gebrauch, keine Weitergabe |
| Q32 | Self-Hosted/On-Prem GRC 2026 | itsecops.cloud (SECORA) | https://itsecops.cloud/secora/self-hosted-grc/ | Anbieter-Blog | OSS: Eramba, CISO Assistant, SimpleRisk, GovReady; Enterprise on-prem: Archer, ServiceNow IRM; SECORA im eigenen M365-Tenant |
| Q33 | Best Open-Source GRC Tools 2026 (CISO Assistant vs Eramba vs SimpleRisk) | InfoSecFlow | https://infosecflow.com/blog/open-source-grc-comparison/ | Fachblog | NIS2 + DORA treiben OSS-GRC-Adoption im EU-Mittelstand |
| Q34 | IAM-Software Vergleich 2026 | suitApp | https://suitapp.de/kategorien/identity-access-management-software/ | Vergleichsportal | IdP: Entra, Okta, JumpCloud, Ping, OneLogin; IGA: SailPoint, Omada (Kopenhagen), tenfold (Wien) |
| Q35 | 12 beste IGA-Anbieter 2026 | Iden | https://idenhq.com/de/blog/12-beste-iga-anbieter-2026-vollstandiger | Fachblog | SailPoint, Saviynt, Okta IGA, Entra ID Governance, Omada, Idira/CyberArk, One Identity, IBM, Oracle, RSA, C1 |
| Q36 | Identity Governance Software Compared 2026 | Inalogy | https://inalogy.com/identity-governance-software-compared-2026/ | Fachblog | SailPoint Enterprise 20.000+; Omada EU-SaaS Mittelstand; GDPR/NIS2/SOX-Evidence |
| Q37 | Best IGA Software 2026 | Worldmetrics | https://worldmetrics.org/best/identity-governance-and-administration-software/ | Vergleichsportal | Paid plans ab ~8 $/Nutzer/Monat; Keycloak OSS kostenlos |
| Q38 | Identity Governance Pricing 2026 | Identity Lifecycle Management | https://identitylifecyclemanagement.com/notes/identity-governance-pricing-2026 | Fachblog | Microsoft-Liste: Entra P1 7 $/Nutzer/Monat, P2 10 $ (1.000 Nutzer: 168.000 $/204.000 $/Jahr) |
| Q39 | Entra ID vs Okta 2026: Pricing & Fit | Siit | https://www.siit.io/tools/comparison/microsoft-entra-id-vs-okta | Vergleichsportal | Entra P2 10 $/Nutzer/Monat; Entra Suite 12 $ (braucht P1); Okta Workforce additiv |
| Q39b | IAM-Software: Anbieter, Entra ID, Kosten | Find-Your-Software | https://find-your-software.de/software-kategorien/cybersecurity-software/iam-software/ | Branchenportal | AI-Agenten brauchen eigene Identitäten; Rezertifizierung von Agentenkonten als Prüfpunkt |
| Q40 | Okta vs Microsoft Entra ID 2026 | tech-insider | https://tech-insider.org/okta-vs-microsoft-entra-id-2026/ | Fachblog | Okta: SSO, adaptive MFA, Lifecycle, IGA; Preise seitenabhängig |
| Q41 | 10 Best User Access Review Software 2026 | CloudEagle | https://www.cloudeagle.ai/blogs/user-access-review-software | Fachblog | Enterprise IAM typ. ab 6–10 $/Nutzer/Monat; Okta IGA, OneLogin mit Access-Review |
| Q42 | User Access Review Software 2026 (Tools) | Zenphi | https://zenphi.com/user-access-review-software/ | Fachblog | SailPoint, Saviynt, Veza, Omada, Lumos, One Identity, Zenphi, Zluri, Okta, Entra; Google IAM Recommender (Q42a: gitnux.org/best/user-access-review-software/) |
| Q43 | User Access Review: Automatisierung & Vergleich C1/Zluri/Lumos/Corma | Corma | https://www.corma.io/blog/user-access-review-software | Fachblog | Closed-loop Remediation: Revoke triggert Deprovisioning + Audit-Log |
| Q44 | Top 5 Open-Source IAM 2026 | Compile7 | https://compile7.org/decompile/top-open-source-iam-solutions | Fachblog | Keycloak (Default), authentik, ZITADEL (Multi-Tenant), Ory (headless), Authelia (Reverse Proxy) |
| Q45 | Top Okta Alternatives 2026 | Skycloak | https://skycloak.io/blog/okta-alternatives-open-source/ | Fachblog | Keycloak, Authentik, Zitadel, Ory, Gluu |
| Q46 | Keycloak Alternatives: self-hosted vs hosted | Kvy Technology | https://kvytechnology.com/blog/software/keycloak-alternatives/ | Fachblog | Keycloak OSS selbst betreiben vs. Auth0 (MAU-Preise, Liste 18.11.2026); Zitadel; Betriebsaufwand vs. SLA |
| Q47 | Best Keycloak Alternatives 2026 | MojoAuth | https://mojoauth.com/alternatives/keycloak-alternatives/ | Fachblog | Auth0 B2C Essentials ab 35 $/Monat |
| Q48 | tenfold — Next Generation Access Governance | tenfold security | https://www.tenfold-security.com/ | Hersteller | Automatisiertes Berechtigungsmanagement, breite Konnektoren, Self-Service |
| Q49 | Berechtigungsmanagement mit tenfold | CIO Solutions | https://www.cio-solutions.de/tenfold-security/ | Fachblog | Rezertifizierungsprozess: Dateneigentümer bestätigt/entzieht Rechte regelmäßig |
| Q50 | ORG — IGA Suite | FSP | https://www.fsp-org.com/ | Hersteller | Turnusmäßige + Ad-hoc-Rezertifizierung, SoD, Rollen, Azure-AD-Konnektor |
| Q51 | Berechtigungsmanagement: Zugriffsrechte nach NIS2 | Dr.Web | https://www.drweb.de/berechtigungsmanagement-zugriffsrechte-nis2-iga/ | Fachblog | Verizon DBIR 2026: missbrauchte Zugangsdaten in 39 % der Lecks |
| Q52 | IAM-Software: Anbieter, Entra ID, Kosten | Find-Your-Software | https://find-your-software.de/software-kategorien/cybersecurity-software/iam-software/ | Branchenportal | BSI-Definition IAM (nur benötigte Ressourcen); sieben Segmente Cybersecurity |
| Q53 | Share Review (App) | Nextcloud (GitHub nextcloud/sharereview, DeepWiki) | https://github.com/nextcloud/sharereview ; https://deepwiki.com/nextcloud/sharereview | OSS-App (offiziell) | Aggregiert Shares aus Files, Talk, Deck, Teams, Federation; Review, Verwaltung, Export von Audit-Reports |
| Q54 | Share Audit Dashboard | Nextcloud App Store | https://apps.nextcloud.com/apps/share_audit_dashboard | App Store | Visuelles Audit-Dashboard aller Shares einer Instanz |
| Q55 | User Rights Overview | Nextcloud App Store | https://apps.nextcloud.com/apps/userrightsoverview | App Store | Übersicht Nutzer-/Gruppenrechte |
| Q56 | access-matrix | SIDEZRU (GitHub) | https://github.com/SIDEZRU/access-matrix | OSS-App | Admin-Zugriffsmatrix pro Gruppe in einer Tabelle; Bulk-Operationen; Speicherung über appconfig |
| Q57 | Nextcloud Compliance | Nextcloud (Hersteller) | https://nextcloud.com/de/compliance/ | Hersteller | Enterprise-Compliance: AVV-/Subprocessor-Tracking, Audit-Logs, Verschlüsselung |
| Q58 | Nextcloud DSGVO-App: Automatisierte Compliance | Nextberry | https://nextberry.de/datenschutztool/ | Fachblog | DSGVO-App ist technisches Hilfsmittel, ersetzt nicht Art. 35 Risikoanalyse / VVT externer Systeme |
| Q59 | Nextcloud DSGVO-konform: AVV, Standort, Verschlüsselung | Techlogia | https://techlogia.de/blog/nextcloud-dsgvo-konform-betreiben | Fachblog | VVT für Nextcloud-Nutzung: Kategorien (Beschäftigte, Kunden, Bewerber), Löschfristen pro Kategorie, Empfänger/Hoster |
| Q26 | Umfrage: Neun von zehn Unternehmen für Reform beim Datenschutz | AFP (Bitkom, 24.09.2026) | news-afp-20260924-0da2e1fe | Nachrichtenagentur | 90 % für Datenschutz-Reform; 76 %: Behörden wenden DSGVO zu streng an (69 % im Vorjahr) |

---

## 5. Die 10 wichtigsten Erkenntnisse

1. **DSGVO-Software-Preise 2026:** KMU (20–250 MA) zahlen für VVT+DSFA+DSAR als EU-Plattform **2.000–12.000 €/Jahr**; reine Software-Einstiege ab ~79 €/Monat, günstigster dokumentierter DACH-Einstieg **heyData ab 59 €/Monat**, 2b Advice/Ailance 49,90–1.490,90 €/Monat — https://www.legiscope.com/blog/dsgvo-software-kosten-preise.html , https://suitapp.de/kategorien/datenschutz-software/
2. **US-Enterprise (OneTrust, Osano, TrustArc, Securiti/Veeam, Transcend, BigID) veröffentlichen keine Einstiegspreise**; OneTrust-Suiten ab ~30.000 €/Jahr — https://obtainer.ai/blog/osano-pricing und https://www.legiscope.com/blog/dsgvo-software-kosten-preise.html
3. **DSAR (Art. 15):** 1 Monat + 2 Monate Verlängerungsfrist; nur 2 von 9 spezialisierten Anbietern (heyData, Proliance) veröffentlichen Preise; CMPs wie Usercentrics leisten **keine** DSAR-Bearbeitung — https://www.kertos.io/compliance-hub/betroffenenanfragen-software
4. **Incident-Management (Art. 33, 72 h)** ist in DSMS integriert (Priverion, SimpleAct) oder als Leitfaden abgebildet; NIS2 verlangt zusätzlich **24-h-Frühwarnung** — https://pages.priverion.com/de/gdpr-incident-management-software-priverion , https://beauftragten-finder.de/dsgvo-datenpanne-melden-frist-behoerde-2026
5. **OSS/Self-Hosted-DSMS existieren und sind kostenlos:** verinice (GPLv3, SerNet; deckt DSGVO/VVT ab; classic-Verkauf endet 31.12.2026 → verinice.cloud/onprem), eramba Community, SimpleRisk Core (unlimited users), CISO Assistant — https://verinice.com/ , https://www.simplerisk.com/deployment/open-source , https://fuentis.com/de/blog/kostenlose-isms-software-open-source-im-vergleich ; Achtung eramba-Lizenz (keine Weitergabe) — https://soc2auditors.org/open-source-soc-2-compliance-software/
6. **IAM-Preise:** Microsoft Entra P1 **7 $**, P2 **10 $/Nutzer/Monat** (Liste), Entra Suite 12 $ (braucht P1) — https://identitylifecyclemanagement.com/notes/identity-governance-pricing-2026 ; Keycloak OSS kostenlos self-hosted, Alternativen ZITADEL/authentik/Ory/Authelia — https://compile7.org/decompile/top-open-source-iam-solutions
7. **IGA/Access-Review-Markt:** SailPoint/Saviynt Enterprise (Preise auf Anfrage), Omada (EU, Kopenhagen) und **tenfold (Wien)** für DACH-Mittelstand; Benchmark 6–10 $/Nutzer/Monat; geschlossene Remediation (auto-Revoke + Audit-Log) ist Differenzierungsmerkmal — https://suitapp.de/kategorien/identity-access-management-software/ , https://www.cloudeagle.ai/blogs/user-access-review-software , https://www.corma.io/blog/user-access-review-software
8. **Berechtigungsmanagement-Treiber 2026:** NIS2 + Verizon DBIR 2026 (missbrauchte Zugangsdaten in **39 % der Lecks**) — https://www.drweb.de/berechtigungsmanagement-zugriffsrechte-nis2-iga/
9. **Permission-Audit in self-hosted Kollaborationsplattformen (Nextcloud) ist eine App-Store-Nische:** offizielle App **Share Review** (Shares aus Files/Talk/Deck/Teams/Federation aggregiert, Audit-Export), Share Audit Dashboard, User Rights Overview, access-matrix — https://github.com/nextcloud/sharereview , https://apps.nextcloud.com/apps/share_audit_dashboard , https://github.com/SIDEZRU/access-matrix ; DSGVO-Apps ersetzen aber kein VVT/DPIA — https://nextberry.de/datenschutztool/
10. **Regulatorischer Druck bleibt hoch, Reformwunsch der Wirtschaft:** 90 % der Unternehmen wollen eine Datenschutz-Reform, 76 % kritisieren zu strenge Behördenauslegung (Bitkom-Umfrage 24.09.2026, via AFP news-afp-20260924-0da2e1fe, siehe Q26); gleichzeitig verschärfen NIS2 und EU AI Act die Pflichten — https://www.bitkom.org/ (Verband) und KI-Regulierung siehe https://www.nxtlvlorg.com/blog/ki-im-recruiting-ai-act.html (Datei 1)
