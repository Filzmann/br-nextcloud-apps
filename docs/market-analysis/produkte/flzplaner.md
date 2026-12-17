# Produktanalyse: flzplaner (Filzmann Assistenzplanung)

Analyse-Datum: 2026-12-06 (UTC). Quellen: `inventar/flzplaner.md`, `inventar/_planung-uebersicht.md`, `recherche/wettbewerber-planung.md` (Nr. 14–106), `recherche/nextcloud-app-store-planung.md`. Markierungen beibehalten.

## Steckbrief (aus inventar/flzplaner.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `flzplaner` / „Filzmann Assistenzplanung" | workspace-repositories.tsv |
| Version / Commit | 0.7.0-rc.3 / `03e28d8` (2026-12-05, sauber) | inventar |
| Status / Store | **rc/dev — nicht im Store, nicht Production** (ADR 0005 nennt flzplaner nicht; CHANGELOG ohne Store-Freigabe); README: Bundle/Installer ohne kompatibles flz_organization nicht auslieferungsfaehig | inventar; ADR 0005 |
| Lizenz | AGPL | info.xml |
| NC-Support / PHP | NC 33–35 (33.0.7→34.0.2 Upgrade geprüft, 35.0.1 Fresh/Upgrade grün, 36 ungeprüft), PHP ≥ 8.3 | info.xml; CHANGELOG |
| LOC | PHP 4.694 (57 Dateien) / JS 2.055 | inventar |
| Tabellen | 11 flz_planer_* (inkl. `flz_planer_vacation_requests` — Zweck [UNBEKANNT]) + 9 Migrationen | inventar |
| Tests | 80 Dateien / 39 *Test.php | inventar |
| Deps | **keine harten**; optional fail-closed: flz_organization (V1 Pflicht für Fachrechte; ohne: Standalone über NC-Gruppen), flzurlaub (Urlaubs-Hinweise), flzcalendar (Konflikte), flz_data_protection, flz_permission_matrix, orgsuite; gebündelt flz_shared 0.5.0/0.1.0 | inventar |
| Eigene PublicApi V1 | **Provider** `AcuteShiftCatalogProvider`/`AcuteShiftTeam` (read-only ASN-Teamkatalog, contractVersion 1.0) → Consumer flz_akut + flz_organization (PlanerTeamCatalogGateway) | lib/PublicApi/V1/*; _planung-uebersicht.md §2 |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Monatliche **Wunschdienstplanung für Assistenzteams (ASN)** — Schicht-Slots, Kandidaten, Status-Workflow draft→planned→approved; Urlaub bewusst **nicht** hier („liegt ausschließlich in flzurlaub“, README Abs. 1; inventar).
- **Zielgruppe:** Assistenzteams (Pflege/Organisationen) mit EB-Struktur (eine EB pro Büro); Sekundär: Büroleitung, Geschäftsführung.
- **Kernproblem:** Excel-Dienstpläne fehleranfällig, keine mobile Ansicht, Versionschaos [31–35]; M365 Shifts in Teams-Plänen inkl. [29/30]; SaaS-Markt (Aplano 0,50–4,50 €/MA [14], Planday, Deputy) reif — aber SaaS-Cloud ohne Datenhoheit; OSS-Schichtplanung: **kein reifes dediziertes OSS-Tool identifiziert [Negativbefund, Planungs-Recherche §1c]**.

## Implementierter Kernumfang (kurz, mit Nachweis)

- Monatsplan mit Status-Workflow **draft→planned→approved**; genehmigte Pläne gegen Wünsche/Zuweisungen/Bemerkungen gesperrt bis ausdrücklicher Rücknahme (ScheduleService, ShiftPlanStore, `transitionMonthStatus`).
- Schicht-Slots + Kandidaten: eigene Wünsche als Lieblingsschicht/„nur im Notfall“, team-sichtbare Anmerkung; Fremdzuweisungen nur durch EB+Team (ShiftSlot/ShiftCandidate; routes `/api/teams/{teamCode}/months/{month}/slots/...`).
- Team-Konfiguration + Büro-Zuordnung: variable Schichten durch zuständige EB; eine EB genau einem Büro (TeamBureauAssignmentService/Policy — Büroleitung allein erteilt keine Planungsrechte).
- **Persönliche Workload-Grenzen** (min/max pro KW und Monat; `flz_planer_workload_limits`); EB sieht Team-Auslastung mit Markierung (WorkloadPreferenceService).
- Regelmäßige (feste) Schichten + Festschichtkonflikte (`flz_planer_fixed_conflicts`; FixedShiftService).
- Tagesnotizen (DayNote).
- **Read-only Planungshinweise** (datensparsam): Urlaub via AbsenceQueryEvent + Kalender-/Assistenzbelegung via ScheduleConflictQueryEvent (PlanningHintService).
- **Eigener Provider:** ScheduleConflictQueryListener veröffentlicht Assistenzzuweisungen als `ScheduleConflict('shift', …, 'Assistenz', 'flzplaner')` — flzcalendar blockiert damit überlappende Dienste (beidseitig eigenständig nutzbar, README).
- **Eigener öffentlicher V1-Katalog** AcuteShiftCatalogProvider für flz_akut/flz_organization (unzugeordnete Teams fail-closed nicht ausgeliefert).
- Temporärer Admin-Vollzugriff ≤ 24 h, verwaltet von Gruppe `Datenschutzbeauftragte` **oder** zuständiger EB mit Teammitgliedschaft — nativer Admin allein genügt nicht; auditierbar (`flz_planer_admin_access`).
- Mobile Tagesliste (semantische Liste auf Smartphone-Viewports).
- **Getestet:** 39 PHP-Tests (Route/Migration/ProviderMissingGuards/CategoryABundle/AccessSmoke/IntegrationCapability, DDEV-Smokes). **Freigegeben:** nur rc.1–rc.3 (2026-12-01). **Geplant (ROADMAP):** persönliche Monatsansicht „Alle meine Einsätze“ **mit PDF-Export** + optionaler Kalenderverbindung; Benachrichtigungen für Planungs-/Statusänderungen; Staging-Abnahmen.

## Funktionsvergleichsmatrix

Eigen-Spalte nur aus inventar/flzplaner.md.

| Feature/Kriterium | flzplaner (eigen) | Aplano [14–17] | M365 Shifts [29/30] | Excel/Sheets [31–35] |
| --- | --- | --- | --- | --- |
| Fachlicher Umfang: Wunschdienstplan mit EB-Workflow | ja — draft→planned→approved, Sperre genehmigter Pläne, Workload-Grenzen, Festschichtkonflikte (inventar) | ja — Echtzeit-Schichtplaner, Regelprüfungen [HERSTELLER 14] | ja — Schichtpläne, Tausch in Teams [29] | nein |
| Bedienbarkeit/Einrichtung | teil — rc, Staging-Abnahmen offen, mobile Tagesliste vorhanden (inventar) | ja — SaaS, Capterra 4,8/5 [17] | ja — in Teams | ja — vorhanden, fehleranfällig [31–35] |
| Rollen/Berechtigungen | ja — 5 getrennte EB-Teamrechte + own-Rechte, DPO/EB-Admin-Vollzugriff, kein nativer Admin-Zugriff (inventar) | ja — Herstellerangabe [14] | ja — Teams-Gruppen | nein |
| Datenschutz/Datenhoheit | ja — On-Prem NC; Rechtsgrundlagen PRIVACY-DECISION-REQUIRED (inventar) | nein — SaaS | nein — M365-Cloud [BR-Q25] | nein |
| Integrationen/Schnittstellen | ja — Cross-App-Events (flzcalendar bidirektional, flzurlaub read-only), eigener V1-Katalog für flz_akut, orgsuite (inventar) | unbekannt (Aplano); shyftplan hat SAP [19] | ja — Teams/Exchange nativ | nein |
| Automatisierung/Dokumenterzeugung | nein — PDF-Export „Alle meine Einsätze“ erst geplant (ROADMAP) | ja — Regelprüfungen [14] | ja — Tausch-Automation [29] | nein |
| Portabilität/Export | nein — kein Export implementiert (inventar §6) | unbekannt | nein | nein (nur Datei) |
| Betrieb/Wartung | teil — rc, kein Store-Release, Contract-Tests + DDEV-Smokes (inventar) | ja — SaaS | ja — inkl. Lizenz | ja — AG-IT |
| Preismodell | ja — AGPL, 0 €, Self-Hosting | 0,50–4,50 €/MA/Monat [14/15] | inkl. M365-Plan [29] | 0 € |

## Was machen Wettbewerber besser — und was schlechter?

- **Aplano [14–17] besser:** Marktführer KMU-DE, Echtzeit-Regelprüfungen, mobile App, 0,50 €/MA Einstieg, 14 Tage kostenlos. **Schlechter:** SaaS-Abo, Hosting nicht öffentlich, kein EB-Genehmigungsworkflow mit Sperre belegt.
- **M365 Shifts [29/30] besser:** inkludiert in allen Teams-Plänen, Schichttausch, Zeiterfassung. **Schlechter:** M365-Cloud (DSGVO-Risiko [BR-Q25]), Preiserhöhung Frontline Juli 2026 [88–92], keine Datenhoheit.
- **Excel/Sheets [31–35] besser:** kostenlos. **Schlechter:** fehleranfällig, keine mobile Ansicht, Versionschaos, keine ArbZG-Prüfung, kein Tausch-Workflow.
- **NC-Store dienstplan/dutycheck [Store C] besser:** kostenlos AGPL on-prem mit Tausch/Publish-Workflow. **Schlechter:** 0 Bewertungen, Ehrenamt-Fokus, keine Workload-Grenzen/EB-Rechte.

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

1. **EB-geführter Genehmigungsworkflow mit Sperre genehmigter Pläne** (draft→planned→approved + Rücknahme) — bei SaaS-Konkurrenz nicht belegt (inventar; ScheduleService).
2. **Workload-Grenzen (min/max KW/Monat) mit Team-Auslastungs-Markierung** (WorkloadPreferenceService) — nicht bei M365 Shifts/Excel belegt.
3. **Festschichtkonflikte** mit resolve-Workflow (FixedShiftService) — Alleinstellungsmerkmal im Vergleich.
4. **Bidirektionale Konflikt-Events mit flzcalendar + Urlaubs-Hinweise von flzurlaub** — Suite-Integration, die kein SaaS-Konkurrent bietet (inventar; _planung-uebersicht.md §2).
5. **Eigener öffentlicher V1-Katalog** (AcuteShiftCatalogProvider) für flz_akut/flz_organization — plattformübergreifender Vertrag.
6. **OSS-Lücke adressiert:** kein reifes OSS-Schichtplanungstool identifiziert [Negativbefund §1c Planungs-Recherche].

## Was ist laengst Marktstandard (kein USP)?

- Wunsch-/Tausch-Funktion, mobile Ansicht, Publish-Workflow — dienstplan [Store C2], M365 Shifts [29], Aplano [14].
- Feiertage/Abwesenheiten als read-only Hinweise — Standard.
- AGPL/0 € im NC-Store — Standard.

## Relevante fehlende Funktionen

- **Store-Release** (rc.3, kein Store-Eintrag) — wann [UNBEKANNT].
- **PDF-Export „Alle meine Einsätze“ + Kalenderverbindung** (geplant, ROADMAP); Benachrichtigungen für Statusänderungen (Kanäle ungeklärt).
- Kein RetentionProvider; Rechtsgrundlagen PRIVACY-DECISION-REQUIRED (inventar).
- `flz_planer_vacation_requests`-Tabelle in Migration sichtbar, Zweck nicht dokumentiert [UNBEKANNT] — Urlaub bewusst in flzurlaub ausgegliedert (README).
- Kein Export/Import (_planung-uebersicht.md §6).

## Was bewusst NICHT entwickeln werden sollte (mit Grund)

- **Urlaubsantrag/-verwaltung in flzplaner:** bewusst ausgegliedert in flzurlaub (README Abs. 1; _planung-uebersicht.md §1) — Doppelung vermeiden; `flz_planer_vacation_requests` ggf. entfernen/klären.
- **Algorithmische Auto-Planung** (>20 Faktoren) — shyftplan-Enterprise-Domäne [19]; Wunschverfahren ist Kern der Mitbestimmung-freundlichen Assistenzplanung.
- **Zeiterfassung/Stempeln** — separate Domäne (Kimai, timeguardian [Store], M365 Shifts).

## Suite-Zusammenspiel (Cross-App-Vertraege, orgsuite-Navigation)

- **Provider:** `ScheduleConflictQueryListener` (Assistenzzuweisungen read-only als ScheduleConflict, Label „Assistenz“, Typ shift, providerAppId flzplaner) → flzcalendar blockiert überlappende Dienste; `IntegrationCapabilityQueryListener`; **eigene PublicApi V1** `AcuteShiftCatalogProvider`/`AcuteShiftTeam` → Consumer flz_akut (PlanerCatalogGateway: MISSING/INCOMPATIBLE/AVAILABLE/UNAVAILABLE, fail-closed) und flz_organization (PlanerTeamCatalogGateway/AssistantContext) (_planung-uebersicht.md §2).
- **Consumer flz_organization V1:** OrganizationSnapshotService (PlanerOrganizationGateway), AbsenceQueryEvent (Urlaubs-Hinweise von flzurlaub), ScheduleConflictQueryEvent (Kalender-Konflikte als Hinweise; PlanningHintService).
- **Consumer flzcalendar:** Konflikt-Hinweise (Dienste/Termine) read-only in Planungshinweisen.
- **Registry-Provider:** PersonalDataProvider, ProcessingMetadataProvider, PermissionProvider (flz_permission_matrix); kein RetentionProvider.
- **orgsuite-Navigation:** StandaloneNavigationListener (Order 81, „Assistenzplanung“), Vendor-Subklasse flz_shared 0.5.0 SuiteNavigation; orgsuite-Katalog order 81; Fallback eigener Eintrag wenn Suite-Menü inaktiv/fehlende App-ID (_planung-uebersicht.md §3).
- **Geplant:** Direktbuchung von Räumen aus dem Planer via flzrooms-Capabilities ROOM_AVAILABILITY_READ/ROOM_BOOKING_WRITE (noch kein Consumer).

## Unnoetige Komplexitaet (aus Inventar)

- 11 Tabellen für einen Monatsplan — inkl. unklarer `flz_planer_vacation_requests`-Tabelle (inventar „Unbekannt“).
- Doppelter Admin-Vollzugriffspfad (DPO **oder** EB) mit eigener Policy-Klasse — Governance-Komplexität (inventar).

## Reife & Marktattraktivitaet (1-5 mit Begruendung)

- **Reife: 3/5** — rc.3 mit Contract-Tests, Provider-Missing-Guards, DDEV-Smokes und NC-33–35-Breite, aber **kein Store-Release, nicht Production**, Staging-Abnahmen offen (inventar).
- **Marktattraktivitaet: 3/5** — Assistenzteam-Nische (Pflege: Vivendi/Connext enterprise [23–25], KMU: Aplano [14]); OSS-Lücke [§1c], aber starker inkludierter Plattform-Konkurrent (M365 Shifts [29]) und SaaS-Preise ab 0,50 €/MA [14].

## Empfehlung: vermarkten/priorisiert weiterentwickeln/zurueckstellen/aufgeben; Einzelprodukt/Bundle/Suite; Nextcloud-exklusiv ja/nein; Begruendung

- **Empfehlung: priorisiert weiterentwickeln** (rc → Store-RC → stabil), aber **nicht als Einzelprodukt vermarkten**, sondern als **Suite-Bestandteil** mit flzcalendar (bidirektionale Konflikte) und flzurlaub (Urlaubs-Hinweise) über orgsuite-Menü. **Nextcloud-exklusiv: ja** — die Cross-App-Event-Architektur ist ohne Nextcloud nicht abbildbar. Voraussetzung laut README: kompatibles flz_organization; PDF-Export + Benachrichtigungen vor Store-Stabil.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Inventar: `docs/market-analysis/inventar/flzplaner.md`, `inventar/_planung-uebersicht.md` (2026-12-06).
- `recherche/wettbewerber-planung.md`: [14/15] aplano.de/preise ; [16–18] dienstplan-apps.de, dienstplan-software-vergleich.de, drweb.de ; [19] beste-schichtplan-app.de (shyftplan ~700 €) ; [23–25] Connext Vivendi (connext.de, pflegesoftware-vergleich.com, ki-syndikat.de) ; [29/30] itta.net, learn.microsoft.com/frontline ; [31–35] Excel-Nachteile ; [88–92] M365-Preise Juli 2026 — 2026-12-06.
- `recherche/nextcloud-app-store-planung.md`: apps.json (dienstplan 1.0.1, dutycheck 0.3.16, shiftsnext 2.12.0 — alle 0,50/0 Bewertungen) — 2026-12-06.
