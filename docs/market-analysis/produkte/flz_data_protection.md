# Produktanalyse: flz_data_protection („Datenschutz-Center")

Analysedatum: 2026-12-06 (UTC). Quellbasis: `inventar/_plattform-uebersicht.md` + `inventar/flz_data_protection.md`; Recherche-Kürzel: **[GRC-Q..]** = `recherche/wettbewerber-datenschutz-grc.md`, **[ECO-Q..]** = `recherche/nextcloud-oekosystem-openDesk.md`, **[STORE]** = `recherche/nextcloud-app-store-planung.md`. Markierungen übernommen.

## Steckbrief (aus inventar/flz_data_protection.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `flz_data_protection` / „Datenschutz-Center" (en: Data Protection Center) | appinfo/info.xml |
| Version | `0.1.5` (dev; CHANGELOG nur „Unreleased") | inventar „Status" |
| Status / Store | dev; Store-Kandidat `nc35-rc20261204-01` gebaut, nicht signierbar, **kein Upload**; V1-APIs „pre-release and not yet approved for external releases" (`README.md`); nicht Store-Production (ADR 0005) | inventar „Status" |
| Lizenz | AGPL | `info.xml` |
| NC-Support | NC 33–35 (min 33 seit 2026-11-25) | info.xml |
| LOC | lib/ 5.057 LOC PHP; js/ 1.391 LOC; Tests: 83 PHP-Dateien + JS-Suite; V2-Runtime-Abnahme auf NC 34.0.2/Postgres grün | inventar „Umfang"/„Getestet" |
| Tabellen | **5 eigene Tabellen** flz_dp_* (admin_access, retention_profile, retention_exec, retention_holds, risk_scope_auth); **keine fremden Tabellenzugriffe** („kein Daten-Fallback") | lib/Migration/*; `docs/privacy-architecture.md` |
| Deps | keine deklarierten; bundelt vendor/flz-shared (AdminAccess, SuiteNavigation, Browser-Tabs); optionaler Consumer: flz_organization V1 (Gruppenauswahl, fail-closed); **kanonischer Owner** der Privacy-V1/V2-Verträge aller Fachapps (ADR 0002) | inventar „Identitaet"/„Oeffentliche APIs" |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** DSGVO-Compliance-Plattform (Art. 15 Auskunft/DSAR, Art. 30 VVT-Aggregation, Retention/Löschung) **als neutrale Standalone-App innerhalb von Nextcloud** (ADR 0002): kanonischer öffentlicher Vertrag `OCA\FlzDataProtection\PublicApi\V1` (+V2 DELETE), Provider-Registry mit Versionshandshake, Aggregation mit fixed Snapshot, per-Provider Fehlerisolation, Coverage-Status `complete|partial|not_applicable|failed|missing`, Self-Service (sessiongebunden) + Admin-Auskunft (nur DSB-Gruppe), Retention-Koordination (V1 REVIEW-only; V2 DELETE lazy, ab Install deaktiviert, nur native Admins aktivieren, revisionsgesichert, Backup-/Restore-Prüfpflicht, Holds, atomar pro Datensatz, Restore-Quarantäne) (inventar „Implementierter Funktionsumfang").
- **Zielgruppe:** Datenschutzbeauftragte (Default-Gruppe für 8 app-lokale Permissions), native NC-Administration (technische V2-Aktivierung), Betroffene (Self-Service Art. 15, sessiongebunden), Auditoren. Primär KMU und öffentlicher Sektor mit self-hosted Nextcloud.
- **Kernproblem:** In selbst gehosteten Kollaborationsplattformen sind personenbezogene Daten über viele Apps verteilt; es fehlt eine zentrale, aber datensparsame Auskunfts- und Löschfunktion ohne „Daten-Fallback" (kein SQL/Reflection/Dateizugriff auf Fremdtabellen — „Central governance, decentralized ownership", `docs/privacy-architecture.md`). Marktseitig: DSAR-Frist 1 Monat + 2 Monate Verlängerung (Art. 12 Abs. 3) [GRC-Q3][FACT]; DSGVO-Apps in Nextcloud sind bisher „technische Hilfsmittel, kein Ersatz für VVT/DPIA" [GRC-Q58/Q59][FACT/FREMD].

## Implementierter Kernumfang (kurz, mit Nachweis)

- Kanonischer V1-Vertrag: DTOs + Provider-Interfaces + lazy Registrierungs-Events + **Contract-Test-Kits** (PublicApi/V1/Testing/*) — lib/PublicApi/V1/*; Leitfaden `docs/privacy-provider-guide.md`.
- V2: `RetentionExecutionProvider` (DELETE) + Hourly-Coordinator; Execution ab Fresh Install **deaktiviert**, nur native Admins über `/api/v2/retention-execution-activation`; P1Y-Buchung / P6M-Adminhistorie; V2-Runtime-Abnahme NC34/Postgres grün (inventar; CHANGELOG Unreleased).
- Registry/Aggregation/Coverage mit fixed Snapshot und `missing`-Sichtbarkeit; 16 eigene HTTP-Routen (Self-Service-Report, Retention-Review, Risk-Scope-Autorisierungen, Admin-Full-Access) — appinfo/routes.php.
- 8 app-lokale Datenschutz-Permissions, Default-Gruppe `Datenschutzbeauftragte`, Neuvergabe nur an Gruppen aus flz_organization V1; native NC-Admins allein kein fachliches Leserecht (inventar README:30-40).
- ADR-0004 AdminAccess app-lokal; eigener PermissionProvider/PersonalDataProvider/ProcessingMetadataProvider/RetentionProvider (Preview); `Capability/DataProtectionCapability.php`; optionaler DPO-geschützter Dokumentationsbereich (inventar).
- Getestet: 83 PHP-Tests inkl. Contract-Tests gegen Test-Kit, Allow/Deny, V2-Runtime-Abnahme; **offen:** RC-Kompat-Gate, Provider-/Consumer-Contract-Tests je App (DP-08), Governance/Maintainer-Kreis, OCP-Upstream (ADR 0002 „Nicht entschieden") (inventar).

## Funktionsvergleichsmatrix

| Kriterium | flz_data_protection | DSMS DACH-SaaS (heyData, 2b Advice/Ailance, Proliance, Kertos, SECJUR, Kopexa, frag.hugo) | DSMS US-Enterprise (OneTrust, BigID, Osano, Transcend) | OSS/Self-Hosted DSMS/GRC (verinice, eramba, SimpleRisk, CISO Assistant) | NC DSGVO-Apps / Nextcloud Enterprise Compliance |
| --- | --- | --- | --- | --- | --- |
| Fachlicher Umfang (Art. 15 DSAR + VVT-Aggregation + Retention) | teil — Art. 15 Self-Service + Admin-Auskunft + Processing-Metadata-Aggregation + Retention Preview/DELETE (V2); **kein** VVT-Editor/DSFA/Incident-Workflow [INV] | ja — VVT+DSFA+DSAR+AVV als Kernmodule [GRC-Q1/Q2][FACT] | ja — Data Mapping, DSAR-Automatisierung, DPIA [GRC-Q8/Q9/Q11][HERSTELLERANGABE] | ja — verinice deckt DSGVO/VVT ab [GRC-Q25/Q26][FACT]; SimpleRisk/eramba GRC-Breite [GRC-Q28/Q29][FACT] | nein/teil — NC-DSGVO-Apps sind „technische Hilfsmittel, kein VVT/DPIA-Ersatz" [GRC-Q58/Q59][FACT/FREMD]; Enterprise: AVV-Tracking/Audit-Logs [GRC-Q57][HERSTELLERANGABE] |
| Bedienbarkeit/Einrichtung | teil — App-Navigation „Datenschutz" (order 85) + persönliche Settings-Sektion + Admin-Sektion; Self-Service sessiongebunden [INV] | ja — SaaS-Onboarding, Self-Service [HERSTELLERANGABE GRC-Q2] | ja — Enterprise-Onboarding mit Service [HERSTELLERANGABE] | teil — Self-Hosting-Setup eigener Aufwand [GRC-Q24][EIGENE-ANNAHME] | ja — in Plattform integriert [GRC-Q57] |
| Rollen/Berechtigungen | ja — 8 app-lokale Permissions, Default DSB, Neuvergabe nur an orgsuite/organisations-Gruppen; native Admins kein fachliches Leserecht; ADR-0004 ≤24 h [INV] | ja — DSB-/Rollenkonzepte [HERSTELLERANGABE] | ja [HERSTELLERANGABE] | ja [FACT GRC-Q28/Q29] | teil — NC-Standardrollen [GRC-Q57] |
| Datenschutz/Datenhoheit | ja — Self-Hosted, kein Daten-Fallback auf Fremdtabellen, Berichte nicht zentral persistiert, Audit datensparsam [INV; privacy-architecture.md] | nein/teil — SaaS, DE/EU-Server laut Anbieter [GRC-Q7][HERSTELLERANGABE]; heyData ab 59 €/Monat [GRC-Q2/Q3][FACT] | nein — US-SaaS [GRC-Q8/Q9] | ja — Self-Hosted OSS (verinice GPLv3; eramba Lizenz-Falle: keine Weitergabe [GRC-Q31][FACT]) | ja — Self-Hosted [GRC-Q57] |
| Integrationen/Schnittstellen | ja — kanonischer öffentlicher V1/V2-Namespace + Contract-Test-Kit für beliebige NC-App-Entwickler; 9 Fachapps registrieren Provider lazy [INV; _plattform-uebersicht.md §2] | ja — SaaS-APIs, DSAR-Portale [GRC-Q3b][HERSTELLERANGABE] | ja — Data Mapping über Konnektoren [GRC-Q9] | teil — eigene APIs (SimpleRisk API als Extra) [GRC-Q29] | nein — keine öffentliche DSGVO-Provider-API dokumentiert [UNBEKANNT] |
| Automatisierung/Dokumenterzeugung | teil — Retention-V2-DELETE automatisiert (nach Aktivierung), Coverage-Report; keine VVT-/DSFA-Dokumente [INV] | ja — VVT/DSFA/AVV generierbar, DSAR-Frist-Timer [GRC-Q1/Q3][FACT] | ja — DSAR-Automatisierung, PIA [GRC-Q11] | ja — verinice: VVT/DSGVO-Dokumentation [GRC-Q25] | nein [GRC-Q58/Q59] |
| Portabilität/Export | ja — Art.-15-Export (Self-Service + Admin), Coverage-Status; eigene Tabellen; kein Lock-in, Self-Hosted [INV] | teil — SaaS-Export; Data Act ab 12.01.2027 keine Wechselentgelte [ECO-Q70][FACT] | teil — gleiches | ja — OSS, volle Datenhoheit [GRC-Q24/Q25] | teil [GRC-Q57] |
| Betrieb/Wartung | teil — 5 Tabellen, Background-Job, V2-Aktivierungs-Revisionen (24 M Retention); Store-Publikation/Governance offen [INV] | ja — SaaS, kein Betrieb | ja — SaaS | teil — eigener Betrieb (Updates, Backups) [GRC-Q24][EIGENE-ANNAHME] | ja — Plattform-Update [ECO-Q14][FACT] |
| Preismodell | ja — AGPL, Store kostenlos, keine Provision [ECO-Q16/Q17][FACT] | nein — heyData ab 59 €/Monat [GRC-Q2/Q3][FACT]; Ailance 49,90–1.490,90 €/Monat [GRC-Q2][FACT]; Proliance ab 118 € [GRC-Q3][FACT]; KMU-Kernmodule 2.000–12.000 €/Jahr [GRC-Q1][FREMD-SCHAETZUNG] | nein — keine Listenpreise; OneTrust ab ~30.000 €/Jahr [GRC-Q1/Q8][FREMD-SCHAETZUNG] | ja — verinice Community kostenlos (classic endet 31.12.2026) [GRC-Q25][FACT]; eramba Community free, Enterprise flat fee [GRC-Q28]; SimpleRisk Core free [GRC-Q29] | nein — Enterprise-Subscription ab 71,29 €/Nutzer/Jahr [ECO-Q7][FACT] |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** DSMS (DACH wie heyData/Ailance/Proliance; US wie OneTrust/BigID) bieten den vollen DSGVO-Stack — VVT-Art.-30-Editor, DSFA/DPIA-Workflows, AVV-Management, Incident-/Datenpannen-Workflow (72-h) [GRC-Q1/Q11/Q14][FACT/HERSTELLERANGABE] — den flz_data_protection bewusst nicht hat. Sie haben Self-Service-Onboarding, Mandantenfähigkeit und Berater-Ökosystem [HERSTELLERANGABE GRC-Q2].
- **Schlechter:** DSMS-SaaS verlagert die Datenhoheit an den Anbieter (US-Plattformen besonders kritisch) [GRC-Q8/Q9]; Preise für KMU 2.000–12.000 €/Jahr [GRC-Q1][FREMD-SCHAETZUNG], Einstieg heyData 59 €/Monat [GRC-Q2][FACT]; OSS-Alternativen (verinice/eramba/SimpleRisk) verlangen eigenen Betrieb und haben Lizenzfallen (eramba: keine Weitergabe) [GRC-Q24/Q31][FACT]. NC-seitig ersetzen bestehende DSGVO-Apps kein VVT/DPIA [GRC-Q58/Q59][FACT/FREMD] — die Lücke „Art.-15-Auskunft + Retention **innerhalb** der eigenen Nextcloud, ohne Datenabfluss" bleibt.

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

- Kanonischer öffentlicher V1-Namespace + **Contract-Test-Kit** für beliebige NC-App-Entwickler — in der Recherche kein NC-Store-Wettbewerber mit vergleichbarem öffentlichen Provider-Vertrag dokumentiert [GRC-Q53–Q59][FACT/UNBEKANNT] [INV].
- Striktes „kein Daten-Fallback": keine zentrale Kopie, kein Zugriff auf Fremdtabellen; sichtbarer `missing`-Coverage-Status statt irreführender Vollständigkeit (privacy-architecture.md:63-77) [INV].
- V2-DELETE fail-closed: ab Install deaktiviert, nur native Admins, revisionsgesichert, Backup-/Restore-Prüfpflicht, Holds, atomar pro Datensatz, Restore-Quarantäne; Runtime-Abnahme auf NC 34.0.2/Postgres grün [INV].
- Self-Service Art. 15 serverseitig an Session gebunden; Admin-Auskunft nur DSB-Gruppe; Berichte nicht zentral persistiert [INV].
- Datenhoheit: Self-Hosted, AGPL, Store kostenlos [ECO-Q16/Q17][FACT] — im Public Sector Türöffner (§ 58 VgV, BSI C5, DVC) [kaufkriterien-wechselbarrieren.md §4][FACT].

## Was ist laengst Marktstandard (kein USP)?

- DSAR mit Frist-Timer (1 Monat + 2 Monate, Art. 12 Abs. 3) und Identitätsprüfung ist bei 9 DSAR-Anbietern Standard [GRC-Q3][FACT]; CMPs bearbeiten keine DSARs [GRC-Q3][FACT]. Retention/Löschfristen sind in DSMS-OSS Standard (verinice, SimpleAct) [GRC-Q15/Q25][FACT]. Self-Hosting kostenlos/AGPL ist im OSS-Segment Standard [GRC-Q24–Q29][FACT]. k≥5-Schwellenwerte in HR-Dashboards sind verbreiteter Anker, aber kein gesetzlicher Wert [RC-Q58][FACT].

## Relevante fehlende Funktionen

- **VVT (Art. 30), DSFA/DPIA (Art. 35), AVV (Art. 28), Incident-Management (Art. 33/34)** — fachlicher Kern der DSMS-Wettbewerber; in flz_data_protection nicht vorhanden und laut ADR 0002 auch nicht das Ziel (Provider-Aggregation statt eigener Katalog) [INV; GRC-Q1]. Falls als eigenständige „DSGVO-Auskunftsplattform" vermarktet werden soll, fehlen genau diese — Entscheidung offen (ADR 0002 „Nicht entschieden").
- Store-Publikation, Maintainer-Governance, min. NC-Version, OCP-Upstream des V1-Vertrags — alles offen [INV „Unbekannt"].
- Provider-Abdeckung über alle Fachapps lückenhaft (DP-08); erwartete Providerabdeckung und belastbare Beschäftigungsquelle offen (privacy-architecture.md:185-191) [INV].
- V2-Aktivierungs-Revisions-Retention (24 Monate nach Supersession) in ROADMAP [INV].

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Kein VVT-Editor/DSFA-Workflow in flz_data_protection:** würde die App in direkte Konkurrenz zu etablierten DSMS (heyData ab 59 €/Monat, 12–16 Anbieter DACH [GRC-Q2/Q4][FACT]) bringen, ohne deren Beratungs-/Content-Ökosystem; ADR 0002 positioniert die App als neutralen Aggregator, nicht als DSMS. Stattdessen: Kooperation/Export in DSMS (Portabilität, Data Act ab 2027 [ECO-Q68/Q70][FACT]) [EIGENE-ANNAHME auf Basis GRC-Q1/Q2 + ADR 0002].
- **Kein Daten-Fallback** über SQL/Reflection/Dateien auf Fremdtaten — zentrale Designentscheidung (ADR 0002, privacy-architecture.md:11-24) [INV].
- **Keine zentrale Persistenz von Auskunftsberichten** — datensparsam by design [INV].

## Unnoetige Komplexitaet (aus Inventar)

- V2-Retention-Maschinerie (Profile, Exec, Holds, Aktivierungs-Revisionen, 5 Tabellen) ist für reine Art.-15-Auskunft Overkill — aber sie ist der einzige DELETE-Pfad im Portfolio und fail-closed designt; V2-Runtime-Abnahme grün [INV]. Offen: Dev-Cleanup veralteter `privacy-officer`-Remnants (ROADMAP) — tatsächliche Komplexitätsreste [INV].

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 3/5** — funktional fortgeschritten (V1+V2, grüne V2-Runtime-Abnahme, 83 Tests), aber pre-release-APIs, Version 0.1.5 dev, kein Store, Governance offen [INV].
- **Marktattraktivität: 4/5** — Privacy-Management-Software TAM 2026 global ~7,54 Mrd. USD, Europa ~41 % (~1,71 Mrd. USD GDPR-Compliance) [FREMD-SCHAETZUNG marktgroessen-de-eu.md §7 Q35/Q37]; DE-Enforcement 249 Bußgelder/46,9 Mio € 2025 [FACT Q51]; SAM DE IAM+GRC+Privacy geschätzt 3–4 Mrd €/Jahr [EIGENE-ANNAHME marktgroessen §7]. Aber: SOM für reine Compliance-Apps als Plattform-Apps geschätzt nur 1–5 Mio €/Jahr [EIGENE-ANNAHME marktgroessen §7] — die Nische „DSGVO-Auskunft innerhalb der eigenen Nextcloud" ist klein, wächst aber mit openDesk/Public-Sector-Souveränität (8.475 produktive Lizenzen Bund, ~200.000 abonniert) [ECO-Q47/Q48/Q50][FACT]. Als Differenzierungsschicht der Suite sehr attraktiv; als Einzelprodukt nur mit Store-Release + Governance.

## Empfehlung

- **Priorisiert weiterentwickeln als Differenzierungs-/Compliance-Schicht der Suite; als eigenständiges Produkt („DSGVO-Auskunftsplattform für Nextcloud") nur nach Store-Upload und Governance-Klärung (ADR 0002) conditional.** **Nextcloud-exklusiv: ja** — der V1/V2-Vertrag ist OCP-basiert; der Wert liegt in der Einbettung in die eigene Plattform. **Form:** Einzel-App im Store (Store kennt keine App-Abhängigkeiten → Fachapps bleiben ohne sie funktionsfähig, fail-closed [ADR 0002]); im Direktvertrieb als Bundle mit flz_permission_matrix („Compliance-Paket"). Monetarisierung über Support, nicht Lizenz (AGPL, Store kostenlos [ECO-Q16/Q17][FACT]).
- Begründung aus den Daten: echte USPs belegt (kein Daten-Fallback, Contract-Test-Kit, V2 fail-closed), Markt wächst zweistellig [FREMD-SCHAETZUNG], aber SOM als Plattform-App klein [EIGENE-ANNAHME] und die V1-APIs sind pre-release — Vermarktung als Produkt vor Store-Release + Maintainer-Governance wäre verfrüht. Nicht gegen DSMS-SaaS positionieren, sondern als souveräne Ergänzung (Art. 15/30-Aggregation + Löschung vor Ort).

## Quellen (URLs mit Abrufdatum 2026-12-06)

- DSMS-Preise/Vergleiche — https://www.legiscope.com/blog/dsgvo-software-kosten-preise.html [GRC-Q1]; https://suitapp.de/kategorien/datenschutz-software/ [GRC-Q2]; https://www.kertos.io/compliance-hub/betroffenenanfragen-software [GRC-Q3]; https://www.kertos.io/compliance-hub/beste-compliance-software-deutschland [GRC-Q4]; https://kopexa.com/de/dsar [GRC-Q3b]
- heyData — https://heydata.de/ [GRC-Q2/Q6]; 2B Advice/Ailance — https://2b-advice.com/de/datenschutz-software/ [GRC-Q2]; Proliance — https://www.proliance.ai/ [GRC-Q3/Q5]; frag.hugo DSAR-Portal — https://www.fraghugo.de/dsar-portal-vergleich-2026/ [GRC-Q7]; DataGuard DSFA — https://www.dataguard.de/product/datenschutz-folgenabschaetzung-dsfa-risk-assessments [GRC-Q12]; BigID PIA — https://bigid.com/de/privacy-impact-assessment-app/ [GRC-Q11]; Priverion Incident — https://pages.priverion.com/de/gdpr-incident-management-software-priverion [GRC-Q14]; SimpleAct — https://simpleact.de/dsgvo [GRC-Q15]
- US-Enterprise — https://obtainer.ai/blog/osano-pricing ; https://obtainer.ai/blog/onetrust-pricing [GRC-Q8]; https://secureprivacy.ai/blog/gdpr-and-ccpa-compliance-automation-6-platforms-compared-for-2026 [GRC-Q9]
- OSS — https://verinice.com/ [GRC-Q25]; https://www.security-insider.de/open-source-information-security-management-system-a-498935/ [GRC-Q26]; https://www.eramba.org/ [GRC-Q28]; https://www.simplerisk.com/deployment/open-source + /pricing [GRC-Q29]; https://soc2auditors.org/open-source-soc-2-compliance-software/ [GRC-Q31]; https://fuentis.com/de/blog/kostenlose-isms-software-open-source-im-vergleich [GRC-Q24]
- NC-Store-Nische — https://github.com/nextcloud/sharereview [GRC-Q53]; https://apps.nextcloud.com/apps/share_audit_dashboard [GRC-Q54]; https://apps.nextcloud.com/apps/userrightsoverview [GRC-Q55]; https://github.com/SIDEZRU/access-matrix [GRC-Q56]; https://nextcloud.com/de/compliance/ [GRC-Q57]; https://nextberry.de/datenschutztool/ [GRC-Q58]; https://techlogia.de/blog/nextcloud-dsgvo-konform-betreiben [GRC-Q59]
- App Store Rules / Monetarisierung / Enterprise Pricing — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html ; .../monetizing.html ; https://nextcloud.com/pricing/ (2026-12-06) [ECO-Q16/Q17/Q7]
- EU Data Act Timeline — https://eudataact.net/timeline/ ; https://vincency.com/insights/data-act-cloud-wechsel-2027/ (2026-12-06) [ECO-Q68/Q70]
- openDesk Rollout — https://www.bundestag.de/presse/hib/kurzmeldungen-1170242 [ECO-Q48]; https://borncity.com/news/opendesk-mehr-als-200-000-verkaufte-lizenzen-zwingen-zendis-zum-umbau/ [ECO-Q50]
- Marktgrößen — recherche/marktgroessen-de-eu.md §7 (Q35–Q41, Q51) (2026-12-06)
- Interne Nachweise: inventar/flz_data_protection.md, inventar/_plattform-uebersicht.md (2026-12-06)
