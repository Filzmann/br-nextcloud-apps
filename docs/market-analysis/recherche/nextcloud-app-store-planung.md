# Nextcloud App Store — Wettbewerber-Angebot in den Kategorien Dienstplanung/Schichtplanung, Urlaubsverwaltung/Abwesenheit, Raum-/Ressourcenbuchung

**Recherche-Datum (Abruf):** 2026-12-06 (UTC)
**Quelle:** Offizielle Nextcloud App Store API v1, `https://apps.nextcloud.com/api/v1/apps.json` (liefert 15,4 MB JSON, 1.050 App-Datensätze; Redirect auf `garm2.nextcloud.com`), plus Kategorie-Endpoint `https://apps.nextcloud.com/api/v1/categories.json`. Rohdaten siehe `nc-app-store-api-rohdaten-2026-12-06.json` in diesem Ordner.
**Store-Seiten-Schema:** `https://apps.nextcloud.com/apps/<app-id>`

## Methode & Evidenzgrade

- Keyword-Scan (en/de: name, summary, description) über alle 1.050 Apps nach den Stichworten vacation/leave/urlaub/abwesenheit/sick, room/resource/booking/reservation/raum/buchung, shift/roster/dienstplan/schicht/scheduling u. a.; danach manuelle Kuratierung.
- **Wichtig:** Die API v1 exponiert **keine Download-/Installationszahlen** (Feld existiert nicht im Datensatz, Stand 2026-12-06) → Download-basierte Relevanzindikatoren sind über die API **nicht öffentlich** ("unbekannt"). Als Relevanzindikatoren dienen hier: `ratingNumOverall` (Anzahl Bewertungen), `ratingOverall` (Ø 0–1), `isFeatured`, Anzahl Releases, Datum des letzten Releases, Kategorie-Platzierung.
- Alle Angaben zu Apps stammen aus dem API-Datensatz (Feldnamen in Klammern); Funktionsbeschreibungen sind **Herstellerangaben** aus dem Store (translations.en/de), gekürzt.
- Eigene Apps des analysierten Workspaces sind ebenfalls im Store gelistet, werden hier aber als **Eigenentwicklung** geführt, nicht als Wettbewerber (siehe letzter Abschnitt). App-IDs wurden zur Vertraulichkeit aus diesem Recherche-Dokument entfernt.

## Übersicht: App-Store-Ökosystem (API, 2026-12-06)

- 1.050 App-Datensätze in `apps.json`; 16 Kategorien: ai, customization, dashboard, files, games, integration, monitoring, multimedia, office, organization, search, security, social, tools, workflow.
- Relevante Kategorien für diese Recherche: **organization**, **office**, **tools**, **dashboard**.
- Beliebteste Apps der Kategorien organization/office (nach `ratingNumOverall`): calendar 0,94/75 (featured), mail 0,53/86, deck 0,83/51, contacts 0,63/50, tasks 0,82/40, cospend 1,00/17, appointments 0,94/9, tables 0,61/9, forms 0,92/13. (Quelle: apps.json, 2026-12-06)
- Nextcloud selbst: "running on over 500,000 servers" (Herstellerangabe, nextcloud.com/blog, Nextcloud Hub 26 Winter) und ISV-Partnerprogramm vom 2.7.2026 mit Ziel "Anzahl der Apps verzehnfachen" (nextcloud.com/press) — Ökosystem wächst.

---

## A. Urlaubsverwaltung / Abwesenheitsmanagement / Zeiterfassung (Nextcloud-Apps)

| App-ID | Name | Letzter stabiler Release (Lizenz, NC-Versionen, Datum) | Bewertung (Ø/Anzahl) | Featured | Autor | Store-Seite |
|---|---|---|---|---|---|---|
| `absence` | Absence | 1.0.0-beta.11 (AGPL-3.0-or-later, NC ≥34 <37, 2026-12-04; erst 1 Release) | 0,50/0 | nein | Frank Karlitschek | https://apps.nextcloud.com/apps/absence |
| `pto` | PTO Tracker | 1.1.0 (MIT, NC ≥32 <34, 2026-03-26; 3 Releases) | 0,50/0 | nein | JCR Labs | https://apps.nextcloud.com/apps/pto |
| `empleados` | Empleados | 2.5.22 (AGPL-3.0-or-later, NC ≥27 <35, 2026-08-11) | 0,50/0 | nein | Luis Angel Alvarado Hernandez | https://apps.nextcloud.com/apps/empleados |
| `arbeitszeitcheck` | WorkTimeCheck | 1.13.1 (AGPL-3.0-or-later, NC ≥32 <36) | 0,50/0 | nein | Software by Design GbR | https://apps.nextcloud.com/apps/arbeitszeitcheck |
| `worktime` | WorkTime | 0.28.0 (AGPL-3.0-or-later, NC ≥33 <36) | 0,50/0 | nein | Axel Deffner | https://apps.nextcloud.com/apps/worktime |
| `zeitwerk` | Zeitwerk (Fork von WorkTime) | 0.21.0 (AGPL-3.0-or-later, NC ≥32 <35) | 0,50/0 | nein | Ahmad Gilbeau-Hammoud | https://apps.nextcloud.com/apps/zeitwerk |
| `timeguardian` | TimeGuardian | 0.3.0 (AGPL, NC ≥31 <36) | 0,50/0 | nein | TimeGuardian contributors | https://apps.nextcloud.com/apps/timeguardian |
| `attendance` | Attendance (Anwesenheit) | 1.61.0 (AGPL-3.0-or-later, NC ≥32 <36; 7 Releases) | 0,50/0 | nein | Florian Ludwig | https://apps.nextcloud.com/apps/attendance |
| `timesheet` | Timesheet | 1.4.8 (AGPL-3.0-or-later, NC ≥30 <35) | 0,50/0 | nein | David Gun | https://apps.nextcloud.com/apps/timesheet |
| `timesister` | TimeSister | 0.52.0 (AGPL-3.0-or-later, NC ≥33 <36) | 0,50/0 | nein | B/IAS Basel | https://apps.nextcloud.com/apps/timesister |
| `worktimepunch` | WorkTimePunch | 1.1.6 (AGPL-3.0-only, NC ≥32 <35) | 0,50/0 | nein | Mark Letford | https://apps.nextcloud.com/apps/worktimepunch |
| `done` | Done | 1.11.0 (MIT, NC ≥28 <36) | 0,50/0 | nein | The Done | https://apps.nextcloud.com/apps/done |

### A1. `absence` — Absence (Urlaub & Krankmeldung, Self-Service)
- **Anbieter/Autor:** Frank Karlitschek; Website https://github.com/nextcloud/absence (Quelle: apps.json)
- **Funktionsumfang (Herstellerangabe):** Self-Service Leave-Management: Antrag auf Urlaub/Krank/unbezahlt/sonstige selbst definierte Leave-Typen; Genehmigung durch Line Manager (LDAP/AD-`manager`-Attribut) oder HR-Gruppe; unternehmensweite Übersicht mit Statistiken und Exporten; Salden (Anspruch/verbraucht/pending/rest, Übertrag); Arbeits日-Zählung vorbefüllt aus Verfügbarkeit + Feiertagen des Landes; **keine Per-Seat-Lizenz**, Daten bleiben auf eigenem Server. (Quelle: apps.json `translations.en.description`)
- **Status:** Beta (1.0.0-beta.11), erst 1 Release, 0 Bewertungen → **geringe Marktreife/Relevanz** (Quelle: apps.json `releases`, `ratingNumOverall`)
- **Lizenz:** AGPL-3.0-or-later; **Hosting:** On-Prem in eigener Nextcloud (Self-Hosted-OSS)
- **Zielgruppe:** Firmen, die Urlaub/Krankheit DSGVO-konform selbst hosten wollen.

### A2. `pto` — PTO Tracker
- **Anbieter:** JCR Labs; keine Website hinterlegt (Quelle: apps.json)
- **Funktionen (Herstellerangabe):** PTO-Tracking mit flexiblen Richtlinien (unlimited/accrual/fixed), Antrags- und Genehmigungsworkflow, Benachrichtigungen, automatische Kalender-Einträge bei Genehmigung, Admin-UI für Policy-Zuweisung, Genehmigungs-Historie, mehrere Leave-Typen (Urlaub/Krank/persönlich), Stornierung vor Genehmigung. (apps.json)
- **Release:** 1.1.0, MIT, NC ≥32 <34 (2026-03-26); NC 34+ **nicht** unterstützt (letzte Version nur bis NC 33) → Kompatibilitätsrisiko. 0 Bewertungen.
- **Lizenz:** MIT; **Hosting:** On-Prem.

### A3. `empleados` — Empleados (HR-ERP inkl. Urlaub)
- **Anbieter:** Luis Angel Alvarado Hernandez; https://github.com/Destripador/empleados (apps.json)
- **Funktionen (Herstellerangabe):** Employee-ERP: Profile (inkl. RFC/IMSS/CURP — mexikanischer Marktfokus), Abteilungen/Teams, Dokumente in Nextcloud Files, **Vacations, Absences**, Savings, Time Reports — explizit als "customizable alternative to external HR SaaS platforms" positioniert. (apps.json)
- **Release:** 2.5.22, AGPL-3.0-or-later, NC ≥27 <35 (2026-08-11). 0 Bewertungen.

### A4. `arbeitszeitcheck` — WorkTimeCheck (Arbeitszeit + Abwesenheiten, DE/AT/CH)
- **Anbieter:** Software by Design GbR; http://nextcloud.software-by-design.de (apps.json)
- **Funktionen (Herstellerangabe):** Stempeln (Start/Stop/Pausen, manuelle Einträge), Länderprofile DE (ArbZG)/AT (AZG)/CH (ArG) mit Feiertagen je Bundesland/Kanton, **Absences genehmigen**, Reports inkl. DATEV-Export, Audit-Log; "Free web app (AGPL-3.0-or-later)". (apps.json)
- **Release:** 1.13.1, AGPL, NC ≥32 <36. 0 Bewertungen.

### A5. `worktime` / `zeitwerk` — Arbeitszeiterfassung + Urlaub (deutsche Kleinbetriebe)
- **Funktionen (Herstellerangabe):** WorkTime: gesetzeskonforme Zeiterfassung (Pausen nach §4 ArbZG, Überstundenkonto, Projektbezug, Feiertage je Bundesland) **plus Urlaubsverwaltung mit Quoten-Validierung und Resturlaub-Anzeige**, Abwesenheiten (Urlaub/Krank/Sonderurlaub/Freizeitausgleich), Jahresübertrag. Zeitwerk: eigenständig gepflegter Fork für DE+CH mit Spesen. (apps.json)
- **Releases:** WorkTime 0.28.0 AGPL NC ≥33 <36; Zeitwerk 0.21.0 AGPL NC ≥32 <35. Je 0 Bewertungen.

### A6. `timeguardian` — TimeGuardian (QR-Kiosk + ArbZG + Abwesenheitsanträge)
- **Funktionen (Herstellerangabe):** Stempeln per rotierendem HMAC-signiertem QR-Kiosk; ArbZG-Regeln (10 h/Tag, 8 h Ankündigung, Pausen §4, 11 h Ruhe §5, Sonntag §9, 48 h/Woche); Zeitkonto mit Überstunden, Feiertage je Bundesland, Teilzeit-Ziele; **Absence Requests (Urlaub/Krank/Flex/Dienstreise) mit Genehmigung und Kalendereintrag**. (apps.json)
- **Release:** 0.3.0, agpl, NC ≥31 <36. 0 Bewertungen.

### A7. Weitere Zeiterfassung/Anwesenheit (Umfeld)
- `attendance` (1.61.0, AGPL, NC ≥32 <36, anwesenheit.app): RSVPs, Check-in, Waitlist, gruppenbasierte Auswertung — für Vereine/Proben/Events, nicht klassische Urlaubsverwaltung.
- `timesheet` (1.4.8, AGPL): Stundenerfassung, Überstunden, Excel-Export, HR-Dashboard für KMU.
- `timesister` (0.52.0, AGPL): serverseitig zu TimeSister (macOS); `worktimepunch` (1.1.6, AGPL-3.0-only): Companion-App zu WorkTime; `done` (1.11.0, MIT): Time-Tracking + Projekt-/Team-Auslastung.

---

## B. Raum-/Ressourcenbuchung (Nextcloud-Apps)

| App-ID | Name | Letzter stabiler Release (Lizenz, NC-Versionen) | Bewertung (Ø/Anzahl) | Autor | Store-Seite |
|---|---|---|---|---|---|
| `calendar_resource_management` | Calendar Resource Management | 1.1.0 (AGPL, NC ≥34 <36; 15 Releases) | **0,50/5** | Hamza Mahjoubi; Nextcloud Groupware Team | https://apps.nextcloud.com/apps/calendar_resource_management |
| `roomvox` | RoomVox | 1.6.2 (AGPL, NC ≥32 <36) | 0,50/0 | VoxCloud (voxcloud.nl) | https://apps.nextcloud.com/apps/roomvox |
| `appointments` | Appointments | 2.9.0 (AGPL, NC ≥33 <36; 24 Releases) | **0,94/9** | Sergey Mosin (srgdev.com) | https://apps.nextcloud.com/apps/appointments |
| `quickbook` | Quick Booking | 0.7.0 (AGPL-3.0-or-later, NC ≥32 <37) | 0,50/0 | jurien (github.com/jurjurijur/nextcloud-quickbook) | https://apps.nextcloud.com/apps/quickbook |
| `bookingcheck` | BookingCheck | 0.10.5 (AGPL-3.0-or-later, NC ≥32 <36) | 0,50/0 | Software by Design GbR | https://apps.nextcloud.com/apps/bookingcheck |
| `digitalsignage` | Digital Signage | 0.9.6 (AGPL, NC ≥25 <36) | 0,50/0 | Lukas Märtin | https://apps.nextcloud.com/apps/digitalsignage |
| `nextfleet` | NextFleet | 1.0.0 (AGPL-3.0-or-later, NC ≥31 <36) | 0,50/0 | Johannes Kolb | https://apps.nextcloud.com/apps/nextfleet |
| `calendar` | Calendar (Kern-App) | 6.7.1 (AGPL, NC ≥34 <36, 2026-11-30; 53 Releases) | **0,94/75**, featured | Nextcloud Core-Contributors | https://apps.nextcloud.com/apps/calendar |

### B1. `calendar_resource_management` — Calendar Resource Management (offiziellstes Raumbuchungs-Angebot)
- **Funktionen (Herstellerangabe):** "Manage shared resources—including buildings, floors, meeting rooms, general resources, and vehicles—for use with Nextcloud Calendar. Find available rooms for selected time slots and choose an appropriate location when booking events." (apps.json)
- **Relevanz:** einzige App mit nennenswerten Bewertungen in der Nische (0,50/5), 15 Releases, wird vom Nextcloud Groupware Team mitgepflegt → **höchste Relevanz im NC-Store für Raumbuchung**. Lizenz AGPL; NC ≥34 <36.

### B2. `roomvox` — RoomVox (CalDAV-natives Room Booking)
- **Funktionen (Herstellerangabe):** Räume als Kalendereinladung buchen ("add a room to your calendar event"), sofortige Bestätigung oder Genehmigungs-Workflow, E-Mail-Benachrichtigung mit .ics, Admin-Verwaltung von Räumen mit Gruppen/Rechten/Verfügbarkeitsregeln, Auto-Accept oder Manager-Genehmigung pro Raum, RBAC (Viewer/Booker/Manager). (apps.json)
- **Release:** 1.6.2, AGPL, NC ≥32 <36; Anbieter VoxCloud (voxcloud.nl). 0 Bewertungen.

### B3. `appointments` — Appointments (Terminbuchung nach außen)
- **Funktionen (Herstellerangabe):** "Book appointments into your calendar via secure online form" — Buchungslinks, Slots, E-Mail-Bestätigung. (apps.json) — eher Terminbuchung mit Externen als interne Raumbuchung, wird im Calendar-Kern verlinkt.
- **Relevanz:** nach Calendar zweithäufigstbewertete Groupware-App (0,94/9), 24 Releases, aktiv gepflegt.

### B4. `quickbook` — Quick Booking
- One-Page-Buchung auf bestehenden Calendar-Terminserien (z. B. Elternsprechtage), ohne E-Mail-Bestätigungsschritt, Rate-Limiting; erfordert Calendar-App. 0.7.0, AGPL, NC ≥32 <37. 0 Bewertungen.

### B5. `bookingcheck` — BookingCheck (Kapazitäts-Verkauf)
- Sitzplätze/Kurse/Zeitslots verkaufen: Gast-Checkout, Mollie/Stripe-Zahlung, Rechnungsstellung, QR-Tickets, Teilnehmer-Portal per E-Mail-OTP; "No per-ticket commission". 0.10.5, AGPL, NC ≥32 <36. 0 Bewertungen. Nische: kommerzielle Buchung, nicht Büroräume.

### B6. `digitalsignage` — Raum-Displays; `nextfleet` — Fuhrpark
- Digital Signage zeigt Kalender auf Public Screens (Raumbelegung an der Tür). NextFleet: "who has the car when" — Fahrzeugbuchung/-logbuch. Je 0 Bewertungen, AGPL.

---

## C. Dienstplanung / Schichtplanung / Dienittäusch (Nextcloud-Apps)

| App-ID | Name | Letzter stabiler Release (Lizenz, NC-Versionen) | Bewertung (Ø/Anzahl) | Autor | Store-Seite |
|---|---|---|---|---|---|
| `shiftsnext` | Shifts Next | 2.12.0 (AGPL, NC ≥31 <37; 7 Releases) | 0,50/0 | CSOC | https://apps.nextcloud.com/apps/shiftsnext |
| `shifts` | Shiftplan | 1.9.11 (AGPL, NC ≥25 <31) — **DEPRECATED**, Verweis auf shiftsnext | 0,50/0 | CSOC | https://apps.nextcloud.com/apps/shifts |
| `dienstplan` | Dienstplan | 1.0.1 (AGPL-3.0-or-later, NC ≥30 <36) | 0,50/0 | Henoch Minich | https://apps.nextcloud.com/apps/dienstplan |
| `dutycheck` | DutyCheck | 0.3.16 (AGPL-3.0-or-later, NC ≥32 <36, 2026-11-17) | 0,50/0 | Software by Design GbR | https://apps.nextcloud.com/apps/dutycheck |
| `volunteer` | Volunteer | 1.0.0 (AGPL, NC ≥35 <36, 2026-12-06) | 0,50/0 | Jon Quass | https://apps.nextcloud.com/apps/volunteer |

### C1. `shiftsnext` — Shifts Next (Nachfolger des deprecated `shifts`)
- **Funktionen (Herstellerangabe):** "Manage your shifts and sync them to your calendar"; Vorgänger-App: Schichtmodelle mit Schichttypen, Benutzergruppen/Skill-Levels, Integration in Nextcloud Calendar. `shifts` ist laut Store-Beschreibung **deprecated** (Verweis auf github.com/csoc-de/Shifts/issues/87) und wird nur noch bis NC 30 gepflegt (letztes Release 1.9.11, NC ≥25 <31). (apps.json)
- **Relevanz:** funktional schmal (nur "manage shifts + calendar sync"), 0 Bewertungen, aber aktiv (2.12.0, NC 31–36).

### C2. `dienstplan` — Dienstplan (fairer Dien Schichtplan für Teams/Ehrenamt)
- **Funktionen (Herstellerangabe):** wiederkehrende Dienste mit Positionen, Mitgliedern (Gruppen/Nutzer), Verantwortlichen und Regeln; faire Plan-Vorschläge (Verfügbarkeit, Abwesenheiten, Wunschpartner, Rhythmus); **Tausch/Übergabe durch Mitglieder**, Review & Publish durch Verantwortliche; Team-Kalender in Nextcloud Calendar, Erinnerungen, Druckansicht, installable PWA mit Offline-Ansicht. UI laut Beschreibung derzeit nur eingeschränkt mehrsprachig. (apps.json)
- 1.0.1, AGPL, NC ≥30 <36; 0 Bewertungen; github.com/minichhenoch-sir/dienstplan.

### C3. `dutycheck` — DutyCheck (Dienstpläne mit Konfliktprüfung)
- **Funktionen (Herstellerangabe):** Planungsperioden öffnen/teilen/schließen; Besetzung je Person×Tag; harte Blocker und weiche Warnungen (Überlappung, Unterbesetzung, Pausen, Periodensummen); Schicht-Templates, Bulk-Fill, druckbarer Plan mit Integritäts-Hash; Self-Service (mein Plan, Abwesenheiten, Schicht annehmen, Tausch-Anfragen, iCal-Feed je Person); Snapshots mit Hash-Kette + Audit-Trail. "Free web app (AGPL-3.0-or-later)". (apps.json)
- 0.3.16 (2026-11-17), NC ≥32 <36 — aktiv gepflegt; 0 Bewertungen.

### C4. `volunteer` — Volunteer (Einsatzplanung Events)
- **Funktionen (Herstellerangabe):** Events mit Rollen und Schichten anlegen, öffentliche Anmeldelinks ohne Nextcloud-Account, Kontingente/Wartelisten, Overlap-Checks, CSV-Export. (apps.json) 1.0.0 (2026-12-06 — heute erschienen), NC ≥35 <36.

---

## D. Einordnung: Was der NC-Store (nicht) abdeckt

- **Raumbuchung:** mit `calendar_resource_management` (Nextcloud Groupware Team) + `roomvox` existiert ein echtes Angebot; Nische hat wenige Bewertungen (max 5) → geringe Verbreitung, aber lizenzkostenfrei (AGPL) und DSGVO-konform on-prem.
- **Urlaubsverwaltung:** mehrere kleine OSS-Apps (`absence`, `pto`, `empleados`, `worktime`/`zeitwerk` mit Urlaubsteil, `timeguardian`), alle mit **0 Bewertungen** → frühes Stadium; `absence` ist Beta mit 1 Release.
- **Schichtplanung:** `shiftsnext`, `dienstplan`, `dutycheck`, `volunteer` — allesamt Nischen-Apps ohne Bewertungen; `shifts` deprecated. Keine App mit Enterprise-Reifegrad (ArbZG-Regelprüfung nur bei `arbeitszeitcheck`/`timeguardian` in der Zeiterfassung, nicht in der Schichtplanung).
- **Kern-App `calendar`** (0,94/75, featured, 53 Releases) ist das meistbewertete Groupware-Fundament; Free/Busy, Attendees, Appointment-Links (apps.json).
- **Eigenbau-Bausteine:** `forms` (0,92/13), `tables` (0,61/9), `deck` (0,83/51) sind die üblichen Low-Code-Bausteine für selbstgebaute Planungslösungen (apps.json).
- **Eigene Apps des Workspaces im Store (Eigenentwicklung, keine Wettbewerber):** drei AGPL-Apps (Urlaubsplanung, Raumbuchung, Dienstplanung; Versionen siehe `inventar/`) — Quelle: apps.json, 2026-12-06; App-IDs aus Vertraulichkeitsgruenden nicht in dieser Datei genannt.

## Quellenverzeichnis (Nextcloud App Store)

| Nr. | Quelle | URL | Abrufdatum | Typ | Was daraus hervorgeht |
|---|---|---|---|---|---|
| 1 | Nextcloud App Store API v1 — Gesamtdatensatz apps.json | https://apps.nextcloud.com/api/v1/apps.json | 2026-12-06 | API (offiziell) | 1.050 Apps; alle App-Metadaten, Releases, Lizenzen, NC-Versionen, Ratings, Autoren (Feldnamen siehe Rohdaten-JSON) |
| 2 | Nextcloud App Store API v1 — Kategorien | https://apps.nextcloud.com/api/v1/categories.json | 2026-12-06 | API (offiziell) | 16 Kategorien (organization, office, tools, ...) |
| 3 | App-Seiten im Store | https://apps.nextcloud.com/apps/<app-id> (z. B. /apps/calendar_resource_management, /apps/shiftsnext, /apps/absence) | 2026-12-06 | Portal (offiziell) | Store-Schema und -Detailseiten |
| 4 | Rohdaten dieser Recherche (Snapshot) | nc-app-store-api-rohdaten-2026-12-06.json (dieser Ordner) | 2026-12-06 | eigene Auswertung der API | Shortlist mit allen relevanten Feldern |
| 5 | Nextcloud Blog — Hub 26 Winter | https://nextcloud.com/blog/nextcloud-hub26-winter/ | 2026-12-06 | Herstellerangabe | "over 500,000 servers" |
| 6 | Nextcloud Presseinformationen | https://nextcloud.com/press/ | 2026-12-06 | Herstellerangabe | 2.7.2026: ISV-Partnerprogramm, Ziel: Apps verzehnfachen |

*Hinweis zu Downloads:* Öffentliche Download-Zahlen einzelner Apps werden von der App-Store-API v1 nicht geliefert (Stand 2026-12-06) → als "nicht öffentlich/unbekannt" gekennzeichnet. Third-Party-Tracking (z. B. Similarweb für die Android-App) erfasst nur den mobilen Client, nicht Server-Installationen.
