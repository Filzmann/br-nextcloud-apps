# Produktanalyse: flz_kapazitaet (Kapazitätsmeldungen)

Analyse-/Abrufdatum: 2026-12-06 (UTC). Reiner Analyseauftrag: neue Datei, keine bestehenden Dateien geändert. Produktdaten aus `inventar/flz_kapazitaet.md` und `inventar/_operativ-uebersicht.md`; Wettbewerberdaten aus `recherche/wettbewerber-planung.md` ([14]–[35], [56], [94]–[106]) und `recherche/marktgroessen-de-eu.md` (Q-Nr.); Markierungen beibehalten.

## Steckbrief (aus inventar/flz_kapazitaet.md: Version, Status/Store, Lizenz, NC-Support, LOC, Tabellen, Deps)

- **Version:** `0.1.0-dev.3`, Commit `13b94e9` (2026-12-05), Working Tree clean; CHANGELOG nur `## Unreleased`.
- **Status/Store:** dev. **Nicht im NC App Store** (ADR 0005). Store-Kandidat-Artefakt gebaut: `dist/flz_kapazitaet-store-nc35-rc20261204-01.tar.gz` + Evidence — aber **kein freigegebener Store-Release** und **keine flz-product-flz_kapazitaet-*-Produkt-Bundles** in `dist/` (im Gegensatz zu flz_akut/flzrecruitment); OrgSuite-Menü-Eintrag via `FLZ_EXTRA_TARGETS` (`orgsuite/lib/Service/SuiteTargetCatalog.php`). ZM-04: Kategorie-B-eigene App, Kopplung **ausschließlich über öffentliche V1-Verträge** (`docs/zukunftsplan.md`).
- **Lizenz:** AGPL; Kategorie `organization` (info.xml).
- **NC-Support:** NC 33–35; PHP 8.3 (info.xml).
- **LOC:** lib/ 33 PHP-Klassen, 1.517 LOC; `tests/` 28 Dateien (17 PHP + 5 `.mjs` + Runner); JS 301 LOC (kein js/shared-Bundle); LOC gesamt lib+tests PHP 3.019; l10n 8 Dateien. Schlankestes der vier Repos.
- **Tabellen:** `flz_kapazitaet_cap` (Migration `Version000001Date202611260001.php`), UNIQUE-Index `flz_kap_as_day_restr_uq` auf `(assistant_uid, day, restriction)` (Migration `Version000003…`); 3 Migrationen gesamt.
- **Deps:** keine deklarierten App-Abhängigkeiten in `info.xml`. Laufzeit: **Provider** V1 `CapacityQueryEvent` + `CapacityInterval` (Listener `flz_kapazitaet/lib/Listener/CapacityQueryListener.php`, Registrierung lib/AppInfo/Application.php) und `AssistantContextQueryEvent` (Kontext-Hinweise; beantwortet von flz_organization) — im Parent-Inventar als „implementiert, fail-closed“ (`docs/public-v1-contract-inventory.md`); Consumer: flz_akut (Capacity), flz_organization (AssistantContext). Provider an `flz_data_protection` V1 + `flz_permission_matrix` V1 (Application.php). Navigation über `flz_shared` 0.5.0 `SuiteNavigation`, Standalone Order 87. Kein LocalBase.

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** monatliche Kapazitätsmeldungen (Verfügbarkeiten) von Assistenzpersonal in büroartig organisierten Einrichtungen — **expliziter Excel-Ersatz**: „Die App ersetzt die bisherige Excel-Erfassung“ (`flz_kapazitaet/README.md`).
- **Zielgruppe:** jede Person meldet eigene Kapazitäten (self); Büro-Pflege (native Gruppen in AppConfig `office_groups`, Default `Buero,EB` — Rollen „office“/„eb“ der flz_organization-Definition) sieht und pflegt fremde Kapazitäten ihres Büros; NC-Admin konfiguriert Büro-Gruppen; Gruppe „Datenschutzbeauftragte“ steuert Retention (`README.md`).
- **Kernproblem:** die bisherige Excel-Erfassung ist fehleranfällig, ohne Echtzeit-Transparenz und mit Versionschaos [31]-[35] [FACT]; gleichzeitig sollen Kapazitäten datenschutzkonform (Einwilligung, kurze Retention) und für die Akutvermittlung (flz_akut) maschinenlesbar bereitgestellt werden.

## Implementierter Kernumfang (kurz, mit Nachweis)

- Massenerfassung vieler Kapazitäten pro Assistenz über Overlay (`POST /api/capacities`, `POST /api/capacities/bulk`), Einzel-Erfassung; pro Kapazität Tag (JJJJ-MM-TT), kanonische Einschränkung (`frueh`/`spaet`/`tag`/`nacht`, ODER-Semantik als Komma-Liste) + Notiz (max. 500 Zeichen) (`README.md`). Status: **implementiert, getestet** (17 PHP- + 5 JS-Suiten; Dubletten-Ablehnung `(assistant_uid, day, restriction)` mit 400 + UNIQUE-Index).
- Monatsübersicht (Tage als Zeilen, umschaltbar), Badges `•/F/S/T/N` + Kombinationen, Klick löscht (eigene/Büro), Liste mit Löschung (`README.md`; Matching-Regel `flz_kapazitaet/lib/Domain/CapacityMatching.php`: Tag = 00:00–24:00 Instanz-Zeitzone, `nacht` = >50 % der Schichtdauer 00:00–06:00).
- Komfortsuche GET /api/users?q= (Combobox, Debounce 250 ms, hartes Limit 20 + `truncated`, deny-by-default: nur Büros sehen fremde Nutzer) (`README.md`).
- Kontext-Hinweise (`entryDate`/`dpa`/`team`) über öffentlichen V1-Event `AssistantContextQueryEvent` (fail-closed leer ohne Provider; `flz_kapazitaet/lib/Service/AssistantContextService.php`).
- Berechtigung serverseitig deny-by-default; explizites Leeren von `office_groups` schaltet Büro-Rechte ab; gegen `IGroupManager` validiert (`README.md`; lib/Service/AccessService.php:23,48-49,66). Native Administration erteilt keinen fachlichen Vollzugriff (`README.md`).
- Retention: Löschung X Tage nach Kapazitätstag (Default 30, 1–365, nur Gruppe „Datenschutzbeauftragte“ via `PUT /api/admin/retention`), täglicher `RetentionJob`, `RetentionProvider` V1 (`README.md`; lib/BackgroundJob/RetentionJob.php).
- **Provider-Rolle:** `CapacityQueryEvent` V1 read-only an flz_akut (Badges im Suchbogen) — Kette 2 in `_operativ-uebersicht.md`.
- Hinweis: CSV-Export (`GET /api/export.csv`) wurde in Commit `ad5eefc` wieder entfernt; aktuelle appinfo/routes.php enthält **keine Export-Route**.

## Funktionsvergleichsmatrix

Werte: ja/teil/nein/unbekannt. Quellen: [Q..] = recherche-Quellenverzeichnisse; URLs siehe Abschnitt Quellen.

| Feature/Kriterium | flz_kapazitaet (eigen) | Excel/Sheets (direkter Ersatz) | Aplano (SaaS) | M365 Shifts | Connext Vivendi PEP | OSS |
|---|---|---|---|---|---|---|
| Fachlicher Umfang (Kapazitätsmeldung) | ja — als expliziter Excel-Ersatz für genau diesen Zweck; kein darüber hinausgehender Umfang (README.md:3,5) | ja — reine Erfassung möglich, aber ohne Workflow/Prüfung [31]-[35] | ja — Abwesenheitsmanagement integriert [14][15] | ja — Time-off-Requests [29][30] | ja — Dienstplan/Zeitwirtschaft [24] | nein — Negativbefund: kein reifes OSS-Tool; Kimai ist reine Zeiterfassung [56] |
| Bedienbarkeit/Einrichtung | ja — Monatsübersicht, Bulk-Overlay, Komfortsuche mit Debounce, Badges (README.md:6-8) | ja — bekannt, aber fehleranfällig, Versionschaos [31][33][35] | ja — mobile App, Echtzeit [14][15] [HERSTELLERANGABE] | ja — in Teams inkl. [29][30] | unbekannt | unbekannt |
| Rollen/Berechtigungen | ja — deny-by-default, Büro-Gruppen konfigurierbar, DSB-Retention, PermissionProvider (README.md:13,16) | nein — keine granularen Rechte | unbekannt | teil — Teams-Granularität | unbekannt | unbekannt |
| Datenschutz/Datenhoheit | ja — On-Prem, Rechtsgrundlage Einwilligung Art. 6 Abs. 1 lit. a, Retention Default 30 d, Art.-15 differenziert (README.md:17) | ja — lokale Datenhoheit | teil — SaaS/AVV, Hosting nicht öffentlich | teil — US-Anbieter/AVV | ja — ISO-27001-RZ Paderborn [23][24] [HERSTELLERANGABE] | ja — Self-Hosting |
| Integrationen/Schnittstellen | ja — CapacityQueryEvent V1 an flz_akut, AssistantContextQueryEvent an flz_organization, orgsuite FLZ_EXTRA_TARGETS | nein — manuell | unbekannt | ja — M365-Ökosystem [29][30] | ja — TI/ITSG [23][25] | unbekannt |
| Automatisierung/Dokumenterzeugung | teil — automatischer RetentionJob; CSV-Export entfernt (ad5eefc); keine Dokumenterzeugung | nein — keine Prüfungen [34][35] | ja — Regelprüfungen [14][15] | teil — Time-off-Workflows [29][30] | unbekannt | unbekannt |
| Portabilität/Export | **nein** — CSV-Export in ad5eefc entfernt, keine Export-Route in routes.php; Art.-15-Selbstauskunft differenziert (README.md:17) | ja — Datei universell | unbekannt | teil — M365-Export; Data Act Art. 25 ab 2027 [marktgroessen Q54] [FACT] | unbekannt | unbekannt |
| Betrieb/Wartung | teil — 17 PHP + 5 JS Tests, Contract-Tests, RetentionJob; Backup/Restore `PRIVACY-DECISION-REQUIRED` (ROADMAP.md:2) | ja — kein Betrieb | ja — SaaS | ja — SaaS | ja — Connext Cloud | n/a |
| Preismodell | ja — AGPL, keine Lizenzgebühr; Store-Preis unbekannt (nicht im Store) | ja — kostenlos | ja — 0,50–4,50 €/MA/Monat [14] | teil — in Lizenz inkl., F1/F3 teurer ab 7/2026 [88]-[92] | unbekannt — nicht öffentlich [24] | ja — 0 € Lizenz |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** Aplano integriert Abwesenheits-/Kapazitätsmanagement nahtlos in den Schichtplaner mit Regelprüfungen und mobiler App [14][15] [HERSTELLERANGABE]; M365 Shifts liefert Time-off-Requests in Teams ohne Zusatzlizenz [29][30]; Vivendi PEP ist Teil einer zertifizierten Pflege-Suite [23][25]. Excel ist kostenlos und sofort verfügbar.
- **Schlechter:** Excel/Sheets — belegte Nachteile: hohe Fehleranfälligkeit manueller Eingaben, keine automatische ArbZG-Prüfung, kein mobiler Zugriff, Versionschaos, keine Echtzeit-Transparenz, keine automatische Tausch-/Krankmeldungs-Prüfung [31]-[35] [FACT] — genau die Lücken, die flz_kapazitaet als Excel-Ersatz schließt (README.md:3). SaaS — laufende Kosten pro MA (0,50–4,50 €/MA/Monat [14]), AVV-Pflicht, Daten in fremder Cloud; Vivendi-Preise nicht öffentlich [24] [UNBEKANNT]. OSS — kein reifes Produkt (Negativbefund §1c; Kimai nur Zeiterfassung [56]).

## Nachweisliche Überlegenheit / echte USPs (nur belegte)

1. **Expliziter Excel-Ersatz mit strukturierter Massenerfassung** (Bulk-Overlay, kanonische Einschränkungen `frueh/spaet/tag/nacht`, Dubletten-sicher via UNIQUE-Index) bei gleichzeitig eingebauter Retention (Default 30 Tage) und Einwilligungs-Rechtsgrundlage — Excel hat keine dieser Eigenschaften [31]-[35] vs. README.md:5,13,15.
2. **Deny-by-default-Berechtigung mit konfigurierbaren Büro-Gruppen** und serverseitiger Prüfung; native NC-Administration erteilt keinen fachlichen Vollzugriff (README.md:13,16) — granularer als Excel-Freigaben.
3. **Read-only-V1-Bereitstellung an die Akutvermittlung** (`CapacityQueryEvent` → Badges `•/F/S/T/N` im flz_akut-Suchbogen) — eine On-Prem-Integration, die kein SaaS-Wettbewerber in dieser Form bietet (unbekannt, aber nicht dokumentiert).
4. **On-Prem-Datenhoheit ohne AVV mit Softwareanbieter** (marktgroessen §2b [57] [FACT]); schlankestes Repo der vier (1.517 LOC lib).

## Was ist längst Marktstandard (kein USP)?

- Abwesenheits-/Time-off-Erfassung in jedem WFM-SaaS und in M365 Shifts [14][15][29][30].
- DSGVO-Einwilligungs informiert bei freiwilligen Meldungen; AVV bei SaaS.
- Kurze Aufbewahrungsfristen/Auto-Löschung bei Bewerber-/Personaldaten (Recruitee 30 Tage Auto-Löschung [Q1 wettbewerber-recruiting-bildung] — als Marktpraxis, nicht gesetzlich).

## Relevante fehlende Funktionen

- **Export/Portabilität:** CSV-Export wurde entfernt (ad5eefc) — angesichts DSGVO Art. 20 Datenportabilität und Data Act Art. 25 (entgeltfreier Wechsel ab Jan 2027) [marktgroessen Q54] [FACT] ist ein dokumentierter Export relevant; aktuell `nein`.
- Backup-/Restore-Verhalten — `PRIVACY-DECISION-REQUIRED` (ROADMAP.md:2).
- Kontext-Hinweise `dpa` (wartet auf flz_dpa) und `entryDate`/Einstiegsdatum aus flzrecruitment (wartet auf Bewerber→NC-User-Mapping-Entscheidung) — vorgemerkt, geplant (ROADMAP.md:4-9).
- Store-Release und Produkt-Bundles (flz-product-flz_kapazitaet-* fehlen in `dist/` — nur Store-Kandidat) — Lücke gegenüber flz_akut/flzrecruitment.

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Kein eigener Schichtplan/Dauerplan:** Abgrenzung per ZM-04 als Kategorie-B-App mit reiner Kapazitätsmeldung; Dauerplanung ist Domäne von flzplaner und WFM-SaaS. Eine Dopplung würde gegen die eigene Architekturentscheidung verstoßen.
- **Kein CSV-Export-Wiedereinbau ohne Datenschutz-Entscheidung:** Export wurde bewusst entfernt (ad5eefc); Wiedereinbau erst nach Klärung von Backup/Restore (`PRIVACY-DECISION-REQUIRED`) und Art.-20-Portabilität.
- **Keine Demand-Prognose/KI:** Enterprise-Feature (Quinyx [Q50]); für reine Kapazitätsmeldungen kein Mehrwert.

## Unnötige Komplexität (aus Inventar)

- 3 Migrationen für eine Tabelle (UNIQUE-Index `flz_kap_as_day_restr_uq` nachträglich in eigener Migration) — bei Neuentwicklung in eine Migration packbar.
- Komfortsuche mit Debounce + hartem Limit 20 + `truncated`-Flag + deny-by-default — vier Sicherheits-/UX-Mechanismen für einen Combobox-Endpunkt.
- Kontext-Hinweise (`entryDate`/`dpa`) hängen von zwei externen, noch offenen Entscheidungen (flz_dpa, Mapping) — implementierter Mechanismus ohne aktiven Provider für 2 von 3 Hinweisen.

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 2/5.** dev (`0.1.0-dev.3`), keine versionierten Releases, kein Store-Release, keine Produkt-Bundles; aber ZM-04-konform, vollständig über V1-Verträge angebunden, Contract-Tests, schlankestes Repo.
- **Marktattraktivität: 3/5.** Reine Kapazitätsmeldung ist eine Nische innerhalb WFM (SAM DE geschätzt 530–740 Mio €/Jahr, SOM 5–20 Mio €/Jahr [EIGENE-ANNAHME, marktgroessen Q27-Q30]); Pflege-Segment mit 32.054 Einrichtungen und 1,26 Mio Beschäftigten [FACT Q17-Q19], SAM 60–150 Mio €, SOM 1–5 Mio € [EIGENE-ANNAHME]. Der Excel-Ersatz-Use-Case ist konkret und belegt (README.md:3), die OSS-Konkurrenz fehlt (Negativbefund), aber Gratis-SaaS-Tarife [19][27] deckeln die Zahlungsbereitschaft.

## Empfehlung

- **Priorisiert weiterentwickeln** — als **Excel-Ersatz im Bundle/OrgSuite-Menü** (`FLZ_EXTRA_TARGETS`), **Nextcloud-exklusiv: ja**. Kein Store-Einzelprodukt vorerst: Store-Kandidat gebaut, aber keine Produkt-Bundles und kein Store-Release dokumentiert. Die Provider-Rolle an flz_akut (Badges) ist der strategische Hebel — flz_kapazitaet ist nur mit aktivem flz_akut voll wirksam.
- Nächste Schritte aus den Daten: Backup/Restore-Entscheidung (`PRIVACY-DECISION-REQUIRED`), Export/Portabilität klären (Art. 20/Data Act), Produkt-Bundle in `dist/` nachholen, Mapping-Entscheidung für Einstiegsdatum anstoßen.
- Nicht als Einzelprodukt gegen Aplano/M365 positionieren — zu schmal; der USP ist die On-Prem-Integration in die eigene Suite.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- [14] https://www.aplano.de/preise/ — 0,50/2,00/4,50 €/MA/Monat [HERSTELLERANGABE]
- [15] https://www.aplano.de/schichtplanung/beste-schichtplanung-software — Echtzeit-Schichtplaner, Zeiterfassung, Abwesenheitsmanagement, mobile App
- [19] https://beste-schichtplan-app.de/vergleich/ — Connecteam gratis ≤10, Google Sheets Baseline
- [23] https://pflegesoftware-vergleich.com/ambulante-pflegedienste/ — Connext Cloud ISO-27001 RZ Paderborn, ITSG-Zertifizierung
- [24] https://www.connext.de/einsatzfelder/altenhilfe/ambulante-pflege.aspx — Vivendi PEP; Preise nicht öffentlich
- [29] https://www.itta.net/en/blog/shifts-in-microsoft-teams-how-to-schedule-your-teams-effectively/ — Shifts inkl. Time-off in allen Teams-Plänen
- [30] https://learn.microsoft.com/en-us/microsoft-365/frontline/flw-licensing-options
- [31] https://www.job.rocks/excel-schichtplan-umsteigen/ — Excel fehleranfällig, keine mobile Ansicht
- [32] https://www.gfos.com/de/blog/schichtplan-vorlage-einfache-planung/
- [33] https://shiftjuggler.com/wissen/dienstplan/excel-dienstplan-vorlage-zum-kostenlosen-download/
- [34] https://www.whk-controlling.de/wissen/schichtplan-excel-erstellen — keine ArbZG-Warnung in Excel
- [35] https://www.shiftfy.de/blog/dienstplan-excel ; https://www.schichtplan-digital.de/ratgeber/dienstplan-excel-vorlage/ — Versionschaos, keine ArbZG-Prüfung
- [56] https://github.com/kimai/kimai/blob/main/LICENSE — Kimai AGPL, reine Zeiterfassung
- [88] https://www.microsoft.com/en-us/licensing/news/2026-m365-packaging-pricing-updates ; [89] https://briansgagne.com/blog/microsoft-365-price-increase — F1/F3-Erhöhung ab 1.7.2026
- [94]-[96] https://www.mordorintelligence.com/industry-reports/workforce-management-software-market ; https://www.gminsights.com/industry-analysis/workforce-management-software-market ; https://www.marketsandmarkets.com/Market-Reports/workforce-management-market-27548173.html — WFM-Markt [FREMD-SCHAETZUNG]
- marktgroessen-de-eu.md Q17-Q21 (Destatis Pflegeeinrichtungen/-personal, BA Engpassberufe), Q27-Q30 (WFM-Markt), Q54 (Data Act Art. 25) [FACT]
- wettbewerber-recruiting-bildung.md Q1 (Recruitee 30-Tage-Auto-Löschung [HERSTELLERANGABE]), Q50 (Quinyx 15-Min-Forecast)
- Interne Nachweise: inventar/flz_kapazitaet.md, inventar/_operativ-uebersicht.md, App-Repo flz_kapazitaet (Commit 13b94e9)
