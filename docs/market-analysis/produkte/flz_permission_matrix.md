# Produktanalyse: flz_permission_matrix („Berechtigungsmatrix")

Analysedatum: 2026-12-06 (UTC). Quellbasis: `inventar/_plattform-uebersicht.md` + `inventar/flz_permission_matrix.md`; Recherche-Kürzel: **[GRC-Q..]** = `recherche/wettbewerber-datenschutz-grc.md`, **[ECO-Q..]** = `recherche/nextcloud-oekosystem-openDesk.md`, **[STORE]** = `recherche/nextcloud-app-store-planung.md` + `nc-app-store-api-rohdaten-2026-12-06.json`. Markierungen [FACT]/[HERSTELLERANGABE]/[FREMD-SCHAETZUNG]/[EIGENE-ANNAHME]/[UNBEKANNT] übernommen.

## Steckbrief (aus inventar/flz_permission_matrix.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `flz_permission_matrix` / „Berechtigungsmatrix" | appinfo/info.xml |
| Version | `0.3.0` (2026-12-06: DP-10-Schreibvertrag V1, deutsche Matrix-Anzeige) | CHANGELOG.md |
| Status / Store | dev/rc, Store-Kandidat `nc35-rc20261204-01` gebaut, **nicht signierbar (kein Zertifikat), kein Upload**; nicht Store-Production (ADR 0005) | inventar „Status"; `docs/change-report-2026-12-04.md` |
| Lizenz | AGPL | `info.xml` |
| NC-Support | NC 33–35 (PHP 8.3-Ära) | inventar „Identitaet" |
| LOC | lib/ 6.704 LOC PHP (~60 Klassen); js/ 1.818 LOC; Tests: 64 PHP + 9 JS | inventar „Umfang" |
| Tabellen | **8 eigene Tabellen** flz_pm_* (snapshots, rows, cells, diffs, exports, audit_log, adapter_status) + `flz_pm_admin_access` | lib/Migration/* |
| Deps | keine deklarierten App-Abhängigkeiten; bundelt Kategorie-A vendor/flz-shared (AdminAccess, SuiteNavigation, Browser-Bundle, Lock); optionaler Consumer: flz_data_protection V1 (alle 3 Privacy-Verträge), flz_organization V1 (fail-closed) | inventar „Identitaet" |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Governance/IKT-Compliance innerhalb selbst gehosteter Nextcloud-Instanzen: laufend einsehbare, read-only **Berechtigungsmatrix als Positivlisten-Audit** über aktivierte Apps, Gruppen, App-Gruppenbeschränkungen, Files-/Sharing-/Admin-Policies und optionale native Gruppenfreigaben mit Datei-/Ordnerrechten; plus DP-10-Schreibvertrag (opt-in) für berechtigte Verwaltungsakte (inventar „Implementierter Funktionsumfang").
- **Zielgruppe:** Datenschutzbeauftragte (Gruppe `Datenschutzbeauftragte` = Schreibrecht DP-10), IT-Administration, zuständige Beschäftigtenvertretung (BR/Personalrat, IKT-Ausschuss als Default-Lesende), interne/externe Auditoren.
- **Kernproblem:** In self-hosted Nextcloud sind Berechtigungen über viele Stellen verteilt (App-Gruppenbeschränkungen, Sharing-Policies, ACLs, Gruppenfreigaben); niemand hat eine konsolidierte, audit-fähige Positivliste. Missbrauchte Zugangsdaten waren 2026 in **39 % der Datenlecks** (Verizon DBIR 2026) [GRC-Q51][FACT] — Berechtigungs-Audit ist NIS2-relevantes Pflichtprogramm. Unlesbares wird als `UNKNOWN`/`UNSUPPORTED` geführt, nie als freigegeben (inventar README:11-13).

## Implementierter Kernumfang (kurz, mit Nachweis)

- Read-only Matrix-Scan mit 7 Adaptern (`CoreAdapter`, `FilesAdapter`, `FilesAccessControlAdapter`, `SharingAdapter`, `GenericAppAdapter`, `PermissionMatrixAccessAdapter`, `PermissionProviderAdapter`); Groupfolders als `UNSUPPORTED` (inventar, lib/Adapter/*).
- Snapshots, Baselines, Diffs, Exporte (JSON/CSV/Markdown/HTML) + 6 occ-Commands (inventar, lib/Service/*, appinfo/routes.php).
- **DP-10 `AdminWriteContract` V1** (freigegeben 27.11.2026): opt-in-API (HTTP 400 ohne Opt-in), CSRF, app-lokales Audit mit Alt-/Neuwert; Schreibzugriff nur native Gruppe `Datenschutzbeauftragte`; Owner-/Source-of-Truth je Berechtigungsquelle; UI-Overlay `flz_permission_matrix/js/manage-overlay.js` (inventar; ADR 0003 Erweiterung).
- ADR-0004 temporärer Admin-Vollzugriff via flz_shared `AdminAccess` (≤24 h, Freigabe nur DSB, deny-by-default, Tabelle `flz_pm_admin_access`).
- Art.-15-Selbstauskunft-Provider gegen flz_data_protection V1: nur eigene, session-gebundene Nachweise (Snapshot-Bezüge, Exportmetadaten ohne Dateinamen/Inhalte, Auditaktionen ohne Details) (inventar README:17-32).
- Retention-Preview-Provider (V1, `REVIEW` only) + ProcessingMetadataProvider; resources/privacy-processing.json mit 4 Verarbeitungen.
- Öffentlicher `PermissionProvider` V1 + `BrMembershipSnapshot` V1 für brtop/brstunden/brsprechstundenbuch (`flz_permission_matrix/docs/permission-provider-v1.md`); Standalone-Navigation ohne OrgSuite-Pflicht (ADR 0003).
- Getestet: 64 PHP- + 9 JS-Tests inkl. DP-10-Allow/Deny/Manipulation/Lifecycle; **offen:** realer Provider-Lifecycle auf NC 34, RC-Kompatibilitätsmatrix (ROADMAP) (inventar „Getestet").

## Funktionsvergleichsmatrix

| Kriterium | flz_permission_matrix | Share Review (offizielle NC-App) | access-matrix / User Rights Overview (NC Store) | IGA SaaS (tenfold, Omada, Entra ID Governance P2) | Nextcloud Enterprise Compliance |
| --- | --- | --- | --- | --- | --- |
| Fachlicher Umfang (Positivlisten-Audit über Apps+Shares+ACLs) | ja — 7 Adapter, UNKNOWN statt Vermutung [INV] | teil — aggregiert Shares aus Files/Talk/Deck/Teams/Federation, Review + Audit-Export [GRC-Q53][FACT] | teil — access-matrix: Admin-Zugriffsmatrix pro Gruppe [GRC-Q56][FACT]; User Rights Overview: Nutzer-/Gruppenrechte [GRC-Q55] | ja — Rezertifizierung, closed-loop Remediation (auto-Revoke + Audit) [GRC-Q42/Q43][FACT/FREMD] | teil — AVV-/Subprocessor-Tracking, Audit-Logs [GRC-Q57][HERSTELLERANGABE] |
| Bedienbarkeit/Einrichtung | ja — eigene Admin-UI + deutsches Overlay (0.3.0), occ + API [INV] | ja — Store-App [GRC-Q53] | teil — einfache Tabellen [GRC-Q56] | ja — SaaS-UX [HERSTELLERANGABE GRC-Q48] | ja [HERSTELLERANGABE GRC-Q57] |
| Rollen/Berechtigungen | ja — eigener PermissionProvider V1; DP-10: nur DSB-Gruppe schreiben; Default-Lesende BR/IKT-Ausschuss/DSB; ADR-0004 ≤24 h Admin-Vollzugriff nur durch DSB [INV] | nein — reine Anzeige [GRC-Q53][EIGENE-ANNAHME] | nein/teil — Anzeige + Bulk-Operationen auf appconfig [GRC-Q56][FACT] | ja — Dateneigentümer-Rezertifizierung, SoD [GRC-Q49/Q50][FACT/HERSTELLER] | ja — Enterprise-Rollen [HERSTELLERANGABE GRC-Q57] |
| Datenschutz/Datenhoheit | ja — Self-Hosted, eigene Tabellen, Art.-15-Provider ohne Inhaltsdaten, 4 Processing-Einträge [INV] | ja — Self-Hosted OSS [GRC-Q53] | ja — Self-Hosted, appconfig [GRC-Q56] | teil — SaaS (tenfold SaaS/On-Prem [GRC-Q48]; Omada EU-SaaS [GRC-Q36]); Entra P2 10 $/Nutzer/Monat [GRC-Q38/Q39][FACT] | ja — Self-Hosted Enterprise [GRC-Q57] |
| Integrationen/Schnittstellen | ja — öffentlicher PermissionProvider V1 + AdminWriteContract V1 für BR-Apps/eigene UI; Privacy-V1-Consumer [INV] | teil — NC-interne Share-APIs [GRC-Q53] | nein — keine dokumentierte öffentliche API [GRC-Q56][UNBEKANNT] | ja — AD/Azure-AD-Konnektoren [GRC-Q48/Q49][HERSTELLERANGABE] | ja — NC-Plattform-APIs [HERSTELLERANGABE] |
| Automatisierung/Dokumenterzeugung | ja — Snapshots/Baselines/Diffs, Export JSON/CSV/MD/HTML, Audit-Log, occ [INV] | teil — Audit-Report-Export [GRC-Q53] | nein — keine Reports dokumentiert [UNBEKANNT GRC-Q56] | ja — Rezertifizierungskampagnen, Evidence [GRC-Q36/Q42] | teil — Audit-Logs [GRC-Q57] |
| Portabilität/Export | ja — JSON/CSV/Markdown/HTML-Export, eigene Tabellen exportierbar [INV] | teil — Export von Audit-Reports [GRC-Q53] | nein [UNBEKANNT] | teil — SaaS-seitig, Data Act ab 2027 [ECO-Q68][FACT] | teil [HERSTELLERANGABE GRC-Q57] |
| Betrieb/Wartung | teil — 8 Tabellen, Scan-Job, Adapter-Pflege je NC-Version; Runtime-Lifecycle gegen flz_organization offen [INV] | ja — leicht, Store-App [GRC-Q53] | ja — appconfig-only [GRC-Q56] | ja — SaaS, kein Betrieb [HERSTELLERANGABE] | ja — im Enterprise-Vertrag [ECO-Q7][FACT] |
| Preismodell | ja — AGPL, Store kostenlos, keine Provision [ECO-Q16/Q17][FACT] | ja — kostenlos (Community-App) [GRC-Q53][FACT] | ja — kostenlos [GRC-Q55/Q56] | nein — IGA meist auf Anfrage, Benchmark 6–10 $/Nutzer/Monat [GRC-Q41][FREMD-SCHAETZUNG]; Entra P2 10 $ [GRC-Q39][FACT] | nein — Teil Enterprise-Subscription ab 71,29 €/Nutzer/Jahr [ECO-Q7][FACT] |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** IGA-Suiten (tenfold, Omada, Entra ID Governance) bieten **closed-loop Remediation** (automatisches Revoke nach Rezertifizierung mit Audit-Log) und Konnektoren in AD/Azure AD — flz_permission_matrix ist bewusst read-only + opt-in-schreibend und deckt nur die NC-Instanz ab, nicht das gesamte Unternehmens-AD [GRC-Q42/Q43/Q48][FACT/HERSTELLERANGABE]. Share Review aggregiert **federierte/externe Shares** (Federation, Teams) breiter als die eigenen Adapter [GRC-Q53][FACT].
- **Schlechter:** Die NC-Store-Konkurrenz (Share Review, access-matrix, User Rights Overview) bietet **keinen opt-in Schreibvertrag mit CSRF+Audit+DSB-Only**, keine Baselines/Diffs, keine BR-spezifische Default-Leserschaft und keine Art.-15-Provider-Kopplung [GRC-Q53–Q56][FACT]; IGA-SaaS verlagert Datenhoheit an externe SaaS und kostet 6–10 $/Nutzer/Monat [GRC-Q41][FREMD-SCHAETZUNG].

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

- Read-only Positivlisten-Audit mit `UNKNOWN`/`UNSUPPORTED` statt Vermutung — „Owner-/Source-of-Truth je Quelle", keine zweite Datenwahrheit (inventar README + `docs/architecture.md`).
- DP-10 `AdminWriteContract` V1: explizites Opt-in (HTTP 400), CSRF, app-lokales Audit mit Alt-/Neuwert, Schreibrecht nur Gruppe `Datenschutzbeauftragte` — freigegeben 27.11.2026 (ADR 0003) (inventar).
- Art.-15-PersonalDataProvider ausschließlich mit eigenen, session-gebundenen Nachweisen, ohne Dateiinhalte/-namen (inventar README:17-32).
- Groupfolders bewusst als `UNSUPPORTED` ohne Sonderlocke seit NC 33+ (ADR 0003) — dokumentierte Grenze statt stiller Fehlinterpretation (inventar).
- Store-Nische: Permission-Audit in Nextcloud ist 2026 eine Nische mit wenigen etablierten Apps [GRC §1.2][EIGENE-ANNAHME auf Basis Q53–Q56] — keine davon deckt BR-Governance + DP-10-Schreibvertrag + Privacy-V1-Integration ab [GRC-Q53–Q56][FACT].

## Was ist laengst Marktstandard (kein USP)?

- Reine Share-/Rechte-Übersichten als kostenlose AGPL-Store-Apps (Share Review, access-matrix, User Rights Overview) [GRC-Q53–Q56][FACT] — die reine Anzeige ist Standard; die Differenzierung liegt in Audit-Tiefe, Schreibvertrag und DSGVO-Provider-Kopplung. Self-Hosting/AGPL ist im Public Sector kein Nachteil, sondern Türöffner (§ 58 VgV Souveränität als Zuschlagskriterium seit 1.7.2026) [kaufkriterien-wechselbarrieren.md §4 Q17][FACT].

## Relevante fehlende Funktionen

- Groupfolders-Audit: bewusst `UNSUPPORTED`, aber fachlich relevant — echter Groupfolders-Support ohne öffentlichen OCP-Vertrag derzeit nicht möglich (ADR 0003 Grenze; inventar „Einschaetzung").
- Retention-**Ausführung** (DELETE) fehlt bewusst (nur Preview V1) — inventar; V2-DELETE liegt bei flz_data_protection.
- Closed-loop Remediation (auto-Revoke) fehlt — Widerspruch zu read-only-Design; bei IGA-Konkurrenz Standard [GRC-Q43].
- Runtime-Lifecycle gegen flz_organization V1 in autorisierter NC nicht nachgewiesen; RC-Kompatibilitätsmatrix über alle Majors offen (ROADMAP) [INV].
- Öffentliches Store-Ziel und optionaler Portfolioadapter unentschieden (ADR 0003) [INV „Unbekannt"].

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Kein automatisches Revoke/Deprovisioning** (closed-loop) in der Matrix: Die App ist read-only Projektion; Schreibakte nur über DP-10 opt-in durch DSB-Gruppe mit Audit. Automatisiertes Entziehen von Rechten in Fremdsystemen (AD, Files-ACL) wäre ein IGA-Eingriff mit Haftungsrisiko und würde das dokumentierte ADR-0003-Design (Trennung von Privacy-App, kein gegenseitiger Datenzugriff) brechen [INV; _plattform-uebersicht.md §3].
- **Kein VVT/DSFA/Incident-Management** in dieser App: DSGVO-Fachprozesse gehören in flz_data_protection/DSMS — die Recherche belegt, dass NC-DSGVO-Apps „technische Hilfsmittel, kein Ersatz für VVT/DPIA" sind [GRC-Q58/Q59][FACT/FREMD].
- **Keine BR-Kopplung in der Navigation** (wurde 23.08.2026 aufgehoben, ADR 0003) — Standalone-Navigation beibehalten.

## Unnoetige Komplexitaet (aus Inventar)

- 8 eigene Tabellen + 7 Adapter + Scan/Baseline/Diff/Export-Maschinerie (6.704 LOC) für eine Governance-App — gerechtfertigt durch Audit-/Export-Pflicht, aber der Adapter-Katalog wächst mit jeder NC-Version (Groupfolders-Sonderlogik fiel weg, ADR 0003 datierte Änderung 28.11.2026) [INV]. Runtime-Lifecycle-Nachweis gegen Provider steht noch aus — Komplexität ohne Feldnachweis [INV „Getestet"].

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 4/5** — reifeste Governance-App im Portfolio (0.3.0, DP-10 V1 freigegeben, 64+9 Tests, drei Privacy-Provider), aber noch nicht im Store und Lifecycle-Matrix offen [INV].
- **Marktattraktivität: 4/5** — Permission-Audit in self-hosted Plattformen ist eine wenig besetzte Store-Nische [GRC §1.2][EIGENE-ANNAHME]; Treiber NIS2 + 39 %-Credential-Lecks [GRC-Q51][FACT]; IGA-SaaS-Preise (6–10 $/Nutzer/Monat, meist intransparent) [GRC-Q41][FREMD-SCHAETZUNG] lassen Platz für eine kostenlose AGPL-App mit Support-Modell; DSGVO-Bußgelder DE 2025: 249 Fälle / 46,9 Mio € [marktgroessen-de-eu.md §7 Q51][FACT]. Als eigenständiges Produkt nur zusammen mit flz_data_protection sinnvoll (Art.-15-Aggregation); allein gegen Share Review nur differenzierbar über DP-10 + BR-Governance.

## Empfehlung

- **Vermarkten + priorisiert weiterentwickeln** — sowohl als Differenzierungsschicht (Portfolio IKT/Datenschutz, ADR 0003) **als auch als potenzielles eigenständiges Produkt** („Berechtigungsmatrix/Permission-Audit für Nextcloud") **nach Store-Upload** (Zertifikat + signiertes Release). **Nextcloud-exklusiv: ja** — Adapter bauen auf NC-Gruppen-/Sharing-APIs, außerhalb von NC wertlos. **Form:** Einzelprodukt im Store (Store kennt keine App-Abhängigkeiten, ADR 0001 → flz_data_protection/flz_organization bleiben optionale, fail-closed Provider), gebündelt mit flz_data_protection als „Compliance-Paket" im Direktvertrieb. Monetarisierung: AGPL kostenlos im Store [ECO-Q16/Q17][FACT], Einnahmen über Support-Subscription/Enterprise-Features (analog Nextcloud-Modell [preismodelle-plattformen.md §5][FACT P31–P35]) — nicht über Lizenz.
- Begründung aus den Daten: belegter Bedarf (NIS2, DBIR 39 % [GRC-Q51]), unbesetzte Nische mit nur Anzeige-Apps [GRC-Q53–Q56], eigene USPs (DP-10, UNKNOWN-Semantik, Art.-15-Provider) nachweisbar, geringe Wechselbarriere weil Self-Hosted kostenlos. Store-Upload ist der harte Gate (Zertifikat fehlt) — bis dahin nicht als Produkt bewerben.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Share Review (offizielle NC-App) — https://github.com/nextcloud/sharereview (2026-12-06) [GRC-Q53]
- Share Audit Dashboard — https://apps.nextcloud.com/apps/share_audit_dashboard (2026-12-06) [GRC-Q54]
- User Rights Overview — https://apps.nextcloud.com/apps/userrightsoverview (2026-12-06) [GRC-Q55]
- access-matrix — https://github.com/SIDEZRU/access-matrix (2026-12-06) [GRC-Q56]
- Nextcloud Compliance (Enterprise) — https://nextcloud.com/de/compliance/ (2026-12-06) [GRC-Q57]
- tenfold — https://www.tenfold-security.com/ (2026-12-06) [GRC-Q48]; Rezertifizierung — https://www.cio-solutions.de/tenfold-security/ (2026-12-06) [GRC-Q49]
- FSP ORG — https://www.fsp-org.com/ (2026-12-06) [GRC-Q50]
- Entra ID Governance Pricing — https://identitylifecyclemanagement.com/notes/identity-governance-pricing-2026 (2026-12-06) [GRC-Q38]; Entra vs Okta — https://www.siit.io/tools/comparison/microsoft-entra-id-vs-okta (2026-12-06) [GRC-Q39]
- User Access Review 2026 — https://www.cloudeagle.ai/blogs/user-access-review-software (2026-12-06) [GRC-Q41]; Closed-loop Remediation — https://www.corma.io/blog/user-access-review-software (2026-12-06) [GRC-Q43]
- DBIR 2026 / NIS2-Berechtigungsmanagement — https://www.drweb.de/berechtigungsmanagement-zugriffsrechte-nis2-iga/ (2026-12-06) [GRC-Q51]
- Nextcloud DSGVO-App: Hilfsmittel, kein VVT-Ersatz — https://nextberry.de/datenschutztool/ (2026-12-06) [GRC-Q58]; https://techlogia.de/blog/nextcloud-dsgvo-konform-betreiben (2026-12-06) [GRC-Q59]
- App Store Rules / Monetarisierung — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html ; https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/monetizing.html (2026-12-06) [ECO-Q16/Q17]
- Nextcloud Enterprise Pricing — https://nextcloud.com/pricing/ (2026-12-06) [ECO-Q7]
- DSGVO-Enforcement DE 2025 — recherche/marktgroessen-de-eu.md §7 Q51 (2026-12-06)
- Interne Nachweise: inventar/flz_permission_matrix.md, inventar/_plattform-uebersicht.md (2026-12-06)
