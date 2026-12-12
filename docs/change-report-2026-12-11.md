# Änderungsbericht 2026-12-11

Dokumentiert Entscheidungen und Umsetzungen vom 11. Dezember 2026.

## P5 DP-08: fachliche Betroffenenrechte-PDRs entschieden und aufgelöst (12 PRs, alle gemerged)

Simon hat am 11.12.2026 die verbleibenden fachlichen PDRs gruppenweise entschieden:

- **restriction (19 blocking):** einheitlicher Hold-Text — aktive Sperre (Hold)
  blockiert die Löschung und beschränkt die Nutzung auf den Sperrzweck; nur die
  autorisierte Datenschutzrolle setzt/hebt Sperren (konsistent zum bereits
  freigegebenen ADR-0004-/Retention-V2-Text).
- **erasure_or_anonymization (11 blocking + 1 non-blocking):** Standardwortlaut
  „Löschung nach Retention-Policy mit vorheriger Hold-Prüfung und Audit-Nachweis“.
- **international_transfers (7):** Deklaration „appseitig keine
  Drittlandübermittlung; externe Kanäle (E-Mail/IMAP/CalDAV) kundenlokal per AVV“.
- **article_15 (2, brtop):** strukturierte Felder, keine Freitext-Volltextsuche über
  Fremdinhalte (Drittpersonenschutz).
- **rectification (1, flz_permission_matrix Audit):** append-only analog ADR 0004.
- **nicht einschlägig (8 non-blocking):** kein Personenbezug (flz_organization
  holiday_calendar_cache, orgsuite suite_administration), kein Sperrgrund
  vorgesehen (flz_akut, flz_kapazitaet), Korrektur durch erneutes Speichern /
  Trennen (flzcalendar Präferenzen und externe Verbindungen).
- **bewusst offen bleiben (7 blocking, fachliche Kundenentscheidung):**
  recipients (4: brstunden payroll_pdf, brtop meeting_agenda / invitation_snapshot /
  document_generation) und retention (3: brtop council_legislature,
  flz_data_protection retention_execution_profile_configuration, flzbqplanung
  bq_run) bleiben `PRIVACY-DECISION-REQUIRED`.

**PRs (alle CI grün, gemerged):** brstunden #17, brtop #20, flz_akut #9,
flz_kapazitaet #9, flz_organization #8, flz_permission_matrix #18, flzbqplanung
#14, flzcalendar #41, flzplaner #25, flzrecruitment #23, flzurlaub #36, orgsuite
#26. Je App nur `resources/privacy-processing.json` geändert (minimaler Diff, eine
Zeile pro Auflösung).

**PDR-Bilanz workspace-weit: 146 → 99 Marker.** Verbleibend: 92 kundenlokale
(legal_basis 39, backup.relevance 47, business_owner 6) + 4 recipients + 3 retention.
`tests/check-privacy-architecture-contract.sh` exit 0; PHP-Tests aller 12 Apps lokal
grün; `scripts/check-full` exit 0. Feature-Branches nach Merge lokal und remote
gelöscht, 0 offene PRs.

## P5 DP-08, zweiter Teil: letzte 7 fachliche PDRs entschieden (4 PRs, alle gemerged auf main)

Simon hat am 11.12.2026 auch die verbleibenden blocking-PDRs entschieden:

- **recipients (4):** brstunden `payroll_pdf_generation` — PDF nur an betroffene
  Person / fachlich berechtigte BR-Rollen zum Download, nachgelagerte Weitergabe
  kundenlokal; brtop ×3 (meeting_agenda, invitation_snapshot, document_generation)
  — nur serverseitig berechtigte BR-Gremienrollen im geprüften App-Scope,
  Dokument-Shares nur per expliziter Nutzeraktion, externe Kanäle per AVV.
- **retention (3):** brtop `council_legislature_and_roster_management` — Ende der
  Amtsperiode + drei volle Kalenderjahre (analog Protokoll-Policy); flz_data_protection
  `retention_execution_profile_configuration` — P24M nach Supersession;
  flzbqplanung `bq_run_curriculum_and_schedule_management` — P3Y nach
  Durchlaufabschluss; jeweils delete mit Hold-Prüfung und Audit.

**PRs:** brstunden #18, brtop #21, flzbqplanung #15 (jeweils base main), flz_data_protection
#14 (base main; PR #13 war versehentlich auf den Repo-Default `flz-full-rebrand`
gegangen und wurde dort belassen — nur #14 bringt den Change nach main). Contract-Test
`ProcessingMetadataProviderContractTest` in flz_data_protection auf die neue
Profilrevisions-Policy aktualisiert. Alle CI grün, Branches gelöscht.

**PDR-Bilanz: 99 → 92 Marker, davon 0 fachliche.** Verbleibend sind ausschließlich
kundenlokale PDRs (legal_basis 39, backup.relevance 47, business_owner 6), die laut
DP-08-Gate sichtbar bleiben. `check-privacy-architecture-contract.sh` exit 0,
`scripts/check-full` exit 0, 0 offene PRs.

## Repo-Governance: Default-Branch von nextcloud-flz-data-protection korrigiert

Am 11.12.2026 wurde festgestellt, dass `Filzmann/nextcloud-flz-data-protection` als
Default-Branch `flz-full-rebrand` hatte (PR #13 ging dadurch versehentlich dorthin).
Simon hat die Korrektur freigegeben: Default-Branch ist jetzt `main` (verifiziert via
API). `flz-full-rebrand` bleibt als Branch erhalten (5 Commits: 4 Harness-/Staging-
Automation + Merge von PR #13). Alle übrigen 21 Workspace-Repos haben bereits
Default `main` (geprüft).

## Repo-Governance: „Protect main“-Ruleset workspace-weit vereinheitlicht

Bei der Prüfung stellte sich heraus, dass der Schutz workspace-weit über GitHub-
Rulesets läuft (die Legacy-API `/branches/main/protection` liefert überall 404 —
kein Befund). Simon hat die Vereinheitlichung freigegeben: 12 Repos (inkl. Parent
und `nextcloud-flz-data-protection`, Ruleset 24710374) hatten bereits das aktive
Ruleset „Protect main“ auf `refs/heads/main`; 9 Repos hatten keines. Angelegt am
11.12.2026 (identisch zu brtop: deletion, non_fast_forward, pull_request mit
merge/squash/rebase, required_status_checks strikt):

- Mit allen 4 Regeln inkl. required_status_checks (PHP 8.3, PHP 8.5, JavaScript,
  GitGuardian Security Checks): nextcloud-flz-organization 29258412,
  nextcloud-flzbqplanung 29258413, nextcloud-flz-akut 29258415,
  nextcloud-flz_kapazitaet 29258418, nextcloud-flz_dpa 29258419,
  nextcloud-flz_prognose 29258420, nextcloud-flz_berichte 29258422.
- Ohne required_status_checks (diese Repos haben keine CI-Jobs): nextcloud-flz-shared
  29258423, flz-full-suite 29258424 — dort greifen deletion/non_fast_forward/pull_request.
- filzmann-ai-harness und filzmann-ai-evidence bleiben bewusst ohne Ruleset
  (Tool-/Evidence-Repos, nicht für main freigegeben).

Verifiziert: `rules/branches/main` liefert jetzt in allen 22 registrierten Repos
mindestens deletion, non_fast_forward und pull_request.

## DP-09 weiter ausgebaut (PRs #15, #16 in flz_data_protection + Doku #17, alles gemerged auf main)

- **V2-Löschpfad für die app-eigenen Revisionshistorien implementiert** (PR #15, TDD
  RED→GREEN): `RetentionRevisionHistoryExecutionProvider` mit den Policies
  `retention_execution_activation_revision_delete` und
  `retention_execution_profile_revision_delete` (P24M nach Supersession; aktive
  neueste Revision nie Kandidat; Holds blockieren; Execution-Tokens; guarded +
  transaktionales Delete). Repositories um `supersededBefore/supersededAtOf/
  findRevisionForUpdate/deleteIfSuperseded` erweitert; Provider in `Application`
  registriert und in den empfohlenen Aktivierungs-Policies verankert.
- **DB-Matrix-Smoke (freigegeben Simon 11.12.2026, DDEV nextcloud-dev, NC 35.0.3.2):**
  V2-Retention-Smoke inkl. Restore-Quarantäne grün auf **MariaDB 10.11** (Baseline),
  **PostgreSQL 16.15** und **SQLite3**. Evidence unter `build/v2-retention-pgsql-20261211/`
  und `build/v2-retention-sqlite-20261211/`. Dabei echter Befund: `FOR UPDATE` ist auf
  SQLite nicht unterstützt und brach die Execute-Transaktion → Fix PR #16
  (`lockForUpdate()` plattformbewusst, SqlitePlatform ausgenommen). DDEV-Projekt
  anschließend per Snapshot (`v2-mariadb-baseline-20261211`) auf MariaDB
  zurückgesetzt und Smoke erneut grün.
- **FR-02 Event-Verträge flz_organization** (freigegeben Simon 11.12.2026):
  `tests/organization-provider-v1-contract.php` erweitert um die event-basierten
  V1-Verträge (AbsenceQuery/Discovery, ScheduleConflict, IntegrationCapability):
  Validierung, Filterung, fail-closed leere Ergebnisse ohne Listener bei den
  Consumern (flzurlaub `IntegrationCapabilityGateway`, flzcalendar `AbsenceService`)
  plus Positivfall mit aktivem Listener.

- **FR-02 Kapazitäts-Event-Vertrag** (flz_kapazitaet → flz_akut): neuer Parent-
  Contract-Test `tests/capacity-event-v1-contract.php` (fail-closed ohne Listener inkl.
  Throwable-Abfang, Event-/Intervall-Validierung, Positivfall mit Listener), in
  `scripts/check-apps` verankert; Inventar `docs/public-v1-contract-inventory.md`
  aktualisiert. `check-full` exit 0.

- **FR-02 Suite-Katalog-Vertrag** (orgsuite): neuer Parent-Contract-Test
  `tests/suite-catalog-v1-contract.php` gegen den echten Produktkatalog — Zielform
  app/route/label, Dedup nach app, unbekannte Suite leer, Aktivierungsprüfung
  fail-closed (Suite erst verfügbar bei installiertem Ziel); in `check-apps`
  verankert. `check-full` exit 0.

Store-Uploads/Releases bleiben weiter zurückgehalten (Workflow-Hinweis 09.12.2026).

- **ZM-03 Minimal-Pilot (freigegebenes Konzept) umgesetzt — flzplaner + flz_prognose + Parent:**
  - flzplaner PR #26: neuer öffentlicher read-only V1-Vertrag `PlannedShiftQueryEvent` +
    `PlannedShiftSummary` (Team, Monat, Soll-Slotzahl — reine Aggregation, contractVersion 1.0),
    Listener aggregiert über `distinctTeamCodes`/`countEnabledSlots`, fail-closed ohne Listener.
  - flz_prognose PR #6: `GET /api/prognose?from&to` mit serverseitiger Planungsrollen-Prüfung
    (EB-Gruppe aus flz_organization, 403 ohne Rolle), `HeadcountForecastService`
    (Soll via PlannedShiftQueryEvent, Ist via CapacityQueryEvent als eindeutige UID-Tage,
    k>=5-Unterdrückung, keine Persistenz, keine Individualdaten), UI mit Aggregat-Tabelle,
    `resources/privacy-processing.json` (`headcount_forecast_aggregate`) + registrierter
    `ProcessingMetadataProvider`; PDRs kundenlokal: legal_basis, recipients, business_owner
    (PDR gesamt 92 → 95). PersonalDataProvider/PermissionProvider bleiben begründet nicht
    anwendbar (keine eigene Persistenz/Fachrechte).
  - Parent: Contract-Test `tests/planned-shift-event-v1-contract.php` in `check-apps`
    verankert, Inventar `docs/public-v1-contract-inventory.md` um die neue Zeile ergänzt.

- **FR-02 Holiday-Calendar-/Calendar-Context-V1 (Cache-Status bestätigt):** neuer Parent-
  Contract-Test `tests/holiday-calendar-context-v1-contract.php` in `check-apps` verankert:
  Snapshot-Validierung (Cachestatus fresh/current/stale/unavailable, Feiertagsdaten,
  contractVersion 1.0), `isUsable()`-Regel (stale verwendbar, unavailable nicht),
  Consumer fail-closed (flzurlaub `OrganizationHolidayCalendarService` ohne Provider/App
  → null) plus Quelltext-Garant, dass beide Consumer isUsable + Vertragsversion prüfen.
  Inventar-Zeilen aktualisiert. Befund: `VacationAuthorizationSnapshot`/`BrMembershipSnapshot`
  existieren nicht als eigene V1-Klassen — die Querverbindungen laufen über die bereits
  contract-getesteten flz_organization-Events bzw. app-lokale Settings; Inventar bleibt
  aspirativ, keine technische Änderung.
- **Verbindliche UI-Regel „Gruppenzuweisung als Combobox“ (ab 12.12.2026, Freigabe Simon):**
  Adminbereiche, in denen Nextcloud-Gruppen Funktionsgruppen zugewiesen werden, sind immer
  als Combobox/Gruppensuche (`<select>` mit serverseitig via `IGroupManager` befüllten Optionen)
  gestaltet, nie als Freitext; serverseitige `groupExists`-Prüfung bleibt maßgeblich, fehlende
  gespeicherte Gruppen bleiben als deaktivierte Option sichtbar. Präfix-Felder (z. B.
  `teamGroupPrefix`) sind ausgenommen. Regel in `docs/architecture.md` (UI und Accessibility)
  verankert und durch Workspace-Scan in `tests/check-ui-consistency-contract.sh` erzwungen
  (mehrzeilige Input-Tags, Negativtest geprüft).
  Umsetzung: brstunden PR #19 (BR-Rollen-Gruppen), brsprechstundenbuch PR #23 (Gremiendaten-Gruppe),
  flz_kapazitaet PR #10 (Büro-Gruppen als select multiple), flz_organization PR #9
  (Organisations-Rollen-Gruppen). Feldnamen/APIs unverändert; lokale Suiten grün.

 f1fef5c (docs(ui): Gruppenzuweisungen in Adminbereichen verbindlich als Combobox/Gruppensuche)
