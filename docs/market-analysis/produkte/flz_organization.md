# Produktanalyse: flz_organization („Organisationsdienste")

Analysedatum: 2026-12-06 (UTC). Quellbasis: `inventar/_plattform-uebersicht.md` + `inventar/flz_organization.md` (Datei:Zeilen-Nachweise siehe dort) sowie die Recherche-Dateien unter `recherche/` (Quellenkürzel: **[GRC-Q..]** = `recherche/wettbewerber-datenschutz-grc.md`, **[RC-Q..]** = `recherche/wettbewerber-recruiting-bildung.md`, **[ECO-Q..]** = `recherche/nextcloud-oekosystem-openDesk.md`, **[STORE]** = `recherche/nextcloud-app-store-planung.md` + `nc-app-store-api-rohdaten-2026-12-06.json`). Markierungen [FACT]/[HERSTELLERANGABE]/[FREMD-SCHAETZUNG]/[EIGENE-ANNAHME]/[UNBEKANNT] werden aus den Recherche-Quellen übernommen.

## Steckbrief (aus inventar/flz_organization.md)

| Merkmal | Wert | Nachweis |
| --- | --- | --- |
| App-ID / Name | `flz_organization` / „Organisationsdienste" | appinfo/info.xml |
| Version | `0.1.0` (2026-12-04, „Erstes Store-Release" lt. CHANGELOG) | inventar/flz_organization.md |
| Status / Store | Store-Kandidat, **nicht im Store**; Kandidat dist/flz_organization-store-nc35-rc20261205-01 gebaut, Zertifikats-PR nextcloud/app-certificate-requests#1543 OPEN, Upload nicht erfolgt; nach ADR 0005 kein Store-Production | inventar/flz_organization.md „Status"; docs/store-readiness.md |
| Lizenz | AGPL | `info.xml` |
| NC-Support | NC 33–35, PHP min 8.3 | info.xml |
| LOC | lib/ 2.659 LOC PHP, 36 Klassen; js/admin.js 51 LOC; Tests: 28 PHP-Dateien + JS-Runner; PHP-Coverage 86,20 % (918/1065) | inventar/flz_organization.md „Umfang" |
| Tabellen | **keine** — Persistenz nur über AppConfig | inventar/flz_organization.md „Datenmodell" |
| Deps | keine deklarierten App-Abhängigkeiten in `info.xml` (Store kennt keine App-App-Abhängigkeiten, ADR 0001); optionaler Consumer von flz_data_protection V1, flz_kapazitaet V1, flzplaner V1 (read-only, fail-closed); kein vendor/flz_shared-Bundle | inventar/flz_organization.md „Identitaet" |

## Domäne, Zielgruppe, Kernproblem

- **Domäne:** Organisations-/Kontext-Infrastruktur für Nextcloud-Instanzen im deutschsprachigen Mittelstand und öffentlichen Sektor (Fokus: Betriebe mit Arbeitnehmervertretung, da BR-Apps Consumer sind): kanonische, versionierte Organisationsdefinition (Rollen mit NC-Gruppen, Bereiche, Identitätsgruppen inkl. `works_council_member`, Hierarchie, Organisationsteams) plus Kalender-/Feiertagskontext (Land, ISO-3166-2-Region, IANA-Zeitzone, OpenHolidays-Schulferien/Feiertage mit täglichem Cache) (inventar/flz_organization.md „Implementierter Funktionsumfang").
- **Zielgruppe:** Admins/IT-Administration von selbst gehosteten Nextcloud-Instanzen; indirekt Datenschutzbeauftragte (Konfiguration ist Verarbeitung i.S.d. Art. 30 — resources/privacy-processing.json mit Business-Owner `Datenschutzbeauftragte`).
- **Kernproblem:** Fachapps (Kalender, Urlaub, Kapazität, BR-Apps, Permission-Matrix) brauchen eine gemeinsame, vertrauenswürdige Organisations- und Kalenderquelle, ohne dass jede App eigene Stammdaten pflegt („keine zweite Datenwahrheit"). Ohne Standard repetieren sich Rollen-/Gruppen- und Feiertagskonfiguration pro App — inkonsistent und fehleranfällig [EIGENE-ANNAHME aus dem dokumentierten Consumer-Bedarf in inventar/_plattform-uebersicht.md §2].

## Implementierter Kernumfang (kurz, mit Nachweis)

- Versionierte Organisationsdefinition in AppConfig, **deny-by-default** (frische Installation liefert ungültigen Snapshot bis explizite Persistierung) — `flz_organization/lib/Organization/OrganizationDefinition.php`, `README.md`.
- Öffentlicher V1-Vertrag `OCA\FlzOrganization\PublicApi\V1` Contract 1.0 mit Aktivierungs-/Versionshandshake: `OrganizationSnapshotService`, `OrganizationAuthorizationService` (Scopes `calendar.edit`, `vacation.edit`, `vacation.approve`), `CalendarContextProvider`, `HolidayCalendarProvider` (Cache-Status `stale`/`unavailable`), Events `AbsenceQueryEvent`/`AbsenceEmployeeDiscoveryEvent`/`ScheduleConflictQueryEvent`/`IntegrationCapabilityQueryEvent` — `flz_organization/docs/public-api-v1.md`; alle Consumer fail-closed.
- Kalenderkontext + OpenHolidays-Cache + Background-Job `RefreshHolidayCalendarJob` — lib/Calendar/*.
- Admin-Bereich serverseitig hart geschützt (403 Nicht-Admins, 401 Gäste) — appinfo/routes.php, Test `flz_organization/tests/Contract/AdminRouteSecurityContractTest.php`.
- Provider für flz_permission_matrix (`PermissionProvider` V1), flz_data_protection V1 (`ProcessingMetadataProvider`), flz_kapazitaet V1 (`AssistantContextQueryEvent`).
- Getestet: 28 PHP-Testdateien inkl. Contract-Tests, 86,20 % Coverage, Runtime-Matrix auf NC 35 dokumentiert; **nicht** nachgewiesen: DI/Job/Provider-Failure-/Deaktivierungs-/Reinstall-Matrix in autorisierter NC-Runtime (inventar/flz_organization.md „Getestet").

## Funktionsvergleichsmatrix

Werte: ja / teil / nein / unbekannt. Quellen: [INV] = inventar/flz_organization.md; Wettbewerber-Quellen siehe Kürzel oben.

| Kriterium | flz_organization | Nextcloud Core / Univention Nubus (openDesk-Stack) | HR-Suite Org-Stammdaten (z. B. Personio Core HR) | Dedizierte „Org-Definition"-App im NC Store |
| --- | --- | --- | --- | --- |
| Fachlicher Umfang (Org-Definition + Kalenderkontext als wiederverwendbarer Vertrag) | ja — V1-Vertrag mit Handshake, fail-closed [INV] | teil — NC Core liefert Gruppen/LDAP, aber keinen versionierten Org-Snapshot-Vertrag; openDesk nutzt Univention Nubus/Keycloak als IDM [ECO-Q43][FACT] | ja — Org-Strukturen (Abteilungen, Hierarchien) sind Kern von Core HR [HERSTELLERANGABE RC-Q2], aber nicht als öffentlicher App-Vertrag exponiert | unbekannt — in `apps.json`-Shortlist (1.050 Apps, Keyword-Scan) keine dedizierte Org-Definitions-App identifiziert [STORE][UNBEKANNT] |
| Bedienbarkeit/Einrichtung | teil — Admin-UI vorhanden (`admin#organizationForm|calendarForm`), aber jung (0.1.0), Accessibility-Checks laut ROADMAP noch offen [INV] | ja — ausgereifte Admin-Konsolen (NC Admin + Univention) [HERSTELLERANGABE ECO-Q43] | ja — Self-Service-Onboarding etabliert [HERSTELLERANGABE RC-Q2] | unbekannt [STORE] |
| Rollen/Berechtigungen | teil — org-weite Scopes (`calendar.edit` etc.) für Consumer; Admin-Bereich hart auf native NC-Admins; kein gruppenbasiertes Fachrecht in der App selbst [INV] | ja — ausgereiftes Gruppen-/Rechte-System, LDAP-Attribute [FACT ECO-Q43] | ja — rollenbasiertes HR-Rechtemodell [HERSTELLERANGABE RC-Q2] | unbekannt |
| Datenschutz/Datenhoheit | ja — Self-Hosted, keine Tabellen, AppConfig-only, eigener `privacy-processing.json`-Eintrag, deny-by-default [INV] | ja — Self-Hosted (Nextcloud AGPLv3) [ECO-Q18][FACT]; Univention/Keycloak OSS [FACT ECO-Q43] | teil — SaaS, EU-Server laut Anbieter [HERSTELLERANGABE RC-Q31c], Datenhoheit beim SaaS-Anbieter | unbekannt |
| Integrationen/Schnittstellen | ja — öffentlicher `PublicApi\V1`-Namespace, 5 dokumentierte Consumer-Verträge [INV; _plattform-uebersicht.md §2] | teil — LDAP/SCIM/OCP-APIs der Plattform, aber kein app-übergreifender Org-Vertrag [ECO-Q43] | teil — proprietäre APIs/Webhooks [UNBEKANNT] | unbekannt |
| Automatisierung/Dokumenterzeugung | nein — keine Dokumenterzeugung; Holiday-Cache-Job automatisiert nur Kalenderkontext [INV] | teil — Provisioning via LDAP/Univention [FACT ECO-Q43] | ja — HR-Dokumente/Verträge generierbar [HERSTELLERANGABE RC-Q31b] | unbekannt |
| Portabilität/Export | teil — AppConfig-basiert (exportierbar über NC-Bordmittel), kein eigener Export-API-Endpunkt [INV] | ja — NC-Backup/Restore, LDAP-Export [FACT] | teil — SaaS-Export (DSGVO Art. 20), Data Act ab 2027 [ECO-Q68/Q70][FACT] | unbekannt |
| Betrieb/Wartung | ja — keine Tabellen, kein vendor/, ein Background-Job; Runtime-Matrix dokumentiert [INV] | ja — Core-Updates im NC-Release-Rhythmus (3 Majors/Jahr) [ECO-Q14][FACT] | ja — SaaS, kein eigener Betrieb [HERSTELLERANGABE] | unbekannt |
| Preismodell | ja — AGPL, Store-Publikation gebührenfrei, keine Provision (Spenden 100 % an Entwickler) [ECO-Q16/Q17][FACT] | ja — AGPL/OSS kostenlos; Enterprise-Subscription ab 100 Nutzern 71,29 €/Nutzer/Jahr [ECO-Q7][FACT] | nein — SaaS-Abo, angebotsbasiert, geschätzt ~5–8 €/MA/Monat [FREMD-SCHAETZUNG RC-Q31a] | unbekannt |

## Was machen Wettbewerber besser — und was schlechter?

- **Besser:** Nextcloud Core/Univention liefern ausgereifte, battle-tested Gruppen-/Provisioning-Mechanik und Admin-UX; HR-Suiten (Personio) liefern Self-Service-Onboarding und dokumentierte HR-Prozesse, die eine reine Konfigurations-App nie erreicht [HERSTELLERANGABE/FREMD-SCHAETZUNG RC-Q2, RC-Q31b].
- **Schlechter:** Keiner dieser Wettbewerber bietet einen **öffentlichen, versionierten, fail-closed App-Vertrag** für Organisations-Snapshots innerhalb der Plattform — genau die Lücke, die flz_organization schließt [EIGENE-ANNAHME auf Basis ECO-Q43 + INV]; HR-Suiten binden an SaaS-Abhängigkeit und Datenabfluss an den Anbieter [HERSTELLERANGABE RC-Q31c].

## Nachweisliche Ueberlegenheit / echte USPs (nur belegte)

- Öffentlicher V1-Vertrag mit Aktivierungs-/Versionshandshake und fail-closed-Verhalten ohne Daten-Fallback — belegt in `flz_organization/docs/public-api-v1.md` und `_plattform-uebersicht.md` §2 [INV].
- Deny-by-default: ungültiger Snapshot bis explizite Persistierung (`README.md`) [INV].
- Konfigurations-only (keine eigenen Tabellen) → minimales Betriebs-/Restore-Risiko [INV „Datenmodell"].
- Identitätsgruppe `works_council_member` ohne Memberlisten — datensparsame BR-Semantik [INV „Einschaetzung"].
- **Keine** dieser Eigenschaften ist bei NC-Store-Wettbewerbern als öffentlicher Vertrag dokumentiert [STORE][UNBEKANNT] — die Nische „Org-Vertrag als Kategorie-B-App" ist im Store laut Recherche unbesetzt [STORE][EIGENE-ANNAHME].

## Was ist laengst Marktstandard (kein USP)?

- Gruppen-/Rollenverwaltung über NC Core + LDAP/Univention ist Standard (openDesk-Stack) [FACT ECO-Q43]; Admin-Bereiche serverseitig auf NC-Admins zu beschränken ist NC-Standardpraxis; AGPL-Store-Apps kostenlos zu publizieren ist Store-Standard [FACT ECO-Q16/Q17].

## Relevante fehlende Funktionen

- Keine Persistenz-/Restore-Garantien für AppConfig-Historie (Config-only) — inventarioffener Punkt [INV „Einschaetzung"].
- `PersonalDataProvider` erst bei app-eigenen Personenwerten geplant (ROADMAP) [INV].
- Admin-Oberfläche: Autorisierungseinstellungen + Accessibility-Checks noch offen (ROADMAP) [INV].
- Runtime-Lifecycle-Matrix (Deaktivierung/Entfernung/Reinstall) in autorisierter NC nicht nachgewiesen [INV „Getestet"].
- Store-Publikation (Zertifikats-PR #1543 OPEN) und Maintainer-Governance des öffentlichen Vertrags offen [INV „Unbekannt"].

## Was bewusst NICHT entwickelt werden sollte (mit Grund)

- **Kein eigener Personalstamm / keine Mitarbeiterverwaltung:** würde in Konkurrenz zu HR-Suiten treten und die klare Rolle als leichtgewichtige Infrastruktur-App verwässern; Org-Daten sollen aus dem LDAP/HR-System kommen, nicht dupliziert werden [EIGENE-ANNAHME auf Basis der dokumentierten Designentscheidung „Config-only, keine Tabellen" INV].
- **Keine eigene UI für Endnutzer:** App ist bewusst Admin-only; Self-Service gehört in die Consumer-Apps (inventar „UI/Navigation": kein App-Menüeintrag für Nutzer).

## Unnoetige Komplexitaet (aus Inventar)

- Gering: 2.659 LOC für reine Konfiguration; die Event-Schnittstellen (`AbsenceQueryEvent`, `ScheduleConflictQueryEvent`, `IntegrationCapabilityQueryEvent`) sind breiter als der heutige Consumer-Bedarf — aber sie sind der dokumentierte Zweck der App als Kategorie-B-Quelle [INV; _plattform-uebersicht.md §2]. AppConfig statt Tabellen spart Komplexität, erkauft aber begrenztes Restore-Verhalten [INV „Einschaetzung"].

## Reife & Marktattraktivität (1-5 mit Begruendung)

- **Reife: 3/5** — 0.1.0, 86 % Coverage, dokumentierte Runtime-Matrix, aber kein Store-Upload, Lifecycle-Matrix in autorisierter NC offen, Maintainer-Governance unklar [INV].
- **Marktattraktivität: 3/5** — als Differenzierungsschicht der Suite hoch (Kategorie-B-Pflicht vor Auslieferung laut flz-full-suite README), als eigenständiges Produkt nur für Instanzen mit mehreren FLZ-Apps relevant; allein im Store gegen NC-Core/Univention schwer sichtbar, Store-Nische unbesetzt [STORE][EIGENE-ANNAHME]; DSGVO-Compliance-Markt wächst (TAM Privacy-Software 2026 global ~7,5 Mrd. USD, Europa ~41 %) [FREMD-SCHAETZUNG marktgroessen-de-eu.md §7 Q37], aber flz_organization adressiert davon nur den kleinen „Org-Kontext"-Teil.

## Empfehlung

- **Priorisiert weiterentwickeln** (als Plattform-/Compliance-Schicht der Suite, nicht als Massenmarkt-Einzelprodukt). **Bundle/Suite:** ja — Kategorie-B-Provider, der laut Full-Suite-Doku vor Auslieferung über den geprüften Installationsvertrag nachgewiesen werden muss (inventar/flz-full-suite.md). **Nextcloud-exklusiv:** ja — der V1-Vertrag ist OCP-spezifisch, außerhalb von Nextcloud wertlos. Einzelvermarktung als „Org-Konfiguration" nur nach Store-Upload und wenn mindestens zwei FLZ-Consumer-Apps öffentlich verfügbar sind; dann als kostenloses AGPL-Compliance-/Vertrauensanker-Produkt (Store kostenlos, keine Provision [ECO-Q17][FACT]), Monetarisierung über Support/Suite, nicht über die App.
- Begründung: Die Daten zeigen einen klaren, dokumentierten Bedarf im eigenen Portfolio (5 Consumer-Verträge), eine unbesetzte Store-Nische [STORE][UNBEKANNT] und geringe Betriebskomplexität (keine Tabellen) — aber noch keine Store-Präsenz und offene Governance. Vermarktung als Einzelprodukt vor Store-Upload wäre verfrüht.

## Quellen (URLs mit Abrufdatum 2026-12-06)

- Nextcloud App Store API v1 (apps.json, 1.050 Datensätze) — https://apps.nextcloud.com/api/v1/apps.json (2026-12-06) [STORE]
- Nextcloud App Store Rules (AGPL-Pflicht, Code-Signing, Audits) — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/publishing.html (2026-12-06) [ECO-Q16]
- Monetizing your app (Spenden 100 % an Entwickler, keine Provision) — https://docs.nextcloud.com/server/stable/developer_manual/app_publishing_maintenance/monetizing.html (2026-12-06) [ECO-Q17]
- Nextcloud Enterprise Pricing — https://nextcloud.com/pricing/ (2026-12-06) [ECO-Q7]
- openDesk Deployment Releases (Nextcloud 33.0.9, Univention Nubus/Keycloak) — https://gitlab.opencode.de/bmi/opendesk/deployment/opendesk/-/releases (2026-12-06) [ECO-Q43]
- Personio — https://personio.com/ (2026-12-06) [RC-Q2]
- Marktgrößen DSGVO-Compliance-Software — recherche/marktgroessen-de-eu.md §7 (Quellen Q35–Q37, z. B. https://www.fortunebusinessinsights.com/ , https://www.globalgrowthinsights.com/ ) (2026-12-06)
- Interne Nachweise: inventar/flz_organization.md, inventar/_plattform-uebersicht.md (2026-12-06)
