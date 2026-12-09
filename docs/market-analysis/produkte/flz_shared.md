# Produktanalyse: flz_shared (Kategorie-A-Bibliothek)

Analysedatum: 2026-12-06 (UTC). Quellbasis: `inventar/_plattform-uebersicht.md` + `inventar/flz_shared.md`; Recherche-Kürzel: **[ECO-Q..]** = `recherche/nextcloud-oekosystem-openDesk.md`. Markierungen übernommen.

## Steckbrief (aus inventar/flz_shared.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | kein App-Repo — eigenständig versioniertes Quell-Repo für Kategorie-A-Pakete (ADR 0001); „keine Nextcloud-App … nicht als gemeinsame Laufzeit installiert" | `flz_shared/README.md` |
| Version | 0.5.0 (unreleased); released Bundles 0.2.0 (l10n), 0.3.0 (pdfjs-loader), 0.4.0 (tabs, AdminAccess-Zentralisierung) in Consumern ausgerollt | CHANGELOG.md |
| Status / Store | zentrale Quelle; **nicht im Store** (Library); wird pro Consumer app-lokal namespace-isoliert gebündelt mit Lock (`flz-shared.lock.json`), kein Path-Repo, kein gemeinsames vendor/ | inventar „Status"; ADR 0001 |
| Lizenz | AGPL-3.0-or-later | inventar |
| NC-Support | keine NC-Laufzeit (reine PHP/JS-Bibliothek); PHP >= 8.3; Consumer auf NC 33–35 | inventar |
| LOC | PHP-Runtime: 1.060 LOC / 16 Klassen; Browser: 633 LOC / 8 Module; pdfjs: gepinnte dist-Teilmenge (pdfjs-dist@6.2.108, sha512 + Baumhash); Tests: 5 PHP + 1 mjs | inventar „Umfang" |
| Tabellen | keine — AdminAccess-Repository erwartet app-lokal injizierten Tabellennamen (Tabelle/Migration bleiben Kategorie C) | inventar „Datenmodell"; ADR-0004-Amendment |
| Deps | keine; Consumer (PHP-Runtime, 16 Apps): brsprechstundenbuch, brstunden, brtop, flz_akut, flz_berichte, flz_dpa, flz_kapazitaet, flz_prognose, flzcalendar, flzplaner, flzroom, flzurlaub, flzrecruitment, flzbqplanung, flz_data_protection, flz_permission_matrix; AdminAccess in 9 Apps, SuiteNavigation 0.5.0 in 14 Apps | inventar „Cross-App-Integrationen" README:78-96 |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Interne Entwicklungs-Infrastruktur — kein Produkt. Kategorie-A-Quelle nach ADR 0001 für gebündelte Bausteine: `AdminAccess` (ADR-0004-Vertrag: temporärer Admin-Vollzugriff, ≤24 h serverseitig, Freigabe nur durch Manager-Policy-Gruppe, default `Datenschutzbeauftragte`, deny-by-default, app-lokales Audit), `SuiteNavigation` 0.5.0 (`SuiteMenuReader` über öffentliche `OCP\CapabilitiesManager`-API + `StandaloneNavigationListener` mit verbindlicher Consumer-Fallback-Regel), Browser-Module (api-client, model, repository, ui, overlay, tabs, l10n, pdfjs-loader) (inventar „Implementierter Funktionsumfang").
- **Zielgruppe:** eigene App-Entwicklungsteams (16 Consumer-Repos).
- **Kernproblem:** Achtfache app-lokale Duplikation des AdminAccess-Vertrags und 14 app-lokale Navigation-Listener-Kopien — gelöst durch zentrale, namespace-isolierte, gelockte Build-Artefakte (`flz_shared/scripts/build-app-bundle.php` mit stabilem Lock + Quell-Digest) (inventar).

## Implementierter Kernumfang (kurz, mit Nachweis)

- `flz_shared/packages/php-runtime/src`: 16 Klassen — AdminAccess/* (Service, Manager + Policy, Checker, generischer Controller, DB-Repository mit injiziertem Tabellennamen, Denied-Exception), SuiteNavigation/*, `Controller/ApiResponder.php`, `Model/ModelApiTrait.php`, `Service/AppLogger.php`, `Service/DemoAccountProvisioningService.php`, `Service/GroupProvisioningService.php` (inventar).
- `flz_shared/packages/browser/src`: 8 Module (633 LOC); `flz_shared/packages/pdfjs`: gepinnte Teilmenge byte-identisch per `--component=pdfjs` (inventar).
- Build: `flz_shared/scripts/build-app-bundle.php` schreibt stabilen Lock (Paketname/Version/Quell-Digest/Zielnamespace), überschreibt bestehende Ziele nicht (README:22-58).
- Getestet: 6 Testdateien (deterministische Ausgabe, isolierte Namen, Digests, ein app-lokaler Autoloader) + `composer validate --strict` + `node --check`; Parent-Check `tests/check-app-local-admin-full-access-contract.sh` verhindert Re-Duplizierung (ADR-0004-Amendment). **Offen:** AdminAccess-Audit-Logging im PHP-Paket + Re-Roll in 10 Consumer (CHANGELOG 0.5.0) (inventar).

## Funktionsvergleichsmatrix

flz_shared ist keine marktfähige Einheit; Vergleich als „Make-vs-Buy" der Build-/Bundle-Strategie:

| Kriterium | flz_shared (Kategorie-A-Bundle mit Lock) | Composer-Path-Repository / gemeinsames vendor/ | Monorepo mit gemeinsamem Code | Kopie pro App (Status quo ante) | NC Store: „Shared-Library"-Apps |
| --- | --- | --- | --- | --- | --- |
| Fachlicher Umfang | ja — AdminAccess-Vertrag + SuiteNavigation + UI-Primitives [INV] | ja — technisch, aber Store-inkompatibel | ja | ja, aber divergent | unbekannt — Store kennt keine App-App-Abhängigkeiten (ADR 0001 Store-Vertrag); „Library-Apps" als solche nicht recherchiert [STORE][UNBEKANNT] |
| Bedienbarkeit/Einrichtung | ja — ein Build-Kommando pro App, Lock prüfbar [INV] | ja — einfach, aber unsignierte Artefakte | ja | nein — 8-fache Pflege des AdminAccess-Codes (inventar) | unbekannt |
| Rollen/Berechtigungen | ja — AdminAccess implementiert ADR-0004 zentral (deny-by-default, ≤24 h, DSB-Freigabe) [INV] | neutral | neutral | nein — Drift-Risiko je Kopie | unbekannt |
| Datenschutz/Datenhoheit | ja — keine eigenen Daten; Audit bleibt app-lokal [INV] | neutral | neutral | nein — inkonsistente Audit-Qualität möglich | unbekannt |
| Integrationen/Schnittstellen | ja — SuiteMenuReader konsumiert orgsuite `SuiteMenuCapability` über öffentliche OCP-API [INV] | neutral | neutral | nein — 14 Listener-Kopien | unbekannt |
| Automatisierung/Dokumenterzeugung | ja — reproduzierbarer Build mit Digest [INV] | teil | teil | nein | unbekannt |
| Portabilität/Export | ja — portabel in jede NC-Version der Consumer (33–35); namespace-isoliert [INV] | nein — Store-Signatur bricht bei gemeinsamem vendor/ (ADR 0001) | nein — gleiches Problem | ja, aber unkontrolliert | unbekannt |
| Betrieb/Wartung | teil — Update der Bibliothek erfordert neue Releases aller betroffenen Apps (Kategorie-A-Nachteil, inventar „Einschaetzung") | ja — ein Update | ja | nein — Pflege x N | unbekannt |
| Preismodell | ja — AGPL, intern; kein Store-Eintrag nötig [ECO-Q16][FACT] | ja — OSS | ja — OSS | ja | ja — Store kostenlos [ECO-Q16/Q17][FACT] |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** Composer-Path-Repos/Monorepos sind schneller zu iterieren (ein Deploy statt Re-Roll in bis zu 16 Consumer) [EIGENE-ANNAHME auf Basis inventar „Einschaetzung"].
- **Schlechter:** Gemeinsames vendor//Path-Repo ist mit der NC-Store-Signatur inkompatibel (ADR 0001 Store-Vertrag: signierte Apps dürfen keine gemeinsamen, nicht signierten Artefakte teilen) — Kopie-pro-App führt zu Drift (belegt: 8 AdminAccess-Duplikate vor 0.4.0, inventar).

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

- Reproduzierbarer Build mit Lock + Quell-Digest; Parent-Check verhindert Re-Duplizierung des AdminAccess-Vertrags (inventar; ADR-0004-Amendment).
- Kategorie-A-Disziplin: kein Path-Repo, kein gemeinsames vendor/ — Store-kompatibel (ADR 0001) [INV].
- Bedienungsbeständigkeits-Gate: jede sichtbare UI-Änderung nennt die 14/10 Consumer und wird je Consumer gegen Bedienungsregression geprüft (README:88-96) [INV].
- **Als Produkt:** keine — es gibt keinen marktfähigen „Bibliotheks-App"-Wettbewerber im Store; der Store-Mechanismus (Signatur, keine App-App-Abhängigkeiten) macht ein externes „Shared-Library-Produkt" faktisch unmöglich [ECO-Q16/Q18/Q19][FACT].

## Was ist laengst Marktstandard (kein USP)?

- Gebündelte, namespace-isolierte Vendor-Bundles pro App sind Standard bei NC-Store-Apps (Code-Signing erfordert app-eigene signierte Archive) [ECO-Q18/Q19][FACT]. Composer/PSR-4 für PHP-Bibliotheken ist Ökosystem-Standard [FACT, implizit ECO-Q18].

## Relevante fehlende Funktionen

- AdminAccess-Audit-Logging im zentralen PHP-Paket (strukturierter Log-Kontext actor/UID/Zeitraum; DB-Audit bleibt autoritativ) + Re-Roll in 10 Consumer (CHANGELOG 0.5.0) [INV].
- Release von 0.5.0 als versioniertes Paket (wann, ist offen) [INV „Unbekannt"].

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Kein gemeinsames vendor/ oder Path-Repository als Liefermodell** — Store-Signatur bricht (ADR 0001) [INV].
- **Kein Store-Listing als „App"** — keine Laufzeit, keine appinfo; Store-Regeln verlangen signierte App-Archive [ECO-Q16/Q18][FACT].
- **Keine neuen Bausteine ohne zwei semantisch gleiche Verwendungen** — Kategorie-A-Regel (ADR 0001 Workflow), verhindert Bibliotheks-Bloat [INV].

## Unnoetige Komplexitaet (aus Inventar)

- Re-Roll-Kosten: jede sichtbare UI-Änderung erfordert neue Releases aller betroffenen Apps (bis zu 16 Consumer) — struktureller Kategorie-A-Nachteil [INV „Einschaetzung"]. pdfjs-Pinning mit sha512/Baumhash ist sicher, aber Pflegeaufwand für eine reine Viewer-Komponente [INV].

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 4/5** — produktiv in 16 Consumern ausgerollt (0.4.0-Bundles), Tests + Parent-Check etabliert; 0.5.0 unreleased mit offenem Logging-Task [INV].
- **Marktattraktivität: 1/5 als Produkt, 5/5 als interne Infrastruktur** — kein Markt für eine interne Bibliothek; der Wert ist Kostenvermeidung (8 Duplikate → 1 Vertrag) und Store-Kompatibilität, nicht Umsatz [EIGENE-ANNAHME auf Basis ADR 0001 + ECO-Q18][FACT].

## Empfehlung

- **Nicht vermarkten — intern priorisiert pflegen.** **Form:** weder Einzelprodukt noch Bundle; bleibt Kategorie-A-Quelle (ADR 0001). **Nextcloud-exklusiv: ja** (OCP/Capabilities-basiert). „Aufgeben" nein — aber strikt bei der Kategorie-A-Regel bleiben: keine neuen Module ohne zwei Verwendungen; AdminAccess-Logging-Task (0.5.0) vor nächstem Re-Roll abschließen [INV]. Keine externe Publikation als „Library-as-a-Service" — der Store-Mechanismus macht das obsolet [ECO-Q16/Q18][FACT].
- Begründung: Daten zeigen klaren internen Nutzen (16 Consumer, verhinderte Re-Duplizierung via Parent-Check) und klaren Nicht-Markt (keine Store-Library-Apps möglich) [INV; ECO-Q18][FACT].

## Quellen (URLs mit Abrufdatum 2026-12-06)

- App Store Developer Guide (SPDX-Lizenzen, CSR-Prozess, signierte Releases) — https://nextcloudappstore.readthedocs.io/en/latest/developer.html (2026-12-06) [ECO-Q18]
- App Store Rules — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html (2026-12-06) [ECO-Q16]
- appstore / app-certificate-requests Repos — https://github.com/nextcloud/appstore ; https://github.com/nextcloud/app-certificate-requests (2026-12-06) [ECO-Q19]
- Monetarisierung — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/monetizing.html (2026-12-06) [ECO-Q17]
- Interne Nachweise: inventar/flz_shared.md, inventar/_plattform-uebersicht.md (2026-12-06)
