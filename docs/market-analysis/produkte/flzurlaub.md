# Produktanalyse: flzurlaub (Filzmann Urlaubsplanung)

Analyse-Datum: 2026-12-06 (UTC). Quellen: `inventar/flzurlaub.md`, `inventar/_planung-uebersicht.md`, `recherche/wettbewerber-planung.md` (Nr. 14–106), `recherche/nextcloud-app-store-planung.md`. Markierungen beibehalten.

## Steckbrief (aus inventar/flzurlaub.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `flzurlaub` / „Filzmann Urlaubsplanung" | workspace-repositories.tsv |
| Version / Commit | 0.8.2 / `220c2bd` (2026-12-05, sauber) | inventar |
| Status / Store | **Production im offiziellen NC App Store** — ADR 0005 nennt flzurlaub; 0.7.0 (2026-11-30) store-stabil signiert, 0.7.1 Patch, 0.8.x Patches; 0.8.x-Rollout [UNBEKANNT] (Store-API nicht abgefragt) | ADR 0005; CHANGELOG; docs/store-*-evidence.md |
| Lizenz | AGPL | info.xml |
| NC-Support / PHP | NC 33–35, PHP ≥ 8.3 | info.xml |
| LOC | PHP 3.455 (50 Dateien) / JS 1.060 | inventar |
| Tabellen | 2 (`flz_vacation_vacations`, `flz_vacation_admin_access`) + 6 Migrationen | inventar |
| Tests | 74 Dateien / 39 *Test.php | inventar |
| Deps | **keine harten**; optional fail-closed: flz_organization (Laufzeitbasis), flzcalendar (Konfliktprüfung), flz_data_protection (inkl. Retention-Registry), flz_permission_matrix, orgsuite; gebündelt flz_shared 0.5.0 | inventar |
| PublicApi V1 | **Provider** `AbsenceQueryListener` + `AbsenceEmployeeDiscoveryListener` (ABSENCE_READ) → flzcalendar, flzplaner, flz_akut; `IntegrationCapabilityQueryListener` provides ABSENCE_READ; Consumer ScheduleConflictQueryEvent, HolidayCalendarProvider, OrganizationSnapshot | inventar; _planung-uebersicht.md §2 |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Ganztägige Urlaubszeiträume/Abwesenheiten mit Status **planned vs. approved** + Genehmigungswegen (EB genehmigt ASN-Team, BL genehmigt EB/BO des Büros); Jahresmatrix mit Schulferien/Feiertagen (inventar).
- **Zielgruppe:** Organisationen mit Organigramm auf Nextcloud (Büros, Teams, Leitungen); Sekundär: alle Beschäftigten mit Urlaubsanspruch.
- **Kernproblem:** M365/Google nur rudimentär (Outlook „Abwesend“, Google Out-of-office/Forms — keine dedizierten Leave-Workflows im Standard) [29, 58]; SaaS-Markt (Personio ab 7,60 €/MA [36], Clockodo 4–12 €/Nutzer [38], Timetastic £1,20 [41]) mit Cloud-Abhängigkeit; OSS-Alternativen existieren (Jorani MIT [46/47], Odoo hr_holidays LGPL [48/49], ERPNext GPL [50], OrangeHRM GPL [52], IceHrm OSS [54/55]) — lizenzkostenfrei, aber ohne NC-Integration und ohne Genehmigungs-Hierarchie nach Organigramm; NC-Store-Konkurrenz (absence Beta 1 Release, pto, worktime) allesamt **0 Bewertungen** [Store A].

## Implementierter Kernumfang (kurz, mit Nachweis)

- CRUD ganztägige Urlaubszeiträume planned/approved mit Overlap-/Konflikt-Exceptions (`/api/vacations`; VacationService, VacationOverlapException).
- **Jahresmatrix** mit Ferien + Feiertagen der org-Region als read-only Ebenen (Heiligabend/Silvester-Sonderdarstellung) über HolidayCalendarProvider V1 (OpenHolidays, ODbL, täglicher Refresh org-seitig; OrganizationHolidayCalendarService).
- **Teamsichten** (GF/Stab, Pflege, BO/EB je Büro; AS+EB sehen gemeinsames ASN-Team) + Genehmigungshierarchie (VacationVisibilityPolicy, VacationAuthorizationPolicy, VacationAccessService); Kollegen-Bearbeitung/-Genehmigung getrennt, default deaktiviert.
- Admin-konfigurierbare Teamsichtbarkeit (`own`/`organization`, BL-Flag) nur in Lesepfaden; Fremdzugriff auf nicht sichtbare Teams serverseitig 404 (CHANGELOG 0.8.0).
- **Provider-Rolle ABSENCE_READ:** AbsenceQueryListener (geplant=STATUS_PLANNED Hinweis, genehmigt=STATUS_APPROVED blockierend; AbsenceInterval) + AbsenceEmployeeDiscoveryListener (**nur betroffene UIDs — Notizen verlassen die App nicht**, README Abs. 1); class_exists-Guard (Application.php:58-80); Consumer: flzcalendar (read-only Markierungen, Dienste-Sperre), flzplaner (Planungshinweise), flz_akut (AbsenceGateway) — alle fail-closed.
- **Konfliktprüfung** genehmigter Urlaub gegen flzcalendar-Dienste/Termine via ScheduleConflictQueryEvent (VacationService.php:163-168; ohne Provider fail-closed + sichtbare Erklärung).
- **Temporärer Admin-Vollzugriff** ≤ 24 h, nur Gruppe `Datenschutzbeauftragte` (nativer Admin allein genügt nicht); auditiert (`flz_vacation_admin_access`).
- **RetentionProvider (REVIEW-only):** paginiert, datenminimiert, keine Löschung (VacationRetentionProvider, Application.php:94).
- **Standalone ohne flz_organization** ab 0.8.2 (alle sehen alle, eigene verwaltbar, fremde 403; NC-App-Gruppen).
- **Getestet:** 39 PHP-Tests (StandaloneNavigation alle SuiteMenu-Szenarien, Provider-Guards, Privacy, DDEV). **Freigegeben:** 0.7.0 store-stabil … 0.8.2. **Geplant:** Erweiterungen „erst wenn konkreter fachlicher Bedarf und betroffener Rechtevertrag benannt“; optionale Integrationen read-only.

## Funktionsvergleichsmatrix

Eigen-Spalte nur aus inventar/flzurlaub.md.

| Feature/Kriterium | flzurlaub (eigen) | absence/pto/worktime (NC-Store) [Store A] | Personio/Clockodo [36–40] | Jorani/Odoo/OrangeHRM (OSS) [46–53] |
| --- | --- | --- | --- | --- |
| Fachlicher Umfang: Urlaub planned/approved + Genehmigungshierarchie | ja — EB/BL-Hierarchie, Teamsichten, Jahresmatrix mit Ferien (inventar) | teil — absence: Self-Service + Salden, Beta 1 Release [HERSTELLER Store A1]; pto: Workflow [A2]; worktime: Urlaubsteil [A5] | ja — Time Off in HR-Suiten [36/38] | ja — Leave + Genehmigung + Salden [46–53] |
| Bedienbarkeit/Einrichtung | ja — Store-App, Standalone 0.8.2, Jahresmatrix (inventar) | teil — 0 Bewertungen, Beta [Store] | ja — SaaS | teil — Self-Setup |
| Rollen/Berechtigungen | ja — PermissionProvider (manage-own/manage-all+DPO-Freigabe, view-scope pro Org-Rolle), fail-closed ohne Org (inventar) | unbekannt | ja — HR-Suite-Rechte | teil — Genehmiger konfigurierbar [46/50] |
| Datenschutz/Datenhoheit | ja — On-Prem NC; **Discovery liefert nur UIDs, keine Notizen**; Rechtsgrundlagen PRIVACY-DECISION-REQUIRED (inventar) | ja — On-Prem NC (AGPL) [Store] | nein — SaaS-Cloud | ja — Self-Hosted OSS |
| Integrationen/Schnittstellen | ja — ABSENCE_READ-Provider für flzcalendar/flzplaner/flz_akut, Konflikt-Event gegen flzcalendar, Feiertage via org, orgsuite (inventar) | teil — pto: Kalender-Eintrag bei Genehmigung [Store A2] | ja — HR-Suite-Ökosystem | nein — keine NC-Integration |
| Automatisierung/Dokumenterzeugung | teil — Konfliktprüfung gegen Dienste; kein Dokument-Export | teil [Store] | ja — Reports | ja — Berichte/Export [46] |
| Portabilität/Export | **nein — kein Export/Import** (inventar §6) | teil — absence: Export/Statistik [Store A1] | ja — Reports | ja — Export [46] |
| Betrieb/Wartung | ja — Production/Store signiert, ADR 0005 (inventar) | ja — NC-Store | ja — SaaS | teil — Self-Hosting Aufwand |
| Preismodell | ja — AGPL, 0 €, Self-Hosting | ja — AGPL/MIT, 0 € [Store] | 4–20 €/MA/Monat (Median 6,25 €) [37/38] | ja — 0 € OSS (Jorani MIT, Odoo LGPL, OrangeHRM GPL, ERPNext GPL) |

## Was machen Wettbewerber besser — und was schlechter?

- **Personio/Clockodo [36–40] besser:** reife HR-Suiten, Integrationen (DATEV etc.), Salden/Übertrag, mobile Apps, Marktreichweite. **Schlechter:** SaaS-Cloud (DSGVO/US-Server-Risiko [BR-Q25]), 4–20 €/MA/Monat [37/38], AVV nötig.
- **OSS (Jorani/Odoo/OrangeHRM/ERPNext) [46–53] besser:** 0 € Lizenz, Self-Hosted, teils MIT/LGPL (Jorani Lizenzwechsel AGPL→MIT [47]). **Schlechter:** keine Nextcloud-Integration, kein org-basierter Genehmigungsworkflow, eigener Betrieb; Odoo/ERPNext komplex.
- **NC-Store absence/pto [Store A] besser:** kostenlos im NC-Ökosystem, absence mit Salden/Statistik. **Schlechter:** Beta (1 Release), 0 Bewertungen, pto nur bis NC 33, geringe Reife.
- **M365/Google [29/58] besser:** inkludiert. **Schlechter:** keine dedizierten Leave-Workflows im Standard, Cloud-Risiko.

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

1. **Zentrale Abwesenheitsquelle des Suite-Verbunds (ABSENCE_READ):** genehmigter Urlaub blockiert Dienste in flzcalendar, erscheint als Hinweis in flzplaner/flz_akut; Discovery meldet **nur UIDs — Notizen verlassen die App nie** (inventar; README Abs. 1) — datenminimierte Provider-Rolle, die kein SaaS-Konkurrent im NC-Ökosystem leistet.
2. **Genehmigungshierarchie nach Organigramm** (EB→ASN, BL→EB/BO, Kollegen-Rechte getrennt default-aus) + Teamsichten (inventar).
3. **Production/Store mit RetentionProvider (REVIEW-only) + DPO-gesteuertem Admin-Vollzugriff** (inventar; ADR 0005).
4. **Konfliktprüfung genehmigter Urlaub gegen flzcalendar-Dienste** (VacationService.php:163-168).
5. **NC-Store-Konkurrenz reifegradschwach:** absence Beta/1 Release, pto NC≤33, alle 0 Bewertungen [Store A].

## Was ist laengst Marktstandard (kein USP)?

- Antrags-/Genehmigungsworkflow + Salden + Feiertage — Standard seit Jorani/Odoo/Personio [36, 46–53].
- AGPL/0 € On-Prem im NC-Store — Standard.
- „Out-of-office“ in M365/Google — rudimentärer Plattform-Standard [29/58].

## Relevante fehlende Funktionen

- **Kein Export/Import** (inventar §6) — absence bietet Statistik/Export [Store A1]; bei Bedarf nachziehen.
- Rechtsgrundlagen/Retention-Entscheidungen PRIVACY-DECISION-REQUIRED (inventar).
- Urlaubs-Notizen-Sichtbarkeit produktiv ungeprüft (ROADMAP Staging-Abnahme).
- Store-Rollout 0.8.x [UNBEKANNT]; `VacationAuthorizationSnapshot V1` (Parent-Inventar Stand 27.11.) durch AbsenceQueryEvent ersetzt — Altlast im Inventar.

## Was bewusst NICHT entwickeln werden sollte (mit Grund)

- **Dienstplanung/Schichtplanung** — Domäne von flzcalendar/flzplaner; flzurlaub liefert nur read-only Abwesenheiten (_planung-uebersicht.md §1).
- **Zeiterfassung** — Kimai/clockodo/NC-Store [Store A4-A7, Q38/Q81].
- **Externe Cloud-Anbindung** (Google/M365-Urlaubssync) — gegen Datenhoheit; ROADMAP: optionale Integrationen bleiben read-only.
- **Krankenstand/Entgeltfortzahlung** — deutsches Sozialversicherungs-Thema, kein NC-Kern; bei Bedarf Schnittstelle statt Eigenentwicklung.

## Suite-Zusammenspiel (Cross-App-Vertraege, orgsuite-Navigation)

- **Provider (zentrale Rolle):** AbsenceQueryListener + AbsenceEmployeeDiscoveryListener auf AbsenceQueryEvent/AbsenceEmployeeDiscoveryEvent (flz_organization V1) — Consumer flzcalendar (`AbsenceService`: read-only Markierungen, `assertShiftWritable`), flzplaner (`PlanningHintService`), flz_akut (`AbsenceGateway`); alle fail-closed (Application.php:58-80; _planung-uebersicht.md §2).
- **Capability:** IntegrationCapabilityQueryListener provides ABSENCE_READ.
- **Consumer:** ScheduleConflictQueryEvent gegen flzcalendar (VacationService.php:163-168), HolidayCalendarProvider + OrganizationSnapshot/Authorization (flz_organization).
- **Registry-Provider:** PersonalDataProvider, ProcessingMetadataProvider, **RetentionProvider** (REVIEW-only), PermissionProvider (Application.php:82-94).
- **orgsuite-Navigation:** StandaloneNavigationListener (Order 82, „Urlaub"), flz_shared-0.5.0-Subklasse; orgsuite-Katalog order 82; Fallback eigener Eintrag (_planung-uebersicht.md §3).
- **Geplant:** Direktbuchung von Räumen über flzrooms-Capabilities (noch kein Consumer).

## Unnoetige Komplexitaet (aus Inventar)

- 4 Privacy-Provider (inkl. RetentionProvider) + Teamsichten-Logik für nur 2 Tabellen / 3.455 LOC — Governance-Overhead für eine schlanke Urlaubs-App (inventar).
- Sichtbarkeits-Policy mit admin-konfigurierbaren Overrides nur in Lesepfaden — erklärungsbedürftig (CHANGELOG 0.8.0).

## Reife & Marktattraktivitaet (1-5 mit Begruendung)

- **Reife: 5/5** — Production/Store seit 2026-11-30, signiert, ADR 0005, 39 PHP-Tests, Standalone 0.8.2, store-readiness-Doku (inventar).
- **Marktattraktivitaet: 4/5** — NC-Store-Konkurrenz reifegradschwach (0 Bewertungen/Beta [Store A]); OSS-Konkurrenz ohne NC-Integration; SaaS-Preise 4–20 €/MA [37] gegen 0 € AGPL on-prem — Datenhoheit als Differenzierung [BR-Q25]; Workforce-Management-Markt wächst (Fremdschätzungen [94–97]).

## Empfehlung: vermarkten/priorisiert weiterentwickeln/zurueckstellen/aufgeben; Einzelprodukt/Bundle/Suite; Nextcloud-exklusiv ja/nein; Begruendung

- **Empfehlung: vermarkten.** **Einzelprodukt: ja** (standalone Production); **Suite: ja** — die ABSENCE_READ-Provider-Rolle für flzcalendar/flzplaner/flz_akut ist der eigentliche Wert. **Nextcloud-exklusiv: ja** — Event-basierte Abwesenheits-Verteilung ohne Notizen-Weitergabe ist nur im NC-Verbund abbildbar.
- Lücke vor Ausbau: Export/Statistik (Wettbewerber-Standard [Store A1, 46]) bei konkretem Bedarf; Rechtsgrundlagen klären.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Inventar: `docs/market-analysis/inventar/flzurlaub.md`, `inventar/_planung-uebersicht.md` (2026-12-06).
- `recherche/wettbewerber-planung.md`: [29] itta.net Shifts ; [36/37] personio.de/preise, find-your-hr.de (4–20 €/MA, Median 6,25 €) ; [38] clockodo.com/de/preise (4/6/10/12 €) ; [41/42] timetastic.co.uk/pricing ; [46/47] jorani.org + GitHub-Releases (AGPL→MIT) ; [48/49] Odoo Community hr_holidays (LGPL) ; [50/51] frappe.io/erpnext (GPL) ; [52/53] orangehrm.com (GPLv3 v5.9) ; [54/55] icehrm.com/compare ; [58] Google Out-of-office (support.google.com) ; [94–97] Marktgrößen WFM/HR (Mordor, GMInsights, MsM, Grand View — Fremdschätzungen) — 2026-12-06.
- `recherche/nextcloud-app-store-planung.md`: apps.json (absence 1.0.0-beta.11, pto 1.1.0 NC<34, worktime 0.28.0 — alle 0,50/0) — 2026-12-06.
