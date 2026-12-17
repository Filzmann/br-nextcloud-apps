# Produktanalyse: flzcalendar (Filzmann Kalender)

Analyse-Datum: 2026-12-06 (UTC). Quellen: `inventar/flzcalendar.md`, `inventar/_planung-uebersicht.md`, `recherche/wettbewerber-planung.md` (Nr. 14–106 siehe dortiges Quellenverzeichnis), `recherche/nextcloud-app-store-planung.md` (Store-API). Markierungen beibehalten.

## Steckbrief (aus inventar/flzcalendar.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `flzcalendar` / „Filzmann Kalender" | workspace-repositories.tsv |
| Version / Commit | 0.15.5 / `92dd386` (2026-12-05, sauber) | inventar |
| Status / Store | **Production im offiziellen NC App Store** — ADR 0005 nennt flzcalendar; 0.15.0 (2026-11-30) store-stabil signiert, 0.15.1 Patch; 0.15.5-Rollout im Store [UNBEKANNT] (Store-API nicht abgefragt) | ADR 0005; CHANGELOG; docs/store-*-evidence.md |
| Lizenz | AGPL | info.xml |
| NC-Support / PHP | NC 33–35, PHP ≥ 8.3 | info.xml |
| LOC | PHP 6.462 (76 Dateien) / JS 3.065 | inventar |
| Tabellen | 2 (`flz_calendar_entries`, `flz_calendar_admin_access`) + 9 Migrationen | inventar |
| Tests | 108 Dateien / 76 *Test.php | inventar |
| Deps | **keine harten**; optional Kategorie-B fail-closed: flz_organization (Org, Feiertage, Abwesenheits-/Konflikt-Events), flzplaner, flzurlaub, flz_data_protection, flz_permission_matrix, orgsuite; gebündelt: flz_shared 0.5.0 (PHP + js/shared) | inventar |
| PublicApi V1 | keine eigene Klasse; **Provider** `ScheduleConflictQueryListener` (providerAppId flzcalendar) + `IntegrationCapabilities::SCHEDULE_CONFLICT_READ`/`SCHEDULE_BLOCK_WRITE`; **Consumer** AbsenceQuery/Discovery, ScheduleConflictQueryEvent, HolidayCalendarProvider, OrganizationSnapshot | inventar; _planung-uebersicht.md §2 |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Gemeinsame Dienst- und Terminplanung (Wochen-/Monatsmatrix, stundengenau, Serien) + Meetinglückensuche über mehrere Personen — „ohne parallele persönliche Kalender“ (info.xml; inventar).
- **Zielgruppe:** Teams/Organisationen auf Nextcloud (Ökosystem >500.000 Server [HERSTELLER, Store Q5]); KMU bis Enterprise.
- **Kernproblem:** Excel/Google-Sheets-Dienstpläne fehleranfällig, kein mobiler Zugriff, Versionschaos, keine ArbZG-Prüfung [31–35]; M365 Shifts ist in allen Teams-Plänen enthalten [29/30] und damit starker Gratis-Konkurrent; NC-Store-Konkurrenz (shiftsnext, dienstplan, dutycheck) ohne Bewertungen [Store C].

## Implementierter Kernumfang (kurz, mit Nachweis)

- Wochen-/Monatsmatrix umschaltbar „Tage/Personen als Zeilen“, sticky Kopf, Wochenend-/Feiertagsverdichtung (ApiController `/api/week`, `/api/range`; week-table.js).
- Dienste, Termine, wiederkehrende Serien mit Overlap-Schutz manueller vs. regelmäßiger Dienste (RecurringAppointmentService; RecurrenceRuleTest).
- Standard-Dienstzeiten (persönlich, materialisiert; DefaultShiftMaterializer; `PUT /api/preferences/shifts`).
- Personensuche, Gruppen-/Bereichsfilter, Leitungs-/Stabsblock (CalendarGroupProfile, calendar-filters.js).
- **Meetinglückensuche** über mehrere Personen (`/api/meeting-gaps`, `/api/meetings` CRUD; MeetingAvailabilityService; Tests).
- **Read-only Urlaubsmarkierungen** via AbsenceQueryEvent (geplant=Hinweis, genehmigt=blockierend; `assertShiftWritable()` sperrt Dienste in genehmigtem Urlaub; AbsenceService; ohne flzurlaub: manuelle Sperrtermine).
- **Konfliktvertrag mit flzplaner** beidseitig: PlanningConflictService fragt ScheduleConflictQueryEvent ab (Assistenz-Sperrzeiten), eigener Listener meldet eigene Dienste als Konflikte (PlanningConflictService, ScheduleConflictQueryListener; Tests).
- Feiertage der org-Region via HolidayCalendarProvider V1 (OrganizationHolidayCalendarService; leer ohne Provider, HTTP 200).
- **Export (einziger im Quartett):** persönlicher Export eigener Dienste/Termine/Urlaube in privaten NC-DAV-Kalender + dienst-only Export zu externen CalDAV (Kopano/manuell, Google via OAuth, Apple; ICS, HTTPS+SSRF-Sperre, **kein Rückimport**) — lib/CalendarSync/*, `ReconcileShiftCalendarsJob`; Secrets verschlüsselt (inventar; _planung-uebersicht.md §6).
- Persönliche Standards/Filter (`/api/preferences`); Onboarding für Store-Neuinstallationen (default-Gruppe admin, Admin-Banner); Demo-Pack (synthetisch, nur native Admins); **Standalone ohne flz_organization** ab 0.15.5 (alle sehen alle, eigene verwaltbar, Einschränkung über NC-App-Gruppen).
- **Getestet:** 76 PHP-Tests inkl. Provider-Missing-Guards, CategoryABundle, L10n, DDEV-Smokes. **Freigegeben:** 0.15.0 store-stabil signiert … 0.15.5. **Geplant:** Staging-Abnahmen, Store-Review-Rest; **Rückimport externer Kalender bewusst offen** (Zuständigkeit/Konflikte/Idempotenz ungeklärt, ROADMAP).

## Funktionsvergleichsmatrix

Eigen-Spalte nur aus inventar/flzcalendar.md.

| Feature/Kriterium | flzcalendar (eigen) | dienstplan/dutycheck/shiftsnext (NC-Store) [Store C] | M365 Shifts [29/30] | Aplano [14–17] |
| --- | --- | --- | --- | --- |
| Fachlicher Umfang: Dienst-/Terminmatrix + Serien + Meetinglückensuche | ja — Wochen/Monat, stundengenau, Serien, Meeting-Gaps über Personen (inventar) | teil — dienstplan: faire Vorschläge/Tausch/PWA [HERSTELLER]; dutycheck: Konfliktprüfung/Audit-Hash [HERSTELLER]; shiftsnext: schmal | ja — Schichtpläne, Tausch, Stempeln in Teams [29/30] | ja — Echtzeit-Schichtplaner, Regelprüfungen, mobile App [HERSTELLER 14] |
| Bedienbarkeit/Einrichtung | ja — Store-App, Onboarding-Banner, Standalone-Modus 0.15.5 (inventar) | teil — NC-Apps, 0 Bewertungen [Store] | ja — in Teams inkl. [29] | ja — SaaS [14] |
| Rollen/Berechtigungen | ja — PermissionProvider mit Admin-Ausnahme (dokumentiert), self/subordinate/peer; fail-closed ohne org (inventar) | unbekannt | ja — Teams-/Gruppen-Rechte | ja — Herstellerangabe [14] |
| Datenschutz/Datenhoheit | ja — On-Prem NC; Rechtsgrundlagen/Backup PRIVACY-DECISION-REQUIRED; Retention P24M Autolöschung deaktiviert (inventar) | ja — On-Prem NC (AGPL) [Store] | nein — M365-Cloud (US-Server-Risiko [BR-Q25]) | nein — SaaS; Hosting [unbekannt] |
| Integrationen/Schnittstellen | ja — CalDAV/Google/Apple Export (export-only, SSRF-geschützt), Cross-App-Events (Urlaub, Assistenz-Konflikte), orgsuite-Menü (inventar) | ja — Team-Kalender in NC Calendar, iCal-Feed [Store C2/C3] | ja — Teams/Exchange nativ [29] | ja — SAP-Integration nur bei shyftplan [19]; Aplano k.A. |
| Automatisierung/Dokumenterzeugung | teil — Serien-Materialisierung, Sync-Job; keine Dokumenterzeugung | teil — dienstplan Druckansicht; dutycheck druckbarer Plan mit Hash [Store C3] | ja — Schichttausch-Automation [29] | ja — Regelprüfungen [14] |
| Portabilität/Export | **ja — einziger DAV/CalDAV-Export (export-only, kein Rückimport)** (inventar) | teil — iCal-Feed je Person [Store C3] | nein — Export nicht Kernfunktion | unbekannt |
| Betrieb/Wartung | ja — Production/Store, signiert, Contract-Tests (inventar) | ja — NC-Store, AGPL, 0 € | ja — inkl. Lizenz [29] | ja — SaaS inkl. Hosting |
| Preismodell | ja — AGPL, 0 €, Self-Hosting | ja — AGPL, 0 € [Store] | „inkl.“ in M365-Plänen (F1 3 $→, F3 10 $ ab 7/2026 [89/92]) | 0,50–4,50 €/MA/Monat [14/15] |

## Was machen Wettbewerber besser — und was schlechter?

- **M365 Shifts [29/30] besser:** in jedem Teams-Plan enthalten, Schichttausch, Stempeln, mobile App — enorme Reichweite ohne Zusatzkosten. **Schlechter:** M365-Cloud-Abhängigkeit (DSGVO/US-Server-Risiko [BR-Q25]), keine Datenhoheit, Preiserhöhung Juli 2026 inkl. Frontline-Tarife (+33 % F1) [88–92].
- **Aplano [14–17] besser:** Marktführer KMU-DE (Capterra 4,8/5), Echtzeit-Regelprüfungen, 0,50 €/MA Einstieg. **Schlechter:** SaaS-Abo pro Mitarbeiter, Hosting nicht öffentlich; funktionaler Fokus Schichtplan (weniger Termin/Meeting).
- **NC-Store (dienstplan/dutycheck) [Store C] besser:** kostenlos AGPL on-prem, dutycheck mit Audit-Hash-Kette. **Schlechter:** 0 Bewertungen, geringe Verbreitung, keine Bewertungen/Reifegrad, schmälere Ökosystem-Integration als flzcalendar.
- **Excel/Sheets [31–35] besser:** kostenlos. **Schlechter:** fehleranfällig, kein mobiler Zugriff, Versionschaos, keine ArbZG-Prüfung.

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

1. **Export eigener Dienste in NC-DAV-Kalender + externe CalDAV (Google OAuth, Apple, Kopano) — export-only mit SSRF-Sperre und „kein Rückimport“** — einziger solcher Export im Planungs-Quartett und selten im NC-Store (inventar; _planung-uebersicht.md §6).
2. **Cross-App-Konfliktlogik:** Urlaub (AbsenceQueryEvent) blockiert Dienste; Assistenz-Schichten (flzplaner) erscheinen als Sperrzeiten — beidseitig, fail-closed (inventar; _planung-uebersicht.md §2).
3. **Meetinglückensuche über mehrere Personen** mit Organigramm-Berücksichtigung (MeetingAvailabilityService).
4. **Production/Store mit dokumentierter Standalone-Fähigkeit** (0.15.5) — Store-Konkurrenz allesamt 0 Bewertungen/Beta [Store].

## Was ist laengst Marktstandard (kein USP)?

- Wochen-/Monatsmatrix, Serien, mobile Ansicht — Standard bei Aplano/Shifts/dienstplan [14, 29, Store C2].
- Feiertage je Region — Standard (auch arbeitszeitcheck [Store A4]).
- AGPL/0 € im NC-Store — Standard.
- „In M365-Plan inkl.“ — Shifts/Places/Raumpostfächer sind Plattform-Standard [29, 79–85].

## Relevante fehlende Funktionen

- **Rückimport** externer Kalender (bewusst offen — Zuständigkeit, Konfliktauflösung, Idempotenz ungeklärt, ROADMAP).
- Retention-Automatik (P24M) deaktiviert bis getesteter Vertrag; viele PRIVACY-DECISION-REQUIRED (inventar).
- ArbZG-/Ruhezeit-Regelprüfung in der Planung (Aplano/dutycheck haben sie [14, Store C3]) — nicht implementiert.
- Store-Rollout 0.15.5 [UNBEKANNT]; Staging-Abnahmen (L10N, Mobile) offen.

## Was bewusst NICHT entwickeln werden sollte (mit Grund)

- **Algorithmische Schichtplanung** (>20 Faktoren, SAP-Integration) — shyftplan-Domäne mit Enterprise-Preisen (~700 €/Monat Mindest [19]); Overkill für NC-Zielgruppe.
- **ArbZG-Kiosk/Stempeluhr** — Zeiterfassungs-Domäne (timeguardian/arbeitszeitcheck [Store], Kimai), nicht Planungs-Domäne.
- **Rückimport externer Kalender** vorerst nicht — ROADMAP listet offene Fragen (Konfliktauflösung, Idempotenz); Risiko von Doppelbuchungen.

## Suite-Zusammenspiel (Cross-App-Vertraege, orgsuite-Navigation)

- **Consumer flz_organization V1:** OrganizationSnapshot/Authorization, HolidayCalendarProvider (Feiertage), AbsenceQueryEvent/AbsenceEmployeeDiscoveryEvent (Urlaubsmarkierungen von flzurlaub), ScheduleConflictQueryEvent (Konflikte mit flzplaner), IntegrationCapabilityQueryEvent (inventar).
- **Provider:** `ScheduleConflictQueryListener` (eigene Dienste/Termine als ScheduleConflict, providerAppId flzcalendar); `IntegrationCapabilityQueryListener` provides SCHEDULE_CONFLICT_READ + SCHEDULE_BLOCK_WRITE (lib/Listener/*; _planung-uebersicht.md §2).
- **Bidirektional mit flzplaner:** flzcalendar fragt Planer-Assistenzschichten ab (Sperrzeiten „Assistenz“/„AS“) und liefert eigene Dienste zurück; mit flzurlaub: genehmigter Urlaub blockiert Dienste (`assertShiftWritable`), Urlaub feuert ScheduleConflictQueryEvent gegen flzcalendar-Dienste (VacationService.php:163; _planung-uebersicht.md §2).
- **Registry-Provider:** PersonalDataProvider, ProcessingMetadataProvider, PermissionProvider (flz_permission_matrix); kein RetentionProvider (Policy-only, Autolöschung deaktiviert).
- **orgsuite-Navigation:** StandaloneNavigationListener (Order 80, „Kalender“) als Subklasse des flz_shared-0.5.0-`SuiteNavigation`; konsumiert orgsuite `SuiteMenuCapability` (`menu_enabled`, `menu_apps.flz`) mit Fallback auf eigenen Eintrag; orgsuite-Katalog flz-product-catalog.json order 80 (inventar; _planung-uebersicht.md §3).
- **Geplant:** Direktbuchung von Räumen via ROOM_AVAILABILITY_READ/ROOM_BOOKING_WRITE (flzrooms-Capabilities; noch kein Consumer, _planung-uebersicht.md §1).

## Unnoetige Komplexitaet (aus Inventar)

- CalDAV/Google-OAuth/Sync-Job-Stack (lib/CalendarSync, ReconcileShiftCalendarsJob, Secrets in User/App-Config) für einen **export-only**-Use-Case — hoher Betriebs- und Sicherheitsaufwand (inventar „Lücken/Komplexität“).
- 76 PHP-Testdateien / 6.462 LOC für Matrix+Serien+Meeting — Feature-Breite (externe Kalender) treibt Komplexität.

## Reife & Marktattraktivitaet (1-5 mit Begruendung)

- **Reife: 5/5** — Production/Store seit 2026-11-30, signiert, ADR 0005, Contract-Tests, Standalone fail-closed, Onboarding für Store-Neuinstallationen (inventar).
- **Marktattraktivitaet: 4/5** — NC-Ökosystem >500.000 Server [Store Q5], ISV-Programm [Store Q6]; Store-Konkurrenz (shiftsnext/dienstplan/dutycheck) ohne Bewertungen → geringe etablierte Konkurrenz; ABER M365 Shifts als inkludierte Plattform-Funktion [29] und SaaS-Massensegment (Aplano 0,50 €/MA [14]) setzen Preisdruck.

## Empfehlung: vermarkten/priorisiert weiterentwickeln/zurueckstellen/aufgeben; Einzelprodukt/Bundle/Suite; Nextcloud-exklusiv ja/nein; Begruendung

- **Empfehlung: vermarkten** als NC-exklusives Planungs-Add-on. **Einzelprodukt: ja** (standalone store-fähig, Production); **Suite: ja** — Cross-App-Konflikte (Urlaub, Assistenz) und orgsuite-Menü sind der Mehrwert. **Nextcloud-exklusiv: ja** — On-Prem-Datenhoheit + CalDAV-Export sind gegen M365/SaaS nicht kopierbar ohne Plattformwechsel [25, 29].
- Nicht investieren in: Rückimport, ArbZG-Engine, algorithmische Planung.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Inventar: `docs/market-analysis/inventar/flzcalendar.md`, `inventar/_planung-uebersicht.md` (2026-12-06).
- `recherche/wettbewerber-planung.md`: [14/15] https://www.aplano.de/preise/ ; [16/17] dienstplan-apps.de, dienstplan-software-vergleich.de ; [19] beste-schichtplan-app.de (shyftplan ~700 €) ; [29] itta.net Shifts-Lizenz ; [30] learn.microsoft.com frontline ; [31–35] Excel-Nachteile (job.rocks, gfos.com, shiftjuggler.com, whk-controlling.de, shiftfy.de, schichtplan-digital.de) ; [88–92] M365-Preiserhöhung Juli 2026 (microsoft.com licensing news, briansgagne.com, hagel-it.de, team-data.de) — alle 2026-12-06.
- `recherche/nextcloud-app-store-planung.md`: Store-API https://apps.nextcloud.com/api/v1/apps.json (shiftsnext 2.12.0, dienstplan 1.0.1, dutycheck 0.3.16, shifts deprecated; ratings 0,50/0) ; [5] nextcloud.com/blog Hub26 (>500k Server) ; [6] nextcloud.com/press ISV-Programm — 2026-12-06.
- BR-Recherche Q25 (BAG US-Server) aus `recherche/wettbewerber-betriebsrat.md` — 2026-12-06.
