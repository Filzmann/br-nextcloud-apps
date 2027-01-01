# BR Nextcloud Apps Workspace

## Zweck

Der Root dieses Repositorys ist der Parent-/Meta-Workspace fuer die gemeinsame
lokale Nextcloud-DDEV-Umgebung und app-uebergreifende Dokumentation. In
Befehlsbeispielen bezeichnet `${WORKSPACE_ROOT}` den lokal ermittelten
absoluten Pfad dieses Roots; der Pfad ist keine Projektinvariante.

Der Parent enthaelt keine deploybare App. Deploybare Apps liegen als eigene Git-Repositories neben dem DDEV-Projekt.

## Verzeichnisstruktur

```text
br-nextcloud-apps/
|-- AGENTS.md
|-- .agents/skills/
|-- .codex/
|   |-- config.toml
|   `-- agents/
|-- .vibe/
|   |-- config.toml
|   `-- agents/
|-- 00_ki_projektkonfiguration_br_nextcloud_apps.md
|-- test-harness/  # gemeinsames Test-Harness (aus dem aufgelösten localbase-Repo verschoben)
|-- br-nextcloud-apps.code-workspace
|-- docs/
|   `-- workspace.md
|-- nextcloud-dev/
|   `-- .ddev/
|       |-- config.yaml
|       |-- docker-compose.brtop.yaml
|       |-- docker-compose.flzplaner.yaml
|       |-- docker-compose.brstunden.yaml
|       |-- docker-compose.brsprechstundenbuch.yaml
|       |-- docker-compose.flz_permission_matrix.yaml
|       |-- docker-compose.flzcalendar.yaml
|       |-- docker-compose.flzurlaub.yaml
|       |-- docker-compose.flz_organization.yaml
|       |-- docker-compose.orgsuite.yaml
|       |-- docker-compose.flzrooms.yaml
|       |-- docker-compose.flzrecruitment.yaml
|       |-- docker-compose.flzbqplanung.yaml
|       |-- docker-compose.flz_data_protection.yaml
|       |-- docker-compose.flz_akut.yaml
|       |-- docker-compose.flz_kapazitaet.yaml
|       |-- docker-compose.flz_dpa.yaml
|       |-- docker-compose.flz_prognose.yaml
|       `-- docker-compose.flz_berichte.yaml
|-- brtop/      # eigenes Git-Repo, im Parent ignoriert
|-- flzplaner/   # eigenes Git-Repo, im Parent ignoriert
|-- brstunden/  # eigenes Git-Repo, im Parent ignoriert
|-- brsprechstundenbuch/  # eigenes Git-Repo, im Parent ignoriert
|-- flz_permission_matrix/ # eigenes Git-Repo, Berechtigungsmatrix
|-- flzcalendar/ # eigenes Git-Repo, Dienst- und Terminplanung
|-- flzurlaub/   # eigenes Git-Repo, Urlaubsplanung
|-- flz_organization/ # eigenes Git-Repo, Organisationsdaten
|-- orgsuite/   # eigenes Git-Repo, gemeinsame FLZ-/BR-Navigation
|-- flzroom/     # eigenes Git-Repo, Raumplanung (App-ID: flzrooms)
|-- flzrecruitment/ # eigenes Git-Repo, Bewerbungs- und Recruitingprozesse
|-- flzbqplanung/ # eigenes Git-Repo, Basisqualifizierungsplanung
|-- flz_data_protection/ # eigenes Git-Repo, Datenschutz-Center
|-- flz_akut/ # eigenes Git-Repo, Akutschichtvermittlung
|-- flz_kapazitaet/ # eigenes Git-Repo, Kapazitätsmeldungen
|-- flz_dpa/ # eigenes Git-Repo, Pilot DPA-Fallsteuerung (ZM-02)
|-- flz_prognose/ # eigenes Git-Repo, Pilot Personalbedarfsprognose (ZM-03)
|-- flz_berichte/ # eigenes Git-Repo, Pilot Aggregierte Berichte (ZM-05)
|-- flzibf/      # eigenes Git-Repo, IBF-Trennung (aus flzbqplanung)
`-- flz-full-suite/   # eigenes Git-Repo, öffentliche Produktdokumentation
```

## Aktuelle App-Repos

Die folgende Tabelle ist eine nicht-kanonische, human-lesbare Übersicht. Die vollständige technische Repository-Liste wird ausschließlich aus `config/workspace-repositories.tsv` abgeleitet.

| App | App-ID | App-Repo | Lokale URL |
| --- | --- | --- | --- |
| BRTop | `brtop` | `brtop/` | `https://nextcloud-dev.ddev.site/apps/brtop/` |
| FlzPlaner | `flzplaner` | `flzplaner/` | `https://nextcloud-dev.ddev.site/apps/flzplaner/` |
| BRStunden | `brstunden` | `brstunden/` | `https://nextcloud-dev.ddev.site/apps/brstunden/` |
| BR-Sprechstundenbuch | `brsprechstundenbuch` | `brsprechstundenbuch/` | `https://nextcloud-dev.ddev.site/apps/brsprechstundenbuch/` |
| Berechtigungsmatrix | `flz_permission_matrix` | `flz_permission_matrix/` | `https://nextcloud-dev.ddev.site/apps/flz_permission_matrix/` |
| Filzmann Kalender | `flzcalendar` | `flzcalendar/` | `https://nextcloud-dev.ddev.site/apps/flzcalendar/` |
| Filzmann Urlaubsplanung | `flzurlaub` | `flzurlaub/` | `https://nextcloud-dev.ddev.site/apps/flzurlaub/` |
| Filzmann Organisation | `flz_organization` | `flz_organization/` | `https://nextcloud-dev.ddev.site/apps/flz_organization/` |
| FLZ-/BR-Suite | `orgsuite` | `orgsuite/` | `https://nextcloud-dev.ddev.site/apps/orgsuite/flz` und `/br` |
| Filzmann Raumplaner | `flzrooms` | `flzroom/` | `https://nextcloud-dev.ddev.site/apps/flzrooms/` |
| Filzmann Recruitment | `flzrecruitment` | `flzrecruitment/` | `https://nextcloud-dev.ddev.site/apps/flzrecruitment/` |
| Filzmann BQ-Planer | `flzbqplanung` | `flzbqplanung/` | `https://nextcloud-dev.ddev.site/apps/flzbqplanung/` |
| IBF | `flzibf` | `flzibf/` | `https://nextcloud-dev.ddev.site/apps/flzibf/` |
| Datenschutz-Center | `flz_data_protection` | `flz_data_protection/` | `https://nextcloud-dev.ddev.site/apps/flz_data_protection/` |
| Akutschichtvermittlung | `flz_akut` | `flz_akut/` | `https://nextcloud-dev.ddev.site/apps/flz_akut/` |
| Kapazitätsmeldungen | `flz_kapazitaet` | `flz_kapazitaet/` | `https://nextcloud-dev.ddev.site/apps/flz_kapazitaet/` |
| DPA-Fallsteuerung (Pilot) | `flz_dpa` | `flz_dpa/` | `https://nextcloud-dev.ddev.site/apps/flz_dpa/` |
| Personalbedarfsprognose (Pilot) | `flz_prognose` | `flz_prognose/` | `https://nextcloud-dev.ddev.site/apps/flz_prognose/` |
| Aggregierte Berichte (Pilot) | `flz_berichte` | `flz_berichte/` | `https://nextcloud-dev.ddev.site/apps/flz_berichte/` |

Die öffentliche Produktübersicht und Release-Unterlagen liegen im getrennten Repository `flz-full-suite/`; es enthält keinen deploybaren App-Code und keinen Nextcloud-Mount.

## Lokale Test- und Demokonten

Für alle ausschließlich in der lokalen Entwicklungsumgebung erzeugten Test-
und Demokonten gilt: Das initiale Passwort entspricht exakt dem Benutzernamen.
Diese bewusst einfache Vorgabe dient der lokalen manuellen Abnahme und darf
weder in Produktions-, Staging- oder öffentlich erreichbare Umgebungen noch
in echte Konten oder externe Benutzer-Backends übernommen werden. Vorhandene
fremde, produktive oder LDAP-verwaltete Konten werden dafür niemals
umgewidmet. App-spezifische Demo-Packs verwenden die gemeinsame lokale
Provisionierung; abweichende lokale Testskripte halten denselben Vertrag ein.

App-spezifische Regeln stehen in der jeweiligen App-`AGENTS.md`. Jede App
führt außerdem die gemeinsamen Skills `work-in-nextcloud-app` und
`test-driven-change` als normale lokale Dateien unter `.agents/skills/` mit.
Dadurch sind Regeln und Skills beim direkten Öffnen eines einzelnen
App-Repositories vollständig auflösbar; die Parent-Dateien sind keine
Laufzeitabhängigkeit. Die Parent-Fassungen sind kanonisch, das
Repositorymanifest benennt beide Pflicht-Skills und die Strukturprüfung
erzwingt bytegleiche lokale Kopien.

Die Governance-Hierarchie steht kanonisch in
`docs/parent-governance-contract.md`. Ihr versionierter Block wird zusätzlich
vollständig in jeder Subrepository-`AGENTS.md` mitgeführt: Repository-lokale Regeln bleiben bei
einem Einzel-Checkout vollständig, dürfen anwendbare Parent-Verträge aber nur
konkretisieren oder verschärfen. Der Parent-Contract-Test prüft jede im
Repositorymanifest registrierte Subrepository auf eine bytegleiche Projektion.

## Repo-Trennung

- Der Parent ist nur Meta-/DDEV-/Dokumentationskontext.
- `brtop/`, `flzplaner/`, `brstunden/`, `brsprechstundenbuch/`, `flz_permission_matrix/`, `flzcalendar/`, `flzurlaub/`, `flz_organization/`, `orgsuite/`, `flzroom/`, `flzrecruitment/`, `flzbqplanung/`, `flzibf/`, `flz_data_protection/`, `flz_akut/`, `flz_kapazitaet/`, `flz_dpa/`, `flz_prognose/`, `flz_berichte/` und `flz-full-suite/` sind eigene Git-Repositories.
- Der Parent ignoriert App-Verzeichnisse per `.gitignore`.
- App-Code darf im Parent nicht getrackt, gestaged oder committed werden.
- App-Code wird nur im App-Repo geaendert und nur nach ausdruecklichem Auftrag.
- Neue deploybare Apps bekommen eigene Git-Repos, eigene `AGENTS.md` und eigene `.gitignore`.

## DDEV

DDEV-Projekt:

```bash
cd "${WORKSPACE_ROOT}/nextcloud-dev"
```

Haeufige Befehle:

```bash
ddev start
ddev stop
ddev restart
ddev describe
ddev exec -d /var/www/html/html php occ status
ddev exec -d /var/www/html/html php occ app:list | grep -i brtop
ddev exec -d /var/www/html/html php occ app:list | grep -i flzplaner
ddev exec -d /var/www/html/html php occ app:list | grep -i brstunden
ddev exec -d /var/www/html/html php occ app:list | grep -i brsprechstundenbuch
ddev exec -d /var/www/html/html php occ app:list | grep -i flz_permission_matrix
ddev exec -d /var/www/html/html php occ app:list | grep -i flzcalendar
ddev exec -d /var/www/html/html php occ app:list | grep -i flzurlaub
ddev exec -d /var/www/html/html php occ app:list | grep -i orgsuite
ddev exec -d /var/www/html/html php occ app:list | grep -i flzroom
ddev exec -d /var/www/html/html php occ app:list | grep -i flzrecruitment
ddev exec -d /var/www/html/html php occ app:list | grep -i flzbqplanung
ddev exec -d /var/www/html/html php occ app:list | grep -i flz_data_protection
ddev exec -d /var/www/html/html php occ app:list | grep -i flz_akut
ddev exec -d /var/www/html/html php occ app:list | grep -i flz_kapazitaet
ddev exec -d /var/www/html/html php occ app:list | grep -i flz_dpa
ddev exec -d /var/www/html/html php occ app:list | grep -i flz_prognose
ddev exec -d /var/www/html/html php occ app:list | grep -i flz_berichte
```

In Codex-Sessions koennen DDEV-Befehle wegen Docker-/Stream-FD-Zugriffen eskalierten Zugriff brauchen. Das ist dann ein Sandbox-Thema, kein Hinweis auf einen kaputten DDEV-Stand.

DDEV und Produktion sind getrennte Umgebungen. DDEV-Pfade, DDEV-Benutzer, Containerpfade, PHP-Binaries, Datenbankzugänge und andere lokale Annahmen dürfen nie auf Hosting oder Produktion übertragen werden. In der Zielumgebung müssen Produktionspfade, Benutzer, reale `apps_paths`, PHP-Binary und CLI-Memory-Limit separat ermittelt werden. Jeder Wechsel zwischen DDEV und Produktion wird ausdrücklich als Umgebungsgrenze benannt; bei unklarer Zielumgebung wird gestoppt.

### Nextcloud-Aktualität und Release-Kompatibilität

Die lokale DDEV-Laufzeit wird regelmäßig mit der neuesten offiziell
veröffentlichten stabilen Version aus dem Git-Repository
`nextcloud/server` abgeglichen. Der Vergleich verwendet den gepinnten Tag und
Commit, dessen `version.php` sowie die tatsächliche Ausgabe von `occ status`.
Nach einem freigegebenen Update belegen die vorhandenen schmalen DDEV- und
Workspace-Smokes, dass auf dieser Version gearbeitet wird. Der Ablauf und die
Nachweisgrenze stehen im Skill `verify-nextcloud-future-compatibility`; der
Aktualitätscheck allein ist kein Releaseurteil. Ein neues Patch-Release
innerhalb derselben Hauptversion ändert keine App-Metadaten, weil
`max-version` in `info.xml` ausschließlich als ganzzahlige Hauptversion
geführt wird.

Sobald eine neue stabile Nextcloud-Hauptversion offiziell veröffentlicht ist,
wird ohne Warten auf einen Release-Candidate die vollständige
Zukunftskompatibilitätsmatrix für jede im Workspace-Inventar registrierte
deploybare App ausgeführt. Sie reicht vom deklarierten Minimum über die neue
Hauptversion bis zu den offiziell benannten testbaren Zukunftsversionen. Nach
lückenlosem belastbarem Nachweis wird die höchste zusammenhängend grüne
Hauptversion jeder App verpflichtend als `max-version` übernommen. Rote oder
unvollständige Nachweise bleiben als blockierende Kompatibilitätsaufgabe
sichtbar und dürfen nicht durch eine ungeprüfte Metadatenanhebung oder das
Auslassen einer App verdeckt werden.

Beim Erstellen eines veröffentlichungsfähigen Release-Candidates wird dieselbe
vollständige Matrix erneut gegen die unveränderlichen Kandidatenstände
ausgeführt. Dabei muss jede App zusätzlich die für diesen Kandidaten aktuelle
openDesk-Nextcloud-Hauptversion einschließen.

### apps_paths und der Web-Updater

Der Nextcloud-Web-Updater (`updater/index.php`, Schritt „Check for expected
files") leitet die erlaubten Root-Einträge aus `apps_paths` per Substring-Vergleich
gegen den realpath des Nextcloud-Roots ab, ohne den konfigurierten Pfad zu
normalisieren. Ein nicht kanonischer Eintrag wie `__DIR__ . '/../custom_apps'`
führt deshalb dazu, dass `custom_apps` als unerwartetes Element gemeldet und das
Update blockiert wird. Die lokale `nextcloud-dev/html/config/apps-paths.config.php`
verwendet deshalb kanonische Pfade (`dirname(__DIR__) . '/custom_apps'`); das
gemergte `config.php` muss dieselben kanonischen Werte enthalten, weil der
Web-Updater ausschließlich `config.php` liest. `occ upgrade` ist von dieser
Prüfung nicht betroffen.

## App-Installation und Migrationen

App-Migrationen laufen beim Aktivieren einer App mit `occ app:enable <app-id>`
bzw. ueber `occ upgrade`, wenn `occ status` `needsDbUpgrade: true` meldet. Vor
der Verwendung eines versionsabhängigen Einzelbefehls wird dessen Verfügbarkeit
in der tatsächlich laufenden Nextcloud-Version geprüft.

Nach App-Aktivierung oder Updates pruefen:

```bash
ddev exec -d /var/www/html/html php occ status
ddev exec -d /var/www/html/html php occ app:list | grep -i <app-id>
```

Bei neuen Tabellen oder Background-Jobs zusätzlich direkt kontrollieren, ob die erwartete Tabelle bzw. der erwartete Eintrag in `oc_jobs` existiert.

Ein neu in `info.xml` deklarierter Background-Job wird bei einer bereits installierten App nicht allein durch Deaktivieren und erneutes Aktivieren zuverlässig als Upgrade-Schritt registriert. Deshalb die App-Version anheben, den realen Upgrade-Pfad mit `occ upgrade` ausführen und anschließend die Registrierung sowohl über `occ background-job:list` als auch direkt in `oc_jobs` verifizieren.

### App-Status-Cache nach `occ app:enable`/`app:disable` (APCu pro Prozess)

Nextcloud cacht AppConfig pro Prozess (`cache_app_config` über APCu): Ein `occ app:enable`/`app:disable` invalidiert nur den Cache des CLI-Prozesses, Web-FPM-Requests spiegeln den App-Status erst nach Ablauf der Cache-TTL. Lifecycle-Smokes, die nach `app:enable`/`app:disable` Web-Requests assertieren, müssen deshalb pollern (Retry mit Timeout), bis der Web-Request den erwarteten Zustand zeigt — Vorbild `poll_areas()` in `flzrecruitment/tests/organization-lifecycle-ddev-smoke.sh`. Reproduziert auf DDEV NC 35.0.3.2 (Learning-Candidate-Entscheidung Simon, 09.12.2026).

## Mounts

BRTop:

```text
${WORKSPACE_ROOT}/brtop
-> /var/www/html/html/custom_apps/brtop
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.brtop.yaml
```

FlzPlaner:

```text
${WORKSPACE_ROOT}/flzplaner
-> /var/www/html/html/custom_apps/flzplaner
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flzplaner.yaml
```

BRStunden:

```text
${WORKSPACE_ROOT}/brstunden
-> /var/www/html/html/custom_apps/brstunden
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.brstunden.yaml
```

BR-Sprechstundenbuch:

```text
${WORKSPACE_ROOT}/brsprechstundenbuch
-> /var/www/html/html/custom_apps/brsprechstundenbuch
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.brsprechstundenbuch.yaml
```

LocalBase ist aufgelöst (Runtime-Verträge liegen in `flz_shared`/`flz_organization`,
Repo auf GitHub archiviert) und nicht mehr im Workspace. Das Test-Harness liegt
im Parent unter `test-harness/`:

```text
${WORKSPACE_ROOT}/test-harness
```

Berechtigungsmatrix:

```text
${WORKSPACE_ROOT}/flz_permission_matrix
-> /var/www/html/html/custom_apps/flz_permission_matrix
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flz_permission_matrix.yaml
```

Filzmann Kalender:

```text
${WORKSPACE_ROOT}/flzcalendar
-> /var/www/html/html/custom_apps/flzcalendar
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flzcalendar.yaml
```

Gruppenkalender:

```text
${WORKSPACE_ROOT}/flz_group_calendar
-> /var/www/html/html/custom_apps/flz_group_calendar
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flz_group_calendar.yaml
```

Filzmann Urlaubsplanung:

```text
${WORKSPACE_ROOT}/flzurlaub
-> /var/www/html/html/custom_apps/flzurlaub
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flzurlaub.yaml
```

Filzmann Organisation:

```text
${WORKSPACE_ROOT}/flz_organization
-> /var/www/html/html/custom_apps/flz_organization
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flz_organization.yaml
```

OrgSuite:

```text
${WORKSPACE_ROOT}/orgsuite
-> /var/www/html/html/custom_apps/orgsuite
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.orgsuite.yaml
```

Filzmann Raumplaner:

```text
${WORKSPACE_ROOT}/flzroom
-> /var/www/html/html/custom_apps/flzrooms
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flzrooms.yaml
```

Filzmann Recruitment:

```text
${WORKSPACE_ROOT}/flzrecruitment
-> /var/www/html/html/custom_apps/flzrecruitment
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flzrecruitment.yaml
```

IBF App (flzibf):

```text
${WORKSPACE_ROOT}/flzibf
-> /var/www/html/html/custom_apps/flzibf
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flzibf.yaml
```

Filzmann BQ-Planer:

```text
${WORKSPACE_ROOT}/flzbqplanung
-> /var/www/html/html/custom_apps/flzbqplanung
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flzbqplanung.yaml
```

Datenschutz-Center:

```text
${WORKSPACE_ROOT}/flz_data_protection
-> /var/www/html/html/custom_apps/flz_data_protection
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flz_data_protection.yaml
```

Akutschichtvermittlung:

```text
${WORKSPACE_ROOT}/flz_akut
-> /var/www/html/html/custom_apps/flz_akut
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flz_akut.yaml
```

Kapazitätsmeldungen:

```text
${WORKSPACE_ROOT}/flz_kapazitaet
-> /var/www/html/html/custom_apps/flz_kapazitaet
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flz_kapazitaet.yaml
```

Pilot-Apps (ZM-02, ZM-03, ZM-05):

```text
${WORKSPACE_ROOT}/flz_dpa
-> /var/www/html/html/custom_apps/flz_dpa
${WORKSPACE_ROOT}/flz_prognose
-> /var/www/html/html/custom_apps/flz_prognose
${WORKSPACE_ROOT}/flz_berichte
-> /var/www/html/html/custom_apps/flz_berichte
```

Konfiguration:

```text
nextcloud-dev/.ddev/docker-compose.flz_dpa.yaml
nextcloud-dev/.ddev/docker-compose.flz_prognose.yaml
nextcloud-dev/.ddev/docker-compose.flz_berichte.yaml
```

Mount-Pfade muessen die tatsächliche Schreibweise des lokal ermittelten
Workspace-Roots verwenden. Eine persönliche Home-Verzeichnisstruktur ist kein
Projektvertrag.

## Neue App anlegen

Der kanonische Ablauf ist der Skill
`.agents/skills/create-nextcloud-app/SKILL.md`. Die Dokumentation ist keine
zweite Schrittquelle.

Unverzichtbare Ergebnisse des Skills sind:

- eigenes Repository und die Pflichtquellen aus
  `docs/app-repository-structure.md`: `README.md`, `ROADMAP.md`,
  `CHANGELOG.md`, `LICENSE`, `AGENTS.md`, `.gitignore`, `appinfo/info.xml`, das lokale
  Architekturdokument und das lokale manuelle Abnahmeformular;
- reguläre lokale Kopien von `.agents/skills/work-in-nextcloud-app/SKILL.md` sowie
  `.agents/skills/test-driven-change/SKILL.md`;
- genau ein neuer Eintrag in `config/workspace-repositories.tsv` sowie daraus
  abgeleitete oder dagegen geprüfte Parent-Inventare;
- lokaler DDEV-Mount und app-lokale Fast-Tests;
- Bytegleichheit der Skillkopie und
  `REQUIRE_TRACKED_STRUCTURE=1 scripts/check-workspace-structure`.

Eine App wird erst als fertig gemeldet, wenn die Pflichtdateien in ihren
jeweiligen Repositories getrackt sind. Fehlt die Commit-Freigabe, bleibt dieser Punkt ausdrücklich offen.
Aktivierung in Nextcloud braucht eine gesonderte Freigabe.

## VS-Code Workspace

`br-nextcloud-apps.code-workspace` öffnet den Parent-Meta-Workspace und die getrennten App-/Produkt-Repos als eigene Workspace-Folder. Sie bleiben damit in VS Code sichtbar, während der Parent sie per `.gitignore` ignoriert.

## Codex-Steuerung und Verifikation

- Dauerhafte Regeln und Abbruchbedingungen: `AGENTS.md`
- Einheitliche App-Dokument- und Steuerungsstruktur:
  `docs/app-repository-structure.md`
- Einzige aktive systemweite Aufgabenquelle: `docs/zukunftsplan.md`
- Wiederkehrende Workflows: `.agents/skills/`
- Vollständige technische Repository-Liste: `config/workspace-repositories.tsv`
- Projektbezogene Sandbox- und Subagent-Grenzen: `.codex/config.toml` und
  `.codex/agents/` (Codex) sowie `.vibe/config.toml` und `.vibe/agents/`
  (Mistral Vibe); konkrete Codex-Modellnamen stehen in `.codex/config.toml`
  und `.codex/agents/`,
  Mistral-Modellnamen einmalig als Alias-Presets in `.vibe/config.toml`
- Strukturprüfung aller Repository-Roots und lokalen Skill-Ketten: `scripts/check-workspace-structure`
- Schneller Parent-Check: `scripts/check-fast`
- Beaufsichtigte Mistral-Aufträge mit einzelnen Freigaben und Rückfragen:
  [ACP-Steuerkanal](vibe-acp.md), Einstieg `scripts/vibe-acp`
- Schnelle Tests aller registrierten App-Repositories: `scripts/check-apps`
- Vollständiger Workspace-Check aus Parent plus allen Apps: `scripts/check-full`
- Echtes sauberes Filzmann-Full-Suite-Delivery-Gate: `scripts/check-flz-full-suite-delivery`
- Automatisches RC-Deployment auf Teamcloud: `docs/staging-deployment.md`

### Modellwahl und Kontingentübergabe

Die Neubewertung vom 2026-12-12 gewichtet Aufgabeneignung, Verfügbarkeit,
Rechenaufwand und Lebenszyklus. Codex erhält für normale Entwicklung einen
aktuellen Coding-Worker und für komplexe Aufgaben sowie kritische Reviews
das leistungsfähigste verfügbare Modell. Bei Vibe teilen normale Entwicklung,
Koordination und komplexe Arbeit das aktuelle große Modell mit angepasstem
Denkaufwand. Der zuvor verwendete mittlere Modellzweig ist laut Hersteller
deprecated. Beide Anbieter behalten ein kleines Modell für rein mechanische
Arbeit. Die konkreten Versionen und Denkstufen bleiben ausschließlich in
den oben verlinkten Konfigurationen.

| Aufgabe | Geeigneter Einsatz unter Codex-Koordination |
| --- | --- |
| Mechanische, klar vorgegebene Änderungen und Inventararbeit | ROUTINE in Codex oder Vibe bei deterministischer Abnahme |
| Implementierung innerhalb bestehender Verträge mit lokalen Tests | STANDARD in Codex als allgemeiner Einstieg, Vibe bei ausdrücklich delegiertem abgegrenztem Auftrag |
| Architektur, Schutzgrenzen, Migrationen, schwierige Fehleranalyse | COMPLEX mit geprüftem Rollenstart |
| Unabhängige Prüfung eines risikoreichen Diffs | CRITICAL_REVIEW, Vibe kann bei ausdrücklichem Auftrag eine zusätzliche Anbieterperspektive liefern |
| Planung, Aufgabenverteilung und Abnahme | Codex, solange sein Kontingent verfügbar ist, anschließend geordnete Übergabe an Vibe |

Ein bestätigtes Limit des Codex-Coordinators löst die in `AGENTS.md` geregelte
Übergabe aus. Ist nur ein Codex-Worker erschöpft, kann ein noch verfügbarer
Codex-Coordinator weiter erlaubte Vibe-Aufträge beaufsichtigen.
Der ACP-Kanal benötigt während seiner Laufzeit einen verfügbaren Coordinator.
Bei erschöpftem Codex-Coordinator-Kontingent kann ein verfügbarer Vibe-Coordinator
den Auftrag mit der dokumentierten Übergabe fortsetzen, sofern die ausdrückliche
Freigabe zur Übermittlung an Mistral vorliegt. Ein bereits begonnener Auftrag
wird anhand des aktuellen Git-Status fortgesetzt. Fehlende Quoteninformationen
werden als unbekannt ausgewiesen. Eine vollautomatische Umschaltung ist
nicht implementiert. Die ausdrückliche Freigabe zur Übermittlung gilt für jeden
externen Vibe-Auftrag, auch nach einem Codex-Limit.

Die Auswahl ist eine begründete Startkonfiguration anhand des verfügbaren
Codex-Modellkatalogs, der Herstellerempfehlungen und der installierten
Vibe-Version. Ein vergleichender Qualitätsbenchmark mit Projektaufgaben
liegt dafür nicht vor. Höchste Denkstufen werden erst bei einer konkreten
anspruchsvolleren Aufgabe gesondert geprüft und konfiguriert. Weder ein
Kontingentfehler noch ein roter Test rechtfertigt einen stillen Modellwechsel.

Die [Codex-Dokumentation zu Subagents](https://learn.chatgpt.com/docs/agent-configuration/subagents)
begründet die Rollenwahl. Für Mistral wurden der
[Modellkatalog](https://docs.mistral.ai/models), die
[modellabhängigen Denkstufen](https://docs.mistral.ai/inference/conversations/reasoning)
und die [Vibe-Konfigurationsreferenz](https://docs.mistral.ai/vibe/code/cli/configuration-reference)
geprüft. `thinking` wird in den Modellpresets gesetzt. Die zulässigen
Stufen werden je Modellfamilie angegeben. Der Projektcheck prüft diese
deklarativen Verträge, jedoch weder den Kontozugriff noch die tatsächliche
Antwortqualität eines externen Modellaufrufs.

### Verhaltensnachweis für JavaScript-Änderungen

`scripts/check-fast` führt für neue, ungetrackte sowie gestagte oder ungestagte
JavaScript-Dateien unter `js/` jeder registrierten App eine frische c8-Messung
über deren `node tests/run-js.mjs` aus. Der vorhandene, gelockte c8-Einstieg
unter `test-harness/coverage` wird wiederverwendet. Ein vollständig
unausgeführtes betroffenes Skript blockiert unabhängig von der App-Baseline;
reine Quelltextprüfungen reichen nicht aus. Unberührte Bestandsdateien werden
dadurch nicht künstlich als neue Arbeit behandelt. Vorhandene niedrige
Coverage-Baselines bleiben sichtbare Schulden und keine TDD-Ausnahme.
Bei Node-vm-Tests mit relativen oder synthetischen Skriptnamen kann c8 eine
Ausführung nicht der Produktivdatei zuordnen. Diese Nachweislücke bleibt
blockierend: Ein frei vergebener VM-Skriptname allein ist kein verlässlicher
Ausführungsnachweis. Geeignete Tests laden den echten Quelltext und verwenden
den tatsächlichen absoluten Dateipfad als `filename`. Der fehlende Nachweis
behauptet keine Fehlfunktion der App.

Für ein einzelnes Repository oder bereits committete Änderungen lautet der
gleiche Prüfeinstieg:

```bash
bash scripts/check-js-runtime-coverage --repo flz_organization
bash scripts/check-js-runtime-coverage --repo flz_organization --base <Vergleichscommit>
```

Ohne `--base` ist `HEAD` die Basis; der aktuelle Worktree einschließlich Index
und ungetrackter Dateien wird geprüft. Gestagtes JavaScript muss im Index und
Worktree übereinstimmen, damit die Messung den möglichen Commit beschreibt.
Bei einem sauberen Checkout muss eine
passende Basis ausdrücklich angegeben werden, etwa die Merge-Basis zum
Zielbranch. Bei `CI=true`, `CI=1` oder `GITHUB_ACTIONS=true` blockiert der
Prüfeinstieg ohne explizite `--repo` und `--base` statt einen sauberen
HEAD-Checkout als Nachweis zu akzeptieren. Die Basis muss vom aufrufenden
Workflow aus dem tatsächlichen Änderungskontext bestimmt werden.
Damit ein CI-Workflow den identischen Prüfeinstieg durch `scripts/check-fast`
verwenden kann, übergibt er Repository und Basis gemeinsam als
`JS_RUNTIME_COVERAGE_REPO` und `JS_RUNTIME_COVERAGE_BASE`. Das prüft genau das
benannte Repository; für mehrere betroffene App-Repositories wird der
Prüfeinstieg je Repository mit dessen eigener Basis aufgerufen. Beispiel:

```bash
CI=true JS_RUNTIME_COVERAGE_REPO="$PWD/flz_organization" JS_RUNTIME_COVERAGE_BASE="$BASE_SHA" scripts/check-fast
```

Der Parent-Check installiert keine Git-Hooks und verdrahtet keine
fremden App-CI-Workflows. Die tatsächliche Testausführung ist nur die technische
Mindestgrenze: sinnvolle Verhaltensassertions, Negativfälle, der 85-Prozent-
Zielwert für neuen oder wesentlich geänderten Code und der beobachtete
Red–Green-Ablauf bleiben Gegenstand der fachlichen Abnahme gemäß `AGENTS.md`.

## Lokaler Markdown- und Abnahme-Viewer

Der Parent stellt einen dependency-freien lokalen Viewer für alle
Markdown-Dateien unterhalb der jeweiligen `docs`-Verzeichnisse im Parent und
in den über `config/workspace-repositories.tsv` registrierten Repositories
bereit:

```bash
scripts/manual-acceptance-viewer
```

Anschließend wird die ausgegebene Adresse (standardmäßig
`http://127.0.0.1:8765/`) im Browser geöffnet. Ein abweichender lokaler Port
kann mit `--port PORT` gewählt werden. Normale Markdown-Dokumente sind
schreibgeschützt. Dateien mit dem Namen
`<repo>/docs/manual-acceptance.md` werden als Formular gerendert; „Speichern“
schreibt erkannte Checkboxen und Eingabefelder atomar in genau diese Datei
zurück. „Drucken / PDF“ verwendet eine reduzierte Druckansicht. Diese lokale
Bearbeitung dient ausschließlich Entwurf und Vorschau, hat keinen Freigabestatus
und ist kein Bestandteil der Gate-Kette.

Die kanonische Viewer-Implementierung liegt im getrennten
`filzmann-ai-harness` und wird für den eigenständig nutzbaren Parent bytegleich
vendort. Der Parent-Contract-Test verhindert ein Auseinanderlaufen.

Der Dienst bindet ausschließlich an `127.0.0.1`, akzeptiert nur lokale Host-
und Origin-Werte und schützt die API pro Start mit einem zufälligen Token.
Symlinks, Dateien außerhalb registrierter `docs`-Bäume, unbekannte Dokumente
und veraltete Speicherstände werden abgewiesen. Ändert sich die Datei nach dem
Laden, muss sie vor dem nächsten Speichern neu geladen werden.

Der Formular- und Dateivertrag einschließlich Reset- und Commit-Lebenszyklus
steht in `docs/app-repository-structure.md`. Der fokussierte Test läuft mit:

```bash
python3 tests/test_manual_acceptance_viewer.py
```

Die lokale HTTP-Grenze wird in Umgebungen, die Loopback-Sockets erlauben,
zusätzlich mit `RUN_LOCAL_SOCKET_TESTS=1` aktiviert. `scripts/check-fast`
enthält den socketfreien Contract-Test bereits.

`check-full` ist bewusst kein Release-Urteil und baut keine Delivery-Artefakte. Das Delivery-Gate lehnt standardmäßig jedes schmutzige enthaltene Repository ab und führt den strikten Parent-Fast-Pfad genau einmal aus; ein zusätzlicher vorgelagerter `check-fast` im selben Releasepfad ist unnötig. Nur `scripts/check-flz-full-suite-delivery --diagnostic` akzeptiert einen schmutzigen Stand zur Fehlersuche und endet ausdrücklich mit `DIAGNOSE ABGESCHLOSSEN – KEIN RELEASE-URTEIL`.

Ein Releasebau löscht keine älteren Release Candidates. Eine Bereinigung ist
ein eigener Auftrag nach erfolgreichem Neubau. Zuerst wird ausschließlich die
Vorschau geprüft:

```bash
scripts/prune-flz-full-suite-release-candidates.sh \
  --dist-root <DIST-ROOT> \
  --keep-label nc<major>-rcN
```

Erst die Wiederholung desselben Aufrufs mit `--execute` entfernt die exakt
ausgegebenen, validierten lokalen Artefakte genau dieser Nextcloud-Majorserie.
Der benannte RC, Kandidaten anderer Majorserien und finale Releases bleiben
erhalten. Gelöschte Artefakte sind nur aus einer anderen Kopie oder durch
einen reproduzierbaren Neubau der exakten Quellcommits wiederherstellbar.

DDEV-, HTTP- oder Rechtematrix-Smokes laufen nicht automatisch. Sie bleiben über die in `scripts/verify-flz-full-suite-delivery.sh` dokumentierten `RUN_*`-Variablen bewusst opt-in.

### Auswahl der Verifikation

Wähle den kleinsten bestehenden Prüfeinstieg, der die zusätzliche Fehlerklasse
nachweist. `scripts/check-workspace-structure` prüft Strukturarbeit,
`scripts/check-fast` Parent-Änderungen und `scripts/check-full` den gesamten
Workspace. App- und Delivery-Arbeit folgen den jeweiligen lokalen Skills und
Gates. Ein Diagnosemodus ist kein Release-Urteil.

DDEV-, HTTP- und Rollen-Smokes werden nur bei ausdrücklich beauftragter
Laufzeitprüfung ausgeführt. Der Umfang und die Beweisgrenze jedes aktuellen
Checks stehen in dessen Ausgabe und im zuständigen Skill; historische
Auditberichte sind keine Betriebsanleitung.

### Opt-in DDEV-Browser-Smoke (gemeinsamer CDP-Baustein)

`scripts/browser-ddev-smoke.sh` startet headless Chrome und führt über
`scripts/js/browser-ddev-smoke.mjs` + `scripts/js/cdp-browser.mjs` den
authentifizierten Login (inkl. CSRF-Requesttoken) und die App-Öffnung aus;
der app-spezifische Flow liegt als Modul mit `export async function run(api)`
im jeweiligen App-Repository und wird über `FLZ_BROWSER_FLOW` gereicht.
Aufruf aus dem App-Repo (nie im schnellen Standardlauf):

```bash
FLZ_BROWSER_USER=... FLZ_BROWSER_PASSWORD=... \
FLZ_BROWSER_APP=<app-id> FLZ_BROWSER_FLOW="$PWD/tests/js/browser-ddev-smoke.mjs" \
../br-nextcloud-apps/scripts/browser-ddev-smoke.sh
```

## Store-Review-Dry-Run (CI)

App-übergreifende CI-Stufen, die Store-Review-Ablehnungen vor dem Einreichen
abfangen (analog zur WordPress.org-Pipeline im tagore-Workspace):

- `config/ci-pinned-tools.tsv` + `scripts/install-pinned-ci-tools`: gepinnte
  CI-Werkzeuge (Nextcloud-Server, PHPCS) mit SHA-256-Verifikation.
- `config/phpcs-nextcloud-apps.xml` + `scripts/check-app-coding-standard`:
  kanonischer PHPCS-Lint gegen `lib/` und `appinfo/` (Fehler failen, Warnungen
  nicht). Aufruf: `--app <app-id-oder-pfad>` oder `--all`.
- `scripts/check-app-store-review --app <app-id-oder-pfad>`: baut das offizielle
  Store-Kandidatenarchiv (`build-app-store-candidate.sh`), installiert es in
  eine frische gepinnte Nextcloud (SQLite), aktiviert die App mit Debug-Logging
  (keine WARN/ERROR/FATAL-Einträge im `nextcloud.log`, keine Fehler-Ausgabe
  bei `app:enable`), führt `occ app:check-code` aus und prüft den
  `appinfo/info.xml`-Vertrag. Benötigt PHP-CLI mit `sqlite3`/`pdo_sqlite`.
- `.github/workflows/app-store-review.yml`: wiederverwendbarer Workflow; ein
  App-Repository verdrahtet ihn per
  `uses: Filzmann/br-nextcloud-apps/.github/workflows/app-store-review.yml@main`
  mit den Inputs `app-id` und `app-path`.
- Vertragstest: `tests/check-app-store-review-contract.sh` (in `check-fast`).

## Git-Regeln

Keine Commits, kein Push und kein Deployment ohne ausdrueckliche Freigabe durch Simon.

Vor Commits immer zeigen:

```bash
git status --short
git diff --stat
git diff --name-only
```

Nicht verwenden:

```bash
git add .
```

Dateien werden gezielt gestaged.
