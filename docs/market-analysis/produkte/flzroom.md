# Produktanalyse: flzroom (App-ID: flzrooms — Filzmann Rooms)

Analyse-Datum: 2026-12-06 (UTC). Quellen: `inventar/flzroom.md`, `inventar/_planung-uebersicht.md`, `recherche/wettbewerber-planung.md` (Nr. 14–106), `recherche/nextcloud-app-store-planung.md`. Markierungen beibehalten.

## Steckbrief (aus inventar/flzroom.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | **`flzrooms`** (Repo-Ordner `flzroom`) / „Filzmann Rooms" | info.xml; workspace-repositories.tsv |
| Version / Commit | 0.13.4 / `d4c3a15` (2026-12-05, sauber) | inventar |
| Status / Store | **Production im offiziellen NC App Store** — ADR 0005 nennt flzrooms; 0.13.1 (2026-11-30) store-stabil signiert, 0.13.2 Patch; 0.13.4-Rollout [UNBEKANNT] | ADR 0005; CHANGELOG; docs/store-*-evidence.md, standalone-manifest.md |
| Lizenz | AGPL | info.xml |
| NC-Support / PHP | NC 33–35, PHP ≥ 8.3 | info.xml |
| LOC | PHP 4.385 (58 Dateien) / JS 2.005 | inventar |
| Tabellen | 6 flz_room_* (rooms, bookings, booking_audit, notify_queue, retention_holds, admin_access) + 4 Migrationen | inventar |
| Tests | 88 Dateien / 47 *Test.php | inventar |
| Deps | **keine harten** — „alleinstehend lauffähig“, Store-Installation ohne Begleit-Apps; optional fail-closed: flz_organization (Snapshot, Feiertage, Kalenderkontext, Capability-Events), flz_data_protection (Privacy + RiskScope), flz_permission_matrix, orgsuite; gebündelt flz_shared (Browser 0.4.0) | inventar |
| PublicApi V1 | **Provider** `IntegrationCapabilityQueryListener` provides ROOM_AVAILABILITY_READ + ROOM_BOOKING_WRITE (**noch kein Consumer** im Workspace — Direktbuchung aus flzcalendar/flzplaner geplant); Consumer flz_organization V1, flz_data_protection V1 (ScopeAuthorizationQueryEvent); Registry: PersonalData + ProcessingMetadata + Retention (V1 REVIEW) + **RetentionExecution V2** + PermissionProvider | inventar; _planung-uebersicht.md §2 |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Monatliche, zeitlich ausgerichtete **Raumbelegung mit kollisionsfreien Buchungen** (Datum, Uhrzeit, Zweck, Titel) + Raumverwaltung (inventar; README Abs. 1).
- **Zielgruppe:** Organisationen auf Nextcloud — Sekretariat, Büroleitungen, alle Buchenden; Sekundär: Gremien (BR-Sitzungsräume).
- **Kernproblem:** Plattform-Features sind stark und **inklusive**: Exchange-Raumpostfächer ohne Zusatzlizenz [79/80], Google-Workspace-Ressourcen in jedem kostenpflichtigen Tarif [84/85], **Microsoft Places Raumbuchung (Core) seit 1.4.2026 in jedem M365-Plan** [81–83]; SaaS (Flexopus Hetzner-DE 1,59 €/Asset [62–65], deskbird EU 2,50–3,50 €/User [59–61], Envoy/Robin US) [59–70]; OSS (MRBS GPL aktiv 1.12.2 [73/74], LibreBooking [75/76], Cal.com AGPL [77/78]); NC-Store: `calendar_resource_management` (Groupware-Team, 0,50/5 Bewertungen) + `roomvox` (0,50/0) [Store B].

## Implementierter Kernumfang (kurz, mit Nachweis)

- Monatsmatrix `GET /api/month/{month}`; CRUD `/api/bookings` mit **Kollisions-Exception** (BookingConflictException, BookingService); CRUD `/api/rooms` (RoomService); Admin-Abschnitt „Filzmann Rooms“.
- Admin-Dashboard-Layout pro Konto (`IUserConfig admin_dashboard_layout`; Cleanup bei Konto-Löschung/Deinstallation; `/api/admin/layout`).
- Feiertage + Kalenderkontext über flz_organization V1 (OrganizationHolidayCalendarService, OrganizationCalendarContextService); ohne Provider: keine Feiertage, UTC.
- **Begründeter Fremdeingriff in fremde Buchungen** (Sekretariat, (stv.) BL/PDL/GF): nur mit Begründung 10–500 Zeichen **und** aktiver neutraler RiskScope-Freigabe aus flz_data_protection (`flzrooms.secretariat_foreign_booking_intervention`; lokal `configuration_missing` — keine echte DPO-Freigabe [UNBEKANNT]); atomare Speicherung von Mutation + minimiertem Audit + Benachrichtigungsqueue (Retries 5 min/1 h/24 h; Success sofort gelöscht, dauerhaft fehlgeschlagen nach 30 Tagen; InterventionNotificationJob + native NC-Benachrichtigung) (SecretariatBookingInterventionService; CHANGELOG 0.13.3).
- **Retention:** Default 1 Jahr ab Buchungsende, Adminfreigabe-Historie 6 Monate; RetentionProvider (REVIEW-only) **und RetentionExecutionProvider V2** (löscht nach Aktivierung im Datenschutz-Center in app-eigener Transaktion; isolierte NC-34/PostgreSQL-16-Abnahme dokumentiert); Retention-Policy/Holds-Routen.
- **Temporärer Admin-Vollzugriff** ≤ 24 h nur durch Gruppe `Datenschutzbeauftragte` (nativer Admin allein genügt nicht; `flz_room_admin_access`).
- **DPO-Rechtezuordnung pro Einzelrecht** (ROOM_READ, BOOKING_MANAGE_OWN, BOOKING_TITLE_READ, BOOKING_INTERVENE_FOREIGN, booking.manage-all, ROOM_MANAGE u. a.; RoomPermissionPolicyService, PermissionSettingsController).
- **Standalone-Fallback** ohne flz_organization: native App-Gruppen gewähren ROOM_READ + BOOKING_MANAGE_OWN + BOOKING_TITLE_READ; Fremdeingriff/Rechtematrix/Retention/Admin-Vollzugriff fail-closed (RoomAccessService, umgesetzt 29.11.2026).
- Demo-Pack synthetisch für native Admins.
- **Getestet:** 47 PHP-Tests (Routen, Provider-Guards, StandaloneNavigation a–g, isolierte NC-34-SQLite/PostgreSQL-Abnahmen). **Freigegeben:** 0.13.1 store-stabil … 0.13.4. **Geplant (ROADMAP):** optionale **Direktbuchungen aus flzcalendar/flzplaner** via ROOM_AVAILABILITY_READ/ROOM_BOOKING_WRITE (Auslöser, Zielraum, Besitzer*in noch zu klären); späterer In-App-Anfrageworkflow für Änderungswünsche fremder Buchungen (nur bei Bedarf).

## Funktionsvergleichsmatrix

Eigen-Spalte nur aus inventar/flzroom.md.

| Feature/Kriterium | flzroom/flzrooms (eigen) | calendar_resource_management / roomvox (NC-Store) [Store B] | MRBS / LibreBooking (OSS) [73–76] | Exchange-Raumpostfächer / Google-Ressourcen / M365 Places [79–85] |
| --- | --- | --- | --- | --- |
| Fachlicher Umfang: kollisionsfreie Raumbuchung + Raumverwaltung | ja — Monatsmatrix, Kollisions-Exception, Raum-CRUD (inventar) | ja — Ressourcen (Räume/Gebäude/Fahrzeuge) mit NC Calendar [Store B1]; roomvox: Raum als Kalendereinladung + RBAC [B2] | ja — MRBS Multi-Site, aktiv gepflegt (1.12.2, 5/2026) [73/74] | ja — Raumpostfächer inkl. Exchange Online [79/80]; Google-Ressourcen inkl. [84/85]; Places Core inkl. seit 4/2026 [81–83] |
| Bedienbarkeit/Einrichtung | ja — Store-App, Admin-Abschnitt, Dashboard-Layout, Standalone (inventar) | teil — calendar_resource_management NC≥34, 5 Bewertungen [Store B1] | teil — Self-Hosting/Setup | ja — im vorhandenen Abo |
| Rollen/Berechtigungen | ja — DPO-Rechtezuordnung pro Einzelrecht, Standalone-App-Gruppen, AS/ASN ausgeschlossen (inventar) | ja — roomvox RBAC Viewer/Booker/Manager [B2] | ja — Rechte konfigurierbar [73] | ja — Auto-Accept/Manager-Genehmigung [79/85] |
| Datenschutz/Datenhoheit | ja — On-Prem NC; Audit + RiskScope-gesteuerter Fremdeingriff; Retention V1+V2 (inventar) | ja — On-Prem NC (AGPL) [Store] | ja — Self-Hosted OSS (GPL) | nein — US-Cloud (Exchange/Google) bzw. M365-Cloud [BR-Q25] |
| Integrationen/Schnittstellen | ja — ROOM_AVAILABILITY_READ/ROOM_BOOKING_WRITE Capabilities (noch kein Consumer), flz_organization (Feiertage/Kalenderkontext), flz_data_protection (RiskScope), orgsuite (inventar) | ja — NC Calendar Kern-App [B1] | nein — kein NC-Ökosystem | ja — Outlook/Teams/Places nativ [79–83] |
| Automatisierung/Dokumenterzeugung | ja — Kollisionsprüfung, Benachrichtigungsqueue mit Retries, Retention-Execution V2 (inventar) | unbekannt | teil — Auto-Accept konfigurierbar [73] | ja — Auto-Accept, Places Auto-Release bei Nichterscheinen [81] |
| Portabilität/Export | **nein — kein Import/Export** (inventar §6) | unbekannt | ja — Multi-Site, DB-basiert [73] | nein — plattformgebunden |
| Betrieb/Wartung | ja — Production/Store signiert, ADR 0005, isolierte Runtime-Abnahmen (inventar) | ja — NC-Store | teil — Self-Hosting | ja — Plattform-Betrieb |
| Preismodell | ja — AGPL, 0 €, Self-Hosting | ja — AGPL, 0 € [Store] | ja — GPL, 0 € [73–76] | „inkl.“ im M365-/Workspace-Abo (6,80–21,10 €/Nutzer Google [86/87]; M365-Pläne [88–92]) vs. SaaS Flexopus 1,59 €/Asset [62] |

## Was machen Wettbewerber besser — und was schlechter?

- **Exchange/Google/Places [79–85] besser:** ohne Zusatzkosten im bestehenden Abo, Auto-Accept, Places Auto-Release, tiefe Office-Integration. **Schlechter:** Cloud-Abhängigkeit (US-Server-Risiko nach BAG [BR-Q25]), keine Datenhoheit, Places-Premium/Analytics kostenpflichtig [81–83], M365-Preiserhöhung 7/2026 [88–92].
- **MRBS/LibreBooking [73–76] besser:** reifes OSS (MRBS 1.12.2 aktiv), Multi-Site, kostenlos, eigene DB. **Schlechter:** kein NC-Ökosystem, kein org-basiertes Rechtemodell, kein Governance/Audit wie flzrooms.
- **calendar_resource_management/roomvox [Store B] besser:** direkt in NC Calendar integriert (ressourcenbasierte Terminbuchung), kostenlos AGPL. **Schlechter:** geringe Verbreitung (max 5 Bewertungen), roomvox 0 Bewertungen, kein dokumentierter Fremdeingriff-Audit/Retention-Stack.
- **Flexopus/deskbird [59–65] besser:** DE/EU-Hosting (Hetzner, SOC 2), Desk-Sharing/Analytics, 1,59–3,50 €/User. **Schlechter:** SaaS-Abo, Hybrid-Work-Fokus (Desk Booking) statt reiner Raumbuchung, AVV nötig.

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

1. **Begründeter, auditierter Sekretariats-Fremdeingriff mit neutralem RiskScope + Benachrichtigungsqueue** (Begründung 10–500 Zeichen + aktive DPO-Freigabe, atomares Audit, Retries) — im recherchierten Wettbewerb nicht belegt (inventar; CHANGELOG 0.13.3).
2. **Retention V1 (REVIEW) + V2 (löschend)** mit app-eigener Transaktion und isolierter NC-34/PostgreSQL-16-Abnahme — einziger im NC-Store mit RetentionExecutionProvider V2 (inventar).
3. **DPO-Rechtezuordnung pro Einzelrecht** inkl. BOOKING_TITLE_READ (freie Titel nur für berechtigte Rollen) (RoomPermissionPolicyService).
4. **Vollständig standalone Production** (keine Begleit-Apps nötig) bei fail-closed optionalen Verträgen (standalone-manifest.md; ADR 0005).
5. **Kollisionsfreie Buchung** als Kernversprechen mit serverseitiger Exception (BookingConflictException).

## Was ist laengst Marktstandard (kein USP)?

- Kollisionsfreie Raumbuchung + Raumverwaltung + Feiertagsanzeige — Standard bei MRBS, Exchange, Places, calendar_resource_management [73, 79–85, Store B].
- Genehmigungs-Workflow/Auto-Accept — Standard [79/85, Store B2].
- AGPL/0 € im NC-Store — Standard.
- „In Plattform inkl.“ (Exchange/Google/Places) — seit 4/2026 starkes Gratis-Argument [81–85].

## Relevante fehlende Funktionen

- **RiskScope `flzrooms.secretariat_foreign_booking_intervention` lokal `configuration_missing`** — keine echte DPO-Freigabe, Fremdeingriff damit de facto inaktiv (ROADMAP; [UNBEKANNT] ob in flz_data_protection konfiguriert).
- **Direktbuchung aus flzcalendar/flzplaner** erst geplant — ROOM_*-Capabilities haben noch keinen Consumer (_planung-uebersicht.md §1).
- Kein Import/Export (inventar §6); Backup/Restore des Layout-Werts offen (ROADMAP).
- Store-Rollout 0.13.4 [UNBEKANNT].

## Was bewusst NICHT entwickeln werden sollte (mit Grund)

- **Desk-Sharing/Hybrid-Work-Buchung + Analytics** — deskbird/Flexopus/M365 Places (Core seit 4/2026 inkl., Premium ~2 $/Desk) [59–65, 81–83]; andere Domäne, eigener Markt (Desk-Booking-Markt Fremdschätzung [100]).
- **Check-in/No-Show-Automatisierung** — Places Auto-Release [81]; nicht Kern.
- **Bezahl-/Ticket-Buchung** (BookingCheck [Store B5]) — kommerzielle Nische.
- **Fahrzeug-/Fuhrparkbuchung** — NextFleet [Store B6]; nur bei Bedarf.

## Suite-Zusammenspiel (Cross-App-Vertraege, orgsuite-Navigation)

- **Provider (geplant, noch ohne Consumer):** IntegrationCapabilityQueryListener provides ROOM_AVAILABILITY_READ + ROOM_BOOKING_WRITE — geplante Direktbuchung aus flzcalendar/flzplaner (ROADMAP; _planung-uebersicht.md §1/§2).
- **Consumer flz_organization V1:** OrganizationSnapshot (Rollen), HolidayCalendarProvider (Feiertage), CalendarContextProvider (Kalenderkontext), IntegrationCapabilityQueryEvent, Contract — fail-closed; Standalone-Fallback über native App-Gruppen (inventar).
- **Consumer flz_data_protection V1:** ScopeAuthorizationQueryEvent (RiskScope für Sekretariats-Fremdeingriff) + 4 Registry-Provider (PersonalData, ProcessingMetadata, Retention V1 REVIEW, **RetentionExecution V2**, PermissionProvider) (Application.php).
- **orgsuite-Navigation:** StandaloneNavigationListener (Order 83, „Räume“, App-ID `flzrooms`), flz_shared-Subklasse; orgsuite-Katalog `flz-product-catalog.json` order 83; Fallback eigener Eintrag bei inaktivem Suite-Menü (_planung-uebersicht.md §3).
- **Konflikt-Events:** flzurlaub feuert ScheduleConflictQueryEvent gegen flzcalendar-Dienste (VacationService.php:163) — Räume sind in dieser Kette nicht beteiligt.

## Unnoetige Komplexitaet (aus Inventar)

- 6 Tabellen + Audit + Notify-Queue + Retention-Holds + Intervention-Stack für eine Raumbuchung — Governance-Tiefe (Fremdeingriff) ist bewusst, aber aufwendig (inventar).
- RiskScope-Abhängigkeit macht Kernfeature (Fremdeingriff) lokal inaktiv (`configuration_missing`) — bis zur DPO-Konfiguration tote Komplexität.

## Reife & Marktattraktivitaet (1-5 mit Begruendung)

- **Reife: 5/5** — Production/Store seit 2026-11-30, signiert, ADR 0005, 47 PHP-Tests, dokumentierte isolierte Runtime-Abnahmen (Fremdeingriff, Retention), Standalone-Manifest (inventar).
- **Marktattraktivitaet: 3/5** — Raumbuchung ist commodity: Exchange/Google/Places inklusive [79–85], OSS MRBS reif [73], NC-Store-Konkurrenz schwach verbreitet (max 5 Bewertungen [Store B]) — Platz für NC-native Governance-Lösung, aber Plattform-Features sind starker Gratis-Konkurrent; SaaS-Markt wächst (Fremdschätzungen [100–102]).

## Empfehlung: vermarkten/priorisiert weiterentwickeln/zurueckstellen/aufgeben; Einzelprodukt/Bundle/Suite; Nextcloud-exklusiv ja/nein; Begruendung

- **Empfehlung: vermarkten als NC-exklusive Governance-Raumbuchung** (Fremdeingriff-Audit, Retention V2, DPO-Rechte). **Einzelprodukt: ja** (standalone Production); **Suite: ja** — ROOM_*-Capabilities für Direktbuchung aus flzcalendar/flzplaner als nächstes umsetzen (Consumer bauen). **Nextcloud-exklusiv: ja** — On-Prem-Datenhoheit vs. Exchange/Google/Places [BR-Q25].
- Blocker klären: RiskScope in flz_data_protection konfigurieren (sonst Fremdeingriff inaktiv); Direktbuchung aus Kalender/Planer; ggf. Export.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Inventar: `docs/market-analysis/inventar/flzroom.md`, `inventar/_planung-uebersicht.md` (2026-12-06).
- `recherche/wettbewerber-planung.md`: [59–61] deskbird.com Preise/EU-Infrastruktur+SOC2 ; [62–65] flexopus.com (1,59 €/Asset, Hetzner-DE, AVV, ISO 27001) + OMR ; [66–70] Skedda/Envoy/Robin/Guideflow/Officely Vergleiche ; [73/74] MRBS sourceforge + opencals.com (1.12.2, 26.5.2026, GPL) ; [75/76] LibreBooking GitHub (GPL-3.0) ; [77/78] Cal.com (AGPL, self-hosted) ; [79/80] learn.microsoft.com Raumpostfächer inkl. Exchange Online ; [81–83] Microsoft Places Lizenzumstellung 1.4.2026 (learn.microsoft.com, meetingroom365.com, hybridhero.com) ; [84/85] Google Workspace Ressourcen inkl. (knowledge.workspace.google.com, theroomdisplay.com) ; [86/87] Google Workspace Preise DE 6,80/13,60/21,10 € (seibert.group u. a.) ; [88–92] M365-Preise Juli 2026 ; [100–102] Marktgrößen Desk-/Room-Booking (Research and Markets, SkyQuest — Fremdschätzungen) — 2026-12-06.
- `recherche/nextcloud-app-store-planung.md`: apps.json (calendar_resource_management 1.1.0, 0,50/5; roomvox 1.6.2, 0,50/0; appointments 2.9.0; quickbook; bookingcheck; nextfleet) — 2026-12-06.
