# Register öffentlicher V1-Verträge (kanonisch)

Stand: 19. Dezember 2026 (FR-02 Teil 3). Dieses Register ist die zentrale,
kanonische Übersicht **aller** öffentlichen V1-Verträge des Workspaces. Es ist
ausschließlich ein Verzeichnis (Registry/Verweis) — **keine zweite Datenquelle**:
Die Wahrheit über App-ID und Vertragsversion liegt in der jeweiligen
`lib/PublicApi/V1/Contract.php` des App-Repositories (bzw. bei Paketen ohne
App-Handshake in der Paketversions-Datei). Vertragsinhalte liegen in den
`PublicApi\V1`-Klassen bzw. `contractVersion`-Feldern der Apps. Die Konsistenz
zwischen diesem Register und den App-Repositories wird erzwungen durch
`tests/public-v1-registry-contract.php` (in `scripts/check-apps` verankert).

Regeln für jeden Vertrag (FR-02, freigegeben Simon):

- **Kleinste öffentliche V1-Grenze**: nur öffentliche Klassen/Methoden, die
  Consumer brauchen.
- **Versionshandshake**: `Contract` mit `APP_ID`, `VERSION = '1.0'` und
  `supports(requestedVersion)`; Consumer prüfen App-Aktivierung,
  `class_exists(Contract::class)`, dann `Contract::supports(...)`. Capability-
  Verträge deklarieren die Version zusätzlich im Payload (`version` bzw.
  `contract_version`).
- **Fehlersemantik (fail-closed)**: fehlender Provider bzw. nicht unterstützte
  Version liefern kontrolliert leer/UNKNOWN — nie Rechte, nie Fallback-Daten;
  manipulierte Werte werfen `InvalidArgumentException`.
- **Additive Kompatibilität**: nur additive Änderungen; bestehende Felder und
  Methoden bleiben erhalten (ADR 0005: Production, keine breaking changes).
- **Deny-by-default**: Navigation, Capability-Verfügbarkeit und Menüsichtbarkeit
  erteilen keine Rechte; serverseitige Prüfungen bleiben maßgeblich.

| App-ID | Öffentliche V1-Grenze | Version | Handshake | Kanonische Quelle (Repo-Pfad) | Vertragsdoku |
| --- | --- | --- | --- | --- | --- |
| flz_organization | `PublicApi\V1`: OrganizationSnapshot, HolidayCalendarSnapshot, CalendarContextSnapshot/-Provider, HolidayCalendarProvider, AbsenceQueryEvent, AbsenceEmployeeDiscoveryEvent, ScheduleConflictQueryEvent, IntegrationCapabilityQueryEvent, OrganizationAuthorizationService; ProductFamilyCapability | 1.0 | `Contract.php` (APP_ID/VERSION/supports) + `contractVersion`-Felder + `version` in ProductFamilyCapability | flz_organization/lib/PublicApi/V1/Contract.php | flz_organization/docs/public-api-v1.md |
| orgsuite | `PublicApi\V1\SuiteCatalogProvider`; `Capability\SuiteMenuCapability` | 1.0 | `Contract.php` + `contract_version` im SuiteMenu-Capability-Payload; Consumer: Aktivierung, class_exists, supports() | orgsuite/lib/PublicApi/V1/Contract.php | orgsuite/docs/public-api-v1.md |
| flzplaner | `PublicApi\V1`: PlannedShiftQueryEvent, PlannedShiftSummary, AcuteShiftCatalogProvider, AcuteShiftTeam; ProductFamilyCapability | 1.0 | `Contract.php` + `version` in ProductFamilyCapability; DTO-CONTRACT_VERSION an Contract gekoppelt | flzplaner/lib/PublicApi/V1/Contract.php | flzplaner/docs/public-api-v1.md |
| flz_kapazitaet | `PublicApi\V1`: CapacityQueryEvent, CapacityInterval, AssistantContextQueryEvent, AssistantContext; ProductFamilyCapability | 1.0 | `Contract.php` + `version` in ProductFamilyCapability; Events fail-closed ohne Listener | flz_kapazitaet/lib/PublicApi/V1/Contract.php | flz_kapazitaet/docs/public-api-v1.md |
| flzrecruitment | `PublicApi\V1`: ApplicationHiredEvent (ZM-07); ProductFamilyCapability | 1.0 | `Contract.php` + `version` in ProductFamilyCapability; Event ohne Listener ist No-Op | flzrecruitment/lib/PublicApi/V1/Contract.php | docs/architecture.md (ProductFamily V1) |
| flzcalendar | ProductFamilyCapability (öffentliche V1-Grenze der App) | 1.0 | `Contract.php` + `version` in ProductFamilyCapability | flzcalendar/lib/PublicApi/V1/Contract.php | docs/architecture.md (ProductFamily V1) |
| flzurlaub | ProductFamilyCapability; Provider-Rolle der flz_organization-Absence-Events | 1.0 | `Contract.php` + `version` in ProductFamilyCapability | flzurlaub/lib/PublicApi/V1/Contract.php | flzurlaub/docs/public-api-v1.md |
| flzbqplanung | ProductFamilyCapability | 1.0 | `Contract.php` + `version` in ProductFamilyCapability | flzbqplanung/lib/PublicApi/V1/Contract.php | docs/architecture.md (ProductFamily V1) |
| flz_akut | ProductFamilyCapability; Consumer von CapacityQueryEvent (flz_kapazitaet) | 1.0 | `Contract.php` + `version` in ProductFamilyCapability; Consumer fail-closed ohne Provider | flz_akut/lib/PublicApi/V1/Contract.php | docs/architecture.md (ProductFamily V1) |
| flz_permission_matrix | `PublicApi\V1`: BrRoleSnapshot, BrRoleSnapshotService, PermissionProvider, RegisterPermissionProvidersEvent, AdminWriteContract; ProductFamilyCapability | 1.0 | `contractVersion` in Snapshot-/Registrierungs-Payloads (Contract.php folgt) | flz_permission_matrix/lib/PublicApi/V1/RegisterPermissionProvidersEvent.php | flz_permission_matrix/docs/br-role-snapshot-v1.md |
| flz_data_protection | `PublicApi\V1`: PersonalDataProvider, ProcessingMetadataProvider, RetentionProvider + Registrierungs-Events; ProductFamilyCapability | 1.0 | `contractVersion` in Registrierungs-Payloads (Contract.php folgt) | flz_data_protection/lib/PublicApi/V1/RegisterPersonalDataProvidersEvent.php | docs/privacy-provider-guide.md |
| brsprechstundenbuch | `PublicApi\V1`: SprechstundenberichtService/-Snapshot, SprechstundenprotokollService/-Snapshot; ProductFamilyCapability | 1.0 | `contractVersion` in Snapshots (Contract.php folgt) | brsprechstundenbuch/lib/PublicApi/V1/SprechstundenberichtSnapshot.php | docs/architecture.md (ProductFamily V1) |
| flzrooms | `PublicApi\V1`: RoomBookingRequestEvent, RoomCatalogQueryEvent; ProductFamilyCapability | 1.0 | `CONTRACT_VERSION` in Events (Contract.php folgt) | flzroom/lib/PublicApi/V1/RoomBookingRequestEvent.php | flzroom/docs/architecture.md |
| brtop | ProductFamilyCapability; Consumer von BrRoleSnapshot (flz_permission_matrix) | 1.0 | `version` in ProductFamilyCapability folgt mit Contract.php (Legacy-V1 bis dahin) | brtop/lib/Capability/ProductFamilyCapability.php | docs/architecture.md (ProductFamily V1) |
| brstunden | ProductFamilyCapability | 1.0 | `version` in ProductFamilyCapability folgt mit Contract.php (Legacy-V1 bis dahin) | brstunden/lib/Capability/ProductFamilyCapability.php | docs/architecture.md (ProductFamily V1) |
| flzibf | ProductFamilyCapability | 1.0 | `version` in ProductFamilyCapability folgt mit Contract.php (Legacy-V1 bis dahin) | flzibf/lib/Capability/ProductFamilyCapability.php | docs/architecture.md (ProductFamily V1) |
| flz_dpa | ProductFamilyCapability | 1.0 | `version` in ProductFamilyCapability folgt mit Contract.php (Legacy-V1 bis dahin) | flz_dpa/lib/Capability/ProductFamilyCapability.php | docs/architecture.md (ProductFamily V1) |
| flz_prognose | ProductFamilyCapability; Consumer von PlannedShiftQueryEvent/CapacityQueryEvent | 1.0 | `version` in ProductFamilyCapability folgt mit Contract.php (Legacy-V1 bis dahin) | flz_prognose/lib/Capability/ProductFamilyCapability.php | docs/architecture.md (ProductFamily V1) |
| flz_berichte | ProductFamilyCapability | 1.0 | `version` in ProductFamilyCapability folgt mit Contract.php (Legacy-V1 bis dahin) | flz_berichte/lib/Capability/ProductFamilyCapability.php | docs/architecture.md (ProductFamily V1) |
| flz_shared | Kategorie-A-Pakete `php-runtime` und `browser` (gebündelt in die Apps, keine Laufzeit-App, kein App-Handshake) | 0.9.3 | Paketversionen: packages/php-runtime/VERSION und packages/browser/package.json | flz_shared/packages/php-runtime/VERSION | flz_shared/README.md |

Hinweis: Apps ohne `Contract.php` (Spalte Handshake „folgt“) sind Legacy-V1:
Ihre ProductFamilyCapability deklariert noch kein `version`-Feld; der
orgsuite-`ProductFamilyReader` akzeptiert solche Einträge bis zur Migration und
verwirft Einträge mit einer deklarierten, nicht unterstützten Version
fail-closed (`ProductFamilyReader::SUPPORTED_CONTRACT_VERSIONS`).
