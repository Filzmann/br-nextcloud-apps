# Inventar öffentlicher V1-Vertragskandidaten (FR-02)

Stand: 27. November 2026 (Anbieter-Spalte aktualisiert am 5. Dezember 2026 nach
Auflösung von localbase; damaliger Anbieter war jeweils localbase). Arbeitsergebnis zur FR-02-Entscheidung (P0): Welche
bestehenden Verträge zuerst als kleinste öffentliche V1-Grenze mit
Aktivierungs-/Versionshandshake, Fehlersemantik und additiver Kompatibilität
freigegeben und testbar gemacht werden. Keine zweite Datenquelle einführen.

**Kanonisches Register:** Die zentrale Übersicht aller öffentlichen V1-Verträge
mit Version und Handshake ist [`contracts/public-v1-registry.md`](contracts/public-v1-registry.md)
(verifiziert durch `tests/public-v1-registry-contract.php`). Diese Datei bleibt
der dokumentierte Entscheidungs- und Statusverlauf; Version und Handshake sind
 dort nur verweisend — maßgeblich ist das Register bzw. die `Contract.php`-Klassen
der App-Repositories.

| Vertrag | Anbieter | Consumer | Status | Nächste Entscheidung |
| --- | --- | --- | --- | --- |
| `CalendarContextProvider` V1 | flz_organization | flzcalendar, flzurlaub, flz_kapazitaet | dokumentiert in `flz_organization/docs/public-api-v1.md`; **Contract-Test 12.12.2026:** `tests/holiday-calendar-context-v1-contract.php` (u. a. contractVersion) in `check-apps` verankert | kleinste V1-Grenze + Handshake + fail-closed Fehlersemantik als Contract-Tests |
| `HolidayCalendarProvider` V1 | flz_organization | flzcalendar, flzurlaub | dokumentiert in `public-api-v1.md`; **Contract-Test 12.12.2026:** Cache-Status bestätigt — `fresh`/`current`/`stale` verwendbar (`isUsable()`), `unavailable` nicht; Consumer fail-closed ohne Provider; `tests/holiday-calendar-context-v1-contract.php` in `check-apps` verankert | Cache-Status als Vertragsbestandteil bestätigt (12.12.2026) |
| `OrganizationSnapshot` V1 | flz_organization | BR-Apps, flz_permission_matrix | implementiert | Aktivierungs-/Versionshandshake und additive Kompatibilität entscheiden |
| Urlaubs-Absence-V1 (Provider-Rolle: `AbsenceEmployeeDiscoveryEvent`/`AbsenceQueryEvent`-Listener; keine eigene Snapshot-Klasse) | flzurlaub | flzcalendar u. a. | implementiert; **Vertragsdoku 19.12.2026:** `flzurlaub/docs/public-api-v1.md` | V1-Grenze und Fehlersemantik festschreiben |
| `BrRoleSnapshot` V1 (`BrRoleSnapshotService`; vormals als `BrMembershipSnapshot` geführt) | flz_permission_matrix | brtop, brstunden, brsprechstundenbuch | implementiert; **Vertragsdoku 19.12.2026:** `flz_permission_matrix/docs/br-role-snapshot-v1.md` | dasselbe |
| `AbsenceQueryEvent` / `ScheduleConflictQueryEvent` / `IntegrationCapabilityQueryEvent` V1 | flz_organization | flzurlaub, flzcalendar | implementiert (Event-Vertrag) | fail-closed Verhalten bei fehlendem Provider als Contract-Test |
| `OrganizationRoleUsageQueryEvent` V1 (Rollenschlüssel-Sperre) | flz_organization | flz_akut, flzibf, flzrecruitment, flzrooms — **sowie jede künftige App, die Organisations-Rollenschlüssel persistiert (Provider-Pflicht, siehe Registry-Regeln)** | implementiert 29.12.2026 (Event + serverseitige Sperre in flz_organization, Listener mit unbedingter Registrierung + instanceof-Runtime-Prüfung in den vier Apps); Vertragsdoku: `flz_organization/docs/public-api-v1.md`; Vertragstests: `flz_organization/tests/Contract/OrganizationRoleUsageEventV1ContractTest.php` + `tests/Service/OrganizationRoleKeyLockTest.php` sowie Listener-Tests je App | Provider-Pflicht in Registry-Regeln verankert; Listener-Pflicht für künftige Apps als Contract-Test in der jeweiligen App |
| `CapacityQueryEvent` V1 + `AssistantContextQueryEvent` V1 | flz_kapazitaet | flz_akut (CapacityGateway; AssistantContext noch ohne Consumer) | **Contract-Test 11.12.2026:** `tests/capacity-event-v1-contract.php` (fail-closed ohne Listener, Validierung, Positivfall) in `check-apps` verankert; **Vertragsdoku 19.12.2026:** `flz_kapazitaet/docs/public-api-v1.md` | als öffentliche V1-Grenze freigeben |
| `PlannedShiftQueryEvent` V1 (`PlannedShiftSummary`: Team, Monat, Soll-Anzahl — reine Aggregation) | flzplaner | flz_prognose (ZM-03 Minimal-Pilot, HeadcountForecastService) | **Contract-Test 11.12.2026:** `tests/planned-shift-event-v1-contract.php` (fail-closed ohne Listener, Team-/Monatsfilter, Consumer k>=5) in `check-apps` verankert; **Vertragsdoku 19.12.2026:** `flzplaner/docs/public-api-v1.md` | als öffentliche V1-Grenze freigeben |
| `PersonalDataProvider` / `ProcessingMetadataProvider` / `RetentionProvider` V1 | jeweilige Fachapp → flz_data_protection | flz_data_protection (Standalone-V1-Zielruntime, ADR 0002) | implementiert | Provider-/Consumer-Contract-Tests je App vervollständigen (DP-08) |
| `SuiteTargetCatalog` (FLZ-/BR-Ziele) | orgsuite | Fachapps (Navigation) | **Contract-Test 11.12.2026:** `tests/suite-catalog-v1-contract.php` (Zielform, Dedup, unbekannte Suite leer, Aktivierungsprüfung fail-closed) in `check-apps` verankert; **19.12.2026 als PublicApi formalisiert:** `OCA\OrgSuite\PublicApi\V1\Contract` + `SuiteCatalogProvider` (kapselt den internen Katalog), interne Consumer migriert, **Contract-Test 19.12.2026:** `tests/suite-catalog-public-api-v1-contract.php` (Handshake supports('1.0'), Provider-Doku in `orgsuite/docs/public-api-v1.md`) in `check-apps` verankert | als öffentliche V1-Grenze freigeben |

Nächster Schritt je Vertrag: kleinste öffentliche V1-Grenze, Handshake,
Fehlersemantik und additive Kompatibilität in Provider- und Consumer-Repos
als Contract-Tests nachweisen, bevor die Grenze offiziell freigegeben wird.
