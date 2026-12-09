# Produktanalyse: flzrecruitment (Filzmann Recruitment)

Analyse-/Abrufdatum: 2026-12-06 (UTC). Reiner Analyseauftrag: neue Datei, keine bestehenden Dateien geändert. Produktdaten aus `inventar/flzrecruitment.md` und `inventar/_operativ-uebersicht.md`; Wettbewerberdaten aus `recherche/wettbewerber-recruiting-bildung.md` (Q-Nr.) und `recherche/marktgroessen-de-eu.md` (Q-Nr.); Markierungen [FACT]/[HERSTELLERANGABE]/[FREMD-SCHAETZUNG]/[EIGENE-ANNAHME]/[UNBEKANNT] beibehalten.

## Steckbrief (aus inventar/flzrecruitment.md: Version, Status/Store, Lizenz, NC-Support, LOC, Tabellen, Deps)

- **Version:** `0.11.0-rc.20`, Commit `a402511` (2026-12-06), Working Tree clean; CHANGELOG-Versionen `0.2.2` … `0.9.0`, `0.10.0-rc.1`, `0.11.0-rc.2` … `0.11.0-rc.19` + Unreleased.
- **Status/Store:** **rc-Kanal, Store-Einreichung in Vorbereitung, noch nicht im Store.** Store-Kandidat `dist/flzrecruitment-store-nc35-rc20261205-01.tar.gz` aus HEAD `5e533e9` gebaut, Gate grün; Zertifikats-PR nextcloud/app-certificate-requests#1552 wartet auf Merge; App-Registrierung, Signierung (`occ integrity:sign-app`), Store-Upload sind manuelle offene Schritte (docs/store-readiness.md). Erst ab erstem Store-Release gilt ADR 0005 (Production). Produkt-Bundles: `dist/flz-product-flzrecruitment-nc35-rc1`, `-nc35-rc20261204-01`, `-ad-suite-nc34-rc7`; Full-Suite: FLZ-Menü + vollständiges Suite-Archiv + eigenes Produktpaket (`flz-full-suite/README.md`).
- **Lizenz:** AGPL; Kategorie `organization` (info.xml).
- **NC-Support:** NC 33–35; PHP 8.3 (info.xml).
- **LOC:** lib/ 91 PHP-Klassen, 10.295 LOC; `tests/` 99 Dateien (58 PHP + 21 `.mjs` + DDEV-Smoke/Integration); JS (ohne Vendor) 3.987 LOC; LOC gesamt lib+tests PHP 18.427; l10n 8 Dateien. Größtes der vier Repos.
- **Tabellen:** 17 Migrationen — u. a. `flz_recruitment_jobs`, `_people`, `_applications`, `_status_log`, `_templates`, `_questions`, `_bubbles`, `_interviews`, `_hiring_data`, `_permission_audit`, `_attachments` (+Content), BQ-, Pool-, Outbox-Tabellen.
- **Deps:** keine deklarierten App-Abhängigkeiten in `info.xml`. Laufzeit: flz_organization V1 Snapshot (Rollen→Gruppen; LocalBase im Code „deliberately not a fallback“, `flzrecruitment/lib/Organization/OrganizationSnapshotService.php`; README-Staginghinweis auf localbase teils veraltet nach FR-01); NC-Mail (`OCP\Mail\IMailer`); **Provider V1:** `OCA\FlzRecruitment\PublicApi\V1\ApplicationHiredEvent` → flzbqplanung (ZM-07); Provider an flz_data_protection/flz_permission_matrix mit `class_exists`-Guards (lib/AppInfo/Application.php); orgsuite FLZ-Menü; Vendor `flz-shared` 0.5.0 + Browser-Bundle `@filzmann/shared-browser` 0.4.0; PDF.js app-lokal gebündelt (`THIRD_PARTY.md` + resources/third-party-components.cdx.json, CycloneDX 1.6, pdfjs-dist 6.2.108, kein CDN).

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** strukturiertes Bewerbermanagement (ATS) für pflegefachliche Einrichtungen im On-Prem-Kontext — vertikaler Durchstich von der Stelle bis zur Vertragsstammdaten-Freigabe und Erstbegleitung.
- **Zielgruppe:** HR-/Recruiting-Rollen (z. B. `staff_hr` aus dem flz_organization-Organigramm); fachliche Rollen- und Berechtigungszuordnungen werden **ausschließlich durch die Gruppe „Datenschutzbeauftragte“** gepflegt (`README.md`).
- **Kernproblem:** Bewerbungsprozesse in Einrichtungen ohne Enterprise-ATS sind chaotisch (Mail-PDFs, Excel-Listen); Time-to-Hire-Median in DE knapp 60 Tage [marktgroessen Q23] [FACT]; DSGVO-Compliance bei Bewerberdaten (Art. 6, Löschung, Betroffenenrechte) ist ohne Tool kaum leistbar; KI-Screening ist AI-Act-Hochrisiko ab 2.12.2027 [Q18][Q19][Q20] [FACT] und wird daher bewusst vermieden.

## Implementierter Kernumfang (kurz, mit Nachweis)

- Vertikaler Durchstich: Stellen, Personen, Bewerbungen, versionierte Interviewvorlagen/-instanzen, kontrollierte Bewerbungsstatus, Vertragsstammdaten, bereichsgebundene Erstbegleitungen, erster manueller BQ-Prozess (`README.md`). 57 HTTP-Routen (appinfo/routes.php), CSRF-geschützte Schreibpfade. Status: **implementiert, getestet** (58 PHP- + 21 JS-Suiten, Contract-Tests u. a. `InboxApiContractTest`, `DocumentApiContractTest`, `AdminFullAccessContractTest`).
- App-privater Bewerbungsposteingang: duplikatfreier Import validierter PDF-Anhänge, manuelle Zuordnung, berechtigungsscoped lesen, PDF-Lightbox, **Feldverknüpfung von Textstellen/Bereichen mit Vorerfahrung/Deutschniveau/Geburtsdatum/Geburtsort/Kommentar** (`README.md`; `MailInboxService`, `DocumentFieldLinkService`, `DocumentReviewService`).
- Statusmail-Workflow: versionierte Mailvorlagen, Textblöcke, Regeln je Statusübergang, bearbeitbarer Entwurf vor Versandfreigabe, Versand sofort/Zukunft/Montag über NC-Mail (`README.md`; `StatusMailWorkflow`, `DeliverStatusMailJob`).
- Lebenslauf-/Namensextraktion aus Mails/PDF **lokal** (`LocalPdfTextExtractor`, PDF.js app-lokal; ohne Werkzeug „Nicht verfügbar“) — keine externe KI, kein Cloud-Upload.
- Bewerberpool mit Einwilligung (`candidate-pool`-Routen, `CandidatePoolService`, `CandidatePoolMaintenanceJob`).
- Zeitlich begrenzter Admin-Vollzugriff: 1/4/8/max. 24 h, nur erteilbar durch `staff_hr` + native Gruppe `Datenschutzbeauftragte`, app-lokal protokolliert (`README.md`; `flz_recruitment_permission_audit`).
- **Provider-Rolle (ZM-07):** `ApplicationHiredEvent` V1 wird einmalig beim Statusübergang auf `hired` dispatcht — Datenumfang auf applicationId/fromStatus/areaKey/actorUid/occurredAt beschränkt (keine Namen/Kontaktdaten), No-Op ohne Listener (ApplicationStatusService.php; ApplicationHiredEvent.php); Consumer: flzbqplanung `bq_hiring_event_inbox` (`_operativ-uebersicht.md` Kette 3).

## Funktionsvergleichsmatrix

Werte: ja/teil/nein/unbekannt. Quellen: [Q..] = `recherche/wettbewerber-recruiting-bildung.md`; URLs siehe Abschnitt Quellen.

| Feature/Kriterium | flzrecruitment (eigen) | softgarden (ATS DE) | Workable (ATS+HR) | Recruitee (EU-ATS) | Personio (HR-Suite) | OpenCATS (OSS) |
|---|---|---|---|---|---|---|
| Fachlicher Umfang | ja — Stellen→Bewerbung→Interview→Status→Vertrag→Erstbegleitung→BQ (README.md:13-21) | ja — Multiposting 1.200+ Börsen, Video-Interviews, Karriereseite [Q3][Q5] [HERSTELLERANGABE] | ja — ATS + HRIS + Time tracking + E-Signaturen [Q6] [FACT] | ja — Pipeline, Talentpools, KI-Screening [Q1][Q12] | ja — HR-Suite, Recruiting zubuchbar [Q2][Q31b] | teil — Job-Posting, Kandidatenmanagement, Recruiting-CRM [Q15] [FACT] |
| Bedienbarkeit/Einrichtung | teil — Workbench, Inbox, PDF-Lightbox; Workbench-Filter geplant (ROADMAP) | teil — Self-Service, Details unbekannt | ja — Self-Service, öffentlicher Onboarding [Q6] | ja — 18-Tage-Test, Self-Serve [Q12] | ja — Self-Service [Q31b] | teil — Self-Hosting-Setup nötig [Q15] |
| Rollen/Berechtigungen | ja — Rollen nur durch DSB gepflegt, temp. Admin-Vollzugriff max. 24 h DSB-gesteuert + protokolliert (README.md:41-43,229-236) | unbekannt | ja — HRIS-Rollenmodell [Q6] | unbekannt | ja — HR-Suite-Rollen [Q31b] | unbekannt |
| Datenschutz/Datenhoheit | teil — On-Prem, 7 Processings katalogisiert; Bewerber-Selbstauskunft/Retention/Backup `PRIVACY-DECISION-REQUIRED` (README.md:246-256) | ja — RZ Deutschland [Q5] [HERSTELLERANGABE] | teil — SaaS, Hosting nicht dokumentiert | ja — EU-only (Frankreich/Scaleway), 30-Tage-Auto-Löschung [Q1] [HERSTELLERANGABE] | ja — EU-Server [Q31c] [HERSTELLERANGABE] | teil — Self-Hosting, aber DSGVO-Pflichten (AVV, TOM, Betroffenenrechte) bleiben [Q17] [FACT] |
| Integrationen/Schnittstellen | ja — flz_organization V1, NC-Mail, ZM-07 ApplicationHiredEvent an flzbqplanung, flz_data_protection/permission_matrix | ja — 1.200+ Jobbörsen [Q5] | ja — Sourcing-Suite, Add-ons [Q6] | teil — LinkedIn-Recruiter-Connect [Q1] | teil — Marktplatz unbekannt | unbekannt |
| Automatisierung/Dokumenterzeugung | ja — Statusmail-Workflow mit Entwurfsprüfung + Job, lokale PDF-Extraktion, duplikatfreier Inbox-Import (README.md:22-52) | ja — KI-Screening/-Assistent [Q5] (AI Act Hochrisiko ab 2.12.2027 [Q18][Q19][Q20]) | ja — Workable AI Agents, 3.000 AI-Credits inkl. [Q6] | ja — KI-Screening/-Interviews [Q1] | teil — HR-Suite-Workflows | unbekannt |
| Portabilität/Export | teil — PDF.js lokal gebündelt mit THIRD_PARTY.md + CycloneDX (einzige der vier Apps); Bewerberdaten-Export/Selbstauskunft offen (README.md:253-255) | unbekannt | unbekannt | unbekannt | unbekannt | ja — OSS, eigene DB [Q15] |
| Betrieb/Wartung | teil — 99 Testdateien, 17 Migrationen; größtes Repo (10,3 kLOC lib) = höchste Wartungslast | ja — SaaS | ja — SaaS | ja — SaaS | ja — SaaS | nein — Self-Hosting-Kosten geschätzt mehrere tausend €/Jahr [Q16] [FREMD-SCHAETZUNG] |
| Preismodell | ja — AGPL, keine Lizenzgebühr; Store-Preis unbekannt (nicht im Store; Kandidat grün) | ja — Core ab 199 €/Monat öffentlich [Q3] [FACT] | ja — öffentlich 299 $/Monat (1–20 MA, jährlich) [Q6] [FACT] | teil — ~249 €/Monat inoffiziell [Q10] [FREMD-SCHAETZUNG] | nein — kein öffentlicher Preis, angebotsbasiert [Q31b] [FACT] | ja — kostenlos, Betriebskosten [Q15][Q16] |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** softgarden: Multiposting auf 1.200+ Jobbörsen und KI-Features [Q5] [HERSTELLERANGABE]; Workable: voll öffentliche Preise und HRIS-Integration [Q6] [FACT]; Recruitee: „strengste DSGVO-Wahl“ — EU-only-Hosting (Frankreich) + automatische 30-Tage-Löschung ohne Einwilligung [Q1] [HERSTELLERANGABE]; Greenhouse: strukturierte Interviews/Scorecards als Enterprise-Referenz (84/100 in Vergleichen) [Q1][Q9]; Personio: 16.000+ Unternehmen, HR-Suite-Breite [Q31c]. Jobbörsen konkurrieren um das Budget: StepStone Pro ab 1.449 €/30 Tage, LinkedIn Recruiter Lite ~140 $/Seat/Monat [Q13][Q14b].
- **Schlechter:** SaaS generell — AVV-Pflicht, Daten in fremder Cloud, laufende Kosten pro MA/Seat (KMU-ATS 0–99 €/Monat [Q23], Workable 299 $/Monat [Q6], softgarden ab 199 €/Monat [Q3]); Personio/Greenhouse ohne öffentliche Listenpreise [Q31b][Q9] [FACT]; KI-Screening in allen ATS wird zum AI-Act-Hochrisiko (Anhang III Nr. 4, Pflichten ab 2.12.2027) [Q18][Q19][Q20] [FACT] — flzrecruitment verzichtet bewusst auf KI-Screening (lokale Extraktion statt algorithmischer Auswahl). OpenCATS: Self-Hosting löst DSGVO-Pflichten nicht automatisch [Q17] [FACT] und kostet Betriebsaufwand [Q16] [FREMD-SCHAETZUNG].

## Nachweisliche Überlegenheit / echte USPs (nur belegte)

1. **On-Prem-ATS mit DSGVO-konformer Datenhoheit ohne AVV mit Softwareanbieter** (Self-Hosting vermeidet AVV nach Art. 28 — marktgroessen §2b [FACT]) kombiniert mit dokumentiertem Rechte-/Privacy-Gerüst (7 Processings, PermissionProvider, temp. Admin-Vollzugriff max. 24 h nur durch DSB, protokolliert) — Recruitee/softgarden bieten EU-Hosting als SaaS [Q1][Q5], nicht On-Prem; OpenCATS löst die Pflichten nicht [Q17].
2. **Bewerbungsposteingang mit duplikatfreiem PDF-Import + Feldverknüpfung (Textstelle→Vorerfahrung/Deutschniveau/Geburtsdatum/Geburtsort) + lokaler PDF-Lightbox** — lokal, PDF.js app-lokal gebündelt mit THIRD_PARTY.md + CycloneDX (kein CDN) (README.md:22-26; THIRD_PARTY.md). Kein Wettbewerber dokumentiert diese Kombination aus Inbox + Feldverknüpfung + On-Prem.
3. **Statusmail-Workflow mit versionierten Vorlagen, Regeln je Statusübergang und Entwurfs-Prüfung vor Versand** über NC-Mail (README.md:44-52; `DeliverStatusMailJob`) — nachvollziehbare, dokumentierte Bewerberkommunikation.
4. **ZM-07-Minimalvertrag an flzbqplanung:** `ApplicationHiredEvent` beim Übergang auf `hired`, nur Vorgangskennungen (keine Namen/Kontaktdaten), No-Op ohne Listener — datensparsamer Anschluss der BQ-Planung ohne Rückkanal (`docs/zukunftsplan.md`).
5. **Reifegrad:** bei weitem reifstes Repo der vier (rc.20, 20+ CHANGELOG-Releases, Store-Kandidat grün, Produkt-Bundles + Full-Suite).

## Was ist längst Marktstandard (kein USP)?

- ATS-Pipeline/Kanban, Karriereseite, Talentpools, Status-Workflows [Q1][Q12] — flzrecruitment deckt das ab, es differenziert nicht.
- DSGVO-/EU-Hosting-Werbung (Recruitee, softgarden) [Q1][Q5] — flzrecruitment übertrifft das durch On-Prem, aber „EU/DSGVO“ als solches ist Standard.
- KI-Features im ATS (12 % der Unternehmen setzen KI im Bewerbungsprozess ein [Q21] [FACT]) — werden zum AI-Act-Hochrisiko ab 2.12.2027 [Q18][Q19][Q20]; kein USP, sondern Compliance-Risiko.
- Öffentliche Preistransparenz (Workable [Q6]) — flzrecruitment hat noch keinen Store-Preis.

## Relevante fehlende Funktionen

- Store-Freigabe: Zertifikats-PR #1552 offen, Registrierung/Signierung/Upload manuell offen (store-readiness.md).
- Bewerber-Selbstauskunft bis zu einem sicheren authentifizierten Subject-Vertrag ausdrücklich offen (README.md:253-255).
- Reale Postfächer, OCR, vollständige Bewerbungsakte, Betroffenenrechteprozess (ROADMAP.md:106-167) — geplant.
- Retention-/Backup-/Mailanbieter-Entscheidungen `PRIVACY-DECISION-REQUIRED` (README.md:246-256).
- Multiposting/Jobbörsen-Integration (softgarden 1.200+ [Q5]), Auto-Assign, Delegate-Scopes, konfigurierbare Prozessstati, SBV-Beteiligung (ROADMAP.md:46-198).
- Freigabegates: `RECR-ORGANIZATION-V1-LIFECYCLE`, `RECR-POOL-ACTIVATION` (ROADMAP.md:10,20).

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **KI-gestütztes CV-Screening / algorithmische Bewerberauswahl:** fällt klar unter EU AI Act Anhang III Nr. 4 (Hochrisiko), Pflichten ab 2.12.2027 [Q18][Q19][Q20] [FACT]; flzrecruitment setzt bewusst auf lokale, regelbasierte Extraktion (`LocalPdfTextExtractor`) ohne externe KI. Entwicklung erst nach Compliance-Konzept — aktuell nicht im ROADMAP.
- **Eigenes Multiposting zu hunderten Jobbörsen:** softgarden-Standard (1.200+ [Q5]), aber kosten- und pflegeintensiv; Jobbörsen bleiben separate Budget-Konkurrenz [Q13][Q14b]-[Q14e]. Stattdessen NC-Mail/Statusmail-Workflow ausbauen.
- **Eigene Mail-Infrastruktur:** NC-Mail (`IMailer`) ist bereits angebunden und On-Prem — kein Grund für eigenen Versand.

## Unnötige Komplexität (aus Inventar)

- 17 Migrationen / 17 Tabellen und 10,3 kLOC lib — höchste Wartungskomplexität der vier Apps; ein Teil (Pool, Outbox, BQ) ist noch ohne freigegebenen Consumer.
- README nennt `localbase` noch als Staging-Laufzeitbasis — nach FR-01 (28.11.2026) veraltet; Doku-Drift zwischen README und Code (OrganizationSnapshotService.php).
- coverage/tmp/-Artefakte im Repo (V8-Coverage) bei flzrecruitment, flz_akut, flzbqplanung.
- 57 HTTP-Routen inkl. Seed-Demo/Seed-Inbox occ-Commands — Demo-Seeding in Production-Code.

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 4/5.** rc-Kanal (`0.11.0-rc.20`), 20+ versionierte Releases, Store-Kandidat grün gebaut, Zertifikats-PR #1552 offen (externer Blocker), Produkt-Bundles + Full-Suite vorhanden, 99 Testdateien inkl. Contract-Tests. Offen: Store-Merg, Selbstauskunft-Subject-Vertrag, PRIVACY-DECISION-REQUIRED-Punkte.
- **Marktattraktivität: 4/5.** ATS-Markt global USD 2,98 Mrd 2025 → 4,75 Mrd 2032 [Q25 marktgroessen] [FREMD-SCHAETZUNG], SAM DE geschätzt 150–350 Mio €/Jahr, SOM 0,5–3 Mio €/Jahr [EIGENE-ANNAHME]. Markt gesättigt (97,4 % Fortune 500 mit ATS [Q1] [FACT]), aber DACH-Mittelstand + Pflege (157 Engpassberufe, 11 % der Stellen Gesundheits-/Sozialwesen [marktgroessen Q21] [FACT]) und DSGVO/EU-Hosting als Differenzierer [Q1][Q5] spielen dem On-Prem-Produkt zu. Time-to-Hire DE ~60 Tage [Q23] = Effizienz-Druck.

## Empfehlung

- **Vermarkten / als nächstes Store-Produkt priorisieren:** Einzelprodukt **und** Bundle/Suite (Produkt-Bundles flz-product-flzrecruitment-* + Full-Suite existieren bereits), **Nextcloud-exklusiv: ja** (On-Prem-ATS ist das Alleinstellungsmerkmal; OpenCATS ist die einzige OSS-Alternative und löst DSGVO-Pflichten nicht [Q17]). Nächster Schritt aus den Daten: Zertifikats-PR #1552 abschließen, dann Store-Upload; danach ADR-0005-Prodction-Status.
- Positionierung: „DSGVO-konformes ATS ohne AVV mit US-Cloud, im eigenen Nextcloud“ gegen Recruitee (EU-SaaS) und softgarden (DE-SaaS) — nicht gegen Enterprise-ATS (Greenhouse/SAP/Workday [Q27]).
- ZM-07-Event an flzbqplanung beibehalten (einseitig, nur Kennungen, kein Rückkanal) — differenziert im Markt und datensparsam.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Q1 https://technovapartners.com/de/insights/beste-bewerbermanagement-software-2026 — 97,4 % Fortune-500-ATS; Recruitee EU-only + 30-Tage-Löschung; Preisvergleich 20 MA
- Q3 https://softgarden.com/de/preise-v2/ — Core ab 199 €/Monat [FACT]
- Q5 https://www.ki-syndikat.de/tools/softgarden/ — 1.200+ Jobbörsen, RZ Deutschland [HERSTELLERANGABE]
- Q6 https://www.workable.com/pricing — 299/599/719 $/Monat (1–20 MA, jährlich), Add-ons, 3.000 AI-Credits [FACT]
- Q9 https://www.vendr.com/marketplace/greenhouse — keine Listenpreise [FACT]
- Q10 https://europeanstack.com/software/recruitee — Launch ~249 €/Monat [FREMD-SCHAETZUNG]
- Q12 https://www.matcha.ai/blog/recruitee-pricing-2026-cost-breakdown — 18-Tage-Test, Self-Serve
- Q13 https://sprad.io/de/blog/linkedin-recruiter-pricing — Recruiter Lite ~140 $/Seat/Monat
- Q14b https://sprad.io/de/blog/stepstone-kosten-preise — StepStone Pro ab 1.449 €/30 Tage
- Q15 https://github.com/opencats/OpenCATS ; https://www.opencats.org/ — OSS-ATS Self-Hosting [FACT]
- Q16 https://onlyfy.com/de/ratgeber/kann-man-open-source-bewerbermanagement-selbst-hosten/ — Self-Hosting-Kosten mehrere tausend €/Jahr [FREMD-SCHAETZUNG]
- Q17 https://dev.to/vekt/gdpr-compliant-ats-what-self-hosting-does-and-doesnt-solve-14e0 — Self-Hosting löst DSGVO-Pflichten nicht [FACT]
- Q18 https://www.stepstone.de/e-recruiting/hr-wissen/recruiting/eu-ai-act-im-recruiting/ — Anhang III Nr. 4 Hochrisiko
- Q19 https://www.nxtlvlorg.com/blog/ki-im-recruiting-ai-act.html — Pflichten ab 2.12.2027 (Digital Omnibus)
- Q20 https://www.profiling-institut.de/eignungsdiagnostik-unternehmen/ki-im-recruiting/ ; Q21 https://www.lizzy-ai.com/de/ki-recruiting/eu-ai-act — Bitkom 12 % KI-Einsatz
- Q23 https://ta.smartrecruiters.com/rs/664-NIC-529/images/Germany%20Recruiting%20Benchmarks%202025%20Report%20DE.pdf — Time-to-Hire DE Median knapp 60 Tage
- Q25 https://www.maximizemarketresearch.com/market-report/applicant-tracking-system-ats-market/11581/ — ATS-Markt USD 2,98 Mrd 2025 → 4,75 Mrd 2032 [FREMD-SCHAETZUNG]
- Q27 https://www.bewerbungs-schreiber.de/blog/ats-system-verstehen — meistgenutzte DACH-ATS
- Q31b https://find-your-hr.de/de/personio-kosten-und-preise/ — Personio angebotsbasiert, 12 Monate Mindestlaufzeit [FACT]
- Q31c https://www.ki-syndikat.de/tools/personio/ — 16.000+ UN, EU-Server [HERSTELLERANGABE]
- Q43 https://www.refresher-zentrum.de/wissensakademie/pflichtfortbildung-praxisanleitung-2026 — Pflege-Fortbildungspflichten (Kontext)
- marktgroessen-de-eu.md Q17-Q21 (Pflege, BA Engpassberufe [FACT]), Q25 (ATS-Markt), Q54 (Data Act)
- Interne Nachweise: inventar/flzrecruitment.md, inventar/_operativ-uebersicht.md, App-Repo flzrecruitment (Commit a402511, docs/store-readiness.md)
