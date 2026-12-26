# Systemweiter Zukunftsplan

Stand: 20. Dezember 2026

Diese Datei ist die einzige aktive systemweite Planungsquelle des Workspaces.
Sie enthält ausschließlich offene, blockierte oder vor einer Umsetzung noch zu
entscheidende systemweite Arbeit. Architekturentscheidungen, Betriebsanleitungen,
implementierter Umfang, Nachweise und abgeschlossene Planstände bleiben in ihren
jeweiligen kanonischen Quellen.

Normative Quellen sind insbesondere `AGENTS.md`,
[`docs/architecture.md`](architecture.md),
[`docs/privacy-architecture.md`](privacy-architecture.md) und die ADRs unter
[`docs/architecture-decisions/`](architecture-decisions/). App-spezifische
Aufgaben gehören ausschließlich in das `ROADMAP.md` der zuständigen App.

## Planungsgrenzen

| Inhalt | Kanonische Ablage |
| --- | --- |
| offene Plattform-, Cross-App-, Suite-, Delivery- und Rolloutarbeit | diese Datei |
| app-spezifische Produktarbeit | `ROADMAP.md` der zuständigen App |
| dauerhafte Architekturentscheidung | ADR oder Architekturdokument |
| Arbeits- und Sicherheitsregel | `AGENTS.md` oder Skill |
| implementierter Umfang und abgeschlossene Änderung | App-`README.md`, `CHANGELOG.md`, Code, Tests und Git-Historie |
| noch unbewertete Beobachtung | `docs/learning-candidates.md` |

`offen` bedeutet planbar, aber nicht automatisch freigegeben. `blockiert`
benennt ein fehlendes Entscheidungs- oder Nachweisgate. Ein konkreter Auftrag
für jedes betroffene Repository bleibt erforderlich.

## Offene Future-Readiness

| ID | Priorität | Grenze | Nächster Schritt / Gate |
| --- | --- | --- | --- |
| FR-01 | P0 | `localbase` und heutige Consumer | **Erledigt 28.11.2026:** Kategorie-A/B/C-Migration abgeschlossen, alle Consumer migriert, LocalBase-Pilotcode zurückgebaut, Test-Harness in den Parent (`test-harness/`) verschoben, GitHub-Repo archiviert (Decision Simon: Harness in Parent, Repo archivieren). Siehe datierter Änderungsbericht 2026-11-28. |
| FR-02 | P0 | Öffentliche Organisations-, Kalender-, Capability- und Katalogverträge | **Teil 4 erledigt 20.12.2026:** Alle Apps führen `lib/PublicApi/V1/Contract.php` (APP_ID/VERSION `1.0`/`supports()`); ProductFamilyCapability deklariert `version = Contract::VERSION`; Registry `docs/contracts/public-v1-registry.md` per `tests/public-v1-registry-contract.php` gegen die Repos verifiziert (20 Einträge). Verbleibend: optionale Komfort-Consumer-Helper je Vertrag. Ursprüngliches Gate: kleinste öffentliche V1-Grenze, Aktivierungs-/Versionshandshake, Fehlersemantik und additive Kompatibilität — entschieden und testbar; keine zweite Datenquelle. |
| FR-06 | P1 | Groupfolders-Ausnahme der Berechtigungsmatrix | **Erledigt 28.11.2026 (Decision Simon):** 22.x-Ausnahme endgültig entfernt, ADR-0003-konform; unbekannte Versionen bleiben sichtbar `UNKNOWN`. |
| FR-09 | P2 | künftige externe oder Inter-App-HTTP-APIs | **Policy entschieden 28.11.2026 (Simon):** Nextcloud-Standard zuerst; nur wenn keiner genügt, versionierter OCS-/OpenAPI-Vertrag mit Autorisierung, Fehlersemantik und Kombinations-Contracts. |
| FR-10 | P1 | Alle registrierten deploybaren Apps (`config/workspace-repositories.tsv`) und deren `max-version` | **Vorgemerkt 20.12.2026:** Nextcloud 36 „Hub 27 Winter" ist offiziell für den 17.02.2027 angekündigt (Live-Event 15:00 Uhr CET / 09:00 Uhr EST). Meilensteine laut offiziellem Release-Schedule (`nextcloud-releases/server`): API-Freeze 08.01.2027, erste Beta und Feature-Freeze 12.01.2027, RC1 26.01.2027, Final 17.02.2027. Nächster Schritt: ab den Vorab-Releases (Beta/RC, `stable36`-Branch, `version.php` auf `master`) frühzeitig verfolgen, ab wann welche Änderungen im offiziellen `nextcloud/server`-Repo landen, und Vorab-Kompatibilitätschecks gegen Nextcloud 36 fahren (Skill `verify-nextcloud-future-compatibility`, isoliertes Testumfeld; kein DDEV-/Produktions-Eingriff ohne Freigabe). Verbindlicher neuer-Major-Maintenance-Gate mit `max-version`-Anhebung erst nach offiziellem stable-Release und lückenlos grünem Nachweis. |
| FR-11 | P1 | Lokale DDEV-Laufzeit (dokumentierter `nextcloud-dev`-Root) | **Currency-Check + Update 23.12.2026 (freigegeben Simon):** Neueste stabile Version laut `nextcloud-releases/server` ist v35.0.4 (2026-12-10); DDEV lief bereits 35.0.4.3 — kein Versionsrückstand. `occ upgrade` ausgeführt (needsDbUpgrade war true): jetzt `needsDbUpgrade: false`, maintenance false. **Befund behoben 23.12.2026 (freigegeben Simon):** Versions-Bumps flz_akut 0.1.0-dev.2 / flzplaner 0.7.0-rc.4 führten die liegengebliebenen dpa_log-Migrationen aus; flzbqplanung erhielt Migration 000024 (idempotenter Drop des unerwarteten Index) + Bump 0.5.0-dev.15. `occ db:schema:check`: „The live database schema matches the expected schema." `check-full` exit 0. Regelmäßiger Currency-Check gemäß `docs/workspace.md` und Skill `verify-nextcloud-future-compatibility` bleibt bestehen. |
| FR-12 | P1 | Release-Candidate-Erstellung aller registrierten deploybaren Apps (Delivery-Gates) | **Vorgemerkt 20.12.2026:** Bei jedem veröffentlichungsfähigen Release-Candidate immer maximal weit in die Zukunft testen: vollständige Kompatibilitätsmatrix über alle deklarierten Majors, die aktuelle bzw. neue Hauptversion und jede sukzessive offiziell benannte testbare Zukunftsversion (künftige Majors nur gegen `master`, wenn `version.php` die Major nennt und offizielle Release Notes existieren). Kanonisch: `AGENTS.md` (DDEV, Hosting und Delivery), `docs/workspace.md` („Nextcloud-Aktualität und Release-Kompatibilität") und Skill `verify-nextcloud-future-compatibility` (Release-Candidate-Gate). Rote, lückenhafte oder veraltete Nachweise blockieren die Veröffentlichung; die höchste zusammenhängend grüne Major wird als Ceiling berichtet, Lücken im `info.xml` sind unzulässig. |

## Datenschutz, Berechtigungen und Adminzugriff

| ID | Priorität | Systemweite Aufgabe | Gate |
| --- | --- | --- | --- |
| DP-06 | P1 | Native Files-, Share-, Groupfolders- und Calendar-Rechte zuerst über öffentliche Verträge vervollständigen; Fremd-App-Abdeckung danach ausschließlich read-only inventarisieren. | **Freigegeben 28.11.2026 (Simon):** Fremd-App-Abdeckung read-only inventarisieren. Fehlende Details bleiben sichtbar `UNKNOWN`, `UNSUPPORTED`, `partial` oder `missing`. |
| DP-08 | P1 | **Erledigt 11.12.2026:** Alle app-lokalen Processing-Kataloge vervollständigt; fachliche PDRs systemweit entschieden und aufgelöst (205 → 92 Marker, davon 0 fachliche; siehe `docs/change-report-2026-12-11.md`, 16 App-PRs). Verbleibende 92 Marker sind ausschließlich kundenlokale Entscheidungen (legal_basis 39, backup.relevance 47, business_owner 6) und bleiben laut Gate sichtbar `PRIVACY-DECISION-REQUIRED`. | Fachliche Lücken bleiben `PRIVACY-DECISION-REQUIRED`; Root-Schema und app-lokaler Katalog bleiben die einzige Wertquelle. |
| DP-09 | P1 | **Umgesetzt und nachgewiesen bis 11.12.2026; verifiziert 23.12.2026:** Retention-V2-Provider mit Holds und Wiederherstellung (Restore-Quarantäne, fail-closed bei überfälliger technischer Verifikation) in `flz_data_protection` implementiert; DB-Matrix grün auf MariaDB/PostgreSQL/SQLite (DDEV, NC 35.0.3.2); `php tests/run.php` und `node tests/run-js.mjs` in `flz_data_protection` grün (23.12.2026). Verbleibend: Store-Release nach ausdrücklicher Freigabe durch Simon (zurückgehalten); weitere app-eigene Retention-Policies nur mit eindeutigem Trigger, Datenowner, versioniertem V2-Provider, Holds und Wiederherstellungsvertrag. | Der auslieferbare Processing-Katalog führt Datenklassen, technische Fristen und offene lokale Entscheidungen. Kundenspezifische Rechtsgrundlagen, Vereinbarungen, Rollenbezeichnungen und Evidenz werden weder hardcodiert noch zum technischen DELETE-Gate gemacht. |
| DP-10 | P1 | **Umgesetzt 2026-12-08, verifiziert 23.12.2026:** Schreibende Matrix-Bedienoberfläche in `flz_permission_matrix` gemäß [ADR 0003](architecture-decisions/0003-permission-matrix-ikt-privacy-portfolio.md) (`docs/architecture-decisions/0003-permission-matrix-ikt-privacy-portfolio.md`) — Erweiterung 2026-11-27 + Owner-/Source-of-Truth-Matrix 2026-12-19: Verwaltungs-Overlay `pm-manage-overlay`, alle Schreibendpunkte über `AdminWriteService::assertOptIn` (explizites Opt-in, CSRF, app-lokales revisionssicheres Audit mit Alt-/Neuwerten), Vertragstests `AdminWriteContract*` + Lifecycle. `php tests/run.php` und `node tests/run-js.mjs` in `flz_permission_matrix` grün (23.12.2026). | Öffentlicher opt-in Verwaltungsvertrag, Audit, CSRF sowie Allow-/Deny-/Manipulations- und Lifecycle-Tests waren vor Umsetzung erforderlich — erfüllt. |

## Vorgemerkte Suite-Module

Diese Vorhaben sind nicht freigegeben. Vor Arbeit sind Produktgrenze, Owner,
Daten, Rechte, Datenschutz, Runtimegrenze und Releaseweg zu entscheiden.

| ID | Vorhaben | Nächste Entscheidung |
| --- | --- | --- |
| ZM-03 | Personalbedarfsprognose (flz_prognose) | **Beauftragt 28.11.2026 (Simon), als Nächstes nach DP-09:** Kennzahlen, Quelle, Zeitbezug, Mindestmengen und Fehlinterpretationsschutz festlegen. |
| ZM-04 | Kapazitäts-/Fallbackplanung (flz_kapazitaet) | **Entschieden 28.11.2026 (Simon):** Kategorie-B-eigene App gemäß ADR 0001 (Vorschlag freigegeben); Kopplung zu anderen Apps ausschließlich über öffentliche V1-Verträge. |
| ZM-05 | Aggregierte Berichte (flz_berichte) | **Datenschutzkonzept verbindlich entschieden 28.11.2026 (Simon):** Empfänger = Gruppen mit Berichtspflicht; k≥5-Mindestschwelle pro Aggregationszelle; Export nur PDF/CSV direkt im Browser (kein Massenexport/E-Mail); keine Persistenz (pro Aufruf neu berechnet); Audit-Log nur Berichtstyp + Empfängergruppe. |
| ZM-07 | Recruitment–BQ-Integration | **Entschieden 28.11.2026 (Simon):** minimaler einseitiger Vertrag beibehalten — recruitment schreibt in `bq_hiring_event_inbox` (flzbqplanung), read-only, kein Rückkanal. |
| ZM-08 | BR-Sprechstundenbuch | **Umgesetzt bis v0.1.0-dev.9 (28.11.2026):** Datenmodell, 7 konfigurierbare Bereiche, fail-closed BR-Rechtevertrag, Art. 6 Abs. 1 lit. c + Retention (Amtszeitende + 1 Jahr, RetentionJob) plus manuelles Löschrecht (dev.9), Sprechstundenbericht an brtop (V1); Store-Release manuell durch Simon. |
| ZM-09 | Raumbuchung aus dem Kalender (flzcalendar × flzrooms) | **Candidate — entschieden 26.12.2026 (Simon), nicht freigegeben zur Umsetzung:** Integrationsmodell Option A (flzrooms-V1-Eventvertrag, fail-closed, Konflikt-SSOT in flzrooms, live Verfügbarkeit); Sichtbarkeit streng im Org-Betrieb (`room.read`-Katalogfilter, `booking.title.read` für Buchungsdaten im Kalender), Standalone-Default bleibt; CalDAV-Ressourcen als separater späterer Baustein. Umsetzung erst nach gesondertem Auftrag; Details in `flzcalendar/ROADMAP.md` MKT-CAL-04 und `flzroom/ROADMAP.md` ROOM-CAL-01. |

ZM-02 (DPA-Fallsteuerung) ist als erster Pilot freigegeben (27.11.2026) und wird
im zuständigen App-Repository `flz_dpa` geführt; ZM-06 (Suiteweite
Lokalisierung) ist entschieden — siehe `docs/change-report-2026-11-27.md`.
ZM-08 (BR-Sprechstundenbuch) wurde am 28.11.2026 beauftragt und wird im eigenen
App-Repository `brsprechstundenbuch` geführt (Scaffold auf main, fachliche
Funktionen nach `brsprechstundenbuch/ROADMAP.md`).

Für alle personalbezogenen Zukunftsmodule gelten vor einer Produktentscheidung:
keine Leistungs- oder Vermittlungsscores, Rankings, Blacklists, Diagnosen,
individuellen Ausfallprognosen oder automatischen Personalentscheidungen.

## Release-Rollouts

| ID | Priorität | Systemweite Aufgabe | Gate |
| --- | --- | --- | --- |
| RR-01 | P1 | **Beauftragt 01.12.2026 (Simon); Stand 23.12.2026: Handbuch-Vertrag erfüllt** — `scripts/check-app-manuals` meldet 19/19 Apps vollständig (HANDBUCH.md, Anwender-/Admin-Abschnitte, synthetische-Daten-Hinweis, Screenshot-Manifest). Verbleibende app-spezifische Ausbauten gehören in das jeweilige App-`ROADMAP.md`. | Release-Gates (`scripts/build-flz-full-suite-release.sh`, `scripts/build-app-store-candidate.sh`, `scripts/verify-flz-full-suite-delivery.sh`) blockieren, bis `scripts/check-app-manuals` für jede App grün ist; das PDF liegt als `<app>/docs/manual/HANDBUCH.pdf` im App-Archiv und als `manuals/<app>-handbuch.pdf` im Suite-Release. |
| DC-01 | P1 | **Beauftragt 19.12.2026 (Simon); Stand 23.12.2026: appweise umgesetzt und verifiziert.** 18 Apps besitzen Demo-Packs mit Install + Cleanup (Admin-Oberfläche + `occ`, CSRF, Admin-Check, ausdrückliche Bestätigung, Contract-Tests für das flz_shared-Event `DemoContentStateChangedEvent`, Negativtests); `orgsuite` dokumentiert die begründete Nichtanwendbarkeit (reine Suite-Infrastruktur, hört das Event, kein eigenes Pack — `orgsuite/ROADMAP.md` 2026-12-19). Zentrale DPO-Steuerung im Adminbereich von `flz_organization` mit Fallback-Regel (deny by default, fail-closed). Demo-Daten synthetisch, Demokonten in der Suite-Registry, Cleanup rückstandsfrei. | Pro App TDD (test-driven-change) war erfüllt; `check-full` exit 0 über alle Apps (23.12.2026). |

## Public Repository Readiness (Qualitätstransfer aus flzrooms, 2026-12-20)

Erkenntnisse aus dem Public-Repository-Readiness-Lauf von `flzrooms`
(Referenzimplementierung, Review 2026-12-20 abgeschlossen). Planung-only:
keine Umsetzung in anderen Apps ohne eigenen Auftrag. Prioritäten bewusst
offen — keine eigene Priorisierung durch diesen Eintrag.

| ID | Priorität | Systemweite Aufgabe | Gate / Referenz |
| --- | --- | --- | --- |
| PRR-01 | P2 | **Erledigt 23.12.2026:** `scripts/check-l10n-catalogs` zentral in `check-fast` verankert — `node --check` über alle `l10n/*.js` plus JSON/JS-Schlüsselkonsistenz pro Locale. Katalog-Drift in 16 Apps durch Regeneration der `l10n/*.js` aus den `l10n/*.json` (Nextcloud-Standardformat) behoben; Gate grün über alle Apps. | Referenz: `flzrooms/tests/run-js.mjs` (Gate seit 2026-12-20, alle 4 Kataloge parsen). Vertragstest: `tests/check-prr-gates-contract.sh`. |
| PRR-02 | P2 | **Zentralgate gebaut und verankert 23.12.2026:** `scripts/check-asset-references` läuft in `scripts/check-fast` — jede via `addScript`/`addStyle` referenzierte Datei muss als `js/<name>.js` bzw. `css/<name>.css` existieren (151 Referenzen über alle Apps grün). | Referenz: `flzrooms/tests/Ui/AssetReferenceContractTest.php` (37 Referenzen OK). Vertragstest: `tests/check-prr-gates-contract.sh`. |
| PRR-03 | P2 | **Erledigt 23.12.2026:** `scripts/check-public-docs-hygiene` zentral in `check-fast` verankert — Markdown-Linkcheck (Anker werden korrekt abgetrennt) plus Scan auf absolute Home-Pfade in öffentlichen Dokumenten aller Apps. Befunde behoben: `/home/`-Pfade in ROADMAP.md (brtop, brstunden, flz_permission_matrix, flz_data_protection) und flzibf/README.md portabel umgeschrieben; Gate grün über alle Apps. | Referenz: `flzrooms/tests/check-markdown-links.sh` (grün 2026-12-20). Vertragstest: `tests/check-prr-gates-contract.sh`. |
| PRR-04 | P2 | **Erledigt 23.12.2026:** `scripts/check-version-consistency` zentral in `check-fast` verankert — vergleicht `info.xml`-Version, neuesten semver Git-Tag und obersten CHANGELOG-Eintrag pro App; Abweichungen werden als WARN sichtbar gemeldet (exit 0, strukturelle Fehler failen hart). Aktuelle WARNs u. a.: flzurlaub info.xml 0.8.3 vs. Tag v0.8.4; CHANGELOG-Lücken bei getagten Apps (brsprechstundenbuch, flzcalendar, flzurlaub, flz_organization, flzrecruitment); Dev-Apps ohne Tag (dev-Versionen, noch unreleased). Store-Version bleibt externe Prüfung beim Release. | Referenz: `flzrooms/docs/store-readiness.md` Abschnitt „Release-Vorbereitung 0.13.7". Vertragstest: `tests/check-prr-gates-contract.sh`. |
| PRR-05 | P2 | **Erledigt 23.12.2026:** wiederverwendbarer Standard als `docs/public-repository-readiness.md` — README-Struktur de/en, Store-Metadaten ohne pauschale Rechtsversprechen, Community-Dateien (CONTRIBUTING, SECURITY, Issue-Templates), Hygiene-Regeln mit Verweis auf die zentralen Gates PRR-01/02/03/04. Referenzimplementierung: `flzrooms`. App-spezifische Ausprägungen bleiben im jeweiligen App-`ROADMAP.md`. | Referenz: `flzroom/README.md`, `README.de.md`, `CONTRIBUTING.md`, `SECURITY.md`, `.github/ISSUE_TEMPLATE/`. |
| PRR-06 | P2 | **Widerlegt 23.12.2026:** Der PDF.js-Loader `flz_shared/packages/browser/src/pdfjs-loader.js` wird doch referenziert — `brstunden` (templates/index.php, templates/admin.php, js/admin-form.js) und `flzrecruitment` nutzen `shared/pdfjs-loader` aktiv (inkl. `PdfJsAssetContractTest`). Die Prüfung vom 2026-12-20 war lückenhaft. Entfernung unterbleibt; stattdessen greift das zentrale Asset-Reference-Gate (PRR-02) jede Referenz ab. | Referenz: `flz_shared/packages/browser/src/pdfjs-loader.js`, `packages/pdfjs/dist-manifest.json`. |
