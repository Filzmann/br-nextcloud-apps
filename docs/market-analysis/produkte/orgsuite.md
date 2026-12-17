# Produktanalyse: orgsuite („Filzmann Hub")

Analysedatum: 2026-12-06 (UTC). Quellbasis: `inventar/_plattform-uebersicht.md` + `inventar/orgsuite.md`; Recherche-Kürzel: **[ECO-Q..]** = `recherche/nextcloud-oekosystem-openDesk.md`, **[STORE]** = `recherche/nextcloud-app-store-planung.md`, **[P]** = `recherche/preismodelle-plattformen.md`. Markierungen übernommen.

## Steckbrief (aus inventar/orgsuite.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `orgsuite` / „Filzmann Hub" | appinfo/info.xml |
| Version | `0.4.0-rc.1` (rc; CHANGELOG nur „Unreleased") | inventar „Status" |
| Status / Store | rc; Store-Kandidat gebaut (Welle nc35-rc20261204-01), nicht signierbar, **kein Upload**; mitgelieferte Infrastruktur der Full Suite, kein separat vermarktetes Fachprodukt; Installer aktiviert sie ab zwei aktiven FLZ-Fachprodukten | inventar „Status"; `flz-full-suite/docs/ARCHITECTURE.md` |
| Lizenz | AGPL | `info.xml` |
| NC-Support | NC 33–35, PHP min 8.3 | info.xml |
| LOC | lib/ 1.895 LOC PHP, 24 Klassen; js/ 739 LOC; Tests: 37 PHP-Dateien + JS-Suite | inventar „Umfang" |
| Tabellen | **keine** — AppConfig + AppData (Icons) | inventar „Datenmodell" |
| Deps | keine deklarierten; Provider von `SuiteMenuCapability`/`SuiteTargetCatalog` (Consumer: alle 14 Fachapps via flz_shared `SuiteNavigation`); Consumer von flz_data_protection V1 (lazy ProcessingMetadata) | inventar „Oeffentliche APIs" |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Navigations-/Admin-Hub („Filzmann Hub") für eine Familie von Fachapps auf einer Nextcloud-Instanz: gemeinsame FLZ-/BR-Hauptnavigation, horizontales Quermenü, konfigurierbare Suite-Labels/Icons, externe Admin-Links, kanonischer Produktkatalog (`orgsuite/resources/flz-product-catalog.json` mit 8 Suite-Einträgen) — ausdrücklich **„keine Fachdaten, keine Fachrechte"** (inventar; `docs/architecture.md`; manuelle Abnahme prüft genau das, README:41-44).
- **Zielgruppe:** Admins von Multi-App-Instanzen (Portfolio mit BR-Bezug: FLZ-Suite + BR-Suite, z. B. „Personalrat"); Endnutzer indirekt über Navigation.
- **Kernproblem:** Sobald mehrere Apps desselben Herstellers auf einer Instanz laufen, zerfasert die Navigation; ohne Hub verschwinden Apps „still" oder jede App baut eigene Menüs — das dokumentierte Gegenmittel ist die verbindliche Consumer-Regel (seit 2026-12-01): eigene Navigation, wenn orgsuite inaktiv / Menü aus / eigene ID nicht in `menu_apps` — „kein stilles Verschwinden" (inventar; `docs/architecture.md`). Marktseitig: Suites (M365, Google Workspace, openDesk) lösen genau dieses Problem plattformseitig [ECO-Q43][FACT].

## Implementierter Kernumfang (kurz, mit Nachweis)

- Einstiegsseiten `entry#flz` (`/flz`), `entry#br` (`/br`), Top-Bar-Quermenü, konfigurierbarer App-Menüeintrag (Default „Filzmann") — appinfo/routes.php, `orgsuite/lib/Listener/NavigationListener.php`.
- Versionierter Produktkatalog `orgsuite/resources/flz-product-catalog.json` (Produkt-ID, Typ, Reihenfolge, Route, Standalone/Menu/Bundle-Flags); Governance-Apps und Pilots **noch nicht katalogisiert** (inventar).
- `SuiteMenuCapability` (`menu_enabled`, `menu_apps.flz|br`) über öffentliche `ICapabilitiesManager`-API; Consumer-Regel in flz_shared 0.5.0 `SuiteNavigation` bei 14 Apps verbindlich (inventar; _plattform-uebersicht.md §5).
- Admin-Bereich: externe HTTPS-Links (anlegen/aktivieren/entfernen, Reihenfolge per Drag-and-drop/Tastatur), Suite-Labels, Suite-Icons (Monogramm-SVG dynamisch oder Upload ≤256 KB, sanitär validiert, CSP `default-src 'none'`) — appinfo/routes.php.
- Verlinkung auf flz_organization-Admin (Organisation liegt dort, nicht in OrgSuite) (README:20-22).
- Lazy `ProcessingMetadataProvider` + resources/privacy-processing.json (inventar).
- Getestet: 37 PHP-Tests inkl. Icon-/Label-/Navigations-Tests; manuelle Abnahme; **offen:** Staging-Abnahme (Haupteinstiege, Quermenüs, Standalone-/Mehrproduktzustände) (ROADMAP) (inventar).

## Funktionsvergleichsmatrix

| Kriterium | orgsuite (Filzmann Hub) | Nextcloud Core Navigation/Dashboard | openDesk-Komponenten-Navigation (ZenDiS) | M365 / Google Workspace App-Launcher | Dedizierte „App-Hub"-Apps im NC Store |
| --- | --- | --- | --- | --- | --- |
| Fachlicher Umfang (Multi-App-Navigation + Katalog + Admin-Hub) | ja — für FLZ/BR-Suite, aber nur 8 katalogisierte Einträge; Governance-Apps/Pilots fehlen [INV] | teil — NC-Hauptnavigation + Dashboard für Core-Apps [STORE: calendar 0,94/75 featured etc.][FACT] | ja — zentral kuratierte Komponenten-Navigation des Bundes (Nextcloud + OX + Collabora + Element + XWiki …) [ECO-Q43/Q44][FACT] | ja — reifster App-Launcher/Suite-Hub [FREMD-SCHAETZUNG preismodelle §3] | unbekannt — Keyword-Scan über 1.050 Store-Apps fand keine dedizierte Multi-App-Hub-App [STORE][UNBEKANNT] |
| Bedienbarkeit/Einrichtung | ja — Admin-UI für Labels/Icons/Links, CSRF, serverseitige Validierung; dynamisches Menü [INV] | ja — Standard | ja — Deployment-Helm, vorkonfiguriert [ECO-Q43][FACT] | ja | unbekannt |
| Rollen/Berechtigungen | ja — Navigation erteilt ausdrücklich **keine Rechte**; Admin nur native NC-Admins; Zielberechtigungen bleiben in Fachapps [INV; flz-full-suite ARCHITECTURE.md:43-53] | ja — NC-Rollen | ja — Univention/Keycloak SSO [ECO-Q43][FACT] | ja | unbekannt |
| Datenschutz/Datenhoheit | ja — keine Fachdaten, nur AppConfig/Icons; Self-Hosted AGPL [INV] | ja [ECO-Q18][FACT] | ja — OSS, Apache-2.0-Deployment, Bund [ECO-Q38/Q43][FACT] | nein — US-Cloud [FREMD-SCHAETZUNG] | unbekannt |
| Integrationen/Schnittstellen | ja — öffentlicher Capability-Vertrag `SuiteMenuCapability` + `SuiteTargetCatalog`, von 14 Apps konsumiert [INV] | teil — NC-Capabilities/Navigation-APIs [ECO-Q18] | ja — Helm/Release-Matrix [ECO-Q46][FACT] | ja — proprietär [UNBEKANNT] | unbekannt |
| Automatisierung/Dokumenterzeugung | nein — keine; Doku separat in flz-full-suite [INV] | nein | ja — Deployment-Automatisierung [ECO-Q43] | ja | unbekannt |
| Portabilität/Export | ja — AppConfig/JSON-Katalog exportierbar, Self-Hosted [INV] | ja | ja — openCode-Repos [ECO-Q39][FACT] | teil — Data Act ab 2027 [ECO-Q68/Q70][FACT] | unbekannt |
| Betrieb/Wartung | ja — keine Tabellen, keine Jobs; Staging-Abnahme offen [INV] | ja — Core [ECO-Q14][FACT] | ja — ZenDiS-Partnerbetrieb ab 2027 [ECO-Q50/Q51][FACT] | ja — SaaS | unbekannt |
| Preismodell | ja — AGPL, Teil der Suite-Bundles; Store kostenlos [ECO-Q16/Q17][FACT]; kein eigenes Store-Ziel geklärt [INV] | ja — AGPL Community [ECO-Q18][FACT]; Enterprise ab 71,29 €/Nutzer/Jahr [ECO-Q7][FACT] | ja — Community gratis (openCode), Enterprise auf Anfrage [ECO-Q38/Q39][FACT] | nein — M365/Workspace Listenpreise [preismodelle-plattformen.md §2/§3][FACT] | unbekannt |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** openDesk und M365/Google zeigen, wie ein **plattformweiter** Hub mit zentralem Deployment, SSO und hunderten von Komponenten aussieht [ECO-Q43][FACT] — orgsuite ist bewusst auf die eigene App-Familie beschränkt. Nextcloud Core liefert die Basis-Navigation für alle Store-Apps [STORE][FACT].
- **Schlechter:** Reine Plattform-Hubs (Core, M365) kennen keine BR-spezifische Suite-Struktur (FLZ/BR-Labels, eigene Gremien-Navigation) und keine verbindliche fail-closed Consumer-Regel für Dritt-Apps — genau die Nische von orgsuite [INV][EIGENE-ANNAHME]. M365/Google binden an US-Cloud und Abo-Kosten [preismodelle-plattformen.md][FACT].

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

- Capability-basierter `SuiteMenuCapability`-Vertrag mit **verbindlicher Consumer-Fallback-Regel** (kein stilles Verschwinden von Menüzielen) — umgesetzt in flz_shared 0.5.0 bei 14 Consumer-Apps [INV; _plattform-uebersicht.md §5]. Kein NC-Store-Wettbewerber mit vergleichbarem öffentlichen Hub-Vertrag dokumentiert [STORE][UNBEKANNT].
- „Keine Fachdaten, keine Fachrechte" — explizit in Architektur und manueller Abnahme verankert [INV].
- Konfigurierbare BR-Suite (Labels/Icons, z. B. „Personalrat") — für andere Gremien erweiterbar [INV].
- Konfigurations-only (keine Tabellen) + sanitär validierte Icon-Uploads mit CSP `default-src 'none'` [INV].

## Was ist laengst Marktstandard (kein USP)?

- Zentrale Navigation/App-Launcher in Suite-Plattformen (M365, Google, openDesk, NC Dashboard) [ECO-Q43][FACT]; AGPL-Store-Apps kostenlos [ECO-Q16/Q17][FACT]; „Navigation erteilt keine Rechte" ist plattformweites Prinzip [INV].

## Relevante fehlende Funktionen

- Governance-Apps (flz_organization, flz_permission_matrix, flz_data_protection) und Pilots (flz_dpa, flz_prognose, flz_berichte) **noch nicht im Produktkatalog** — Aufnahme jeweils gesonderter Cross-App-Auftrag [INV].
- Staging-Abnahme auf realitätsnahem System offen (ROADMAP) [INV].
- BR-Suite für weitere Gremien: Produktentscheidung offen [INV „Unbekannt"].
- Kein eigenes Store-Ziel geklärt [INV „Unbekannt"].

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Keine Fachdaten, keine Fachrechte, keine fachliche Logik in orgsuite** — dokumentierte Architekturentscheidung (docs/architecture.md:9-68; manuelle Abnahme prüft es); jede Ausnahme würde die klare Rollentrennung Hub vs. Fachapps aufweichen [INV].
- **Kein eigener Login/SSO** — dafür Univention/Keycloak im openDesk-Stack bzw. NC-eigene Auth [ECO-Q43][FACT]; Doppelung wäre unnötige Komplexität [EIGENE-ANNAHME].
- **Kein eigenes Store-Produkt auf Biegen und Brechen** — Installer aktiviert orgsuite automatisch ab zwei Fachprodukten; ein Store-Listing ohne Fachapps wäre leer [INV].

## Unnoetige Komplexitaet (aus Inventar)

- Gering: 1.895 LOC, keine Tabellen. Icon-Upload-Pipeline (sanitäre SVG-Validierung, CSP, dynamische Monogramme) ist für reine Navigation „nice to have" — aber Branding ist im Public Sector/BR-Kontext relevant (sichtbare Suite-Identität) [INV][EIGENE-ANNAHME]. Katalog-Pflege für 8 Einträge + gesonderte Aufnahme weiterer Apps ist organisatorischer Overhead [INV].

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 3/5** — rc (0.4.0-rc.1), 37 Tests, aber Staging-Abnahme offen, kein Store-Release, Katalog unvollständig [INV].
- **Marktattraktivität: 2/5 als Einzelprodukt, 4/5 als Suite-Infrastruktur** — als eigenständiges Produkt praktisch nicht vermarktbar (Hub ohne Apps ist leer; Store-Nische „Multi-App-Hub" unbesetzt aber ohne Zugkraft allein [STORE][UNBEKANNT]). Als mitgelieferte Infrastruktur der Full Suite („sieben Apps unter einer Navigation") ist er der sichtbare Klammer-Wert des Bundle-Angebots [inventar/flz-full-suite.md]. Markt für souveräne Suite-Alternativen wächst (openDesk 8.475 produktiv, ~200.000 Lizenzen [ECO-Q48/Q50][FACT]) — orgsuite adressiert davon nur die private/mittelständische Nische.

## Empfehlung

- **Zurueckstellen als Einzelprodukt; priorisiert weiterentwickeln als Bundle-Infrastruktur.** **Form:** ausschließlich **Bundle/Suite** (mitgeliefert ab 2 aktiven Fachprodukten, Teil jedes Produktbundles der Full Suite) — **nicht** als Nextcloud-Store-Einzelprodukt bewerben. **Nextcloud-exklusiv: ja** — Capability-Vertrag ist OCP-spezifisch. Kein eigener Store-Upload forcieren, solange Governance-Apps/Pilots nicht katalogisiert sind (sonst leere Versprechen) [INV]. Monetarisierung indirekt über Suite-Vertrieb (Support/Installation), nicht über die App.
- Begründung aus den Daten: Hub ohne App-Familie hat keinen standalone-Wert [STORE][UNBEKANNT]; als Suite-Klammer ist der Nutzen belegt (14 Consumer, verbindliche Fallback-Regel, Delivery-Gate) [INV; inventar/flz-full-suite.md].

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Nextcloud App Store API — https://apps.nextcloud.com/api/v1/apps.json (2026-12-06) [STORE]
- openDesk Deployment Releases (Komponenten, NC 33.0.9, Helm) — https://gitlab.opencode.de/bmi/opendesk/deployment/opendesk/-/releases (2026-12-06) [ECO-Q43]
- openDesk FAQ/Roadmap — https://www.opendesk.eu/en/faq ; https://www.opendesk.eu/en/roadmap (2026-12-06) [ECO-Q38]
- openDesk Release Matrix — https://releases.opendesk.eu/ (2026-12-06) [ECO-Q46]
- BT-Drs. 21/5502 / hib 1170242 (8.475 produktiv) — https://dserver.bundestag.de/btd/21/055/2105502.pdf ; https://www.bundestag.de/presse/hib/kurzmeldungen-1170242 (2026-12-06) [ECO-Q47/Q48]
- 200.000 Lizenzen — https://borncity.com/news/opendesk-mehr-als-200-000-verkaufte-lizenzen-zwingen-zendis-zum-umbau/ (2026-12-06) [ECO-Q50]
- App Store Rules / Monetarisierung — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html ; .../monetizing.html (2026-12-06) [ECO-Q16/Q17]
- Nextcloud Pricing — https://nextcloud.com/pricing/ (2026-12-06) [ECO-Q7]
- M365/Workspace-Preise — recherche/preismodelle-plattformen.md §2/§3 (2026-12-06)
- EU Data Act — https://eudataact.net/timeline/ (2026-12-06) [ECO-Q68]
- Interne Nachweise: inventar/orgsuite.md, inventar/_plattform-uebersicht.md, inventar/flz-full-suite.md (2026-12-06)
