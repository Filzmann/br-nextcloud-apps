# Produktanalyse: flzbqplanung (Filzmann BQ-Planer)

Analyse-/Abrufdatum: 2026-12-06 (UTC). Reiner Analyseauftrag: neue Datei, keine bestehenden Dateien geändert. Produktdaten aus `inventar/flzbqplanung.md` und `inventar/_operativ-uebersicht.md`; Wettbewerberdaten aus `recherche/wettbewerber-recruiting-bildung.md` (Abschnitt 2.B, Q32–Q46) und `recherche/marktgroessen-de-eu.md` (Pflege-Segment Q17–Q21); Markierungen beibehalten.

## Steckbrief (aus inventar/flzbqplanung.md: Version, Status/Store, Lizenz, NC-Support, LOC, Tabellen, Deps)

- **Version:** `0.5.0-dev.3`, Commit `e6385a4` (2026-12-05), Working Tree clean; CHANGELOG `## Unreleased` + `## 0.5.0-dev.2` — keine versionierten Releases.
- **Status/Store:** dev. **Nicht im NC App Store** (ADR 0005). `dist/` enthält nur Store-Kandidat `flzbqplanung-store-nc35-rc20261204-01.tar.gz` + Evidence, **keine flz-product-flzbqplanung-*-Bundles** — „noch nicht in Full-Suite- oder Einzelprodukt-Bundles“ (`flzbqplanung/README.md`); Bundle-Flags deaktiviert (`flz-full-suite/README.md`: „bereits Menü- und Standalone-Produkt, seine Full-Suite- und Einzelbundle-Flags bleiben bis zur Release-Reife deaktiviert“). Release-Gate: Bundle-Freigabe erst nach grünen Release-/Datenschutz-/Rechte-/Integrations-/Staging-Nachweisen (`flzbqplanung/ROADMAP.md`). Laut PRIVACY.md ist der Dozentinnenbereich „bis dahin lokaler Entwicklungsstand, **nicht releasefähig**“.
- **Lizenz:** AGPL; Kategorie `organization` (info.xml).
- **NC-Support:** NC 33–35; PHP 8.3 (info.xml). Fresh-Install NC33.0.9, Upgrades NC34.0.4/35.0.1 mit synthetischen Bestandsdaten geprüft (README); openDesk-Zielversion nicht Teil des Kompatibilitätslaufs (README.md:113-116).
- **LOC:** lib/ 59 PHP-Klassen, 4.574 LOC; `tests/` 62 Dateien (40 PHP + 5 `.mjs` + Stubs); JS 983 LOC + js/shared (Browser-Bundle `@filzmann/shared-browser` 0.4.0); LOC gesamt lib+tests PHP 10.492; l10n 8 Dateien.
- **Tabellen:** 4 Migrationen, 7 Tabellen: `flz_bq_runs`, `flz_bq_modules`, `flz_bq_lecturers`, `flz_bq_lecturer_requests`, `flz_bq_admin_access`, `flz_bq_templates`, `flz_bq_template_modules`.
- **Deps:** keine deklarierten App-Abhängigkeiten in `info.xml`. Laufzeit: flz_organization V1 (Snapshot Rollen→Gruppen + `HolidayCalendarProvider`, fail-closed, lib/Service/UnifiedOrganizationSnapshotSource.php:8-9,47-49); **Consumer V1 ZM-07:** `ApplicationHiredEvent` von flzrecruitment → `bq_hiring_event_inbox` (AppConfig `bq_hiring_events_v1`, max. 100 Einträge, nur Vorgangskennungen, kein Rückkanal; Registrierung nur wenn Event-Klasse existiert, lib/AppInfo/Application.php); Provider an flz_data_protection/flz_permission_matrix mit `class_exists`-Guards (Application.php); orgsuite `SuiteNavigation` Standalone-Eintrag „BQ-Planer“ Order 85. **Keine THIRD_PARTY.md und kein CDX-Inventar** (nur flzrecruitment hat beides — Korrektur in `_operativ-uebersicht.md`).

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Planung von Basisqualifizierungen (BQ) für Pflege-Auszubildende — Durchläufe, Curriculum-Module, Terminvorschläge, Dozentinnen (interne PFK + externe) — im On-Prem-Kontext.
- **Zielgruppe:** planende Rollen (Default nur stellvertretende PDL; PDL/PFK einzeln hinzunehmbar) mit vier granularen Permissions (`planning`/`teaching`/`publishing` + PFK-Pool, lib/Service/AuthorizationService.php); interne PFK-Eignung an semantische Rolle `pfk` gebunden (`README.md`).
- **Kernproblem:** gesetzliche Fortbildungspflichten (PflBG; MDK prüft Nachweise bei Qualitätsprüfungen [Q44] [FACT]; Praxisanleiter:innen jährlich mind. 24 h berufspädagogisch, § 4 Abs. 3 PflAPrV [Q43] [FACT]; Betreuungskräfte 16 h/§ 53b SGB XI [Q43]) müssen planbar, terminierbar und nachweisbar sein — bisher Excel/Papier (verbreitet bei Pflichtunterweisungen/MDK-Nachweisen [EIGENE-ANNAHME auf Basis Q32/Q33]). 64.300 neue Pflege-Ausbildungsverträge 2025 (+8 %) [marktgroessen Q20] [FACT] vergrößern den BQ-Bedarf.

## Implementierter Kernumfang (kurz, mit Nachweis)

- Planungskern: konfigurierbare Kursdauer (Arbeitstage) + Starttag; **erklärbare Monatsvorschläge** unter Berücksichtigung von Ferien/Feiertagen/Brücken-/Sperrtagen; Praxisreflexionsvorschläge nach 1/3/4 Monaten; versionierte Curriculum-Snapshots mit umordnungs-/einzeln terminierbaren Modulen; Haupt-PFK mit optionalen abweichenden Dozentinnen je Modul (`README.md`; `flzbqplanung/lib/Domain/Scheduling/DateProposalService.php`, `ReflectionPlanner.php`, `PlanningRules.php`). Status: **implementiert, getestet** (40 PHP- + 5 JS-Suiten).
- Jahresvorschau prüft alle 12 Monate, weist je Monat Vorschlag/verwarfene Starttermine **mit Konfliktgründen/fehlenden Grund** aus (`README.md`); bei fehlenden/inkompatiblen Kalenderdaten kein automatischer Vorschlag (fail-closed, `README.md`).
- Persistenter Admin-Arbeitsstand: BQ-Durchläufe (regulär max. 10 Plätze, keine Warteliste; Nachholplätze nur an Modulen), optimistische Versionierung, transaktionale Snapshot-Kopie der Curriculum-Vorlage beim Anlegen (`README.md`; `RunRepository`, `CurriculumTemplateRepository`).
- Dozentinnenbereich: interne PFK als NC-UID (Rolle `pfk` serverseitig erneut geprüft), externe Dozentinnen mit Name+E-Mail; Haupt-PFK + externe Anfragen je Modul (Anfrage/Zusage/Ablehnung/Absage dokumentiert, **noch kein E-Mail-Versand**); Profile `Aktiv`/`Inaktiv` versionsgesichert (`README.md`).
- Ferien/Feiertage über flz_organization V1 `HolidayCalendarProvider` (OrganizationHolidayCalendarService.php).
- **ZM-07-Consumer:** `ApplicationHiredListener` bucht `ApplicationHiredEvent` in `bq_hiring_event_inbox` (max. 100, nur Kennungen applicationId/areaKey/occurredAt; No-Op ohne aktiviertes flzrecruitment) — `flzbqplanung/lib/Listener/ApplicationHiredListener.php`, `flzbqplanung/lib/Service/BqHiringEventInboxService.php`; Processing-Katalog-Eintrag `bq_hiring_event_inbox` mit Rechtsgrundlage `PRIVACY-DECISION-REQUIRED` (resources/privacy-processing.json).

## Funktionsvergleichsmatrix

Werte: ja/teil/nein/unbekannt. Quellen: [Q..] = `recherche/wettbewerber-recruiting-bildung.md`; URLs siehe Abschnitt Quellen.

| Feature/Kriterium | flzbqplanung (eigen) | Pflegecampus (Pflege-Lernplattform) | Seminarverwaltung (easySoft/QUESAP/LANcloud/Butlerapp/Digiforma) | Moodle/ILIAS (OSS-LMS) | HR-Suite-LMS (z. B. Factorial) | Excel/Papier (Status quo) |
|---|---|---|---|---|---|---|
| Fachlicher Umfang (BQ-Planung) | ja — Durchläufe, Curriculum-Snapshots, erklärbare Terminvorschläge, Dozentinnen-Pool (README.md:23-53); aber keine Zertifikate, kein E-Mail-Versand | ja — Kursbibliothek, Pflichtunterweisungen, digitales Fortbildungsmanagement [Q41] [HERSTELLERANGABE] | ja — Kursplanung, Teilnehmer, Dozenten, Zertifikate [Q36]-[Q39][Q46] | teil — LMS-Kern (Kurse, Teilnehmer), aber keine pflegespezifischen Curricula/Praxisreflexion [Q34][Q35] | teil — Schulungsmodul aus HR-Suite [Q34b] | nein — keine Planung/Nachweise [EIGENE-ANNAHME Q32/Q33] |
| Bedienbarkeit/Einrichtung | teil — Admin-Tabs via shared.ui.Tabs, Jahresvorschau mit Konfliktgründen (README.md:31-33,73-75) | ja — >11.000 Einrichtungen [Q41] [HERSTELLERANGABE] | unbekannt | ja — verbreitet (Moodle großer LMS-Anteil [Q35] [FREMD-SCHAETZUNG]) | ja — Self-Service | ja — bekannt |
| Rollen/Berechtigungen | ja — 4 granulare Permissions, Rollen-Keys aus org-Snapshot, fail-closed; temp. Admin-Vollzugriff max. 24 h DSB-gesteuert (README.md:61-68) | unbekannt | unbekannt | ja — LMS-Rollen | ja — HR-Suite-Rollen | nein |
| Datenschutz/Datenhoheit | teil — On-Prem, PRIVACY.md + 5 Processings; aber externer Subject-Vertrag offen und 12-Monats-Auto-Löschung deaktiviert → „nicht releasefähig“ (PRIVACY.md:33-44) | unbekannt — förderfähig, Hosting nicht dokumentiert [Q41] | unbekannt — „auf Anfrage“-Anbieter [Q36]-[Q39][Q46] | ja — Self-Hosting (Pflichten bleiben [Q17] [FACT]) | teil — SaaS/AVV | ja — lokal |
| Integrationen/Schnittstellen | ja — flz_organization V1 (Snapshot + Ferienkalender), ZM-07-Inbox von flzrecruitment (nur Kennungen, kein Rückkanal), orgsuite Order 85 | unbekannt | unbekannt | ja — LMS-Integrationen (HR-Suiten etc.) [Q34] | ja — in HR-Suite integriert [Q34b] | nein |
| Automatisierung/Dokumenterzeugung | teil — automatische, erklärbare Terminvorschläge mit Vollständigkeitsausweis; **kein E-Mail-Versand, keine Zertifikate/Nachweise** (README.md:31-53) | ja — Zertifikate digital hinterlegt + Excel-Export für MDK-Nachweise [Q41] [HERSTELLERANGABE] | ja — Zertifikatserstellung [Q39] | ja — Kurs-/Teilnehmer-Management, Reports | teil | nein |
| Portabilität/Export | unbekannt — kein Export dokumentiert; keine THIRD_PARTY.md/CDX (Gegensatz zu flzrecruitment) | teil — Excel-Export [Q41] | unbekannt | ja — OSS, eigene Daten | unbekannt | ja — Datei/Papier |
| Betrieb/Wartung | teil — 62 Testdateien, Contract-Tests; Org-V1-Lifecycle gegen (Re-)Installation ungeprüft; Bundle-Gates offen (ROADMAP.md:6-29) | ja — SaaS | ja — SaaS | nein — Self-Hosting-Aufwand | ja — SaaS | ja — kein Betrieb |
| Preismodell | ja — AGPL, keine Lizenzgebühr; Store-Preis unbekannt (nicht im Store) | unbekannt — Preise nicht maschinenlesbar [Q41] [UNBEKANNT] | unbekannt — meist „auf Anfrage“ [UNBEKANNT] | ja — kostenlos self-hosted [Q34] [FACT] | ja — Factorial ab $8/User/Monat [Q43 wettbewerber-planung] | ja — kostenlos |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** Pflegecampus liefert Content + digitale Zertifikate + Excel-Export für MDK-Nachweise und ist bei >11.000 Pflegeunternehmen sichtbar [Q41] [HERSTELLERANGABE] — flzbqplanung hat weder Content noch Zertifikate/Nachweis-Export. Seminarverwaltungs-Tools (easySoft, QUESAP, LANcloud, Butlerapp, Digiforma) bieten Dozentenpool + Teilnehmer + Zertifikate aus einer Hand [Q36]-[Q39][Q46]. Moodle/ILIAS sind als OSS-LMS reif, kostenlos und selbst hostbar [Q34][Q35] [FACT]. HR-Suiten binden Schulung in bestehende HR-Prozesse ein [Q34b].
- **Schlechter:** Preise der Pflege-/Seminar-Anbieter überwiegend nicht öffentlich („auf Anfrage“, nicht maschinenlesbar) [Q36]-[Q42] [UNBEKANNT] — Intransparenz; reine LMS ohne pflegespezifische Curricula/Praxisreflexion/MDK-Nachweis; SaaS mit AVV und laufenden Kosten; Excel/Papier fehleranfällig und ohne MDK-taugliche Nachweise [EIGENE-ANNAHME auf Basis Q32/Q33]. Pflegecampus et al. sind SaaS — Datenhoheit extern.

## Nachweisliche Überlegenheit / echte USPs (nur belegte)

1. **Erklärbare, jahresweise BQ-Terminvorschläge** mit Ferien/Feiertagen/Brücken-/Sperrtagen und Vollständigkeitsausweis (jeder verworfene Monat mit Konfliktgrund) — `README.md`, `DateProposalService.php`; fail-closed bei fehlenden Kalenderdaten. Kein Wettbewerber dokumentiert diese Erklärbarkeit (unbekannt).
2. **Versionierte Curriculum-Snapshots** mit umordnungs-/einzeln terminierbaren Modulen + transaktionaler Snapshot-Kopie beim Anlegen (`README.md`) — Nachvollziehbarkeit für MDK-Prüfungen [Q44] [FACT], im reinen LMS nicht so abgebildet (unbekannt).
3. **Praxisreflexionsvorschläge nach 1/3/4 Monaten** (`ReflectionPlanner.php`, README.md:23-29) — pflegespezifisch, generische Seminarverwaltung/LMS bieten das nicht dokumentiert.
4. **ZM-07-Inbox als schlanker Recruitment-Anschluss ohne Rückkanal** — nur Vorgangskennungen (applicationId/areaKey/occurredAt), max. 100 Einträge, No-Op ohne flzrecruitment (`docs/zukunftsplan.md`; BqHiringEventInboxService.php) — datensparsame Kopplung, die SaaS-ATS nicht bieten.
5. **On-Prem-Datenhoheit** bei Dozentinnen- und Planungsdaten (externe Dozentinnen Name+E-Mail bleiben in der eigenen Instanz).

## Was ist längst Marktstandard (kein USP)?

- Digitale Zertifikate/Teilnahmebestätigungen + Export für MDK-Nachweise (Pflegecampus [Q41]).
- Dozentenpool mit Anfrage-/Buchungsfunktion (Seminarverwaltung [Q36]-[Q39], Butlerapp [Q39]).
- LMS-Kursmanagement mit Teilnehmern und Reports (Moodle/ILIAS [Q34][Q35], HR-Suiten [Q34b]).
- Pflichtfortbildungs-Nachweise (24 h Praxisanleiter, 16 h § 53b SGB XI, MDK-Prüfung) [Q43][Q44] [FACT] — regulatorischer Rahmen, kein Produktmerkmal.

## Relevante fehlende Funktionen

- **E-Mail-Versand externer Dozentinnen-Anfragen** (nur Zustände dokumentiert; Versand erst nach anbieterbezogener Datenschutzfreigabe — ROADMAP.md:6-29).
- **Automatische 12-Monats-Löschung** beschlossen, aber bis zum Lösch-/Restore-/Integritätsnachweis deaktiviert — „nicht releasefähig“ (PRIVACY.md:33-44).
- Externer Subject-Vertrag für externe Dozentinnen (stabile ID statt Name+E-Mail) — `PRIVACY-DECISION-REQUIRED`.
- Zertifikate/Teilnahmebestätigungen + MDK-Nachweis-Export — Marktstandard (Pflegecampus [Q41]), bei flzbqplanung unbekannt/fehlend.
- THIRD_PARTY.md + CDX-Inventar fehlen (nur flzrecruitment hat beides).
- Org-V1-Consumer-Prüfung gegen deinstalliertes/entferntes/erneut installiertes flz_organization (fail-closed) — ROADMAP.
- Bundle-Freigabe (Flags deaktiviert, `flz-full-suite/README.md`); Store-Release.

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Eigene Lernplattform mit Pflege-Content:** Pflegecampus/MEDA/smart-aware haben Content-Vorsprung und >11.000 Einrichtungen Reichweite [Q41][Q42][Q40]; Content-Erstellung ist fachfremd und laufend pflegeintensiv. Stattdessen: Schnittstelle zu LMS (Moodle/ILIAS [Q34]) nur über öffentlichen Vertrag prüfen — aktuell nicht geplant, kein Rückkanal.
- **Eigener LMS-Kern (Kurse, Teilnehmer-Tracking, SCORM):** Moodle/ILIAS/OpenOlat/Totara sind reif und kostenlos [Q34] [FACT]; Dopplung wäre unnötige Komplexität.
- **KI-gestützte Terminoptimierung:** kein Mehrwert gegenüber regelbasierter erklärbarer Planung; AI-Act-Compliance-Aufwand.

## Unnötige Komplexität (aus Inventar)

- Externe Dozentinnen mit Name+E-Mail im Datenmodell, obwohl der externe Subject-Vertrag offen ist (`PRIVACY-DECISION-REQUIRED`) — Datenmodell eilt der Rechtslage voraus.
- Optimistische Versionierung + transaktionale Snapshot-Kopie + 7 Tabellen für einen schmalen Planungskern (4 Migrationen).
- js/shared/pdfjs-loader.js im Shared-Browser-Bundle, aber keine app-lokalen pdfjs-Assets und kein CDX — Vendor-Referenz ohne lokal gebündelte Komponente (im Gegensatz zu flzrecruitment).

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 2/5.** dev (`0.5.0-dev.3`), keine versionierten Releases, kein Store-Release, keine Produkt-Bundles (Flags deaktiviert), ausdrücklich „nicht releasefähig“ (PRIVACY.md:33-44) — aber funktional breiter Planungskern mit Contract-Tests und vollständigem Rechte-/Privacy-Gerüst.
- **Marktattraktivität: 3/5.** Pflege-BQ ist Pflichtprogramm (PflBG, MDK-Nachweis [Q44], 24 h/16 h [Q43] [FACT]) und wächst mit 64.300 neuen Ausbildungsverträgen 2025 [marktgroessen Q20] [FACT]; Pflege-Segment gesamt SAM 60–150 Mio €/Jahr, SOM 1–5 Mio €/Jahr [EIGENE-ANNAHME], die BQ-Planungs-Nische darin ist kleiner. Wettbewerber (Pflegecampus, Seminarverwaltung, LMS) sind etabliert, aber preislich intransparent [UNBEKANNT] und als SaaS ohne Datenhoheit.

## Empfehlung

- **Zurückstellen** (bis Privacy-Gates gelöst), danach **priorisiert weiterentwickeln als Suite-/Menü-Produkt** — aktuell bewusst **nicht in Bundles** (`flz-full-suite/README.md`, `flzbqplanung/README.md`); **Nextcloud-exklusiv: ja** (On-Prem bei Dozentinnen-/Planungsdaten; ZM-07-Kopplung an flzrecruitment). Kein Einzelprodukt/Store vor Bundle-Freigabe-Gate (ROADMAP.md:24-25).
- Reihenfolge aus den Daten: (1) externer Subject-Vertrag + 12-Monats-Löschung mit Lösch-/Restore-/Integritätsnachweis (PRIVACY.md), (2) E-Mail-Versand externer Anfragen nach Datenschutzfreigabe, (3) Zertifikate/MDK-Export als Marktstandard-Nachholbedarf, (4) THIRD_PARTY.md/CDX nachziehen, (5) Bundle-Flags aktivieren.
- ZM-07-Inbox beibehalten: einseitiger Minimalvertrag, nur Kennungen, kein Rückkanal — konform zur Architektur und datensparsam.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Q32 https://www.meda-fortbildungen.de/blog/lernplattform-pflege-vergleich/ — MEDA/meinPflegeforum/Pflegecampus-Vergleich
- Q33 https://p1-medical.de/e-learning-pflegeberufe/ — E-Learning Pflege, Moodle/ILIAS verbreitet
- Q34 https://www.codana.de/blog/138/lms-anbieter-vergleich-standard-open-source-individuell — Moodle/ILIAS/OpenOlat/Totara OSS, selbst hostbar [FACT]
- Q35 https://thinkmedia.de/lms-anbieter-deutscher-mittelstand/ — Moodle-Marktanteil, ILIAS deutsch [FREMD-SCHAETZUNG]
- Q36 https://www.easysoft.de/ — easySoft Bildungsmanagement Gesundheitswesen [HERSTELLERANGABE]
- Q37 https://quesap.software/ — QUESAP Ausbildungssoftware Pflege
- Q38 https://www.lansoftware.de/branchen/software-fur-weiterbildung-im-gesundheitswesen/ — LANcloud Fortbildungsmanagement
- Q39 https://www.butlerapp.de/fortbildungen-fuer-pflegekraefte-seminarverwaltung-teilnehmermanagement-pflege/ — Butlerapp Kursverwaltung + Zertifikate
- Q40 https://www.smart-aware.de/preise/ — smart-aware E-Learning-Pakete, Paketpreise veröffentlicht
- Q41 https://www.pflegecampus.de/pricing ; https://www.pflegecampus.de/faq — >11.000 Einrichtungen, Zertifikate digital, Excel-Export; Preise nicht maschinenlesbar [UNBEKANNT]
- Q42 https://meinpflegeforum.de/preise/ ; https://www.meda-fortbildungen.de/online-preise — Preise veröffentlicht (nicht ausgelesen)
- Q43 https://www.refresher-zentrum.de/wissensakademie/pflichtfortbildung-praxisanleitung-2026 — Praxisanleiter 24 h/§ 4 Abs. 3 PflAPrV; Betreuungskräfte 16 h/§ 53b SGB XI [FACT]
- Q44 https://p1-medical.de/pflichtfortbildungen-pflege/ — MDK prüft Fortbildungsnachweise [FACT]
- Q46 https://www.digiforma.com/de/preise/ — Digiforma Trainingsmanagement
- Q34b https://reteach.com/e-learning-software-vergleich — Factorial LMS aus HR-Suite
- Q43 (wettbewerber-planung) https://factorial.com/pricing-plans — Factorial ab $8/User/Monat
- marktgroessen-de-eu.md Q17-Q21 — Destatis Pflege (15.549 ambulante Dienste, 16.505 Heime, 1,26 Mio Beschäftigte; 64.300 neue Ausbildungsverträge 2025; 157 Engpassberufe) [FACT]
- Interne Nachweise: inventar/flzbqplanung.md, inventar/_operativ-uebersicht.md, App-Repo flzbqplanung (Commit e6385a4, PRIVACY.md, ROADMAP.md)
