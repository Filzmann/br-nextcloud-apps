# Architektur des BR-Nextcloud-App-Workspaces

Diese Datei beschreibt dauerhaftes app-übergreifendes Architekturwissen. Die
kurzen Arbeits- und Stop-Regeln stehen in `AGENTS.md`; wiederholbare Abläufe
stehen unter `.agents/skills/`. App-spezifische Fach- und Rechteverträge
bleiben im jeweiligen App-Repository.

## Entwicklungsphase und Kompatibilitätsbedarf

Der verbindliche Entwicklungsphasen- und Kompatibilitätsvertrag einschließlich
seiner vollständigen, für Einzel-Checkouts vorgesehenen Projektion steht im
[`Parent-Governance-Vertrag`](parent-governance-contract.md). Dieser Vertrag
ist die kanonische Lifecycle-Quelle; dieser Architekturtext wiederholt ihn
nicht. Die Architektur- und Sicherheitsgrenzen dieser Datei gelten dabei
unverändert.

## Repository- und Produktgrenzen

Der Parent ist Meta-, DDEV-, Dokumentations- und Prüfkontext. Jede deploybare
App ist ein getrenntes Git-Repository. Änderungen an einem öffentlichen
Cross-App-Vertrag sind deshalb Änderungen an Provider und Consumern und werden
in jedem betroffenen Repository separat geprüft.

`flz_shared` stellt kleine, dependency-arme gemeinsame Verträge und
Browser-Module bereit. Gemeinsamer Code wird erst aufgenommen, wenn
mindestens zwei Apps denselben semantischen und testbaren Vertrag benötigen.
**Stand 19. Dezember 2026 (verbindliche Shared-Inventar-Regel, Freigabe
Simon):** Vor jedem neuen Feature und jeder neuen App wird geprüft, ob
`flz_shared` (gebündelte Bibliothek `vendor/flz-shared` und die flz_shared-
Runtime-/Browser-Module) bereits ein passendes Element bereitstellt; vorhandene
gemeinsame Elemente werden wiederverwendet. Gleiche Funktionen werden
identisch und sparsam genau einmal in `flz_shared` umgesetzt und von allen Apps
konsumiert, nicht pro App dupliziert. Ob neuer Code in `flz_shared` aufgenommen
wird, entscheidet der Skill `classify-shared-code`.
`orgsuite` besitzt die
gemeinsamen FLZ-/BR-Einstiege und den Adminadapter für app-übergreifende
Organisationskonfiguration; sie besitzt keine Fachdaten.

**Stand 28. November 2026 (LB-RUNTIME-RETIREMENT, Freigabe Simon):** `localbase`
wurde aufgelöst. Die ehemaligen LocalBase-Verträge liegen in `flz_organization`,
`flz_permission_matrix` und `flz_data_protection` (PublicApi V1) bzw. als
app-lokal gebündelte Kategorie-A-Bibliothek (`vendor/flz-shared`) und in
`flz_shared` (Browser-Module/PHP-Runtime). **Stand 5. Dezember 2026:** Das lokale
`localbase`-Repository wurde aus dem Workspace entfernt (auf GitHub archiviert);
der Workspace-Inventar enthält keinen localbase-Eintrag mehr.

Die sieben FLZ-Fachprodukte `flzcalendar`, `flzplaner`, `flzurlaub`, `flzrooms`,
`flzrecruitment`, `flzbqplanung` und `flz_akut` bleiben einzeln installierbar.
**Stand 8. Dezember 2026 (MKT-SUITE-02):** Die Governance-Apps `flz_organization`,
`flz_permission_matrix` und `flz_data_protection` sind als Produkte der Suite
`flz` im kanonischen OrgSuite-Produktkatalog geführt (Reihenfolge 90–92;
`flz_organization` admin-only und menü-frei); der Parent-Markenvertrag
(`tests/check-flz-brand-contract.sh`) und der Katalogvertrag
(`tests/check-flz-product-catalog.sh`) kennen dieselbe kanonische Liste.
Die Akutschichtvermittlung gehört zum Full-Suite- und
Einzelprodukt-Bundlevertrag. Der BQ-Planer ist im gemeinsamen Menü und
Standalone-Vertrag registriert, bis zur dokumentierten Release-Reife jedoch
aus den Bundles ausgeschlossen. Bei genau einem aktiven Fachprodukt bleibt
OrgSuite deaktiviert und das Fachprodukt stellt Navigation und
Organisationsadministration bereit. Ab zwei Fachprodukten aktiviert der
geprüfte Installer OrgSuite. OrgSuite ist Infrastruktur, kein
eigenständiges Fachprodukt.

Noch nicht freigegebene künftige Filzmann Nextcloud Plugins-Module,
insbesondere die DPA-Fallsteuerung, stehen ausschließlich in der
[`systemweiten Zukunftsplanung`](zukunftsplan.md). Diese Vormerkung
ändert weder den geltenden Produktkatalog noch Repositoryinventar,
Laufzeitverträge oder app-lokale Roadmaps und erteilt keine
Implementierungsfreigabe.

Fachapps greifen nicht direkt auf Tabellen, Controller oder JavaScript-Assets
anderer Fachapps zu. Optionale Integrationen verwenden kleine flz_shared-Events
oder Capability-Verträge. Ein fehlender Provider ist ein gültiger
Standalone-Zustand. Navigation, Capability-Verfügbarkeit und Menüsichtbarkeit
erweitern niemals fachliche Rechte.

Jede App — bestehende und künftige —, die Organisations-Rollenschlüssel in
ihrer App-Logik persistiert (AppConfig, Datenbank oder hartkodierte
Zuordnungen), MUSS diese Schlüssel über den öffentlichen
`OrganizationRoleUsageQueryEvent`-Vertrag (V1, flz_organization) melden,
damit flz_organization die Bearbeitung verwendeter Rollenschlüssel sperren
kann. Provider-Registrierung (unbedingt, ohne `class_exists`-Guard — Boot-Reihenfolge!) in
`AppInfo\Application::register()`; Vertragsdoku:
`flz_organization/docs/public-api-v1.md`, Registry-Regeln:
`docs/contracts/public-v1-registry.md`.

OrgSuite besitzt auch die zusätzlichen externen Suite-Links; Fachapps pflegen
keine Kopien. Konfiguration und Darstellung sind app-lokal in
`orgsuite/AGENTS.md` und `orgsuite/docs/architecture.md` festgelegt. Der oben
genannte Grundsatz, dass Navigation keine Rechte erweitert, gilt auch hier.
**Verbindliche Fallback-Regel (Entscheidung Simon, 2026-12-01, siehe
`docs/change-report-2026-12-01.md`):** Die OrgSuite-Capability
`SuiteMenuCapability` veröffentlicht neben `menu_enabled` auch `menu_apps`
(App-IDs der Menüziele je Suite); eine Fachapp registriert ihre eigene
Hauptnavigation, wenn das Suite-Menü für die eigene Suite aktiv ist, die eigene
App-ID darin aber fehlt, damit Menüziele nach Umbenennungen oder Kataloglücken
nicht still verschwinden. Vertrag und Consumer-Regel sind in
`orgsuite/docs/architecture.md` festgelegt; umgesetzt beginnend mit `flzrooms`.

**ProductFamily V1 (verbindlich ab 2026-12-13):** Jede Fachapp deklariert ihre
Produktfamilie app-lokal in `lib/ProductFamily/ProductFamily.php`
(`FAMILY`, `NAVIGATION_LABEL`, `ORDER`, `ROUTE`, `MENU`) und veröffentlicht sie
über `lib/Capability/ProductFamilyCapability.php` (registriert via
`registerCapability()` in `lib/AppInfo/Application.php`) als öffentliche
Capability mit dem Payload
`['<appId>' => ['product_family' => ['version' => string, 'family' => string, 'navigationLabel' => string, 'order' => int, 'route' => string, 'menu' => bool]]]`.
Der Top-Level-Key ist die App-ID, weil Nextcloud Capabilities via
`array_replace_recursive` pro App-Key mergt. Bekannte Familien sind `flz`, `br`
und `ds`; `menu = true` bedeutet Aufnahme in das Suite-Menü der Familie.
**Versionshandshake (FR-02):** `version` ist `Contract::VERSION` aus der
app-lokalen `lib/PublicApi/V1/Contract.php` (`APP_ID`, `VERSION = '1.0'`,
`supports()`); die Deklaration im Payload ist additiv — bestehende Felder
bleiben. OrgSuite liest die Deklarationen ausschließlich über den
`ProductFamilyReader` aus den Capabilities aus und pflegt keine eigene
App-Liste für Menüs; der Katalog `orgsuite/resources/flz-product-catalog.json`
bleibt nur Quelle für Bundles, Release und Website. Der Reader verwirft Einträge
mit einer deklarierten, nicht unterstützten Version fail-closed
(`ProductFamilyReader::SUPPORTED_CONTRACT_VERSIONS`); ein fehlendes
`version`-Feld ist ein Legacy-V1-Eintrag und bleibt bis zur Migration gültig.
Der StandaloneNavigationListener der Apps
reicht `ProductFamily::FAMILY` an den Vendor-Listener. Der Vertrag wird parentseitig durch `tests/product-family-v1-contract.php`
(angeschlossen an `scripts/check-apps`) geprüft: Deklaration und Capability-Payload
müssen übereinstimmen, der Katalog driftet nicht gegen die Deklarationen, und
die OrgSuite-Projektion (`SuiteTargetCatalog`) folgt dem Reader.

**Zentrales Vertragsregister:** Die kanonische Übersicht aller öffentlichen
V1-Verträge mit Version und Handshake liegt in
[`docs/contracts/public-v1-registry.md`](contracts/public-v1-registry.md) —
ausschließlich ein Verzeichnis/Registry (keine zweite Datenquelle); die
Vertragswahrheit liegt in den `Contract.php`-Klassen der App-Repositories.
Der Abgleich Register ↔ App-Repos wird durch
`tests/public-v1-registry-contract.php` (in `scripts/check-apps`) erzwungen,
sodass Doku und Code nicht auseinanderlaufen.

`flzbqplanung` konsumiert den öffentlichen flz_shared-Jahreskalender Version 1
über einen app-eigenen Port. Fachliche Planungsregeln und das Verhalten bei
eingeschränkter Kalenderverfügbarkeit stehen in `flzbqplanung/AGENTS.md`.

App-übergreifende fachliche Zeitzone: Die in den Nextcloud-Systemeinstellungen
hinterlegte Instanz-Zeitzone (`config.php` `timezone`, gelesen über
`IConfig::getSystemValueString('timezone', 'UTC')`, Fallback UTC bei leerem
oder ungültigem Wert) ist die fachliche Zeitzone aller FLZ-Apps. Der
organisationsweite Kalenderkontext (`flz_organization`) führt sie im Feld
`timezone`; persönliche Nextcloud-Zeitzonen
beeinflussen ausschließlich individuelle Anzeigen. App-lokal hartkodierte
Zeitzonen (z. B. `Europe/Berlin`) sind unzulässig; die DB-Speicherung erfolgt
weiterhin in UTC.

App-übergreifende Locale: Ebenso gilt die Nextcloud-Locale — serverseitig
`config.php` `locale` (`IConfig::getSystemValueString('locale', …)`),
clientseitig `OC.getLocale()`. Apps dürfen keine eigene Locale hartkodieren
(clientseitig `de-DE`, serverseitig `OUTPUT_LOCALE`-Konstanten); ein
fachlicher Fallback (z. B. `de-DE` für deutsche Lohnunterlagen) ist nur als
Default erlaubt, wenn die Instanz keine Locale konfiguriert hat. Sichtbare
Texte werden pro App über die Nextcloud-Lokalisierung ausgegeben: Quelltexte
sind mit `t()`/`IL10N::t()` unter der eigenen App-ID als Übersetzungsdomain
markiert, die Kataloge liegen in `<app>/l10n/`. Eine zentrale
Lokalisierungs-App existiert bewusst nicht, weil Nextcloud-Übersetzungen
app-scoped sind und eine App fremde Templates oder Assets nicht anfassen darf.
Suite-Konvention (ZM-06): Quelltexte sind deutsch — Deutsch ist das Fallback
(auch bei admin/admin), die Kataloge `l10n/en.*` und `l10n/en_GB.*` liefern
Englisch als Bonus; bei Locale `de` greift ohne Katalogeintrag der deutsche
Quelltext. Alle Apps (einschließlich `flzcalendar` und `flz_organization`)
sind umgestellt; Vorbild für JS-Adapter `js/modules/localization.js` und
Inventar `<app>/docs/l10n-inventory.md` je App-Repository. Mailversand
erfolgt ausschließlich über den Nextcloud-Mail-Transport (Core-Mailsettings),
niemals über app-eigene SMTP-Einstellungen. Ebenso gilt: Personenzuweisungen
für besondere Rollen (z. B. Datenschutzberechtigte) erfolgen ausschließlich
über **native Nextcloud-Gruppen** (`IGroupManager`), niemals über app-eigene
UID-Listen in AppConfig; die App speichert höchstens die Gruppen-ID.

Die normative Einteilung gemeinsamen Codes und app-übergreifender
Laufzeitdienste, die Store-Regeln sowie die komponentenweise
Bestandsaufnahme gemeinsamen Codes stehen in
[`ADR 0001`](architecture-decisions/0001-shared-code-runtime-and-app-store.md).
Die Root-relative Quelle ist
`docs/architecture-decisions/0001-shared-code-runtime-and-app-store.md`;
diese Datei wiederholt das dortige Entscheidungs- und Release-Gate nicht.

Native Nextcloud-Administration ist keine app-übergreifende fachliche
Superrolle. Eigene Apps behandeln einen notwendigen Vollzugriff app-lokal,
pro Admin und höchstens 24 Stunden gemäß
[`ADR 0004`](architecture-decisions/0004-app-local-temporary-admin-full-access.md).

## Schichten und Modelle

Controller bleiben dünn. Fachlogik, Datenzugriff, Darstellung,
Dokumenterzeugung und Dateiablage bleiben getrennt. Datenzugriffe laufen über
Repository-, Mapper-, Store- oder Service-Klassen. JavaScript trennt
API-Adapter beziehungsweise Repositories, Modelle oder ViewModels, Workflows
und Rendering beziehungsweise Eventbindung.

Modelle und DTOs verwenden `get(...)` für einzelne Objekte, `get_all([...])`
für Listen und `toArray()` für Serialisierung. `save()` ist persistenten,
Store-gebundenen Modellen vorbehalten. Nicht persistierbare DTOs blockieren
`save()` mit einer klaren Fehlermeldung. `fromArray` und `fromRow` bleiben bei
Bedarf interne Hydrationsdetails. Neue `fromApi`-/`toApi`-Aliase werden nicht
eingeführt; bestehende `toApiArray()`-Call-sites dürfen beim ohnehin nötigen
Anfassen der Schicht schrittweise migriert werden.

DRY und KISS gelten gemeinsam. Eine Auslagerung braucht konkrete Duplizierung,
bessere Testbarkeit oder bessere Wartbarkeit. Gemeinsame UI-Komponenten
erfordern mindestens zwei semantisch gleiche Verwendungen einschließlich
Zuständen, Events und Accessibility-Vertrag.

## Rechte und Daten

Die Apps erzwingen deny by default, least privilege und server-side first.
Nextcloud-native Benutzer-, Gruppen-, Session-, AppConfig-, Share-, Datei-,
Capability-, Konfigurations- und Requestmechanismen sind verbindlich. Ein
paralleler eigener Mechanismus ist nur nach dokumentierter, geprüfter und vor
der Implementierung freigegebener Architekturentscheidung zulässig.

Jeder relevante Controller, API-Endpunkt, Servicepfad sowie jede Datei- und
Datenoperation prüft Akteur, Scope und konkrete Berechtigung serverseitig.
Nextcloud-Admin, App-Admin, Gruppenmitglied, normale Nutzer*innen,
Read-only-/Bearbeitungsrollen und Hintergrundjobs werden nicht gleichgesetzt.

Berechtigungen werden ausschließlich positiv formuliert: Jede Fachberechtigung
(Capability, PermissionProvider-Regel, Admin-Matrix-Zeile und alle zugehörigen
UI-Texte) nennt eine konkrete Befugnis („sehen“, „bearbeiten“, „exportieren“),
nie einen Mangel oder eine Ausnahme („ohne dieses Recht nur …“).
Negativformulierungen sind unzulässig, weil sie den Regelfall verschleiern und
beim Entzug eines Rechts falsch wirken. Bestehende Rechte werden nach dem Prinzip
„on touch“ umgestellt: Wer eine Berechtigung, deren Beschreibung, Zuordnung oder
Prüfung berührt, formuliert sie im selben Änderungsumfang positiv um.

Der öffentliche flz_organization-Organisationsvertrag (PublicApi V1) trennt `finance`
und `payroll` unter derselben `finance_lead`. Fachapps lesen Rollen und
Bürobereiche über den datensparsamen `FlzOrganizationSnapshot`; ein fehlender,
ungültiger oder nur aus Defaults rekonstruierter Persistenzstand erteilt keine
Fachrechte. Filzmann Recruitment verwendet diesen Vertrag für Personalreferat,
Lohn, bereichsgebundene Erstbegleitungen und granulare Vertretungsscopes,
ohne Tabellen oder Controller anderer Fachapps zu lesen.

Requests werden validiert und typisiert, QueryBuilder-Werte gebunden, Ausgaben
escaped und schreibende API-Aktionen per CSRF geschützt. SQL-Fragmente werden
nie aus Requestdaten zusammengesetzt. Dateipfade werden normalisiert und nie
ungeprüft aus Eingaben zusammengesetzt.

## Datenlebenszyklus, Löschfristen und Austritt

Der normative app-übergreifende Vertrag, das Provider- und Retention-Modell,
Self-Service- und Admin-Auskunft, Ausbauetappen sowie die Migrationsmatrix
stehen in der
[Datenschutzarchitektur](privacy-architecture.md)
(`docs/privacy-architecture.md`). Fachapps liefern und verändern ausschließlich
ihre eigenen Daten über öffentliche Provider; die zentrale Komponente kennt
keine fremden Tabellen oder internen Entitäten.

Es gibt keine pauschale app-übergreifende Jahresfrist. Konkrete Fristen,
Trigger, Löschsperren und Maßnahmen werden je Datenklasse fachlich sowie
datenschutzrechtlich freigegeben. Ein Beschäftigungsende wird weder aus einer
Kontodeaktivierung abgeleitet noch ohne belastbare Quelle erfunden. Fehlende
oder widersprüchliche Ereignisse lösen keine destruktive Aktion aus.

## UI und Accessibility

Benutzertexte verwenden echte deutsche Umlaute und `ß`; technische IDs und
Maschinenverträge bleiben stabil. Oberflächen sind semantisch, vollständig per
Tastatur bedienbar und besitzen sichtbare Fokuszustände, sprechende Labels und
verständliche Fehler. Bedeutung wird nie nur durch Farbe, Hover oder
Zeigerinteraktion vermittelt.

Persönliche Einstellungen liegen in einem eigenen semantischen Tab
`Einstellungen`. App-spezifische Administration liegt im Adminabschnitt der
Fachapp, app-übergreifende Organisationskonfiguration im zuständigen
Suite-Adminabschnitt.

Gruppenzuweisungen in Adminbereichen — überall dort, wo einer Funktionsgruppe
(z. B. BR-Mitglieder, BR-Rollen, Büro-Gruppen, Organisationsrollen) eine
Nextcloud-Gruppe zugeordnet wird — erfolgen verbindlich ab 2026-12-12 immer
als Combobox/Gruppensuche (`<select>` mit serverseitig über `IGroupManager`
befüllten Optionen aller vorhandenen Gruppen), nie als Freitext-Eingabe.
Serverseitig bleibt die Prüfung `groupExists` maßgeblich; eine gespeicherte,
aber nicht mehr existierende Gruppe bleibt als deaktivierte Option sichtbar.
Davon ausgenommen sind reine Präfix-Felder (z. B. `teamGroupPrefix`), die keine
Gruppe referenzieren. Erzwungen durch `tests/check-ui-consistency-contract.sh`.

Die BQ-Planung gruppiert ihre fachlich verschiedenen Funktionen mit demselben
semantischen, tastaturbedienbaren Tab-Muster wie die übrigen Apps. Planung,
Termine beziehungsweise Tagesprogramm, Ressourcen und Einstellungen bleiben
dadurch klar getrennt. Eine Verwaltung von Bewerber*innen oder ihrer
Zuordnung zu einem BQ-Durchlauf ist kein Tab und keine Funktion der
BQ-Planungs-App; diese Zuständigkeit bleibt vollständig bei Filzmann Recruitment.

Neue und wesentlich überarbeitete Menüs arbeiten möglichst kompakt: häufige
Aktionen bleiben direkt erreichbar, zusammengehörige seltene Optionen werden
verständlich gruppiert oder schrittweise eingeblendet. Kompaktheit darf weder
Beschriftungen, aktuellen Zustand und Fehlerhinweise noch Tastaturbedienung,
sichtbaren Fokus oder ausreichend große Touch-Ziele verdrängen. Insbesondere
Planungsoberflächen erhalten für kleine Smartphone-Viewports eine
eigenständig nutzbare responsive Darstellung; ein horizontal verschiebbarer
Desktop-Plan allein gilt nicht als smartphone-taugliche Ansicht.

Der direkte App-Root ist der vertikale Scrollcontainer. Breite Tabellen
scrollen horizontal nur in einem inneren Wrapper. Apps überschreiben weder
`body` noch globale Nextcloud-Core-Selektoren.

Template-Partials sind verbindlich (beschlossen am 2026-12-19): Jede App
rendert ihre Oberflächen über semantisch benannte Partials unter
`templates/partials/<bereich>/<name>.php` — Bereich z. B. `frontend`,
`backend` (serverseitige Aufbereitung vor dem Rendern), `shared`; funktionale
Suffixe `*-overlay`, `*-form`, `*-panel`, `*-list`, `*-table`. Monolithische
`templates/index.php` mit mehreren semantischen Abschnitten sind nicht
zulässig; bestehende Dateien wurden rückwirkend aufgeteilt. Der Datenfluss
in ein Partial läuft ausschließlich über die Template-Variablen (`$_['...']`),
eingebunden per `require __DIR__ . '/partials/...'`. Ein Template mit nur
einem einzigen Abschnitt darf als eine Datei bestehen bleiben.

### Bedienungsbeständigkeit: „Was funktioniert, darf bleiben“

Verbindliches Entwicklungsprinzip ab 2026-12-04: Bewährte Bedienung ist ein
Qualitätsmerkmal, keine absolute Unveränderlichkeitsgarantie. Eine neue Version
muss nicht anders aussehen; Anwender*innen sollen ihre gewohnten Aufgaben nach
einem Update möglichst ohne Umlernen erledigen können. Dies ist eine neue
Entwicklungsregel, keine rückwirkend belegte Eigenschaft bereits
veröffentlichter Versionen.

- Bewährte Navigation, Position und Reihenfolge häufig benutzter
  Bedienelemente, Bezeichnungen, Symbole, semantische Farben, Standardwerte
  und Interaktionen bleiben erhalten; ebenso Tastaturbedienung, Fokusführung,
  Fehlermeldungen, responsive Darstellung und vorhandene Rollen.
- Neue Funktionen verändern vorhandene Arbeitsabläufe und erlernte
  Bedienmuster nicht unnötig und zeigen nur die für Aufgabe und Rolle
  erforderlichen Funktionen. Serverseitige Berechtigungsprüfungen bleiben
  unabhängig von der UI verbindlich.
- Es werden bestehende geeignete UI-Komponenten und plattformkonforme Muster
  genutzt. Gemeinsame Komponenten (flz_shared) ermöglichen konsistente
  Bedienung; Änderungen an ihnen dürfen nicht unbemerkt auf mehrere Apps
  durchschlagen. Keine Umgestaltung nur zur Vereinheitlichung, wegen eines
  Designtrends oder eines Versionswechsels; Refactoring, Wartung und technische
  Modernisierung erfolgen möglichst ohne Änderung der sichtbaren Bedienung.
- Sichtbare Änderungen sind zulässig bei konkretem Nutzen für Bedienbarkeit,
  Barrierefreiheit, fachliche Korrektheit, Sicherheit, Datenschutz oder
  notwendige Plattformkompatibilität; dabei gilt die kleinste wirksame
  Änderung. Übernommene Plattformänderungen werden als solche gekennzeichnet.
  Dringende Sicherheitskorrekturen werden nicht durch UI-Freigaben verzögert;
  unvermeidbare Abweichungen werden zeitnah dokumentiert.
- Vor wesentlichen geplanten Änderungen am erlernten Bedienablauf werden
  bisheriger und geplanter Ablauf, betroffene Rollen, konkreter Anlass,
  Alternativen, Folgen und gegebenenfalls Übergang/Migration vorgelegt. Die
  explizite Freigabe durch Simon ist vor der regulären Umsetzung bzw.
  Veröffentlichung erforderlich; keine Genehmigung wird aus früheren Releases
  abgeleitet. Unvermeidbare Änderungen werden vor regulärer Veröffentlichung
  verständlich angekündigt.

Das Release-Gate „Bedienungsregression“ ergänzt die bestehenden Release-Gates
(Details im Skill `work-in-nextcloud-app`, Abschnitt „UI and accessibility
contract“): je Release wird eine nachvollziehbare Auswirkungsanalyse mit
Referenzstand (Release/Tag/Commit und Plattformversion; ohne freigegebenen
Stand ein eindeutig als solcher gekennzeichneter Entwicklungsreferenzstand),
betroffenen Rollen und Kernabläufen dokumentiert — je App im Abschnitt
„Bedienungsregression“ seiner manuellen Abnahmeprüfvorschrift, zentral im
Release-Workflow des Skills `build-flz-full-suite-release` und im
Delivery-Gate der Suite (`flz-full-suite/docs/DELIVERY-GATE.md`). Ergebnis je betroffenem Ablauf: bestanden / fehlgeschlagen /
nicht geprüft / nicht betroffen (mit Begründung); vorhandene projektspezifische
Statusbegriffe haben Vorrang. Unbegründete Bedienungsregressionen oder
fehlende verpflichtende Nachweise blockieren die reguläre Freigabe.

## Fachliche Zustände und Migrationen

Vor Funktionen, die persistente Fachobjekte verändern, wird das Zustandsmodell
bestimmt: erlaubte und verbotene Ausgangszustände, Vorbedingungen, Zielzustand,
Nebenwirkungen, Fehlerzustände, Wiederholungsverhalten und relevante
Nebenläufigkeitskonflikte.

Statusänderungen mit fachlichen Übergangsregeln erfolgen nicht über frei
verwendbare allgemeine Setter. Erlaubte Übergänge werden im Fachmodell oder
einem eindeutig zuständigen Anwendungsservice gekapselt und positiv, negativ
und im Fehlerfall getestet.

Zuerst wird nach der Entwicklungsphasenregel oben entschieden, ob überhaupt
ein zu erhaltender Zustand vorliegt. Nur für diesen Fall gelten die folgenden
Erhaltungs- und Upgradepflichten; bei einem erlaubten Entwicklungsreset werden
stattdessen das kanonische Zielschema, notwendige Testdatensicherung,
Fresh Install/Reinstall, Integrität und Anwendung auf dem neuen Schema geprüft.

Bei Datenbankänderungen mit zu erhaltenden Bestandsdaten werden altes und neues
Schema, Transformationsregeln, Bestandsvarianten, Integritätsbedingungen,
Transaktionsgrenze, Fortsetzbarkeit und Rollbackgrenzen dokumentiert. Erforderlich
sind mindestens ein Test der frischen Installation, ein Upgrade-Test aus der
relevanten Vorversion mit synthetischen Bestandsdaten, Integritätsprüfungen,
eine Behandlung ungültiger oder widersprüchlicher Altdaten und ein
Anwendungstest auf dem migrierten Schema.

Migrationen für produktiv eingesetzte oder anderweitig konkret zu erhaltende
Stände werden nicht nachträglich verändert. Korrekturen erfolgen durch eine
neue Migration. Rein interne Entwicklungsrevisionen fallen unter die
Entwicklungsphasenregel; eine bloße RC-Veröffentlichung erzeugt keinen
fiktiven Produktionsbestand.

## Test- und Liefermodell

Der verbindliche TDD-Arbeitsablauf steht im Skill
[`test-driven-change`](../.agents/skills/test-driven-change/SKILL.md). Diese
Dokumentation beschreibt nur die dauerhaft geltende Einordnung der
Testnachweise.

Ein Check weist eine technische Eigenschaft nach, etwa gültige Syntax,
vollständige Metadaten, Linkziele oder synchronisierte Dateien. Ein
Verhaltenstest beobachtet dagegen ein fachlich relevantes Ergebnis über eine
definierte Schnittstelle. Ein grüner Check ersetzt keinen Verhaltenstest,
wenn Verhalten sinnvoll prüfbar ist.

- Unit-Tests isolieren kleine Fachregeln oder Wertobjekte und geben schnelle,
  präzise Fehlerhinweise.
- Integrationstests prüfen das Zusammenspiel realer Komponenten, etwa
  Repository, Datenbank, Nextcloud-Container oder Dateisystemgrenzen.
- Contract-Tests sichern eine veröffentlichte Schnittstelle auf Provider- und
  Consumerseite, ohne interne Implementierungen festzuschreiben.
- Smoke-Tests belegen einen schmalen, kritischen Pfad durch eine realistische
  Laufzeitumgebung; sie sind kein Ersatz für fachliche Varianten.
- End-to-End-Tests prüfen einen vollständigen Nutzerfluss und decken
  Integration breit, Ursachen aber meist weniger präzise ab.
- Charakterisierungstests halten bereits beobachtetes gewünschtes Verhalten
  vor Refactorings oder der Übernahme eines Spikes fest. Ein sofort grüner
  Charakterisierungstest ist kein Red-Nachweis für neues Verhalten.

Tests werden lesbar nach Arrange–Act–Assert aufgebaut: Ausgangslage
herstellen, genau die relevante Aktion ausführen, beobachtbare Ergebnisse und
Nebenwirkungen prüfen. Sie bleiben voneinander isoliert und deterministisch:
keine Abhängigkeit von Ausführungsreihenfolge, Echtzeit, Zufall, Netzwerk oder
gemeinsamem Restzustand ohne kontrollierte Fakes beziehungsweise explizite
Integrationsebene. Testdaten sind synthetisch und minimal; angelegte Dateien,
Konten, Gruppen, Konfigurationen und Datensätze werden zuverlässig bereinigt.

Jeder Test benennt seinen Beweiswert und seine blinden Flecken. Ein Unit-Test
beweist beispielsweise nicht automatisch Routing, Dependency Injection,
Persistenz oder Browserdarstellung; ein Mock-Aufruf beweist kein
beobachtbares Ergebnis, wenn dieses direkt prüfbar ist.

App-übergreifende Verträge besitzen Tests auf Provider- und Consumerseite.
Für neuen oder wesentlich geänderten ausführbaren Code werden mindestens 85
Prozent Line-Coverage angestrebt; PHP und JavaScript werden getrennt
betrachtet. Sicherheitsinvarianten werden unabhängig von Prozentwerten
vollständig abgedeckt.

Test-, Demo- und Dokumentationsdaten sind synthetisch, neutral und
datenschutzarm. Produktive oder fremde Beschäftigten-, BR-, Kund*innen-, Mail-,
Gesundheits-, Konflikt-, Beschluss- oder interne Dokumentdaten werden nicht
übernommen.

DDEV und Produktion sind getrennte Umgebungen. Produktive Pfade, Benutzer,
`apps_paths`, CLI-PHP und Memory-Limit werden in der Zielumgebung ermittelt.
Eine Installation ist erst geliefert, wenn neben Status und Migration
mindestens ein CSS- und ein JavaScript-Asset im Static-Webserver-Kontext und
über HTTPS mit richtigem Content-Type sowie die sichtbare Oberfläche geprüft
wurden.

Liegt ein zusätzliches Apps-Verzeichnis (zum Beispiel `custom_apps`) innerhalb
des Nextcloud-Roots, muss sein `apps_paths`-Eintrag in `config.php` ein
kanonischer absoluter Pfad sein: Präfix ist der realpath des Nextcloud-Roots,
ohne `..`-Segmente und ohne per Symlink aufgelösten abweichenden Präfix.
Andernfalls meldet der Nextcloud-Web-Updater (`updater/index.php`, Schritt
„Check for expected files") dieses Verzeichnis als unerwartetes Element und
blockiert das Update; `occ upgrade` ist von dieser Prüfung nicht betroffen. Auf
Hosting-Panels wird der reale Root deshalb zuerst per realpath ermittelt und die
konfigurierten `apps_paths` werden gegen diesen kanonischen Pfad geprüft.
