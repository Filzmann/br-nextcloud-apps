# Produktanalyse: brsprechstundenbuch (Filzmann BR-Sprechstundenbuch)

Analyse-Datum: 2026-12-06 (UTC). Quellen: `inventar/brsprechstundenbuch.md`, `inventar/_br-uebersicht.md`, `recherche/wettbewerber-betriebsrat.md` (Q-Nummern siehe dortiges Quellenverzeichnis). Markierungen [FACT]/[HERSTELLERANGABE]/[FREMD-SCHAETZUNG]/[EIGENE-ANNAHME]/[UNBEKANNT] beibehalten.

## Steckbrief (aus inventar/brsprechstundenbuch.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `brsprechstundenbuch` / „Filzmann BR-Sprechstundenbuch" (Rebrand von „BR-Sprechstundenbuch" mit 0.2.1) | info.xml:5; CHANGELOG 0.2.1 |
| Version / Commit | 0.2.1 (uncommitted; 11 dirty files am Stichtag) / `6b3fc21` (2026-12-06, clean committed) | git-Stand inventar |
| Status / Store | **Production im Nextcloud App Store** — v0.1.0 freigegeben 04.12.2026, v0.2.0 am 06.12.2026 (HTTP 201, signiert, GitHub-Release v0.2.0); ADR 0005 gilt ab erstem Store-Release; 0.2.1 vorbereitet, noch nicht im Store [UNBEKANNT] | docs/store-readiness.md:94-121; ADR 0005:38-39 |
| Lizenz | AGPL | info.xml |
| NC-Support / PHP | NC 33–35 + PHP min 8.3 (RC-Gate 33–36 grün 06.12.2026) | info.xml:26-28; store-readiness.md:113-116 |
| LOC | PHP 6.777 / JS 2.000 (eine app.js) | inventar |
| Tabellen | 5 (brsprech_*) + 9 Migrationen | inventar |
| Tests | 40 PHP + 5 JS/mjs | inventar |
| Deps | **keine App-Abhaengigkeiten** (store-faehig); optional: flz_permission_matrix (Consumer BrMembershipSnapshot V1), flz_data_protection (Provider-Events), orgsuite (SuiteMenuCapability) | inventar |
| Eigene PublicApi V1 | **Provider** `SprechstundenberichtService::snapshotSince()` (V1, fail-closed, BR-only, Metadaten-only) → Consumer brtop; `TagPoolCapability` (ICapability) | lib/PublicApi/V1/SprechstundenberichtService.php:14-60; lib/Capability/TagPoolCapability.php:13-30 |
| ZM-Bezug | ZM-08 (zukunftsplan.md:61,66) — umgesetzt bis v0.1.0-dev.9, Store-Release manuell | inventar |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Dokumentation von BR-Sprechstunden (§ 39 BetrVG) und Einzelfaellen — Anliegen je konfigurierbarem Bereich, Aktionen/Ablage, Berichte fuer die folgende Sitzung (info.xml summary; inventar).
- **Zielgruppe:** BR-Gremien jeder Groesse (BR ab 5 Beschaeftigten § 1 BetrVG [FACT Q1]; 7 % der Betriebe haben BR [Q10/Q11]).
- **Kernproblem:** Sprechstunden-Dokumentation und Fallverwaltung werden heute mit allgemeinen Mitteln erledigt (Excel, SharePoint, allgemeine Beratungs-/Fallmanagement-Tools wie adviceHub/BCases/e-Case) — **keine spezialisierte BR-Sprechstunden-Software am Markt identifiziert [UNBEKANNT → Produktlücke, Q78]**; Videosprechstunde rechtlich zulaessig via Zoom/Skype [Q23/Q24]; WhatsApp datenschutzrechtlich unmoeglich [Q22].

## Implementierter Kernumfang (kurz, mit Nachweis)

- 3 Tabs (Sprechstunden / Einzelfaelle / Einstellungen); Sprechstunde pro BR-Mitglied und Datum unique; Anlass regel/br_sitzung/sonstiges; regulaere Slots Mo/Fr 10–13, Mi 12–15 (docs/architecture.md:25-31).
- 7 konfigurierbare Bereiche (Post, Telefon, E-Mail, Fax, Kopano, Besuch, TODOs; Admin-Setting, Deaktivierung mit 422), Absender/Beteiligte/Tags, Kurzinhalt, Aktion/Ablage digital/analog, Wichtig-Markierung, Autosave, **additive Korrekturen** (`POST /api/eintraege/{id}/korrektur`), **Abschluss-Sperre** — revisionssicher (docs/architecture.md:32-36; CHANGELOG 0.1.0).
- Bearbeiter: nur Ersteller laedt weitere BR-Mitglieder ein (`brsprech_sp_editoren`, `can_edit`; PermissionProvider-Regel `write-invited` mit `object-invite`, complete=true — CHANGELOG Unreleased).
- Anhaenge via AppData, max 25 MB / 10 pro Eintrag, Upload/Delete nur Schreibberechtigte, Download alle BR-Mitglieder, Parallelitaets-Lock (AppDataAnhangStorage, AnhangService, AttachmentLockTest).
- Kalendertermine als VEVENT (RFC 5545, UTC) ueber OCP-Calendar-API (CalendarGateway, KalenderTerminService).
- Einzelfaelle: explizit aus Eintrag, Statusmaschine mit Uebergangspruefung, Fall-Vorlage, Verknuepfung ueber `sprechstunden_ids` (Migration Version000009) (EinzelfallService).
- Suche + Vorschlaege; **PDF-Export pro Sprechstunde** (`api#export_pdf`, SimplePdfWriter, SprechstundenPdfService).
- **Gremiendaten-Retention:** admin-konfigurierbar (Frist ab Gremiumsende, Default 1 Jahr, unbegrenzt zulaessig), automatische Pseudonymisierung durch taeglichen `RetentionJob` mit Backend-Recheck; manuelles Loeschen eigener Sprechstunde durch Ersteller (RetentionJob, RetentionService; Tests inkl. RetentionBackendRecheckTest).
- **Rechtsgrundlage entschieden: Art. 6 Abs. 1 lit. c DSGVO** (2 Verarbeitungen im privacy-processing.json; Entscheidung Simon 28.11.2026).
- **Provider PublicApi V1** `SprechstundenberichtService` fuer brtop (Metadaten-only: Datum, Mitglied, Anzahlen — keine Freitextinhalte); TagPoolCapability.
- **Getestet:** 40 PHP + 5 JS (CaseWorkflowTest, AttachmentLockTest, ApiCsrfContractTest, StandaloneNavigationListenerCapabilityTest, Retention-Tests, PublicApi-Vertragstest, DDEV-Smoke). **Freigegeben:** Store v0.1.0 (04.12.) + v0.2.0 (06.12.), signierte Pakete, GitHub-Release v0.2.0, Handbuch V1. **Geplant:** 0.2.1-Store-Upload; Gesamtloeschung gegen Gremienownership pruefen; erneuter NC-Kompatibilitaetslauf vor Veroeffentlichung.

## Funktionsvergleichsmatrix

Eigen-Spalte nur aus inventar/brsprechstundenbuch.md.

| Feature/Kriterium | brsprechstundenbuch (eigen) | BRbase [Q2–Q9] | M365/Excel-Status quo [Q19–Q21, Q76] | adviceHub/BCases (allg. Fallmanagement) [Q78] |
| --- | --- | --- | --- | --- |
| Fachlicher Umfang: Sprechstunden-Dokumentation + Einzelfaelle | ja — eigene Nische, 7 Bereiche, Einzelfaelle mit Statusmaschine (inventar) | teil — Personalmaßnahmen-Übergabe/-Dokumentation [HERSTELLER Q2], aber keine Sprechstunden-Funktion belegt | teil — Excel/SharePoint, DSGVO-Vorfaelle belegt [Q76] | ja — Fallverwaltung, aber nicht BR-spezifisch [HERSTELLER Q78] |
| Revisionssicherheit (Korrekturen, Abschluss-Sperre) | ja — additive Korrekturen + Abschluss-Sperre (inventar) | unbekannt | nein — Versionschaos [Q19/Q35-analog] | teil [Q78, HERSTELLER] |
| Bedienbarkeit/Einrichtung | ja — 3 Tabs, SPAs, Handbuch V1 mit Screenshots, Store-Onboarding (inventar) | ja — SaaS [Q2] | ja — vorhanden, keine Einrichtung | ja — SaaS [Q78] |
| Rollen/Berechtigungen | ja — fail-closed Gremiengruppe (MembershipAdmin), alle BR sehen alles, Schreiben eigene/bearbeitende; `object-invite`-Projektion (inventar) | unbekannt | nein — Datei-/Freigabe-Rechte unsicher [Q76] | teil [Q78] |
| Datenschutz/Datenhoheit | ja — Self-hosted NC; **Rechtsgrundlage entschieden (Art. 6 I lit. c)**; RetentionJob mit Pseudonymisierung (inventar) | nein — SaaS, AVV [Q4], Hosting [UNBEKANNT]; BAG-US-Server-Risiko [Q25] | nein — M365/Excel, DSGVO-Verstoss belegt [Q76], Mitbestimmung [Q77] | nein — SaaS-Drittanbieter [Q78] |
| Integrationen/Schnittstellen | ja — PublicApi V1 an brtop (Sprechstundenbericht), TagPoolCapability, OCP-Calendar-API, orgsuite-Menü (inventar) | unbekannt | ja — Outlook/Teams nativ [Q21] | unbekannt |
| Automatisierung/Dokumenterzeugung | teil — PDF-Export pro Sprechstunde, Sprechstundenbericht an brtop; keine automatische Niederschrift | teil — Beschluss-Export [Q2] | nein | teil [Q78] |
| Portabilität/Export | ja — PDF-Export, Anhänge in AppData, eigene Tabellen exportierbar via DB; kein Fremdsystem-Export | teil [Q2] | nein — in M365 eingeschlossen | unbekannt |
| Betrieb/Wartung | ja — **Production im Store, signiert, RC-Gate 33–36 grün** (store-readiness.md) | ja — SaaS | ja — AG-IT | ja — SaaS |
| Preismodell | ja — AGPL, 0 € Lizenz, Self-Hosting | 25–40 €/Mitgl./Monat SaaS [Q7–Q9] | „kostenlos“ im vorhandenen M365-Abo, aber DSGVO-Risiko [Q25/Q76] | SaaS-Abo, Preis [UNBEKANNT] [Q78] |

## Was machen Wettbewerber besser — und was schlechter?

- **BRbase besser:** breitere Sitzungsverwaltung, automatische Ersatzmitglieder-Nachladung, Fristen, GBR/Konzern [Q2] — fuer reine Sprechstunden-Dokumentation oversized. **Schlechter:** SaaS mit 25–40 €/Mitgl./Monat, Hosting unbekannt [Q4, UNBEKANNT], US-Cloud-Risiko [Q25]; keine spezialisierte Sprechstunden-Funktion belegt.
- **M365/Excel-Status quo besser:** bereits lizenziert, keine Einführung. **Schlechter:** DSGVO-Verstoss durch Excel-Weitergabe belegt [Q76], Mitbestimmungspflicht jeder technischen Einrichtung [Q77], kein Revisionsschutz.
- **Allgemeine Fallmanagement-Tools (adviceHub/BCases/e-Case) [Q78] besser:** reife Fall-Workflows, Mandantenfähigkeit. **Schlechter:** nicht BR-spezifisch (keine § 39 BetrVG-Sprechstundenlogik, keine Gremien-Retention), SaaS-Drittanbieter ohne Datenhoheit.
- **ifb Betriebsrat360 [Q49]** (kostenlos, M365) ist das stärkste Gratis-Substitut für die Sitzungsverwaltung, deckt aber Sprechstunden nicht ab.

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

1. **Einzige Production-App der BR-Suite im offiziellen Store** (v0.1.0 04.12.2026, v0.2.0 06.12.2026, signiert; ADR 0005) — store-readiness.md.
2. **Produktlücke besetzt:** keine spezialisierte BR-Sprechstunden-Software am Markt identifiziert [UNBEKANNT → Feststellung Q78, eigene Pruefung 2026-12-06].
3. **Entschiedene Rechtsgrundlage Art. 6 Abs. 1 lit. c DSGVO** + Gremiendaten-Retention mit admin-konfigurierbarer Frist und Pseudonymisierung durch RetentionJob (inventar; privacy-processing.json) — bei brtop/brstunden noch PRIVACY-DECISION-REQUIRED.
4. **Revisionssicherheit:** additive Korrekturen + Abschluss-Sperre + Anhänge mit Parallelitaets-Lock (inventar; AttachmentLockTest).
5. **Fail-closed PublicApi V1 „Sprechstundenbericht" an brtop** — einziger fachlicher Cross-App-Vertrag der BR-Suite (inventar/_br-uebersicht.md; ZM-08).
6. **Vollständig standalone/store-fähig** (keine App-Deps) bei fail-closed Rechten.

## Was ist laengst Marktstandard (kein USP)?

- Dokumentation von Anliegen/Eingaengen mit Tags und Anhängen — Standard in Fallmanagement-Tools [Q78] und BR-SaaS [Q2].
- Berechtigung über Gruppen/Rollen — Standard (inventar; [Q32] BR Manager Rechteverwaltung).
- DSGVO-Compliance-Claim — Branchenstandard [Q4, Q30, Q38, Q45].
- Self-Hosting/On-Prem als Option — bei BRdigital bereits Standard [Q38].

## Relevante fehlende Funktionen

- PersonalDataProvider/ProcessingMetadataProvider nur `partial` (ROADMAP „Datenschutz“).
- Backend-Caches und Pruef-/Loeschzeitfenster des Retention-Rechecks ausdruecklich offen (CHANGELOG 0.1.0).
- 0.2.1 (Rebrand) noch uncommitted; erneuter NC-Kompatibilitaetslauf vor Veroeffentlichung offen (store-readiness.md:121-122).
- Manuelle Gesamtloeschung gegen Gremienownership und verknuepfte laufende Faelle noch zu pruefen (ROADMAP).
- Keine automatische Verknuepfung mit BR-Sitzungen ausser Sprechstundenbericht (TOPs manuell via brtop-Consumer).

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Videosprechstunde-Plattform:** rechtlich zulaessig ueber Zoom/Skype [Q23/Q24]; eigene Plattform waere Mitbestimmungs-/DSGVO-Risiko ohne Mehrwert.
- **WhatsApp-/Messenger-Anbindung:** datenschutzrechtlich „schier unmöglich“ [Q22].
- **Private Retention persoenlicher Ordner/Kalender/Notizen:** ausdruecklich **kein Appumfang** (docs/retention-scope-2026-12-02.md; ROADMAP).
- **KI-Chatbot/Protokoll:** § 87 Abs. 1 Nr. 6 BetrVG Mitbestimmung [Q28/Q29]; Fremdanbieter-Markt existiert.

## Suite-Zusammenspiel (Cross-App-Vertraege, orgsuite-Navigation)

- **Provider (einziger fachlicher BR-Cross-App-Vertrag):** PublicApi V1 `SprechstundenberichtService::snapshotSince()` → Consumer brtop (`SprechstundenberichtGateway`, fail-closed, null bei fehlendem Provider); Metadaten-only (Datum, Mitglied, Anzahlen), BR-only, keine Freitextinhalte (lib/PublicApi/V1/SprechstundenberichtService.php:14-60; brtop/lib/Service/SprechstundenberichtGateway.php:8-9,27-64; ZM-08 zukunftsplan.md:61; Tests in beiden Apps).
- **Capability:** `TagPoolCapability` (`brsprechstundenbuch.tag_pool`) fuer kuenftige Verbraucher (lib/Capability/TagPoolCapability.php:13-30).
- **Consumer (optional):** `BrMembershipSnapshot` V1 von flz_permission_matrix (lib/Service/BrRoleGateway.php:14-21; Parent-Inventar public-v1-contract-inventory.md:15).
- **Provider (Registry-Events):** PermissionProvider (complete=true, inkl. `write-invited`/`object-invite`), PersonalDataProvider, ProcessingMetadataProvider an flz_permission_matrix / flz_data_protection V1.
- **orgsuite-Navigation:** StandaloneNavigationListener konsumiert `SuiteMenuCapability` inkl. `menu_apps`-Fallback (lib/Listener/StandaloneNavigationListener.php:18); orgsuite SuiteTargetCatalog listet „Sprechstunden“ (Route brsprechstundenbuch.page.index, SuiteTargetCatalog.php:17); eigener Eintrag nur wenn Suite-Menü inaktiv (architecture.md:37-39).
- **Keine Verträge zu brstunden** (inventar/_br-uebersicht.md).

## Unnoetige Komplexitaet (aus Inventar)

- 6.777 LOC PHP / 5 Tabellen / 9 Migrationen für eine schlanke Sprechstunden-Dokumentation — Migrations-Historie (inkl. Version000009Date202612090009) aufwendig.
- 11 dirty files am Stichtag (Rebrand 0.2.1 uncommitted) — Release-Hygiene verbesserungswuerdig.
- Eigener PDF-Writer (SimplePdfWriter) statt Standard — vertretbar, aber Zusatzkomplexitaet.

## Reife & Marktattraktivitaet (1-5 mit Begruendung)

- **Reife: 5/5** — Production im Store, signierte Releases, RC-Gate 33–36 grün, 45 Tests, Handbuch V1, DDEV-Abnahmen SB-06..SB-30, ADR 0005 applies (inventar).
- **Marktattraktivitaet: 4/5** — echte Produktlücke (Sprechstunden-Dokumentation [Q78]), kleiner aber stabiler BR-Markt (44 % der Beschäftigten vertreten [Q1]); Gratis-Konkurrenz (ifb360) deckt die Nische nicht ab; AG-Kostentragung § 40 II BetrVG erleichtert Budget [Q30/Q31].

## Empfehlung: vermarkten/priorisiert weiterentwickeln/zurueckstellen/aufgeben; Einzelprodukt/Bundle/Suite; Nextcloud-exklusiv ja/nein; Begruendung

- **Empfehlung: vermarkten** (einzige store-faehige Production-BR-App; ADR 0005 schuetzt Investitionen). **Einzelprodukt: ja** — vollstaendig standalone lauffaehig (keine Deps); **Bundle: ja** mit brtop (Sprechstundenbericht V1) und orgsuite-Menü. **Nextcloud-exklusiv: ja** — Self-Hosting + entschiedene DSGVO-Rechtsgrundlage sind das Verkaufsargument gegen SaaS [Q4/Q25].
- Naechste Schritte aus den Daten: 0.2.1 committen + Store-Upload, NC-Kompat-Relauf, Retention-Recheck-Fenster klaeren, Provider auf `complete` heben.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Inventar: `docs/market-analysis/inventar/brsprechstundenbuch.md`, `inventar/_br-uebersicht.md` (2026-12-06).
- Wettbewerber: `recherche/wettbewerber-betriebsrat.md` — Q1 Destatis https://www.destatis.de/DE/Themen/Arbeit/Arbeitsmarkt/Indikatoren-Qualitaet-Arbeit/Dimension-5/arbeitnehmervertretungen.html ; Q2–Q9 BRbase https://brbase.de/ , /funktionen/ , /avv/ , /preise/ , OMR Reviews ; Q10/Q11 IW-Report 2025 (iwkoeln.de) ; Q19–Q21 Status quo ; Q22 WEKA https://www.weka.de/betriebsrat-personalrat/whatsapp-nutzung-im-betriebsrat-erlaubt/ ; Q23/Q24 danielweigert.de, cms.law ; Q25 BAG US-Server ; Q28/Q29 meetkalima.com, spiritt.ai ; Q30/Q31 humbee.de, br-planer.de ; Q36 bund-verlag.de/meinbrbase ; Q45/Q46 sitzungsprofi.de ; Q49/Q50 betriebsrat.de/service/betriebsrat360 + MS Marketplace ; Q76 diewirtschaft-koeln.de ; Q77 jes-beratung.de ; Q78 advicehub.digital, hortmann.de/bcases, infogate.ch/loesungen/e-case — alle abgerufen 2026-12-06.
