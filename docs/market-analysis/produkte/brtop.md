# Produktanalyse: brtop (BR TOP- und Sitzungsverwaltung)

Analyse-Datum: 2026-12-06 (UTC). Reiner Analyseauftrag; Quellen: `inventar/brtop.md`, `inventar/_br-uebersicht.md`, `recherche/wettbewerber-betriebsrat.md` (Q-Nummern siehe dortiges Quellenverzeichnis). Markierungen [FACT]/[HERSTELLERANGABE]/[FREMD-SCHAETZUNG]/[EIGENE-ANNAHME]/[UNBEKANNT] werden beibehalten.

## Steckbrief (aus inventar/brtop.md: Version, Status/Store, Lizenz, NC-Support, LOC, Tabellen, Deps)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `brtop` / „BR TOP- und Sitzungsverwaltung" | inventar/brtop.md (info.xml:9) |
| Version / Commit | 0.1.35 / `4874ab9` (2026-12-06, Arbeitsbaum sauber) | inventar/brtop.md |
| Status / Store | **Development-Prototyp, nicht produktiv, nicht im Store, nicht store-fähig** (harte Deps; ADR 0005: „der Store kennt keine App-App-Abhängigkeiten") | inventar/brtop.md; README „Status" |
| Lizenz | AGPL | inventar/brtop.md |
| NC-Support / PHP | NC 33–35; **kein `<php>`-Element in info.xml** | info.xml:20 |
| LOC | PHP 8.952 / JS 2.291 (ohne js/shared-Bundle) | inventar/brtop.md |
| Tabellen | 17 (brtop_*, brt_*) + 10 Migrationen + Repair-Step | inventar/brtop.md |
| Tests | 49 PHP + 16 JS | inventar/brtop.md |
| Deps | **hart:** `calendar`, `flz_permission_matrix`, `orgsuite`; **optional:** `flz_data_protection`, `brsprechstundenbuch` (V1-Consumer, fail-closed) | info.xml:21-24; inventar/brtop.md |
| Eigene PublicApi V1 | keine (nur Consumer: `SprechstundenberichtService` V1 von brsprechstundenbuch; `BrRoleSnapshotService` V1 von flz_permission_matrix, hart) | inventar/brtop.md |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Betriebsrats-Sitzungsmanagement — Sitzungen, Tagesordnungspunkte (TOPs), Ladungen, Protokolle und Beschlussdokumente aus einem Datenmodell (inventar/brtop.md „Zielsetzung": „den wiederkehrenden Sitzungs- und Dokumentprozess des Betriebsrats abbilden, nicht nur einzelne Dateien erzeugen").
- **Zielgruppe:** BR-Gremien in Deutschland. Adressierbarer Markt: nur **7 % aller Betriebe** haben einen BR [FACT, Q10/Q11]; 44 % der Beschäftigten 2025 durch Arbeitnehmervertretungen vertreten, davon 35 % Privatwirtschaft via BR; BR-Quote nach Betriebsgröße 2 % (5–9 Beschäftigte) bis **84 % (201+)** [FACT, Q1] → Schwerpunkt Betriebe ab ~50, v. a. 200+ Beschäftigten. Marktvolumen „BR-Software" spezifisch: **[UNBEKANNT]** [Q18].
- **Kernproblem:** Status quo Excel/Word/Outlook/M365 [Q19–Q21]; belegte Risiken: DSGVO-Verstoß durch Excel-Weitergabe [Q76]; Mitbestimmungspflicht selbst einzelner Excel-Tabellen (§ 87 Abs. 1 Nr. 6 BetrVG, BAG 1 ABR 36/18) [Q77]; BAG: keine Beschäftigtendaten auf US-Servern [Q25]. BR-Sitzungen brauchen § 34 BetrVG-konforme Niederschriften, rechtssichere Ladungen und revisionssichere Beschlüsse.

## Implementierter Kernumfang (kurz, mit Nachweis)

- 5 Sitzungstypen (regulaere BR-Sitzung, Monatsgespraech, Betriebsausschuss, Ausschuss/AG, freie Sitzung) mit Ausschuss-Codes ASA/DPA/IKT/BA/IBF; Sitzungen werden manuell ueber „naechste Sitzung planen" erzeugt (`api#planNextRegular`) — inventar/brtop.md.
- Legislaturen + versiegelte Besetzungs-/Ladungssnapshots (LegislatureService, InvitationSnapshotService; Tabellen brtop_legislatures, brtop_invitations, brtop_invitation_snapshots).
- TOPs/Sub-TOPs bis Ebene 3 mit Protokollbloecken (AgendaService, AgendaTreeService, ProtocolBlockService).
- Abwesenheiten + Abwesenheitspruefung (MeetingAbsenceService; brtop_absence_reviews/brtop_meeting_absences).
- Dokumenterzeugung: Einladung, Protokollvorlage, **ein Beschlussdokument je beschlussrelevantem Fall** als Markdown unter `BR-Sitzungen/...`; ODT-Protokollvorlage mit ZIP-Pruefung, versionierten Entwuerfen, ausdruecklicher Freigabe und Fallback auf eingebaute Vorlage (DocumentGenerationService, OdtTemplateValidator/Renderer, DocumentTemplateService; CHANGELOG Unreleased).
- Temporärer Admin-Vollzugriff 1/4/8/24 h durch BR-Vorsitz, Historie + Widerruf (TemporaryAdminAccessService; brt_admin_access); BR-DPO-Zuweisung nur an aktuelle BR-Mitglieder über native Gruppe `br_dpo` (BrDpoAssignmentService; CHANGELOG Unreleased).
- Cross-App-Consumer: „Bericht aus den Sprechstunden“ — `SprechstundenberichtGateway` konsumiert `OCA\BrSprechstundenbuch\PublicApi\V1\SprechstundenberichtService` fail-closed (null bei fehlendem Provider) und hängt an `planNextRegular` TOP + Sub-TOPs an (inventar/brtop.md; ZM-08, zukunftsplan.md:61).
- Fail-closed BR-Rollenvertrag: Mitglied/Vorsitz/Stellv. kommen aus flz_permission_matrix V1 (`BrRoleSnapshotService`), bei fehlendem/ungueltigem Vertrag Rechte verweigert (BrRoleGateway.php:46-64, BrTopPermissionProvider); 9 gemeldete Rechte inkl. `brtop.br_dpo`, `complete: true` (CHANGELOG Unreleased).
- Demo-Seeding (DemoDataService, `api#seedDemo`).
- **Getestet:** 49 PHP + 16 JS inkl. Contract-Tests (PermissionMiddleware, CategoryABundle, SprechstundenberichtService inkl. Stichtag/Negativfaelle, Privacy, L10n, SuiteNavigationSmoke). **Freigegeben:** nur CHANGELOG „Unreleased“ + 0.1.34 — kein Store-Release, keine Tags. **Geplant (ROADMAP):** Ersatzmitglied-/Nachladungslogik, Urlaub-/Krank-Import, direkter E-Mail-Versand, PDF/DOCX zusaetzlich, Dokumentuebersicht mit DB-Metadaten, konfigurierbare Agenda-Templates; NC-Kompatibilitaetsgate.

## Funktionsvergleichsmatrix

Werte: ja/teil/nein/unbekannt. Eigen-Spalte nur aus inventar/brtop.md; Wettbewerber-Spalten aus recherche/wettbewerber-betriebsrat.md.

| Feature/Kriterium | brtop (eigen) | BRbase [Q2–Q9] | Sitzungsprofi [Q45/Q46] | ifb Betriebsrat360 [Q49/Q50] |
| --- | --- | --- | --- | --- |
| Fachlicher Umfang: Sitzungen/TOPs/Ladung/Protokoll/Beschlüsse | ja (inventar) | ja — Sitzungen, TOPs, Ladung, §34-Niederschrift, Beschlüsse [HERSTELLER Q2] | ja — „Einladung bis Beschluss an einem Ort“, Live-Protokoll, Abstimmungen [HERSTELLER Q45] | teil — TOP, Anwesenheit, Protokoll, Unterlagen, aber M365-gebunden [HERSTELLER Q49] |
| Automatische Ersatzmitglieder-Nachladung | **nein** (ROADMAP „Geplante Erweiterungen“) | ja [HERSTELLER Q2/Q3] | unbekannt | ja [HERSTELLER Q49] |
| Fristenüberwachung (Anhörung etc.) | nein | ja [HERSTELLER Q2] | teil — „fristgerechte automatische Einladung“ [Q45] | unbekannt |
| § 34 BetrVG-Niederschrift / revisionssichere Ablage | teil — Protokollbloecke + ODT-Vorlage mit Versionierung/Freigabe/Fallback; automatische Niederschrift nicht explizit (inventar) | ja — „automatische Sitzungsniederschrift nach § 34 BetrVG“ [Q2] | ja — „revisionssichere Ablage“ [Q45] | teil — Protokoll-Funktion [Q49] |
| Bedienbarkeit/Einrichtung | teil — Admin-Settings + EnsureBrGroupsStep, aber Browser-/DDEV-Abnahme der Dokumentkonfiguration offen (inventar „Unbekannt“) | ja — SaaS-Onboarding [HERSTELLER Q2] | ja — SaaS [Q45] | ja — kostenlos im MS Marketplace [Q49/Q50] |
| Rollen/Berechtigungen (Gremienrollen) | ja — fail-closed Vertrag, 6 Fachrechte + DPO, Gruppen-SSOT (inventar) | unbekannt (keine Rechteverwaltung dokumentiert) | unbekannt | teil — Outlook/Teams-Gruppen [Q49] |
| Datenschutz/Datenhoheit (Self-hosted On-Prem) | ja — eigene NC-Instanz, nur OCP-APIs; Rechtsgrundlagen aber PRIVACY-DECISION-REQUIRED (inventar) | nein — SaaS; AVV öffentlich [Q4], Hosting-Location [UNBEKANNT] | nein — SaaS, „Hosting & Support in Deutschland“ [HERSTELLER Q45] | nein — M365-Cloud; US-Server-Risiko nach BAG [FACT Q25] |
| Integrationen/Schnittstellen | teil — orgsuite-Menü (hart), calendar (hart), Sprechstundenbericht V1; keine OCS/OpenAPI-Doku (inventar) | unbekannt | unbekannt | ja — Outlook/Teams-Integration [Q49] |
| Automatisierung/Dokumenterzeugung | ja — versiegelte Ladungssnapshots, Beschlussdokumente je Fall, versionierte ODT-Templates (inventar) | ja — Beschlussdokumente/-export [Q2] | ja — Abstimmungen, revisionssichere Ablage [Q45] | teil [Q49] |
| Portabilität/Export | teil — Markdown-Dokumente in Files + ODT; kein PDF/DOCX, kein E-Mail-Versand (ROADMAP) | teil — Beschluss-Export [Q2] | unbekannt | nein — nur innerhalb M365 |
| Betrieb/Wartung | teil — Self-hosted, aber kein Store-Release, Runtime-Abnahme offen (inventar) | ja — SaaS inkl. Hosting/Wartung | ja — „Entwicklung, Hosting & Support in Deutschland“ [Q45] | ja — kostenlos, MS-Betrieb [Q49] |
| Preismodell | ja — AGPL, 0 € Lizenz, Self-Hosting; AG-Kostentragung § 40 Abs. 2 BetrVG nicht noetig | 25 € (Basic) / 40 € (Business) netto pro ordentl. Gremienmitglied/Monat, jährl. [FACT/HERSTELLER Q7–Q9] | 18,90 €/Monat (Gremienpaket M, jährl.) [HERSTELLER Q46] | 0 € — kostenlos [FACT Q49] |

## Was machen Wettbewerber besser — und was schlechter?

- **BRbase [Q2–Q9] besser:** automatische Ersatzmitglieder-Nachladung, Fristen, GBR/Konzern-Fähigkeit, SaaS-Reife mit signalisiertem Vertrieb, öffentlicher AVV [Q4]. **Schlechter:** SaaS-Abhängigkeit mit laufenden Kosten pro Gremienmitglied (25–40 €/Monat), Hosting-Location unbekannt → Risiko nach BAG-Rechtsprechung zu US-Servern [Q25]; als reine SaaS keine Datenhoheit des BR.
- **Sitzungsprofi [Q45/Q46] besser:** „Hosting & Support in Deutschland“ (DE-Hosting), günstig (18,90 €/Monat), reifer SaaS-Betrieb. **Schlechter:** schmalerer Funktionsumfang als brtop (kein versiegelter Ladungssnapshot, keine Beschlussdokumente je Fall belegt); Rollenmodell unbekannt.
- **ifb Betriebsrat360 [Q49/Q50] besser:** kostenlos, tiefe Outlook/Teams-Integration — starkes Gratis-Substitut für kleine BR. **Schlechter:** an M365 gebunden (US-Cloud, BAG-Risiko [Q25]), keine Datenhoheit, keine On-Prem-Option, Funktionstiefe begrenzt.
- **M365/Excel-Status quo [Q19–Q21] besser:** bereits vorhanden, keine Einführung. **Schlechter:** fehleranfällig, Versionschaos, keine Revisionssicherheit, DSGVO-Vorfälle belegt [Q76], Mitbestimmungspflicht [Q77].

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

1. **Versiegelte Ladungssnapshots** (brtop_invitations/brtop_invitation_snapshots) — revisionssicherer Nachweis, wer wann was geladen wurde (inventar/brtop.md).
2. **Getrennte Beschlussdokumente je beschlussrelevantem Fall** (§ 99/§ 100/§ 102 BetrVG) — inventar/brtop.md „USPs laut Doku“.
3. **Versionierte, freigegebene ODT-Dokumentvorlagen mit Fallback** auf eingebaute Vorlage (OdtTemplateValidator/Renderer; CHANGELOG Unreleased).
4. **Fail-closed Cross-App-Vertrag V1 „Bericht aus den Sprechstunden“** von brsprechstundenbuch — einziger fachlicher Vertrag zwischen den BR-Apps (inventar/_br-uebersicht.md).
5. **Datenhoheit auf eigener Nextcloud-Instanz** (nur OCP-APIs, Self-hosted) — Differenzierung gegenüber SaaS-Konkurrenz mit unbekanntem/EU-fremdem Hosting [Q4, Q25].

## Was ist laengst Marktstandard (kein USP)?

- Sitzungen/TOPs/Einladung/Protokoll/Beschlüsse bieten alle Spezialanbieter [Q2, Q36, Q45, Q49] — kein Differenzierungsmerkmal.
- § 34 BetrVG-Niederschrift und „DSGVO-konform“-Claim sind Branchenstandard [Q2, Q30, Q45].
- AG-Kostentragung (§ 40 Abs. 2 BetrVG) wird von mehreren Anbietern als Verkaufsargument genutzt [Q30/Q31] — rechtlicher Anspruch, kein USP.
- Automatische Ersatzmitglieder-Nachladung ist bei BRbase/meinBRbase/ifb360 bereits Standard [Q2, Q36, Q49] — fuer brtop eine **Lücke**, kein USP.

## Relevante fehlende Funktionen

- Automatische Ersatzmitglieder-/Nachladungslogik (Wettbewerber-Standard, ROADMAP „Geplante Erweiterungen“).
- Fristenüberwachung (Anhörungsfristen; BR-Smart wirbt damit [Q35]).
- Direkter E-Mail-Versand von Ladungen/Protokoll; PDF/DOCX-Export zusaetzlich zu Markdown/ODT.
- Urlaub-/Krank-Import (ROADMAP, „nach Klaerung“).
- Eigene Dokumentenübersicht mit DB-Metadaten; konfigurierbare Agenda-Templates/Sitzungstypen.
- **Store-Fähigkeit:** harte Deps `calendar`/`flz_permission_matrix`/`orgsuite` verhindern Store-Release (ADR 0005:14) — ob/wann store-faehig, ist [UNBEKANNT].
- Rechtsgrundlagen: 6 Verarbeitungen `PRIVACY-DECISION-REQUIRED` (privacy-processing.json); Browser-/DDEV-Abnahme der Dokumentkonfiguration offen (inventar „Unbekannt“).

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **KI-Transkription/KI-Protokoll in Sitzungen:** mitbestimmungspflichtig (§ 87 Abs. 1 Nr. 6 BetrVG) und datenschutzrechtlich heikel [Q28/Q29]; eigener Markt (brprotokoll.de, spiritt.ai) — nicht Kernkompetenz.
- **BR-Wahl-Software:** eigenes Rechtsgebiet, besetzt durch Bund-Verlag/W.A.F. [Q51/Q52]; nur Türöffner als Marketing-Kanal.
- **WhatsApp-/Messenger-Integration:** datenschutzrechtlich „schier unmöglich“ [Q22].
- **Videokonferenz-Plattform:** § 30 BetrVG erlaubt hybride Sitzungen; Zoom/Skype etc. reichen [Q23/Q24/Q27] — Einbettung ja, Eigenentwicklung nein.

## Suite-Zusammenspiel (Cross-App-Vertraege, orgsuite-Navigation)

- **Consumer:** `SprechstundenberichtService` V1 von brsprechstundenbuch (fail-closed, Metadaten-only; brtop/lib/Service/SprechstundenberichtGateway.php:8-9,27-64; Test vorhanden) — einziger fachlicher Cross-App-Vertrag der BR-Suite (inventar/_br-uebersicht.md).
- **Harter Consumer:** `BrRoleSnapshotService` V1 von flz_permission_matrix (info.xml-Dependency; BrRoleGateway.php:8-10,46-64) — fail-closed.
- **Provider (Registry-Events):** PermissionProvider (`complete: true`), PersonalDataProvider, ProcessingMetadataProvider an flz_permission_matrix / flz_data_protection V1 (Application.php:44-46).
- **orgsuite-Navigation:** kein eigener Hauptnavigationseintrag; bindet OrgSuite-BR-Menü-Template mit `data-suite="br"`, `data-current-app="brtop"`; orgsuite `SuiteTargetCatalog::BR_TARGETS` listet brtop als „Sitzungen“ (orgsuite/lib/Service/SuiteTargetCatalog.php:15; architecture.md:37-39).
- **Kein fachlicher Vertrag zu brstunden** (grep: keine Referenzen) — inventar/_br-uebersicht.md.

## Unnoetige Komplexitaet (aus Inventar)

- Größte der drei BR-Apps: 8.952 LOC PHP, 17 Tabellen, 10 Migrationen — für den Sitzungsprozess over-engineered (inventar/brtop.md „Luecken/Komplexitaet“).
- Dreifach-Schicht Admin-Vollzugriff + DPO-Zuweisung + Dokumentversionierung in einer App.
- Harte Deps auf `calendar` + `orgsuite` ohne erkennbaren fachlichen Mehrwert für den Store — blockiert Vermarktung.

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 2/5** — funktionsreicher Development-Prototyp (v0.1.35, 65 Tests, complete PermissionProvider), aber nicht produktiv, nicht im Store, nicht store-fähig, Runtime-Abnahme offen, Rechtsgrundlagen ungeklärt (inventar/brtop.md).
- **Marktattraktivität: 3/5** — Nischenmarkt (7 % Betriebe mit BR [Q10/Q11], Marktvolumen unbekannt [Q18]), aber starke Gratis-/SaaS-Konkurrenz (ifb360 kostenlos [Q49], BRbase 25 €/Mitgl. [Q7]) und BAG-Druck auf US-Cloud [Q25] begünstigt Self-Hosting — das ist brtops Trumpf.

## Empfehlung: vermarkten/priorisiert weiterentwickeln/zurueckstellen/aufgeben; Einzelprodukt/Bundle/Suite; Nextcloud-exklusiv ja/nein; Begruendung

- **Empfehlung: priorisiert weiterentwickeln — aber nicht als store-faehiges Einzelprodukt, sondern als Suite-Bestandteil.** Einzelprodukt: nein (harte Deps, Store-Blockade); **Bundle/Suite: ja** mit brsprechstundenbuch (Sprechstundenbericht V1) und orgsuite-Navigation. **Nextcloud-exklusiv: ja** — Self-Hosting/Datenhoheit ist das einzige Differenzierungsmerkmal gegenüber SaaS [Q4/Q25].
- Vor Vermarktung muessen: harte Deps aufgeloest oder als reine Suite-Komponente positioniert werden; Rechtsgrundlagen entschieden (PRIVACY-DECISION-REQUIRED → Art. 6 Abs. 1 lit. c wie bei brsprechstundenbuch); Ersatzmitglieder-Nachladung + E-Mail-Versand nachgereicht (Wettbewerber-Standard). Ohne Store-Release ist „vermarkten“ auf den Suite-Verbund beschraenkt.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Inventar: `docs/market-analysis/inventar/brtop.md`, `inventar/_br-uebersicht.md` (2026-12-06).
- Wettbewerber: `docs/market-analysis/recherche/wettbewerber-betriebsrat.md` — Q1 Destatis Arbeitnehmervertretungen https://www.destatis.de/DE/Themen/Arbeit/Arbeitsmarkt/Indikatoren-Qualitaet-Arbeit/Dimension-5/arbeitnehmervertretungen.html ; Q2/Q3 https://brbase.de/funktionen/ , https://brbase.de/ ; Q4 https://brbase.de/avv/ ; Q7–Q9 https://brbase.de/preise/ , https://omr.com/de/reviews/product/brbase/pricing ; Q10/Q11 IW-Report 2025 https://www.iwkoeln.de/fileadmin/user_upload/Studien/Report/PDF/2025/IW-Report_2025-Betriebsraete-und-Interessenvertretung.pdf ; Q18 https://find-your-hr.de/de/hr-software-markt-deutschland-2026/ ; Q19–Q21 Status quo (brbase-Vergleich, sharepoint360.de, aas/poko) ; Q22 WEKA WhatsApp https://www.weka.de/betriebsrat-personalrat/whatsapp-nutzung-im-betriebsrat-erlaubt/ ; Q23/Q24 Videosprechstunde (danielweigert.de, cms.law) ; Q25 BAG US-Server (rechtsanwalts-kanzlei-wolfratshausen.de) ; Q27 § 30 BetrVG (betriebsrat.de) ; Q28/Q29 KI-Transkription (meetkalima.com, spiritt.ai) ; Q30/Q31 humbee/BR-Planer AG-Kosten ; Q35 BR-Smart https://brsmart.de/ ; Q36 meinBRbase https://www.bund-verlag.de/meinbrbase ; Q45/Q46 Sitzungsprofi https://www.sitzungsprofi.de/ , https://app.sitzungsprofi.de/ ; Q49/Q50 ifb Betriebsrat360 https://www.betriebsrat.de/service/betriebsrat360 , MS Marketplace ; Q51/Q52 W.A.F./Bund-Verlag Wahlsoftware ; Q76 Excel-DSGVO-Verstoss (diewirtschaft-koeln.de) ; Q77 BAG 1 ABR 36/18 (jes-beratung.de) — alle abgerufen 2026-12-06.
