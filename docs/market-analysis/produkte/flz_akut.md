# Produktanalyse: flz_akut (Akutschichtvermittlung)

Analyse-/Abrufdatum: 2026-12-06 (UTC). Reiner Analyseauftrag: neue Datei, keine bestehenden Dateien geändert. Produktdaten aus `inventar/flz_akut.md` und `inventar/_operativ-uebersicht.md` (Datei:Zeile-Nachweise); Wettbewerberdaten aus `recherche/wettbewerber-planung.md` (Quellen-Nr. [14]–[35], [94]–[106]) und `recherche/marktgroessen-de-eu.md` (Q-Nr.); Markierungen [FACT]/[HERSTELLERANGABE]/[FREMD-SCHAETZUNG]/[EIGENE-ANNAHME]/[UNBEKANNT] beibehalten.

## Steckbrief (aus inventar/flz_akut.md: Version, Status/Store, Lizenz, NC-Support, LOC, Tabellen, Deps)

- **Version:** `0.1.0-dev.1`, Commit `8d349be` (2026-12-05), Working Tree clean; CHANGELOG nur `## Unreleased` — keine versionierten Releases im Repo (`flz_akut/CHANGELOG.md`).
- **Status/Store:** dev. **Nicht im NC App Store** — ADR 0005 nennt als Store-Production nur `flzrooms`/`flzcalendar`/`flzurlaub` (docs/architecture-decisions/0005-…md). Produkt-Bundles existieren in `dist/` (`flz-product-flz_akut-nc35-rc1`, `-nc35-rc20261204-01`, `-ad-suite-nc34-rc7` + Release-Evidence); Full-Suite-Archiv + eigenes Produktpaket laut `flz-full-suite/README.md`. Kein Store-Release dokumentiert; keine Store-Readiness-Doku (anders als flzrecruitment).
- **Lizenz:** AGPL; Kategorie `organization`; Autor „Filzmann Software" (`flz_akut/appinfo/info.xml`).
- **NC-Support:** min 33 / max 35; PHP min 8.3 (info.xml).
- **LOC:** lib/ 44 PHP-Klassen, 1.975 LOC; `tests/` 41 Dateien (27 PHP-Testdateien + 7 `.mjs`-Suiten + Runner); JS (ohne Vendor) 766 LOC; LOC gesamt lib+tests PHP 4.597; l10n 8 Dateien.
- **Tabellen:** `flz_akut_shifts`, `flz_akut_contacts`, `flz_akut_audit` (Migration `Version000001Date202610270001.php`; Index `flz_akut_audit_shift`; AppConfig-Keys `flz_akut_bureau_start`, `flz_akut_retention`, `flz_akut_parent`).
- **Deps:** keine deklarierten App-Abhängigkeiten in `info.xml` (Store kennt keine App-App-Abhängigkeiten, ADR 0005). Laufzeit: `flz_organization` V1 (hart — Organisation/Feiertage/Abwesenheit, kein LocalBase-Fallback), `flzplaner` V1 `AcuteShiftCatalogProvider` (ASN-Team, Einzelbüro, Team-AS, Schichtvorlagen), `flz_kapazitaet` V1 `CapacityQueryEvent` (optionaler read-only Provider); Provider an `flz_data_protection` V1 + `flz_permission_matrix` V1 (lib/AppInfo/Application.php); Navigation über orgsuite `SuiteMenuCapability` + `flz_shared` 0.5.0 (sha256-Lock). LocalBase nur noch Navigationskatalog (`README.md`).

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Akut-/Ad-hoc-Schichtvermittlung in büroartig organisierten, pflegefachlichen Einrichtungen (ambulante Dienste/Heime mit Büros und Assistenzpersonal); Kategorie-B-Fachapp gemäß ADR 0001.
- **Zielgruppe:** Standardrollen Büroorganisation, Einsatzbegleitung, Büroleitung, Stellv. Büroleitung — jeweils AND-verknüpft mit der aktuellen Bürobereichs-Gruppe aus dem flz_organization-Snapshot (`README.md`; `flz_akut/lib/Permission/AkutPermissionProvider.php`).
- **Kernproblem:** ungeplante Personalausfälle kurzfristig besetzen — Dringlichkeit SZ = Schichttag bis nächster Bürotag (`flz_akut/lib/Domain/UrgencyClassifier.php`) — mit vertretungsberechtigten Assistent:innen, lückenlos dokumentiert (Telefon-/SMS-Kontaktversuche, HyCare-/Papierakten-Nachweis) und in einer Live-Übersicht für das Büro.

## Implementierter Kernumfang (kurz, mit Nachweis)

- Manuelle Anlage offener Schichten mit veränderlichen FlzPlaner-Schichtvorschlägen, lückenfreie Teilung, genau eine vermittelte Assistenz je Teil (inline AS-Suchfeld mit Team-/Vertretungsvorschlägen und Freitext), Sperre nach HyCare-/Akteneintrag; Kürzel/Kommentar je Schichtzeile; mehrere Telefon-/SMS-Kontaktversuche; Wiedereröffnung; HyCare-/Papierakten-Bestätigung; Mail-Overlay je ASN mit adminseitig bearbeitbarer Vorlage; SZ-/Wochenhinweise (`flz_akut/README.md`; `flz_akut/lib/Domain/ShiftWorkflow.php`, `flz_akut/lib/Domain/UrgencyClassifier.php`). Status: **implementiert, getestet** (27 PHP- + 7 JS-Testsuiten).
- Live-Aktualisierung per Polling von `GET /api/state` alle 10 s, pausiert bei verstecktem Tab/offener Dialog/Feld-Fokus (CHANGELOG.md; js/app.js).
- Atomare Schichtmutation + Audit; Serialisierung bestehender Schichten vor Lesen/Validierung; AS-Metadaten-Endpunkt mit 400 bei kombinierten Requests, Unicode-Limits (CHANGELOG.md; Tests `AssistantMetadataValidationTest.php`, `DbShiftStoreTransactionTest.php`).
- Fail-closed Gateways (sichtbarer nicht-berechtigender Zustand MISSING/INCOMPATIBLE/UNAVAILABLE): `PlanerCatalogGateway.php` (FlzPlaner V1, `contractVersion()==='1.0'`, Zeile 16), `CapacityGateway.php` (flz_kapazitaet read-only), `OrganizationGateway.php`, `HolidayGateway.php`, `AbsenceGateway.php`.
- Automatische Selbstauskunft hält ungeprüfte AS-Fritext-/Kürzel-Inhalte zurück und weist `partial` aus (`README.md`; CHANGELOG.md).
- **Consumer-Rolle:** flzplaner V1 `AcuteShiftCatalogProvider::teamsForBureaux()` (Provider `flzplaner/lib/PublicApi/V1/AcuteShiftCatalogProvider.php`, Contract 1.0) und flz_kapazitaet V1 `CapacityQueryEvent` (Badges `•/F/S/T/N` im Suchbogen, `README.md`) — beide read-only, fail-closed (`_operativ-uebersicht.md` Kette 1 und 2).

## Funktionsvergleichsmatrix

Werte: ja/teil/nein/unbekannt. Quellen: [Q..] = `recherche/wettbewerber-planung.md` Quellenverzeichnis bzw. `recherche/marktgroessen-de-eu.md`; URLs siehe Abschnitt Quellen.

| Feature/Kriterium | flz_akut (eigen) | Aplano (SaaS KMU) | M365 Shifts (Plattform) | Excel/Sheets (Status quo) | Connext Vivendi PEP (Pflege-SaaS) | OSS-Schichtplanung |
|---|---|---|---|---|---|---|
| Fachlicher Umfang (Akutvermittlung, Workflow) | teil — Akutvermittlung mit Dokumentation, keine Dauerplanung/Zeiterfassung (inventar/flz_akut.md) | ja — Echtzeit-Schichtplaner, Zeiterfassung, Abwesenheitsmanagement [14][15] [HERSTELLERANGABE] | ja — Schichtpläne, Tausch, Zeiterfassung, Time-off in Teams [29][30] [FACT] | nein — reine Tabelle, keine Workflows; Nachteile belegt [31]-[35] [FACT] | ja — Dienstplan- und Zeitwirtschaftsmodul [24] [HERSTELLERANGABE] | nein — Negativbefund: kein reifes OSS-Schichtplanungstool identifiziert (wettbewerber-planung.md §1c) [Belegt durch Suchergebnisse] |
| Bedienbarkeit/Einrichtung | teil — Suchbogen, Live-Polling 10 s, inline AS-Suche (CHANGELOG.md:14-15) | ja — mobile App, Echtzeit [14][15] [HERSTELLERANGABE] | ja — in Teams inkl., alle Pläne [29][30] | teil — bekannt, aber fehleranfällig, kein mobiler Zugriff [31][33] | unbekannt | unbekannt |
| Rollen/Berechtigungen | ja — 8 granulare Permissions, bürobereichsgebunden, fail-closed (AkutPermissionProvider.php:17-26) | unbekannt | teil — Teams-/Kanal-Berechtigungen, Granularität unbekannt | nein — keine granularen Rechte, nur Datei-Freigaben | unbekannt | unbekannt |
| Datenschutz/Datenhoheit | ja — On-Prem/Self-Host, 1 Processing katalogisiert, RetentionJob, Selbstauskunft `partial` (README.md:40) | teil — SaaS/AVV, Hosting nicht öffentlich [15] | teil — US-Anbieter, EU-Cloud/AVV, Datenhoheit eingeschränkt | ja — lokale Datenhoheit, kein AVV mit Softwareanbieter | ja — Connext Cloud, ISO-27001-RZ Paderborn [23][24] [HERSTELLERANGABE] | ja — Self-Hosting (falls Produkt existierte) |
| Integrationen/Schnittstellen | ja — flzplaner V1, flz_kapazitaet V1 read-only, flz_organization V1, orgsuite; fail-closed Gateways | unbekannt | ja — Teams/Exchange/M365-Ökosystem [29][30] | nein — keine Schnittstellen, manuell | ja — TI-Pflicht, ITSG-zertifiziert [23][25] | unbekannt |
| Automatisierung/Dokumenterzeugung | teil — Audit, dokumentierte Kontaktversuche, HyCare-/Papier-Nachweis, Mail-Overlay; keine Regelprüfung | ja — Regelprüfungen [14][15] | teil — Tausch-/Time-off-Workflows [29][30]; ArbZG-Prüfung unbekannt | nein — keine automatische ArbZG-/Tausch-/Krankmeldungs-Prüfung [34][35] | unbekannt | unbekannt |
| Portabilität/Export | teil — Art.-15-Selbstauskunft implementiert; kein CSV-Export dokumentiert → unbekannt | unbekannt | teil — M365-Export; Data Act Art. 25 entgeltfreier Wechsel ab Jan 2027 [marktgroessen Q54] [FACT] | ja — Datei universell exportierbar | unbekannt | unbekannt |
| Betrieb/Wartung | teil — RetentionJob, Admin/Personal-Settings, 27 PHP + 7 JS Tests, Contract-Tests; DB-Rollback-Nachweis fehlt (ROADMAP.md:3) | ja — SaaS, wartungsfrei für Kunden | ja — SaaS, wartungsfrei | ja — kein Betrieb | ja — Connext Cloud SaaS [23] | n/a (kein Produkt) |
| Preismodell | ja — AGPL, keine Lizenzgebühr; Store-Preis unbekannt (nicht im Store) | ja — transparent 0,50–4,50 €/MA/Monat [14] [HERSTELLERANGABE] | teil — in M365-Lizenz inkl., F1 +33 %/F3 +25 % ab 1.7.2026 [88]-[92] | ja — kostenlos bzw. im Bestand | unbekannt — nicht öffentlich; Enterprise geschätzt mehrere hundert bis >1.000 €/Einrichtung/Monat [23][24] [FREMD-SCHAETZUNG] | ja — 0 € Lizenz |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** Aplano/M365 Shifts liefern Dauer-Schichtplanung + Zeiterfassung + mobile App + Tausch-Workflows out of the box [14][15][29][30]; shyftplan/Quinyx adressieren Enterprise mit algorithmischer Planung (>20 Faktoren; 15-Minuten-Forecast) [19][Q49][Q50 wettbewerber-recruiting-bildung]; Vivendi PEP ist in eine zertifizierte Pflegesoftware-Suite (TI, ITSG) integriert [23][25]. Alle SaaS-Anbieter sind sofort produktiv ohne eigenen Betrieb.
- **Schlechter:** Excel/Sheets — belegte Nachteile: hohe Fehleranfälligkeit, keine automatische ArbZG-/Ruhezeit-Prüfung, kein mobiler Zugriff, Versionschaos, keine Echtzeit-Transparenz, keine automatische Tausch-/Krankmeldungs-Prüfung [31]-[35] [FACT]. SaaS — laufende Kosten pro MA (0,50–9 €/MA/Monat bzw. 2,50–9 $/User [14][28]), AVV-Pflicht, Daten in fremder Cloud; Gratis-Tarife (Connecteam ≤10 Nutzer, Sling ≤30, Homebase 1 Standort [19][27]) setzen die Preisschwelle niedrig. Vivendi — Preise nicht öffentlich, Enterprise-Kosten geschätzt hoch [23][24] [FREMD-SCHAETZUNG]. OSS — Negativbefund: kein reifes dediziertes OSS-Schichtplanungstool identifiziert (Stand 2026-12-06) [Belegt durch Suchergebnisse, wettbewerber-planung.md §1c].

## Nachweisliche Überlegenheit / echte USPs (nur belegte)

1. **Bürobereichsgebundene Akutvermittlung mit 8 granularen Rechten** (`acute.shift.read|create|split|assign|reopen`, `acute.contact.manage`, `acute.documentation.hycare.confirm`, `acute.documentation.paper.confirm`), fail-closed bei fehlendem Snapshot — büroÜbergreifender Zugriff ist serverseitig ausgeschlossen (AkutPermissionProvider.php). Kein Wettbewerber im OSS-Bereich (Negativbefund §1c); SaaS bietet granularere Rechte nicht öffentlich dokumentiert (unbekannt).
2. **Dokumentierte Akutkette:** Telefon-/SMS-Kontaktversuche, Sperre nach HyCare-/Akteneintrag, HyCare-/Papierakten-Bestätigung, Audit-Tabelle — pflegespezifische Nachweisführung, die generische Schichtplaner nicht dokumentieren (bei Aplano/M365 unbekannt).
3. **Read-only-Kopplung an das eigene Ökosystem über öffentliche V1-Verträge:** FlzPlaner-Schichtvorlagen/-Teams (`AcuteShiftCatalogProvider` Contract 1.0) und Kapazitäts-Badges aus flz_kapazitaet (`CapacityQueryEvent`), fail-closed — kein Wettbewerber kann diese Kombination in einer On-Prem-Instanz bieten.
4. **On-Prem-Datenhoheit ohne AVV mit Softwareanbieter** — Self-Hosting vermeidet AVV nach Art. 28 (marktgroessen §2b [57]); OSS-Alternative existiert nicht (Negativbefund).

## Was ist längst Marktstandard (kein USP)?

- Live-/Echtzeit-Aktualisierung und mobile App (Aplano [14][15], M365 [29][30]).
- Schichttausch zwischen Mitarbeitenden (M365 Shifts [29][30]) — flz_akut hat keinen Tausch, nur Vermittlung durch das Büro.
- Regelprüfungen (ArbZG) im Planer [14][15]; Zeiterfassung als eigenes Modul.
- DSGVO-Hinweise/AVV bei SaaS; granulare Rechte existieren prinzipiell auch in SaaS (unbekannt im Detail).

## Relevante fehlende Funktionen

- DB-Rollback-/Konkurrenznachweis der Schichttransaktion gegen echte DB (ROADMAP.md:3) — testen, dann freigeben.
- Store-Readiness-Dokumentation und Store-Release (fehlt vollständig; Zertifikats-Prozess unbekannt).
- Optionale versionierte Verknüpfung offener Schicht mit konkretem FlzPlaner-Planobjekt (ROADMAP.md:4) — geplant.
- Wirkung späterer DSB-Friständerungen auf gespeicherte Ablaufzeitpunkte — `PRIVACY-DECISION-REQUIRED` (ROADMAP.md:2).
- Export/Portabilität der Vermittlungsdaten (nur Selbstauskunft `partial`; kein Export dokumentiert → unbekannt).
- Mobile App, Mitarbeitenden-Tausch, ArbZG-Regelprüfung — siehe nächster Abschnitt.

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Zeiterfassung/ArbZG-Stempeluhr:** eigenes Modul wäre rechtlich heikel (manipulationssichere Dokumentation Pflicht, marktgroessen [57] [FACT]) und durch Kimai (AGPL-OSS) sowie jedes WFM-SaaS abgedeckt; fachfremd für die Akutvermittlung.
- **Demand Forecasting / KI-gestützte Schichtoptimierung:** Enterprise-Domäne (Quinyx 15-Min-Intervalle [Q50]); KI-Nutzung im ArbeitSphere-Kontext fällt unter AI Act Hochrisiko (Anhang III) — Compliance-Aufwand ohne Zielgruppen-Mehrwert.
- **Schichttausch-Marktplatz zwischen Mitarbeitenden:** M365 Shifts deckt das inkl. ab [29][30]; im Pflegebüro läuft Akutvermittlung ohnehin zentral über das Büro.

## Unnötige Komplexität (aus Inventar)

- LocalBase-Produktkatalog/Standalone-Navigationsdienst noch als Relikt vorhanden (ROADMAP.md:5; FR-01 seit 28.11.2026 erledigt) — Migrationsschritt steht aus.
- AS-Metadaten-Endpunkt mit 400 bei kombinierten Requests + Unicode-Limits (CHANGELOG.md) — Edge-Case-Handling für einen Nebenendpunkt.
- Wiedereröffnungs-Workflow zusätzlich zur Sperre nach HyCare-/Akteneintrag — zwei Zustandsübergänge für denselben Vorgang.

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 2/5.** Früher dev-Stand (`0.1.0-dev.1`, keine versionierten Releases), aber vollständiges Vertrags-/Provider-/Privacy-Gerüst, Contract-Tests, fail-closed Gateways und Produkt-Bundles in `dist/`. Kein Store, kein DB-Konkurrenznachweis, keine Store-Readiness-Doku.
- **Marktattraktivität: 3/5.** WFM-Markt global USD 9,8–10,6 Mrd 2026, Europa USD 2,89 Mrd, SAM DE geschätzt 530–740 Mio €/Jahr, SOM 5–20 Mio €/Jahr [FREMD-SCHAETZUNG/EIGENE-ANNAHME, marktgroessen Q27-Q30]; Pflege-Segment (32.054 Einrichtungen, 1,26 Mio Beschäftigte) SAM 60–150 Mio €, SOM 1–5 Mio € [FACT Q17-Q19 / EIGENE-ANNAHME]. OSS-Lücke (Negativbefund) ist real, aber SaaS-Gratis-Tarife und M365 Shifts (in Lizenz inkl.) drücken die Zahlungsbereitschaft; Akutvermittlung ist zudem eine Nische innerhalb des WFM.

## Empfehlung

- **Priorisiert weiterentwickeln** — als **Bundle-/Suite-Komponente** (Einzelprodukt-Bundles flz-product-flz_akut-* und Full-Suite existieren bereits), **Nextcloud-exklusiv: ja** (On-Prem-Datenhoheit + V1-Ökosystem ist das Differenzierungsmerkmal; kein OSS-Konkurrent). Nicht als Store-Einzelprodukt gegen SaaS positionieren, solange kein Store-Release und kein DB-Konkurrenznachweis vorliegen.
- Nächste Schritte aus den Daten: Store-Readiness-Doku aufsetzen (Vorbild flzrecruitment), DB-Rollback-Test (ROADMAP.md:3), LocalBase-Navigations-Relikt migrieren (ROADMAP.md:5), `PRIVACY-DECISION-REQUIRED` (DSB-Fristen) klären.
- Consumer-Rolle gegenüber flzplaner (hart) und flz_kapazitaet (optional, read-only) beibehalten — die Kopplung ist fail-closed und ein USP; keine Rückkanal-Entwicklung.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- [14] https://www.aplano.de/preise/ — Aplano Preise 0,50/2,00/4,50 €/MA/Monat [HERSTELLERANGABE]
- [15] https://www.aplano.de/schichtplanung/beste-schichtplanung-software — Aplano Funktionsumfang, Crewmeister ab 1,50 €
- [19] https://beste-schichtplan-app.de/vergleich/ — shyftplan ~700 €/Monat (Drittquelle), Connecteam gratis ≤10, Google Sheets Baseline
- [23] https://pflegesoftware-vergleich.com/ambulante-pflegedienste/ — Connext Cloud ISO-27001 RZ Paderborn, ITSG
- [24] https://www.connext.de/einsatzfelder/altenhilfe/ambulante-pflege.aspx — Vivendi PEP Dienstplan-/Zeitwirtschaft
- [27] https://resources.rework.com/tools/workforce-management/best-deputy-alternatives — Sling/Homebase Gratis-Tarife
- [28] https://rankite.com/ — Preisspanne 2,50–9 $/User/Monat
- [29] https://www.itta.net/en/blog/shifts-in-microsoft-teams-how-to-schedule-your-teams-effectively/ — Shifts in allen Teams-Plänen
- [30] https://learn.microsoft.com/en-us/microsoft-365/frontline/flw-licensing-options — F1/F3, Shifts-Funktionen
- [31] https://www.job.rocks/excel-schichtplan-umsteigen/ — Excel-Nachteile (fehleranfällig, keine mobile Ansicht)
- [32] https://www.gfos.com/de/blog/schichtplan-vorlage-einfache-planung/ — Excel fehleranfällig, ungeeignet filialübergreifend
- [33] https://shiftjuggler.com/wissen/dienstplan/excel-dienstplan-vorlage-zum-kostenlosen-download/ — hohe Fehleranfälligkeit manueller Eingaben
- [34] https://www.whk-controlling.de/wissen/schichtplan-excel-erstellen — keine automatische ArbZG-Warnung in Excel
- [35] https://www.shiftfy.de/blog/dienstplan-excel ; https://www.schichtplan-digital.de/ratgeber/dienstplan-excel-vorlage/ — keine ArbZG-Prüfung, Versionschaos, Tausch/Krankmeldung manuell
- [88] https://www.microsoft.com/en-us/licensing/news/2026-m365-packaging-pricing-updates — M365-Preiserhöhung Juli 2026
- [89] https://briansgagne.com/blog/microsoft-365-price-increase — F1 $2,25→$3, F3 $8→$10 ab 1.7.2026
- [94] https://www.mordorintelligence.com/industry-reports/workforce-management-software-market — WFM 9,76 Mrd $ 2026 [FREMD-SCHAETZUNG]
- [95] https://www.gminsights.com/industry-analysis/workforce-management-software-market — 11,77 Mrd $ 2026 [FREMD-SCHAETZUNG]
- marktgroessen-de-eu.md Q17-Q21 — Destatis Pflege (15.549 ambulante Dienste, 16.505 Heime, 1,26 Mio Beschäftigte), BA 157 Engpassberufe; Q27-Q30 WFM-Markt; Q54 Data Act Art. 25 [FACT]
- Interne Nachweise: inventar/flz_akut.md, inventar/_operativ-uebersicht.md (Datei:Zeile), App-Repo flz_akut (Commit 8d349be)
