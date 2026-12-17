# Produktanalyse: brstunden (BR-Stunden)

Analyse-Datum: 2026-12-06 (UTC). Quellen: `inventar/brstunden.md`, `inventar/_br-uebersicht.md`, `recherche/wettbewerber-betriebsrat.md` (Q-Nummern siehe dort). Markierungen beibehalten.

## Steckbrief (aus inventar/brstunden.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `brstunden` / „BR-Stunden" | info.xml:13 |
| Version / Commit | 0.4.4 / `06cff97` (2026-12-06, sauber) | inventar |
| Status / Store | **Development-Prototyp, nicht im Store** (README), aber **store-faehig vorbereitet**: keine App-Deps (flz_permission_matrix/orgsuite aus info.xml entfernt, CHANGELOG Unreleased); Kandidaten-Tarball `dist/brstunden-store-nc35-rc20261205-01.tar.gz` gebaut (Gate grün); Zertifikats-PR nextcloud/app-certificate-requests **#1544 OPEN** seit 04.12.2026; App-Registrierung + Store-Upload stehen aus; ADR 0005 gilt erst ab erstem Store-Release | docs/store-readiness.md:64-96 |
| Lizenz | AGPL | info.xml |
| NC-Support / PHP | NC 33–35, PHP min 8.3 | info.xml:29-31 |
| LOC | PHP 4.707 / JS 1.070 (ohne vendor/shared) | inventar |
| Tabellen | 2 (`brs_hour_entries`, `brs_reminder_runs`) + 3 Migrationen + Repair-Step | inventar |
| Tests | 26 PHP + 11 JS | inventar |
| Deps | **keine** (store-faehig); optional/Consumer: flz_organization V1 (Rollen-Fallback, lazy/fail-closed), flz_permission_matrix (PermissionProvider), flz_data_protection (Privacy-Provider), orgsuite (SuiteMenuCapability) | inventar |
| Gebündelt | flz_shared 0.3.0/0.4.0 (js/shared) + **pdf.js 6.2.108** (js/vendor, CycloneDX-Inventar resources/third-party-components.cdx.json) | inventar |
| Eigene PublicApi V1 | keine; PermissionProvider meldet 6 Rechte mit Eigen-/Fremdscope + Negativvertrag (Admin-Vollzugriff erzwingt Neubewertung) | inventar |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Monatliche Erfassung von BR-Stunden und FoBi-Stunden (Freistellung § 37 BetrVG), Jahresuebersicht, Monatsende-Reminder, PDF-Abrechnung pro Mitglied (info.xml summary; inventar).
- **Zielgruppe:** BR-Mitglieder (alle Gremiengroessen); sekundär AG/Entgeltabrechnung.
- **Kernproblem:** BAG-Rechtsprechung — auch **freigestellte BR-Mitglieder** sind in betriebliche Arbeitszeiterfassung einzubeziehen [FACT Q79/Q80]; am Markt nur **allgemeine Zeiterfassungstools** (Clockify kostenlos, timetrack, CHIP-Tests) [Q81]; **kein dediziertes BR-Stunden-Produkt identifiziert [UNBEKANNT → Nischenluecke]**. BR-Stunden brauchen eigene Abrechnungsformate und datenschutzarme Uebergabe an den AG.

## Implementierter Kernumfang (kurz, mit Nachweis)

- Monatliche Stundeneintraege pro BR-Mitglied, getrennt BR-Stunden/FoBi-Stunden (HoursService, `brs_hour_entries`; `api#saveEntry/deleteEntry`).
- Jahresuebersicht (Monate als Spalten, Mitglieder als Zeilen, fehlende Monate markiert; Jahres-`<select>` serverseitig; CHANGELOG Unreleased).
- **Monatsende-Reminder** (`MonthlyReminderJob`, letzter Tag des Monats): E-Mails an Mitglieder mit fehlenden Monaten ueber NC-Mail-Transport; Lauf pro Jahr/Monat markiert (`brs_reminder_runs`), **keine Empfaengerlisten/Kopien gespeichert, nur aggregierte Laufwerte** (datensparsam; ReminderService; `api#reminderPreview`).
- **PDF-Abrechnung pro Mitglied** (`GET /api/entries/{year}/{month}/payroll.pdf`): generisches organisationsneutrales Standardformular **oder** eigenes PDF-Formular (Admin-Upload, AppData content-addressiert, Felder per PDF.js-Vorschau markiert, versionierte Entwuerfe + ausdrueckliche Freigabe, inkrementelles PDF-Overlay an markierten Stellen); PDF haelt Vorlagenversion + feste Ausgabelocale de-DE; **keine app-seitige Speicherung erzeugter PDFs** (transient) (PayrollPdfService, Pdf/*, FormTemplateStorage).
- Rechte: 6 Fachberechtigungen (Eigen-/Fremdscope); BR-Mitglieder verwalten standardmaessig nur eigene Eintraege; Fremdkorrektur-Recht vorhanden aber **deaktiviert**; Vorsitz/Stellv. duerfen Abrechnungen anderer erzeugen + Reminder-Vorschau; **kein fachlicher Admin-Bypass** (AuthorizationService; AdminGrantNonApplicabilityTest).
- BR-Rollen-Gruppen app-lokal in AppConfig, serverseitig gegen vorhandene NC-Gruppen validiert, fail-closed; Fallback auf flz_organization V1; standalone funktionsfaehig (BrGroupsService, FlzOrganizationBrRoleFallback).
- **Getestet:** 26 PHP + 11 JS (AuthorizationServiceTest, PayrollPdfServiceTest, PdfOverlayRendererTest, CategoryABundleContractTest, PdfJsAssetContractTest, Privacy-Tests). **Freigegeben:** nur CHANGELOG (Unreleased + 0.4.4), keine Store-Releases/Tags. **Geplant (ROADMAP):** BRS-STORE (Zertifikats-PR #1544 mergen, registrieren, signieren, Upload), NC-Kompat-Gate, Staging-Abnahmen; L10N zurueckgestellt.

## Funktionsvergleichsmatrix

Eigen-Spalte nur aus inventar/brstunden.md.

| Feature/Kriterium | brstunden (eigen) | Clockify u. allg. Zeiterfassung [Q81] | arbeitszeitcheck/WorkTime (NC-Store) [Store-Recherche A4/A5] | M365/Excel [Q19–Q21] |
| --- | --- | --- | --- | --- |
| Fachlicher Umfang: BR-/FoBi-Stunden + Jahresuebersicht | ja — BR-spezifisch, getrennte Stundarten (inventar) | teil — allgemeine Zeiterfassung, keine BR-Abrechnung | ja — Zeiterfassung + Absences, DATEV-Export [HERSTELLER Store] | nein — Excel ohne Revisionssicherheit |
| Automatisierung/Dokumenterzeugung: PDF-Abrechnung | ja — versioniertes eigenes PDF-Formular + Overlay, transient (inventar) | teil — Reports/Export, kein BR-Abrechnungsformular [Q81] | ja — Reports, DATEV [Store] | nein |
| Monatsende-Reminder (datensparsam) | ja — aggregierte Laufwerte, keine Empfaengerlisten (inventar) | unbekannt | unbekannt | nein |
| Bedienbarkeit/Einrichtung | teil — Admin-Settings, store-readiness geprueft 04.12., aber Staging-Abnahme offen (inventar) | ja — SaaS-Onboarding [Q81] | ja — NC-App-Installation [Store] | ja — vorhanden |
| Rollen/Berechtigungen | ja — 6 Rechte own/foreign, fail-closed Gruppen, kein Admin-Bypass (inventar) | teil — Projekt-/Team-Rechte [Q81] | ja — Audit-Log [Store] | nein [Q76/Q77] |
| Datenschutz/Datenhoheit | ja — Self-hosted NC; PDF transient; Rechtsgrundlagen aber PRIVACY-DECISION-REQUIRED (4 Verarbeitungen, inventar) | nein — SaaS (US-Cloud-Risiko [Q25]) | ja — On-Prem NC [Store] | nein — M365/Excel [Q76] |
| Integrationen/Schnittstellen | teil — flz_organization V1 Fallback, orgsuite-Menü, NC-Mail; keine DATEV-/Lohn-Schnittstelle (inventar) | ja — viele Integrationen [Q81] | ja — DATEV-Export [Store] | ja — M365-nativ |
| Portabilität/Export | ja — PDF-Abrechnung (de-DE, Vorlagenversion fest); kein sonstiger Export (inventar) | teil — Export [Q81] | teil — Reports/Export [Store] | nein |
| Betrieb/Wartung | teil — store-faehig vorbereitet, Kandidat gebaut, aber Zertifikats-PR #1544 offen (inventar) | ja — SaaS | ja — NC-Store | ja — AG-IT |
| Preismodell | ja — AGPL, 0 € Lizenz, Self-Hosting; AG zahlt nach § 40 II BetrVG [Q30/Q31] | ja — Clockify free tier [Q81] | ja — AGPL, 0 € [Store] | „kostenlos“ im Abo, aber Risiko [Q25/Q76] |

## Was machen Wettbewerber besser — und was schlechter?

- **Allgemeine Zeiterfassung (Clockify [Q81], NC-Store arbeitszeitcheck/WorkTime/timeguardian):** besser — reifer, Integrationen (DATEV, ArbZG-Regeln [Store A4/A6]), breitere Verbreitung. **Schlechter:** nicht BR-spezifisch (keine BR-/FoBi-Trennung, kein BR-Abrechnungs-PDF, keine Gremien-Retention), SaaS ohne Datenhoheit [Q25].
- **M365/Excel [Q19–Q21]:** besser — vorhanden. **Schlechter:** BAG verlangt Erfassung auch freigestellter BR [Q79/Q80] — Excel ist fehleranfällig, nicht manipulationssicher (ArbZG-Kontext [Q57-analog in Planungs-Recherche]).
- **BR-Spezialanbieter (BRbase [Q2] etc.):** bieten **keine BR-Stundenfunktion** [UNBEKANNT] — brtop/brstunden besetzen hier eine Lücke innerhalb der BR-Nische.

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

1. **Nischenlücke BR-Stundenerfassung:** kein dediziertes BR-Stunden-Produkt am Markt identifiziert [UNBEKANNT, Q81 + eigene Pruefung 2026-12-06]; BAG-Relevanz [Q79/Q80].
2. **Datenschutzarme PDF-Abrechnung:** transient (keine app-seitige Speicherung erzeugter PDFs), versioniertes eigenes Formular mit PDF.js-Markierung + inkrementellem Overlay, feste Locale de-DE (inventar; PayrollPdfService).
3. **Reminder ohne Empfaengerlisten:** nur aggregierte Laufwerte in `brs_reminder_runs` (inventar; README).
4. **Kein fachlicher Admin-Bypass** + Negativvertrag im PermissionProvider (inventar).
5. **Store-faehig standalone** (keine Deps) — Kandidat gebaut, Gate grün (store-readiness.md:90-96).

## Was ist laengst Marktstandard (kein USP)?

- Monatliche Stundenerfassung + Jahresuebersicht + PDF/Export — Standard in jeder Zeiterfassung [Q81, Store A4–A7].
- Genehmigungs-/Rollenworkflow — Standard.
- AGPL/0 € im NC-Store — Standard im Ökosystem (alle Store-Konkurrenten AGPL).

## Relevante fehlende Funktionen

- **Store-Release:** Zertifikats-PR #1544 offen; App-Registrierung, Upload, Versionierung ausstehend (store-readiness.md:64-82) — Zeitpunkt [UNBEKANNT].
- Rechtsgrundlagen: 4 Verarbeitungen `PRIVACY-DECISION-REQUIRED` (privacy-processing.json); RetentionProvider V1 moeglich, nicht dokumentiert (inventar „Unbekannt“).
- Fremdkorrektur-Recht deaktiviert; L10N zurueckgestellt (PDF-Locale fest de-DE).
- Keine Schnittstelle zu Lohn/AG-Systemen (DATEV bei arbeitszeitcheck [Store]) — Bedarf ungeklaert.
- Duplikation: BrGroupsService auch in brtop („duplicated-and-partially-configurable", HARDCODING-INVENTORY findings[5]).

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Allgemeine Zeiterfassung für Nicht-BR:** Markt gesättigt (Clockify free, clockodo 4 €/Nutzer [Q38, Q81], Kimai AGPL) — kein Mehrwert, keine Differenzierung.
- **ArbZG-Regelprüfung/Kiosk-Stempeln:** Enterprise-/Store-Domäne (timeguardian, arbeitszeitcheck [Store A4/A6]); BR-Stunden sind Erfassungs-, keine Stempeluhr.
- **KI-Auswertung der Stunden:** Mitbestimmungsrisiko § 87 I Nr. 6 [Q28/Q29].

## Suite-Zusammenspiel (Cross-App-Vertraege, orgsuite-Navigation)

- **Keine fachlichen Vertraege zu brtop/brsprechstundenbuch** (grep: keine Referenzen in lib/appinfo; inventar/_br-uebersicht.md).
- Consumer: flz_organization V1 `OrganizationSnapshotService` als lazy/fail-closed Fallback fuer BR-Rollen-Gruppen (FlzOrganizationBrRoleFallback.php:7-24).
- Provider (Registry-Events): BrStundenPermissionProvider (6 Rechte, Negativvertrag), PersonalDataProvider, ProcessingMetadataProvider an flz_permission_matrix / flz_data_protection V1.
- orgsuite: StandaloneNavigationListener konsumiert `SuiteMenuCapability` inkl. menu_apps-Fallback (lib/Listener/StandaloneNavigationListener.php:19); orgsuite SuiteTargetCatalog listet brstunden als „Stunden" (SuiteTargetCatalog.php:16); orgsuite AGENTS.md:28,36 „BR bevorzugt zu BRTop“.

## Unnoetige Komplexitaet (aus Inventar)

- 9 PDF-Klassen + FormTemplateStorage + gebündeltes pdf.js 6.2.108 (CycloneDX) für eine Nischen-Abrechnung — hoher Pflegeaufwand (inventar).
- Doppelte BR-Gruppenlogik (app-lokal + flz_organization-Fallback + früher localbase) — Duplikat zu brtop (HARDCODING-INVENTORY findings[5]).

## Reife & Marktattraktivitaet (1-5 mit Begruendung)

- **Reife: 3/5** — store-faehig vorbereitet (keine Deps, Kandidat nc35-rc20261205-01 gebaut, Gate grün, Handbuch/L10N/Lizenz geprueft), 37 Tests, aber **nicht im Store**, Zertifikats-PR #1544 offen, Rechtsgrundlagen ungeklärt, Staging-Abnahme offen (inventar).
- **Marktattraktivitaet: 3/5** — echte Nischenlücke mit BAG-Rueckendeckung [Q79/Q80], aber kleiner Markt (BR in 7 % der Betriebe [Q10/Q11]) und starke Gratis-Konkurrenz (Clockify free [Q81], NC-Store-AGPL-Apps).

## Empfehlung: vermarkten/priorisiert weiterentwickeln/zurueckstellen/aufgeben; Einzelprodukt/Bundle/Suite; Nextcloud-exklusiv ja/nein; Begruendung

- **Empfehlung: priorisiert weiterentwickeln zum Store-Release** (naechster Schritt eindeutig aus den Daten: Zertifikats-PR #1544 mergen, registrieren, signieren, Upload — BRS-STORE). **Einzelprodukt: ja** (standalone store-faehig); **Bundle: optional** mit der BR-Suite (orgsuite-Menü), aber kein fachlicher Zwang. **Nextcloud-exklusiv: ja** — On-Prem-Datenhoheit vs. SaaS-Zeiterfassung [Q25/Q81]. Vermarktung erst nach erstem Store-Release (dann Production nach ADR 0005).

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Inventar: `docs/market-analysis/inventar/brstunden.md`, `inventar/_br-uebersicht.md` (2026-12-06); NC-Store-Recherche: `recherche/nextcloud-app-store-planung.md` (arbeitszeitcheck, worktime, timeguardian; https://apps.nextcloud.com/api/v1/apps.json).
- Wettbewerber: `recherche/wettbewerber-betriebsrat.md` — Q1 Destatis ; Q10/Q11 IW-Report 2025 ; Q19–Q21 Status quo ; Q22 WEKA ; Q25 BAG US-Server ; Q28/Q29 KI-Mitbestimmung ; Q30/Q31 AG-Kosten (§ 40 II BetrVG) ; Q38 clockodo-Preise https://www.clockodo.com/de/preise/ ; Q76 Excel-DSGVO ; Q77 BAG 1 ABR 36/18 ; Q79/Q80 BAG Zeiterfassung freigestellter BR (bund-verlag.de, rechtsportal.de, betriebsrat.de) ; Q81 https://clockify.me/de/ , CHIP-Tooltest 2026, timetrackapp.com — alle abgerufen 2026-12-06.
