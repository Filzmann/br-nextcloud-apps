# Änderungsbericht 2026-12-01

Dokumentiert Entscheidungen und Umsetzungen vom 1. Dezember 2026.

## Learning Candidate „Suite-Menü-Fallback gegen stilles Verschwinden von Menüzielen" (freigegeben und umgesetzt)

**Auslöser:** Staging-Beobachtung (teamcloud): Nach dem Rebranding `flzroom` →
`flzrooms` (ROOM-STORE-04) verschwand der Raumplaner-Eintrag aus dem FLZ-Suite-Menü,
weil releaste OrgSuite-Versionen (bis 0.4.0-rc.1) den Produktkatalog noch mit der Alt-ID
`flzroom` führen; `SuiteAssetsListener` filtert Menüziele über `isEnabledForUser()` und
warf den Eintrag daher heraus, während die Fachapp bei aktivierter OrgSuite keinen
eigenen Eintrag registrierte.

**Entscheidung (Simon, 2026-12-01):** Der Candidate wird verbindliche Regel.
Die OrgSuite-Capability `SuiteMenuCapability` veröffentlicht additiv
`menu_apps` (App-IDs der Katalog-Menüziele je Suite, instanzweit). Consumer-Regel für
Fachapps: Eigene Hauptnavigation registrieren, wenn orgsuite nicht aktiviert ist ODER
`menu_enabled === false` ODER `menu_apps` der eigenen Suite vorhanden ist und die eigene
App-ID darin fehlt. Fehlt `menu_apps` (alte OrgSuite), bleibt das bisherige Verhalten
bestehen (kein eigener Eintrag) — Abwärtskompatibilität. Navigation erteilt weiterhin
keine Rechte.

**Umsetzung:**
- `orgsuite`: `SuiteMenuCapability` um `menu_apps` erweitert
  (Quelle: neue `SuiteTargetCatalog::menuAppIdsBySuite()`); Vertrag in
  `orgsuite/docs/architecture.md`; Tests `orgsuite/tests/SuiteMenuCapabilityTest.php`.
- `flzrooms`: `StandaloneNavigationListener` um den `menu_apps`-Fallback erweitert;
  Regel in `flzroom/AGENTS.md`; Tests `flzroom/tests/StandaloneNavigationListenerTest.php`
  (Faelle a–g: orgsuite aus, menu_enabled true/false, menu_apps mit/ohne eigene ID,
  menu_apps fehlt, Capability-Fehler).
- Weitere Fachapps übernehmen die Consumer-Regel schrittweise in ihren jeweiligen
  `StandaloneNavigationListener` (je eigener Auftrag); der Vertrag liegt zentral in
  `orgsuite/docs/architecture.md`.

**Hinweis zum Staging-Betrieb:** Auf teamcloud bleibt zusätzlich das Deployment einer
OrgSuite-Version mit aktualisiertem Katalog (`flzrooms`, Commit `c54e786`) erforderlich;
der Fallback schützt künftig gegen das stille Verschwinden, ersetzt das Update nicht.
