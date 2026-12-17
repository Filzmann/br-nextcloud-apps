# Produktanalyse: flz_dpa („DPA-Fallsteuerung")

Analysedatum: 2026-12-06 (UTC). Quellbasis: `inventar/_plattform-uebersicht.md` + `inventar/flz_dpa.md`; Recherche-Kürzel: **[GRC-Q..]** = `recherche/wettbewerber-datenschutz-grc.md`. Markierungen übernommen.

## Steckbrief (aus inventar/flz_dpa.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `flz_dpa` / „DPA-Fallsteuerung" | appinfo/info.xml |
| Version | `0.1.0-dev.1` (Pilot; CHANGELOG „Unreleased") | inventar „Status" |
| Status / Store | Pilot/dev für Vormerkung ZM-02; Store-Kandidat gebaut, nicht signierbar, **kein Upload**; **nur Einstiegsseite** — fachliche Funktionen folgen erst nach ROADMAP-Entscheidungen | inventar „Status"; README:3 |
| Lizenz | AGPL | `info.xml` |
| NC-Support | NC 33–35, PHP 8.3 | `info.xml` |
| LOC | lib/ 1.714 LOC PHP, 18 Klassen (Domain 7, Db 6, Service 3 — **noch nicht verdrahtet**); js/ 501 LOC; Tests: 28 PHP + JS-Runner | inventar „Umfang" |
| Tabellen | **keine** („der Pilot legt keine Datenbankstruktur an") | README:19 |
| Deps | keine deklarierten; Consumer von orgsuite `SuiteMenuCapability` via flz_shared `SuiteNavigation` 0.5.0 (Standalone-Eintrag Order 88); vendor/flz-shared + Browser-Bundle | inventar „Cross-App-Integrationen" |

## Domäne, Zielgruppe, Kernproblem

- **Domäne (geplant, ZM-02):** DPA-Fallsteuerung (Dienstplanausschuss) — BR-Fallanlage, Monatswerte, geschützte Beiträge/Feldfreigaben, Dokumentationsschalter, Pause/Fortsetzung, gemeinsam bestätigter Abschluss/Wiederöffnung; interne Argumentation geschützt; Datenschutz-Fristen bereits entschieden (Falldaten + Protokolle 6 Monate nach endgültigem Abschluss, Backups max. 1 Jahr, nach Restore erneut ausführen) (inventar „Implementierter Funktionsumfang"/„Geplant"; `docs/architecture.md`, ROADMAP).
- **Zielgruppe (geplant):** Betriebs-/Personalräte und Geschäftsführung in Betrieben mit DPA-Prozessen; Datenschutzbeauftragte (Rechtsgrundlagen-Änderung ohne Fallinhalt).
- **Kernproblem (geplant):** DPA-Verfahren (Dienstplanausschuss nach ArbVG/BetrVG-Kontext) laufen heute typischerweise in E-Mail/Word oder in Incident-/Workflow-Tools ohne BR-spezifische Schutzmechanik (geschützte Beiträge, gemeinsame Abschlussbestätigung). Der Pilot existiert als tested Domain-Scaffold, ist aber nicht verdrahtet (keine UI, Persistenz, Audit, Provider, Löschung) (inventar).

## Implementierter Kernumfang (kurz, mit Nachweis)

- **Nur Pilot-Einstiegsseite** (`GET /`, `PageController`, templates/index.php) + Standalone-Navigation Order 88 (inventar).
- Getestetes, nicht verdrahtetes Domain-/Servicemodell mit synthetischen Fällen: Fallanlage, geschützte Beiträge, Feldfreigaben, Abschluss/Wiederöffnung; `DpaRoleResolver` (native Gruppen bestimmen Fachrolle, keine Rollen aus Browserdaten) — lib/Domain/* (7 Klassen), `flz_dpa/lib/Service/DpaCaseService.php` (inventar).
- Vorbereiteter, nicht angeschlossener Repositoryadapter mit transaktionalem Compare-and-Swap + datenarmem Audit; optionaler SQLite-Smoke (FFI) — `flz_dpa/lib/Db/CaseRepository.php` (inventar).
- Datenschutz: keine Provider (begründet nicht anwendbar); irrtümlich übernommene Processing-Registrierung entfernt (inventar).

## Funktionsvergleichsmatrix

| Kriterium | flz_dpa (heute) | DSMS-Incident-/Vorfall-Management (Priverion, SimpleAct) | Workflow-/Ticket-Tools (Jira, ServiceNow, NC Deck/Forms-Low-Code) | BR-Spezialsoftware (recherche wettbewerber-betriebsrat.md) | DPA-Spezial-App im NC Store |
| --- | --- | --- | --- | --- | --- |
| Fachlicher Umfang (DPA-Fallsteuerung mit geschützten Beiträgen) | nein — nur Einstiegsseite; Domainmodell getestet aber nicht verdrahtet [INV] | teil — Datenpannen-Lebenszyklus <72 h, EDSA-Risikobewertung, Multi-Entity [GRC-Q14][HERSTELLERANGABE]; SimpleAct: VVT/DSFA/AVV/Datenpannen [GRC-Q15][FACT/HERSTELLER] — aber kein DPA/BR-Fall mit geschützten Beiträgen | teil — generische Tickets/Workflows; BR-spezifische Schutzmechanik nicht eingebaut [STORE: deck 0,83/51, forms 0,92/13 als Low-Code-Basis][FACT] | unbekannt — BR-App-Markt separat recherchiert (wettbewerber-betriebsrat.md); DPA-Fallsteuerung als NC-App nicht identifiziert [UNBEKANNT] | unbekannt — Keyword-Scan 1.050 Apps fand keine DPA-App [STORE][UNBEKANNT] |
| Bedienbarkeit/Einrichtung | nein — keine UI [INV] | ja — SaaS [GRC-Q14] | ja [STORE] | unbekannt | unbekannt |
| Rollen/Berechtigungen | nein implementiert; geplant: native Gruppen (BR/GF/DSB), Resolver ohne Browser-Rollen [INV ROADMAP] | ja — Workflow-Rollen [HERSTELLERANGABE] | ja | unbekannt | unbekannt |
| Datenschutz/Datenhoheit | ja (by design) — 6-Monats-Frist + Backups 1 Jahr + Restore-Re-Run entschieden; heute keine Daten [INV] | nein/teil — SaaS (Priverion Preise unbekannt [GRC-Q14][UNBEKANNT]); SimpleAct OSS-Ansatz [GRC-Q15] | ja (Self-Hosted bei NC-Tools) [STORE] | unbekannt | unbekannt |
| Integrationen/Schnittstellen | nein — nur orgsuite-Navigation-Consumer [INV] | ja — DSMS-APIs [GRC-Q3b] | ja — Ticketsysteme integrieren [UNBEKANNT] | unbekannt | unbekannt |
| Automatisierung/Dokumenterzeugung | nein — Dokumentationsschalter geplant [INV] | ja — Meldung <72 h, Vorlagen [GRC-Q14/Q15] | ja — Workflow-Automatisierung | unbekannt | unbekannt |
| Portabilität/Export | nein [INV] | teil — Data Act ab 2027 [ECO-Q70][FACT] | ja | unbekannt | unbekannt |
| Betrieb/Wartung | ja — keine Tabellen heute [INV] | ja — SaaS | ja | unbekannt | unbekannt |
| Preismodell | ja — AGPL, Store kostenlos [ECO-Q16/Q17][FACT] | nein — SaaS (Preise teils unbekannt) [GRC-Q14] | ja (OSS-Apps kostenlos) / nein (Jira/ServiceNow SaaS) | unbekannt | unbekannt |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** Incident-/DSMS-Tools (Priverion, SimpleAct) haben fertige 72-h-Melde-Workflows, Risikobewertung und Vorlagen [GRC-Q14/Q15][FACT/HERSTELLERANGABE]; generische Workflow-Tools (Deck/Forms als Low-Code) sind sofort produktiv nutzbar [STORE][FACT].
- **Schlechter:** Keiner bietet die BR-spezifische Kombination aus geschützten Beiträgen, Feldfreigaben und gemeinsam bestätigtem Abschluss mit 6-Monats-Löschfrist — das ist die geplante Nische [INV][EIGENE-ANNAHME]; recherchierbar ist im NC Store keine DPA-App [STORE][UNBEKANNT].

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

- Heute **keine** — nur ein getestetes, nicht verdrahtetes Domainmodell. Belegt ist lediglich die Design-Stärke: strikte Trennung (BR erfasst Stellungnahmen manuell bis die Quelle der Einsatzbegleitung festgelegt ist; interne Argumentation geschützt) und bereits entschiedene Datenschutz-Fristen (6 Monate + Backup 1 Jahr + Restore-Re-Run) (inventar „Einschaetzung"; ROADMAP).

## Was ist laengst Marktstandard (kein USP)?

- Vorfalls-/Ticket-Workflows mit 72-h-Fristen und Vorlagen (Art. 33) sind in DSMS Standard [GRC-Q14/Q15][FACT]; AGPL-Store-Apps kostenlos [ECO-Q16/Q17][FACT].

## Relevante fehlende Funktionen

- **Alles Fachliche:** UI, Runtime-Verdrahtung, Persistenz (CAS-Revisionsprüfung persistent), HTTP-Endpunkte mit CSRF, app-lokales Audit, Löschprozess nach 6 Monaten + Restore-Re-Run, Privacy-Provider bei erster echter Verarbeitung (ROADMAP:8-40) [INV].
- Alle Rollen-/Rechtsgrundlagen-Entscheidungen offen (ROADMAP) [INV].
- Aufnahme in orgsuite `SuiteTargetCatalog` ist gesonderter Auftrag [INV].

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Keine Incident-/Datenpannen-Melde-Workflows** (72-h) in dieser App — dafür DSMS (Priverion/SimpleAct) bzw. flz_data_protection-Ökosystem; DPA-Fallsteuerung ist ein BR-Verfahren, keine Datenpanne [GRC-Q14/Q15][EIGENE-ANNAHME].
- **Keine Fallinhalte für DSB einsehbar** — Rechtsgrundlagen-Änderung durch DSB ohne Fallinhalt ist Designentscheidung (ROADMAP) [INV].

## Unnoetige Komplexitaet (aus Inventar)

- 1.714 LOC Domain-/Db-Code ohne Persistenz und ohne UI — aktuell toter Code im Produktsinn (getestet mit Stubs/SQLite-Smoke, aber nicht in NC-DI/QueryBuilder nachgewiesen) [INV „Getestet"]. Repositoryadapter mit Compare-and-Swap ist für den heutigen Funktionsstand (Einstiegsseite) überdimensioniert.

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 1/5** — reiner Pilot-Scaffold (0.1.0-dev.1), keine fachliche Funktion freigegeben [INV].
- **Marktattraktivität: 2/5** — DPA/BR-Verfahrenssoftware ist eine enge Nische; im NC Store keine Konkurrenz identifiziert [STORE][UNBEKANNT], im BR-Software-Markt (wettbewerber-betriebsrat.md) nicht explizit adressiert [UNBEKANNT]; der belegte Bedarf ist der eigene Zukunftsplan (ZM-02) [INV]. Ohne entschiedene fachliche Grundlagen (ROADMAP offen) ist keine Marktbewertung belastbar.

## Empfehlung

- **Zurueckstellen** (Pilot behalten, keine Vermarktung, kein Store-Ziel). **Form:** später ggf. Einzelprodukt innerhalb der BR-Suite (Nextcloud-exklusiv ja — BR-Kontext ist NC-App-Ökosystem), aber erst nach den ROADMAP-Entscheidungen (Rollen, Quelle der Einsatzbegleitung, Rechtsgrundlagen) und nach erster verdrahteter Ausbaustufe mit Privacy-Providern [INV]. Vorher bewusst nichts entwickeln außer den entschiedenen Datenschutz-Fristen im Design.
- Begründung: Inventar belegt „nur Einstiegsseite", alle fachlichen Entscheidungen offen, keine Tabellen/Provider; Wettbewerber-Recherche zeigt weder Store-Konkurrenz noch belastbaren Markt [STORE][UNBEKANNT] — also kein Druck, aber auch keine Zugkraft. ZM-02-Vormerkung im Zukunftsplan rechtfertigt den Pilot, nicht mehr.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Priverion GDPR Incident Management — https://pages.priverion.com/de/gdpr-incident-management-software-priverion (2026-12-06) [GRC-Q14]
- SimpleAct DSGVO-Modul — https://simpleact.de/dsgvo ; https://simpleact.de/datenpanne-melden (2026-12-06) [GRC-Q15]
- Datenpanne 72 h / NIS2 24 h — https://beauftragten-finder.de/dsgvo-datenpanne-melden-frist-behoerde-2026 (2026-12-06) [GRC-Q16]
- Nextcloud App Store API (Keyword-Scan, keine DPA-App) — https://apps.nextcloud.com/api/v1/apps.json (2026-12-06) [STORE]
- NC Low-Code-Bausteine (deck 0,83/51; forms 0,92/13) — https://apps.nextcloud.com/apps/deck ; https://apps.nextcloud.com/apps/forms (2026-12-06) [STORE]
- App Store Rules / Monetarisierung — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html ; .../monetizing.html (2026-12-06) [ECO-Q16/Q17]
- BR-Wettbewerber-Markt — recherche/wettbewerber-betriebsrat.md (2026-12-06)
- Interne Nachweise: inventar/flz_dpa.md, inventar/_plattform-uebersicht.md (2026-12-06)
