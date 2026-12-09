# Produktanalyse: flz-full-suite („Filzmann Full Suite für Nextcloud")

Analysedatum: 2026-12-06 (UTC). Quellbasis: `inventar/_plattform-uebersicht.md` + `inventar/flz-full-suite.md`; Recherche-Kürzel: **[ECO-Q..]** = `recherche/nextcloud-oekosystem-openDesk.md`, **[P]** = `recherche/preismodelle-plattformen.md`, **[K]** = `recherche/kaufkriterien-wechselbarrieren.md`, **[STORE]** = `recherche/nextcloud-app-store-planung.md`, **[GRC-Q..]** = `recherche/wettbewerber-datenschutz-grc.md`. Markierungen übernommen.

## Steckbrief (aus inventar/flz-full-suite.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| „App-ID" / Name | `flz-full-suite` / „Filzmann Full Suite für Nextcloud" — reines Produkt-/Delivery-Doku-Repo, **kein App-Code**, keine appinfo/ | README.md |
| Version | keine versionierten Releases im Repo; Release-Artefakte als dist-Wellen im Parent (z. B. `nc35-rc20261204-01`, `nc35-rc20261205-01`), GitHub-Releases der App-Repos | inventar „Freigegeben/Releases" |
| Status / Store | Produkt-Marke/Delivery-Gate; **keine aktuelle Delivery-Freigabe** (Runtime-Nachweise NC 33/Zielmajor fehlen); Store-Production nur flzrooms/flzcalendar/flzurlaub (ADR 0005); Full-Suite-RC unsigned (18 Zertifikate nötig) | README.md:9-14; `docs/change-report-2026-12-04.md` |
| Lizenz | AGPL | README.md:66-69 |
| NC-Support | Zielkorridor NC 33–35 (openDesk-Boden NC 33 + Zielmajor), PHP ≥ 8.3; LDAP/Univention-Betriebsvertrag | README.md:9-14; `flz-full-suite/docs/LDAP-UNIVENTION.md` |
| LOC | reine Doku: 10 Dateien (README, AGENTS, SECURITY + 7 docs + HARDCODING-INVENTORY.json); kein Code, keine Tests im Repo | inventar „Umfang" |
| Tabellen | keine (Doku-Repo); App-Tabellen liegen in den Fachapps | inventar |
| Deps / Bundle | 7-Apps-Bundle: orgsuite (Infrastruktur) + 6 Fachprodukte (flzcalendar, flzplaner, flzurlaub, flzrooms, flzrecruitment, flz_akut; flzbqplanung katalogisiert mit deaktivierten Bundle-Flags); Kategorie-B-Provider flz_organization muss zusätzlich über geprüften Installationsvertrag nachgewiesen werden; Pilots (flz_dpa/flz_prognose/flz_berichte) **nicht** Teil der Suite | README.md:16-42; `flz-full-suite/docs/ARCHITECTURE.md` |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Vermarktbares Gesamtpaket „sieben Apps unter einer Navigation und einer Organisationskonfiguration" für selbst gehostete Nextcloud-Instanzen in KMU, Betrieben mit BR und öffentlichem Sektor — Delivery-Gate (4 Stufen: lokale Pflichtprüfungen, NC-Container, authentifizierte HTTP-Smokes, Rechtematrizen + Bedienungsregression) + `install.sh` + SHA-256/Versionsmanifeste statt roher App-Archive (inventar „Implementierter Funktionsumfang"; `flz-full-suite/docs/DELIVERY-GATE.md`).
- **Zielgruppe:** IT-Admins/Integratoren, die eine geprüfte Suite statt Einzel-Apps wollen; BR-Organisationen (FLZ+BR-Suite); Public Sector (EVB-IT, § 58 VgV Souveränität, BSI C5) [K §4][FACT].
- **Kernproblem:** Nextcloud-Store kennt keine App-App-Abhängigkeiten (ADR 0001) — ein „Suite"-Produkt existiert im Store nicht; Kunden müssten 7+ Apps einzeln finden, versionieren, integrieren. Die Full Suite schließt genau diese Lücke außerhalb des Stores mit geprüftem Installer und Delivery-Gate [INV][EIGENE-ANNAHME]. Marktseitig: openDesk ist der Referenz-Stack im Public Sector (NC 33, 8.475 produktive Lizenzen Bund, ~200.000 bundesweit [ECO-Q43/Q47/Q48/Q50][FACT]), M365/Google dominieren den Cloud-Office-Markt (>95 % domainbasiert [ECO-Q66][FREMD-SCHAETZUNG]) — Platz für souveräne OSS-Suiten wächst im Public Sector [ECO §4][FACT/EIGENE-ANNAHME].

## Implementierter Kernumfang (kurz, mit Nachweis)

- Produktkatalog/Doku der 7 gebündelten Apps + Bundle-Modell (jedes Produktbundle = orgsuite + ein Fachprodukt; ab 2 aktiven Fachprodukten aktiviert der Installer orgsuite; Full-Suite-Bundle = 6 Fachprodukte + orgsuite) — README.md:35-42.
- Gemeinsame Verträge dokumentiert: flz_organization PublicApi V1 (Rollen/Bereiche/Teams/Hierarchie, Kalenderkontext), Privacy-V1/V2, PermissionProvider V1, SuiteMenuCapability — `flz-full-suite/docs/ARCHITECTURE.md`.
- Delivery-Gate 4 Stufen + PHP-Abdeckung + TDD-Vertrag; Releaseentscheidung durch Simon; Abnahmeprotokoll ACCEPTANCE.md; HARDCODING-INVENTORY.json maschinenlesbar — `flz-full-suite/docs/DELIVERY-GATE.md`.
- Artefakte: `flz-product-<app-id>-<release>.tar.gz`, Full-Suite-Bundle, SHA-256 in GitHub-Releases; `install.sh`; fehlende Integrationspartner → dokumentierter Standalone-Weg statt Installationsfehler (README:62-65, „USPs laut Doku").
- Doku-Regel: „Navigation erteilt keine Rechte; schreibende/lesende Zugriffskontrollen serverseitig in den Apps" — README.md:44-46; Rechtematrizen als Gate-Stufe 4.

## Funktionsvergleichsmatrix

| Kriterium | flz-full-suite | openDesk (ZenDiS/Bund) | Nextcloud Hub + App Store einzeln | M365 / Google Workspace | Reine Einzel-Apps im NC Store (Eigenvergleich) |
| --- | --- | --- | --- | --- | --- |
| Fachlicher Umfang (Suite: Planung+Urlaub+Räume+Recruiting+Akut+Governance) | ja — 7 Apps + dokumentierte V1-Verträge [INV] | ja — breiter (Mail, Office, Chat, Wiki, Projekt) [ECO-Q43][FACT] | teil — 740 Apps einzeln, keine Suite-Garantie [ECO-Q15][FACT] | ja — reifste Suite [P §2/§3][FACT] | nein — jede App einzeln [STORE] |
| Bedienbarkeit/Einrichtung | ja — geprüfter install.sh, OrgSuite ab 2 Produkten, dokumentierter Standalone-Fallback [INV] | ja — Helm-Deployment, vorkonfiguriert [ECO-Q43][FACT] | teil — App-Store-Installation einzeln [STORE] | ja — Self-Service | ja [STORE] |
| Rollen/Berechtigungen | ja — serverseitig in Fachapps, Rechtematrizen als Gate-Stufe 4, „Navigation erteilt keine Rechte" [INV] | ja — Univention/Keycloak SSO/Rollen [ECO-Q43][FACT] | ja — NC-Standard | ja | ja |
| Datenschutz/Datenhoheit | ja — Self-Hosted AGPL, DSGVO-Compliance-Schicht (flz_data_protection/flz_permission_matrix/flz_organization) integriert [INV] | ja — OSS, Bund, DVC/BSI C5-kompatibel [ECO-Q43/Q47/Q48][FACT]; Enterprise-Preise auf Anfrage [ECO-Q38/Q39] | ja — Self-Hosted [ECO-Q18][FACT] | nein — US-Cloud [P][FREMD-SCHAETZUNG]; Lock-in 59 % Sorge [K §3 Q7][FACT] | ja — Self-Hosted [STORE] |
| Integrationen/Schnittstellen | ja — interne V1-Verträge + LDAP/Univention-Betriebsvertrag [INV; docs/LDAP-UNIVENTION.md] | ja — Keycloak/UCS, offene Standards [ECO-Q43/Q44][FACT] | ja — NC-APIs, aber ungeprüft kombiniert | ja — proprietär | nein |
| Automatisierung/Dokumenterzeugung | ja — Delivery-Gate, HTTP-Smokes, Bedienungsregression automatisiert [INV] | ja — Helm/CI [ECO-Q43] | nein — manuell | ja | nein |
| Portabilität/Export | ja — SHA-256-Manifeste, exportierbare App-Daten, Data Act ab 12.01.2027 keine Wechselentgelte [ECO-Q70][FACT]; Art. 20 DSGVO [K §3 Q15][FACT] | ja — OSS, openCode [ECO-Q39][FACT] | ja | teil — Data Act 2027 [ECO-Q68] | ja |
| Betrieb/Wartung | teil — eigener Betrieb (Self-Hosted), aber Delivery-Gate + Runtime-Matrix; NC 33–35 Zielkorridor; aktuelle Delivery-Freigabe fehlt [INV] | ja — ZenDiS/Partner ab 2027 [ECO-Q50/Q51][FACT] | ja — Community-Support, Enterprise-Subscription ab 71,29 €/Nutzer/Jahr [ECO-Q7][FACT] | ja — SaaS | ja |
| Preismodell | ja — AGPL-Apps, Store kostenlos/keine Provision [ECO-Q16/Q17][FACT]; Einnahmen über Support/Installation (analog AGPL-Modelle [P §5][FACT P31–P35]); Enterprise-Subscription der Plattform separat [ECO-Q7][FACT] | ja — Community gratis, Enterprise auf Anfrage [ECO-Q38/Q39][FACT] | ja — Community gratis [ECO-Q18][FACT] | nein — M365 Business Premium etc. Listenpreise [P §2][FACT]; Google Workspace [P §3][FACT] | ja — kostenlos [STORE] |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** openDesk hat Bundes-Referenzen (8.475 produktiv, ~200.000 Lizenzen [ECO-Q47/Q48/Q50][FACT]), Partnervertrieb ab 2027 (STACKIT, govdigital, B1, DACHS IT [ECO-Q51/Q52][FACT]) und volle Suite-Breite inkl. Mail/Office/Chat [ECO-Q43][FACT]. M365/Google haben Funktionsreife, KI-Ökosystem und Marktabdeckung (>95 % Cloud-Office domainbasiert [ECO-Q66][FREMD-SCHAETZUNG]).
- **Schlechter:** M365/Google binden an US-Cloud, Abo-Kosten und Lock-in (59 % Lock-in-Sorge, <1 % Wechselquote [K §3 Q7/Q12][FACT]); openDesk ist auf NC 33 fixiert und Public-Sector-fokussiert (Enterprise erst ab 2027 über Partner [ECO-Q50][FACT]); der NC App Store allein bietet keine geprüfte Suite (keine App-App-Abhängigkeiten, ADR 0001) [STORE][INV]. Die Full Suite positioniert sich genau in dieser Lücke: geprüfte, souveräne Fach-Suite für BR-/Planungs-Workloads on-prem.

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

- Geprüfter Installer + 4-stufiges Delivery-Gate mit Rechtematrizen und Bedienungsregression — im NC-Store nicht abbildbar (Store kennt keine App-App-Abhängigkeiten, ADR 0001) [INV; STORE].
- SHA-256-Versionsmanifeste + `install.sh` statt roher Archive; fehlende Integrationspartner → dokumentierter Standalone-Weg statt Installationsfehler [INV README:62-65].
- Integrierte Governance-/Compliance-Schicht (flz_organization + flz_permission_matrix + flz_data_protection) als Suite-Bestandteil — kein Store-Wettbewerber bietet Permission-Audit + Art.-15-Aggregation + Org-Vertrag in einer Hand [GRC-Q53–Q59][FACT/UNBEKANNT].
- BR-Suite (FLZ+BR-Navigation, eigene Labels/Icons) — openDesk/M365 bilden keine BR-Struktur ab [INV; ECO-Q43][FACT/EIGENE-ANNAHME].
- Souveränität als Zuschlagskriterium im Public Sector seit 1.7.2026 (§ 58 Abs. 2 VgV) + EVB-IT mit AVV-Pflicht — Self-Hosted AGPL ist hier Türöffner [K §4 Q10/Q17][FACT].

## Was ist laengst Marktstandard (kein USP)?

- Self-Hosted AGPL-Plattform kostenlos (NC Community, openDesk Community) [ECO-Q18/Q38/Q39][FACT]; Store-Apps kostenlos publizierbar, keine Provision [ECO-Q16/Q17][FACT]; „Navigation erteilt keine Rechte" [INV]; SHA-256-signierte Releases sind Store-Standard (Code-Signing Pflicht [ECO-Q18/Q19][FACT]) — die Suite erweitert das nur auf Bundle-Ebene.

## Relevante fehlende Funktionen

- **Aktuelle Delivery-Freigabe fehlt** (Runtime-Nachweise NC 33 + Zielmajor unvollständig; Full-Suite-RC unsigned, 18 Zertifikate nötig; Store-Upload steht aus) [INV].
- Governance-Apps und Pilots nicht im orgsuite-Produktkatalog [inventar/orgsuite.md].
- Pilots (flz_dpa/flz_prognose/flz_berichte) nicht Teil der Suite [INV].
- Keine eigene Roadmap im Delivery-Repo — abhängig von Parent-Zukunftsplan (ZM-02…ZM-08) [INV README:59-64].

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Kein „Suite"-Eintrag im NC App Store** — der Store kennt keine App-App-Abhängigkeiten; ein Suite-Listing wäre technisch nicht durchsetzbar (ADR 0001 Store-Vertrag) [INV; ECO-Q16/Q18][FACT]. Vertrieb über eigene Releases/install.sh + Partner.
- **Keine eigene Plattform (Server, Office, Mail)** — Doppelung zu NC Core/openDesk; die Suite dockt an NC an [EIGENE-ANNAHME auf Basis ECO-Q43 + INV].
- **Keine proprietäre Lizenz** — AGPL-Pflicht im Store und Souveränitäts-Narrativ [ECO-Q16][FACT]; Monetarisierung nur über Support/Installation/Hosting [P §5][FACT].

## Unnoetige Komplexitaet (aus Inventar)

- 4-stufiges Delivery-Gate + Rechtematrizen + Bedienungsregression ist aufwändig — gerechtfertigt durch „geprüfte Suite" als Verkaufsargument, aber die fehlende aktuelle Delivery-Freigabe zeigt: Gate ohne Runtime-Nachweise blockiert Releases [INV]. HARDCODING-INVENTORY.json + 7 Doku-Dateien sind Doku-Overhead, kein Code-Risiko [INV].

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 3/5** — Delivery-Gate etabliert und dokumentiert, 3 Apps Store-Production (flzrooms/flzcalendar/flzurlaub, ADR 0005), aber keine aktuelle Delivery-Freigabe, Full-Suite-RC unsigned, 6 der 7 Apps noch nicht im Store [INV].
- **Marktattraktivität: 4/5** — ITK-Markt DE 2026 ~246 Mrd. €, Software-Segment 58,3 Mrd. € (+10,2 %) [ECO-Q62/Q63][FACT]; Public-Sector-IT-Beschaffung ~50 Mrd. €/Jahr mit Souveränitäts-Zuschlagskriterium [K §4][FACT]; openDesk-Partnerprogramm öffnet Markt ab 2027 [ECO-Q50/Q51][FACT]; Wechselängste (59 % Lock-in) + Data Act ab 2027 begünstigen souveräne on-prem Suites [K §3][FACT]; DSGVO-Enforcement (249 Bußgelder/46,9 Mio € 2025) treibt Compliance-Schicht [marktgroessen §7 Q51][FACT]. Aber: Beschaffungszyklen im Public Sector „dauern Jahre" [K §4 Q21][FACT/HERSTELLERANGABE]; KMU zahlen eher 3–10 €/MA/Monat SaaS [K §5 Q24][FREMD-SCHAETZUNG] — kurzfristiger Umsatz eher über KMU-Support/Hosting als über Behörden.

## Empfehlung

- **Priorisiert weiterentwickeln und als Bundle/Suite vermarkten — nicht als Einzelprodukte im Store (dort nur die reifen Fachapps).** **Nextcloud-exklusiv: ja** (gesamtes Vertragsgeflecht ist OCP-basiert). Nächste Gates aus den Daten: Store-Upload der 7 Suite-Apps (Zertifikate + signierte Kandidaten — PR #1543 offen), aktuelle Delivery-Freigabe (Runtime-Nachweise NC 33 + Zielmajor), dann Katalogaufnahme der Governance-Apps. Monetarisierung: AGPL-Apps kostenlos im Store [ECO-Q16/Q17][FACT], Einnahmen über Support-Subscription/Installation/Managed Hosting (AGPL-Geschäftsmodell-Standard [P §5][FACT]) — Zielgruppen-Preisanker: KMU 3–10 €/MA/Monat [K §5][FREMD-SCHAETZUNG], Public Sector über EVB-IT/§ 58 VgV langfristig [K §4][FACT]. Die Governance-Komponenten (flz_data_protection, flz_permission_matrix, flz_organization) sind dabei die Differenzierungsschicht gegenüber openDesk/Einzel-Apps — und potenzielle eigenständige Produkte nach Store-Release (siehe deren Seiten).
- Begründung: Suite-Nische ohne Store-Abhängigkeiten ist unbesetzt [STORE][UNBEKANNT]; Delivery-Gate + Verträge sind belegt [INV]; Markttreiber (Souveränität, DSGVO, Data Act) sind Fakten [K; ECO; marktgroessen]; eigene Schwäche (keine Delivery-Freigabe, unsigned RC) ist benannt und adressierbar.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- openDesk Releases (NC 33.0.9, Komponenten) — https://gitlab.opencode.de/bmi/opendesk/deployment/opendesk/-/releases (2026-12-06) [ECO-Q43]
- BT-Drs. 21/5502 / hib 1170242 — https://dserver.bundestag.de/btd/21/055/2105502.pdf ; https://www.bundestag.de/presse/hib/kurzmeldungen-1170242 (2026-12-06) [ECO-Q47/Q48]
- 200.000 Lizenzen / Partnerprogramm — https://borncity.com/news/opendesk-mehr-als-200-000-verkaufte-lizenzen-zwingen-zendis-zum-umbau/ ; https://www.it-boltwise.de/opendesk-zendis-verkauft-200-000-lizenzen-und-verlagert-den-vertrieb-auf-partner.html ; https://govdigital.de/opendesk-von-zendis-ueber-govdigital-flaechendeckend-als-saas-beziehbar/ (2026-12-06) [ECO-Q50/Q51/Q52]
- openDesk FAQ (Community/Enterprise) — https://www.opendesk.eu/en/faq (2026-12-06) [ECO-Q38]
- Nextcloud Pricing — https://nextcloud.com/pricing/ (2026-12-06) [ECO-Q7]; App Store Rules — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html (2026-12-06) [ECO-Q16]; Monetarisierung — .../monetizing.html (2026-12-06) [ECO-Q17]; Developer Guide (Signing) — https://nextcloudappstore.readthedocs.io/en/latest/developer.html (2026-12-06) [ECO-Q18]
- Bitkom ITK-Markt 2026 — https://www.bitkom.org/Presse/Presseinformation/Digitalbranche-weiterhin-stabil (2026-12-06) [ECO-Q62]
- Cloud-Office-Duopol — https://www.ad-hoc-news.de/wissenschaft/google-workspace-ueberholt-microsoft-365-50-percent-marktanteil-erreicht/ (2026-12-06) [ECO-Q66]
- EU Data Act — https://eudataact.net/timeline/ ; https://vincency.com/insights/data-act-cloud-wechsel-2027/ (2026-12-06) [ECO-Q68/Q70]
- § 58 VgV Souveränität / EVB-IT / BSI C5 / DVC — recherche/kaufkriterien-wechselbarrieren.md §4 (Q10/Q17/Q18/Q19/Q20, 2026-12-06)
- Lock-in / Wechselbarrieren — recherche/kaufkriterien-wechselbarrieren.md §3 (Q7/Q12/Q13/Q16, 2026-12-06); KMU-Zahlungsbereitschaft §5 (Q24)
- M365/Google-Preise — recherche/preismodelle-plattformen.md §2/§3 (2026-12-06); AGPL-Geschäftsmodelle §5 (P31–P35)
- Nextcloud App Store API — https://apps.nextcloud.com/api/v1/apps.json (2026-12-06) [STORE]
- DSGVO-Enforcement DE 2025 — recherche/marktgroessen-de-eu.md §7 Q51 (2026-12-06)
- Interne Nachweise: inventar/flz-full-suite.md, inventar/_plattform-uebersicht.md (2026-12-06)
