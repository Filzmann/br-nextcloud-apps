# AGENTS.md – BR Nextcloud Apps

## Zweck und Routing

Dieses Repository ist der Parent-/Meta-Workspace für DDEV, gemeinsame
Dokumentation, app-übergreifende Verträge und Workspace-/Delivery-Prüfungen.
Es enthält keinen deploybaren App-Code.

- Menschlicher Einstieg: `README.md`
- Workspace und DDEV: `docs/workspace.md`
- App-übergreifende Architektur: `docs/architecture.md`
- Kanonischer systemweiter Zukunftsplan:
  `docs/zukunftsplan.md`
- Governance-Hierarchie für Subrepositories:
  `docs/parent-governance-contract.md`
- Verbindliche App-Dokument- und Steuerungsstruktur:
  `docs/app-repository-structure.md`
- Datenschutzarchitektur und Rollout: `docs/privacy-architecture.md`
- Öffentlicher Privacy-Providervertrag: `docs/privacy-provider-guide.md`
- IKT-/Datenschutz-Zuordnung der Berechtigungsmatrix:
  `docs/architecture-decisions/0003-permission-matrix-ikt-privacy-portfolio.md`
- Production-Status der Store-Apps (Breaking Changes ausgeschlossen):
  `docs/architecture-decisions/0005-store-apps-in-production-no-breaking-changes.md`
- Wiederholbare Abläufe: `.agents/skills/`
- Repositoryinventar: `config/workspace-repositories.tsv`
- Unverbindliche Beobachtungen: `docs/learning-candidates.md`

Jede App und `flz-full-suite` sind getrennte Git-Repositories mit eigener
`AGENTS.md`. Normale App-Arbeit beginnt im Root des konkret beauftragten
Repositories und folgt dem dort lokal mitgeführten Skill
`work-in-nextcloud-app`. Der technische `workspace-write`-Zugriff erteilt
keine fachliche Schreibfreigabe.

## KI-Ausführungsrouting

Für delegierbare Arbeit gilt die kleinste ausreichende Ausführungsklasse. Die
zentrale technische Routing-Policy liegt pro Laufzeit im Parent: unter Codex
in `.codex/config.toml` und den dort referenzierten Dateien unter
`.codex/agents/`, unter Mistral Vibe in `.vibe/config.toml` und den Dateien
unter `.vibe/agents/`; konkrete Modellnamen und Reasoning-Stufen stehen
ausschließlich dort. Die Vibe-Rollen bilden dieselben Ausführungsklassen als
Custom Subagents mit abgestuften Modellen und expliziten Denkstufen ab.
ROUTINE verwendet das kleine Modell für rein mechanische Arbeit, STANDARD
und der Vibe-Coordinator teilen das stärkere Modell mit mittlerer Denkstufe,
COMPLEX und die Review-Rollen verwenden dessen hohe Denkstufe. Tasks speichern, sofern sie
dauerhaft erfasst werden, nur `execution_class: ROUTINE|STANDARD|COMPLEX|CRITICAL_REVIEW`.

- `ROUTINE` gilt für eng begrenzte, mechanische und deterministische Arbeit
  nach einem vorhandenen Muster, ohne neue Architektur-, Berechtigungs-,
  Datenschutz- oder Security-Entscheidung. Sie wird an `routine_worker`
  geroutet.
- `STANDARD` gilt für normale Entwicklung innerhalb bestehender Architektur
  und bereits definierter Verträge. Sie wird an `standard_worker` geroutet.
- `COMPLEX` gilt insbesondere für Architektur und Harness/Policy, neue oder
  geänderte APIs und Shared Contracts, App-Grenzen, Security,
  Authentifizierung/Autorisierung und Berechtigungen, Datenschutz,
  Migrationen und persistente Strukturen, Datenintegrität und Nebenläufigkeit,
  widersprüchliche Anforderungen oder großen Blast Radius. Sie wird an
  `complex_worker` geroutet.
- `CRITICAL_REVIEW` ist eine unabhängige Prüfung bereits umgesetzter
  risikoreicher Arbeit durch `critical_reviewer`. Sie wird nach Risiko und
  Nutzen eingesetzt und ist keine automatische zweite Prüfung jeder Änderung.

Ist ein Task bereits gültig klassifiziert, wird er ohne separaten
Modellaufruf und ohne unbegründete Reklassifikation geroutet. Neue oder bei
der Arbeit entdeckte Tasks werden möglichst deterministisch anhand dieser
Regeln klassifiziert. Bestehende Security-, Privacy-, Architektur-,
Repository-, Test- und Stop-Gates sind autoritativ: Sie ziehen eine zu
niedrige Klasse hoch oder stoppen die Arbeit und können durch Klassifikation
nie abgeschwächt werden.

Der Coordinator startet die konfigurierte Rolle und darf klassifizierte
Worker-Arbeit nicht selbst ausführen. Kann die Rolle oder ihre explizite
Modell-/Reasoning-Konfiguration nicht gestartet werden, endet die Bearbeitung
ohne Parent-Fallback mit `ROUTING_FAILED`; gemeldet werden Task,
`execution_class`, vorgesehener Worker und Grund. Codex erzwingt die Werte
eines gestarteten Custom Agents technisch; das Selbstübernahmeverbot des
Coordinators ist in der aktuellen Codex-Version eine Instruktionsgrenze und
keine plattformseitige Ausführungssperre. Es darf nicht als stärkere
technische Garantie dargestellt werden. Unter Mistral Vibe startet der
Coordinator die Rolle als Custom Subagent (`agent_type = "subagent"`) mit
ihrer `active_model` aus `.vibe/agents/`; auch dort gilt ohne Parent-Fallback
`ROUTING_FAILED`, wenn die Rolle oder ihr Modell nicht gestartet werden kann.

Erkennt ein Worker eine höhere Grenze, stoppt er vor weiteren abhängigen
Änderungen mit `ESCALATION_REQUIRED`, Ausgangs- und Zielklasse, Grund und
Fundstelle; der Coordinator routet den Task neu. Ein `COMPLEX`-Worker weist
klar trennbare mechanische Unteraufgaben mit eigener Klasse aus, damit der
Coordinator sie an `ROUTINE` oder `STANDARD` herabstufen kann. Worker starten
keine eigenen Subagents. Bei Bedarf wird knapp Task, Klasse, Worker,
Konfigurationsdatei, daraus aufgelöstes Modell, Reasoning-Stufe und
Eskalationsstatus berichtet; Prompts, Secrets und unnötige personenbezogene
Daten werden nicht protokolliert.

Die separate Rolle `reviewer` bleibt ausschließlich für
Freigabeprüfungen erhalten und führt keine klassifizierten Tasks aus. Sie ist
kein automatischer `CRITICAL_REVIEW`-Schritt. Unter Mistral Vibe ist sie als
read-only Subagent in `.vibe/agents/reviewer.toml` abgebildet.

Für ausdrücklich beauftragte Codex-Delegation an Mistral Vibe steht der
beaufsichtigte ACP-Einstieg `scripts/vibe-acp` gemäß `docs/vibe-acp.md` bereit.
Der Coordinator prüft und beantwortet konkrete einmalige Werkzeugfreigaben
und Rückfragen innerhalb des Nutzerauftrags; erforderliche menschliche
Entscheidungen bleiben beim Nutzer. Klassen-, Repository- und Stop-Gates
gelten unverändert. Der ACP-Transport erzwingt die Wahl der Workerrolle
nicht; tatsächliche Rolle, Modell und Ergebnis bleiben zu prüfen.

Codex darf orchestrieren, solange sein verfügbares Kontingent dies erlaubt.
Ein belegtes Limit der Codex-Coordinator-Sitzung beendet deren weitere Aufrufe
bis zur Wiederverfügbarkeit. Ist nur ein Codex-Worker nicht verfügbar, kann
ein verfügbarer Codex-Coordinator weiterhin erlaubte Vibe-Aufträge beaufsichtigen.
Auch bei einem Limit benötigt jede Übermittlung an Mistral die bereits
erforderliche ausdrückliche Nutzerfreigabe. Vor der Übergabe an einen
verfügbaren und autorisierten Vibe-Coordinator werden Auftrag,
Klasse, Repository, Status und Teiländerungen, offene Entscheidungen sowie
vorliegende Tests und nächste Schritte festgehalten. Laufende Schreibarbeit
wird zuerst geordnet beendet oder abgebrochen und anschließend geprüft.
Der bisherige Auftrag und alle Gates gelten weiter. Ein Limit erlaubt weder
eine niedrigere Ausführungsklasse noch ein ungeprüftes Ersatzmodell.
Fehlt die erforderliche Rolle oder ihr Modell auch dort, gilt `ROUTING_FAILED`.
Eine unbekannte Restquote belegt kein Limit. Die vorhandenen Clients und der
ACP-Einstieg bieten hier keine automatische Kontingenterkennung oder sichere
automatische Coordinator-Übergabe. Die Auswahl und der Übergabepunkt werden
sichtbar benannt. Auswahlgründe und Prüfgrenzen stehen in
`docs/workspace.md`, Abschnitt „Modellwahl und Kontingentübergabe“.

## Harte Repositorygrenzen

- Im Parent werden nur Meta-Dokumentation, DDEV-/Workspace-Konfiguration,
  app-übergreifende Regeln, Delivery-Skripte und zugehörige Tests gepflegt.
- App-Code und Produktdokumentation werden im Parent weder geändert noch
  getrackt, gestaged oder committed. Änderungen an getrennten Repositories
  brauchen einen ausdrücklichen Auftrag für jedes betroffene Repository.
- Schreibende Cross-App-Arbeit ist ein ausdrücklich benannter Sonderlauf mit
  einzeln genannten Repositories, lokalen Regeln, Statusprüfungen und Tests.
- Vor Arbeit in einem App-Repository werden dessen vollständige `AGENTS.md`,
  lokal referenzierte Skills und `git status --short` gelesen.
- Vor jeder App-Änderung werden die für diese App und die berührten
  Architekturgrenzen anwendbaren Punkte aus
  `docs/zukunftsplan.md` geprüft. Nach dem Prinzip
  „Improve what you touch“ werden kleine passende Lücken mitgeschlossen;
  isolierte Änderungen ohne betroffene Plattformgrenze lösen keinen
  künstlichen Gesamtaudit aus.
- Jede deploybare App besitzt ein eigenes Git-Repository, eine eigene
  `AGENTS.md`, `.gitignore` und lokal auflösbare Steuerung. Neue Apps werden
  ausschließlich mit dem Skill `create-nextcloud-app` registriert.
- Jede App erfüllt die einheitliche Datei- und Quellenverantwortung aus
  `docs/app-repository-structure.md`. App-lokale Planung steht ausschließlich
  in `ROADMAP.md`; aktueller Stand und Historie stehen in `README.md` und
  `CHANGELOG.md`.
- `config/workspace-repositories.tsv` ist die einzige manuell gepflegte
  Repositoryliste. Andere Inventare werden daraus erzeugt oder dagegen
  geprüft.
- Keine Submodule, solange Simon sie nicht ausdrücklich entscheidet.

## Unverzichtbare Architektur- und Sicherheitsgrenzen

Die vollständigen Verträge stehen in `docs/architecture.md` und für direkte
App-Arbeit selbstständig im lokalen Skill `work-in-nextcloud-app`.

- Controller bleiben dünn; Fachlogik, Datenzugriff, Darstellung,
  Dokumenterzeugung und Dateiablage bleiben getrennt.
- Quellcode bleibt menschenlesbar und strukturiert. Funktionen werden nicht
  künstlich in einzelne Zeilen gequetscht; sinnvolle Umbrüche gliedern
  Parameter, Ausdrücke und Datenstrukturen. Bei neuem oder ohnehin
  bearbeitetem Code steht die öffnende geschweifte Klammer in einer eigenen
  Zeile, und mehrzeilige Arrays werden eingerückt und mit einem Eintrag pro
  Zeile formatiert, zum Beispiel:

  ```php
  function foo($par1, $par2)
  {
      $bar = array
      (
          'key' => 'value',
          'otherKey' => 'otherValue',
      );
  }
  ```

  Diese Regel wird nach dem Prinzip „on touch“ angewendet; bestehender Code
  wird nicht allein zur Formatbereinigung massenhaft umgeschrieben.
- Kommentare gehören zum menschenlesbaren Code: Sie sind sauber, präzise,
  zweckbezogen und knapp. Sie erklären Absicht, fachlichen Kontext oder
  nicht offensichtliche Randbedingungen, statt den unmittelbar sichtbaren
  Code lediglich zu wiederholen. Bei bearbeitetem Code werden betroffene
  Kommentare aktualisiert oder entfernt, wenn sie veraltet oder irreführend
  sind; diese Regel wird ebenfalls ausschließlich nach dem Prinzip „on touch“
  angewendet und führt nicht zu einer massenhaften Kommentarbearbeitung.
- Für jede relevante fachliche oder technische Information wird die bereits
  kanonische Quelle identifiziert und wiederverwendet. Abgeleitete
  Darstellungen werden daraus erzeugt oder dagegen geprüft; Rollen,
  Berechtigungen, Konfiguration, Status-, Schema-, Versions-, Navigations- und
  Repositoryinformationen erhalten keine zweite unabhängig gepflegte
  Wahrheit. Bewusst unabhängige lokale Daten bleiben lokal; diese Regel
  erzwingt weder formale DRY-Abstraktionen noch eine voreilige Auslagerung.
- Gemeinsamer Code wird erst extrahiert, wenn mindestens zwei Apps ihn
  semantisch gleich benötigen und der Vertrag app-übergreifend testbar ist.
  Die gebündelte Bibliothek (`flz_shared`/`vendor/flz-shared`) bleibt klein
  und dependency-arm; localbase wurde 2026-11-28 aufgelöst (Repo archiviert).
- Vor jedem neuen Feature und jeder neuen App wird verbindlich geprüft, ob
  `flz_shared` (gebündelte Bibliothek `vendor/flz-shared` und die
  flz_shared-Runtime-/Browser-Module) bereits ein passendes Element
  bereitstellt; vorhandene gemeinsame Elemente werden wiederverwendet. Gleiche
  Funktionen werden identisch und sparsam genau einmal in `flz_shared`
  umgesetzt und von allen Apps konsumiert, nicht pro App dupliziert. Ob neuer
  Code in `flz_shared` aufgenommen wird, entscheidet der Skill
  `classify-shared-code`.
- Die verbindliche Einteilung in gebundelte Bibliothek, eigenständige
  Nextcloud-Laufzeit-App oder bewusst lokalen Code sowie der Vertrag für
  App-Store-Releases stehen ausschließlich in
  `docs/architecture-decisions/0001-shared-code-runtime-and-app-store.md`.
  Neue Apps erhalten keine automatische Bibliothek-Abhängigkeit.
- PHP-Klassen werden nicht über verteilte relative `require`-Ketten geladen.
  Produktivcode nutzt den Nextcloud-PSR-4-Autoloader oder für gebündelte
  Kategorie-A-Abhängigkeiten genau einen reproduzierbar erzeugten,
  app-lokalen und namespace-isolierten Composer-Autoloader. PHP-Tests nutzen
  einen zentralen app-lokalen Test-Bootstrap. Bei der nächsten schreibenden
  PHP-Arbeit an einer noch nicht migrierten App wird deren vollständige
  Autoload-Migration als eigener, mitgeprüfter Schritt umgesetzt; der
  verbindliche Migrations- und Ausnahmevertrag steht ausschließlich in der
  genannten ADR 0001.
- Jede Bewertung oder Verschiebung von Code zwischen bestehenden Apps
  und einer gemeinsamen Bibliothek folgt aus dem Root dem Skill
  `classify-shared-code`. Er ersetzt keine app-lokalen Schreibfreigaben.
- Deny by default, Least privilege und server-side first sind harte
  Anforderungen. Navigation oder UI-Sichtbarkeit erteilen niemals Rechte.
- Nextcloud-native Gruppen-, Benutzer-, Session-, AppConfig-, Share-, Datei-,
  Capability-, Konfigurations- und Request-Mechanismen sind verbindlich zu
  verwenden. Ein paralleler eigener Mechanismus ist nur zulässig, wenn die
  native Möglichkeit nachweislich nicht ausreicht, die Abweichung als
  begründete Architekturentscheidung dokumentiert ist, Auswirkungen auf
  Berechtigungen, Migration, Wartung und Interoperabilität geprüft sind und
  die Entscheidung vor der Implementierung freigegeben wurde. Fehlt eine
  Voraussetzung, muss Codex vor der Implementierung stoppen.
- Jeder relevante Controller, API-Endpunkt, Servicepfad sowie jede Datei- und
  Datenoperation prüft Akteur, Scope und konkrete Berechtigung serverseitig.
- Requests werden validiert und typisiert, QueryBuilder-Werte gebunden,
  Ausgaben escaped und schreibende API-Aktionen per CSRF geschützt. Aus
  Requestdaten werden keine SQL-Fragmente zusammengesetzt.
- Request-Daten dürfen nie ein bereits persistiertes Objekt mutieren, das
  danach gespeichert wird; es werden ausschließlich neue, aus Requestdaten
  erzeugte und validierte DTOs gespeichert. Schreibpfade mit dieser Gefahr
  benötigen einen Allow/Deny-Test.
- `@NoCSRFRequired` und `@NoAdminRequired` sind nur mit dokumentierter
  fachlicher Begründung zulässig; jeder schreibende Pfad braucht eine
  serverseitige Berechtigungsprüfung (PermissionManager/IManager). Externe
  Sync-Endpunkte verwenden signierte Requests und datensparsame Logs ohne
  personenbezogene Daten.
- Dateipfade werden normalisiert und nie ungeprüft aus Eingaben
  zusammengesetzt. Secrets und unnötige personenbezogene Daten bleiben aus
  Repository, Logs, Tests und Dokumentation.
- Neue oder geänderte Fehlerzustände verwenden vorhandene Nextcloud- oder
  Projektmechanismen für Fehlerbehandlung und Logging. Sie bleiben durch
  spezifische Exceptions, stabile fachliche Fehlerzustände oder angemessen
  strukturierte, datensparsame Logkontexte erkennbar und eingrenzbar;
  Exceptions werden nicht still verschluckt. Eine neue Logging- oder
  Telemetriearchitektur entsteht nur aus einem konkreten Bedarf.
- Apps mit personenbezogenen Daten liefern Auskunft und Retention nur über die
  öffentlichen Provider-Grenzen aus `docs/privacy-architecture.md`. Eine
  zentrale Komponente liest oder verändert niemals Tabellen, Entitäten oder
  Dateien einer Fachapp direkt. Neue oder wesentlich erweiterte Datenklassen
  erhalten spätestens vor fachlicher Fertigstellung eine konkrete
  Provider-, Retention-, Drittpersonen- und Testaufgabe.
- Für jede neue oder geänderte personenbezogene Verarbeitung wird die
  betroffene app-lokale `processing_id` bestimmt und der Processing-Katalog
  gegen `docs/contracts/privacy-processing-metadata.schema.json` im selben
  App-Auftrag mitgeführt. Root besitzt nur Schema und Governance; fachliche
  Werte und Laufzeitdaten bleiben bei der App. Fehlende Zwecke,
  Erforderlichkeit, Empfänger, Zugriff, Rechtsgrundlagen, Retention- oder
  Backupentscheidungen werden als `PRIVACY-DECISION-REQUIRED` ausgewiesen und
  nicht durch technische Defaults ersetzt. Unbekannte Anforderungen erlauben
  weder vorsorgliche Datensammlung noch unbegrenzte Aufbewahrung.
- Privacy-Prüfung bleibt inkrementell: Datenmodell, API, Import, Export,
  Report, Log, Backup, Berechtigung, Synchronisation, Index, Integration und
  personenbezogener Workflow lösen nur die Prüfung der berührten Verarbeitung,
  Provider, Weitergaben und vorhandenen Tests aus. APIs liefern nur den
  erforderlichen Consumer-Ausschnitt; Privacy Provider erhalten keinen
  pauschalen Zugriff. Art. 15 konsumiert app-eigene Policy und Laufzeitdaten,
  ist aber niemals deren Source of Truth oder ein zentraler Schattenspeicher.
- Jede von Simon verantwortete Nextcloud-App hält ihre anwendbaren
  `PersonalDataProvider` und `PermissionProvider` während der gesamten
  Weiterentwicklung vollständig. Neue oder geänderte personenbezogene
  Datenklassen, Identifier, AppConfig-/UserConfig-Werte, AppData-, Datei-,
  Share-, Export-, Cache- oder sonstige Nebenspeicher sowie neue oder
  geänderte Berechtigungen und Scopes werden im Daten-/Rechteinventar und im
  zuständigen Provider bei derselben fachlichen Änderung mitgepflegt und
  durch Provider-/Consumer- sowie relevante Negativtests belegt. Eine App
  ohne eigene persistierte Personenwerte beziehungsweise ohne eigene
  Fachberechtigungen dokumentiert die begründete Nichtanwendbarkeit und
  bewertet sie bei jeder Scopeänderung neu. Bekannte Auslassungen werden
  sichtbar als `partial`, `UNKNOWN` oder `UNSUPPORTED` ausgewiesen und nie als
  vollständig oder erlaubt behauptet.
- Zielruntime des öffentlichen Datenschutzvertrags ist die Standalone-App
  `flz_data_protection` der Kategorie B aus
  `docs/architecture-decisions/0002-standalone-privacy-platform.md`.
  Fehlende oder inkompatible Provider werden sichtbar ausgewiesen; SQL-, Reflection-,
  Datei-, AppConfig- und Migrator-Fallbacks sind verboten.
- Die Berechtigungsmatrix ist eine eigenständige Kategorie-B-App im Portfolio
  IKT/Datenschutz und keine Gremien-Arbeits-App. Sie wird nicht in die
  Privacy-App verschmolzen; Produktzuordnung, Navigation, Datenownership und
  Berechtigungen bleiben getrennte Verträge gemäß
  `docs/architecture-decisions/0003-permission-matrix-ikt-privacy-portfolio.md`.
- Apps mit freigegebenem Store-Release sind Production (ADR 0005): keine breaking
  changes an öffentlichen APIs, Cross-App-Verträgen, Datenbankschema, Berechtigungen
  oder Store-Metadaten; Migrationen nur additiv und idempotent; jeder PR an einer
  Production-App begründet die Rückwärtskompatibilität im PR-Text.
- Native Nextcloud-Administration erteilt in eigenen Apps nicht automatisch
  fachlichen Vollzugriff. Der app-lokale, pro Admin und App höchstens 24
  Stunden gültige Freigabe-, Audit-, Provider- und Testvertrag steht
  ausschließlich in
  `docs/architecture-decisions/0004-app-local-temporary-admin-full-access.md`.
  Technischer Zugriff auf den jeweiligen Nextcloud-Adminbereich bleibt davon
  getrennt. Apps ohne fachlichen Admin-Vollzugriff dokumentieren die
  begründete Nichtanwendbarkeit und prüfen sie bei Scopeänderungen neu.

## Suite- und Produktverträge

- OrgSuite besitzt die gemeinsamen FLZ-/BR-Einstiege; Fachapps duplizieren
  keine Suite-Linklisten.
- `flzcalendar`, `flzplaner`, `flzurlaub`, `flzrooms`, `flzrecruitment`,
  `flzbqplanung` und `flz_akut` bleiben einzeln installierbar. OrgSuite ist
  Infrastruktur. Die Akutschichtvermittlung gehört zum
  Full-Suite- und Einzelprodukt-Bundlevertrag. Der BQ-Planer ist bis zur
  dokumentierten Release-Reife zwar navigierbar, aber aus diesen Bundles
  ausgeschlossen.
- Bei genau einem aktiven FLZ-Fachprodukt bleibt OrgSuite deaktiviert; ab zwei
  Fachprodukten aktiviert der geprüfte Installer OrgSuite.
- Fachapps greifen nicht direkt auf Tabellen, Controller oder
  JavaScript-Assets anderer Fachapps zu. Optionale Integrationen verwenden
  kleine flz_shared-Events oder Capability-Verträge; ein fehlender Provider ist
  ein gültiger Standalone-Zustand.
- Produktarchive enthalten nur das gewählte Fachprodukt und kompatible
  Infrastruktur; der vollständige Suite-Build darf alle Produkte bündeln.

## Test-, UI- und Datenqualität

- Vor einem neuen Test, Scan, Linter, Architektur- oder Systemcheck wird
  geprüft, welcher bestehende Check dieselbe Eigenschaft bereits nachweist.
  Diesen erweitern oder sein nachweislich passendes Ergebnis wiederverwenden;
  ein zusätzlicher Check braucht eine benannte zusätzliche Fehlerklasse oder
  Vertrauensgrenze. Gleicher Input, gleiche Prüfung, gleiche Fehlerklasse und
  gleiche Phase begründen keinen zweiten Lauf. Gestaffelte Unit-, Contract-
  und Runtime-Nachweise bleiben erhalten. Die dokumentierten lokalen
  Prüfeinstiege bestimmen Umfang und Ergebnisgültigkeit.

### Testgetriebene Funktionserweiterungen und Verhaltensänderungen

Bei jeder neuen Funktion, Fehlerkorrektur oder sonstigen Änderung des
beobachtbaren Verhaltens muss der Skill `test-driven-change` verwendet werden.
Vor der Produktivcodeänderung werden fachliche Invariante, beobachtbares
Zielverhalten, geeignete Testebene, was der geplante Test beweist und
ausdrücklich nicht beweist sowie relevante negative Fälle und Grenzfälle
bestimmt.

Ein sofort grüner Test ist kein TDD-Nachweis; er darf nur als ausdrücklich
begründeter Charakterisierungstest dienen. Der vollständige Ablauf steht ausschließlich im Skill
`test-driven-change`, einschließlich Red–Green–Refactor, Ausnahmen für
Spikes und nicht verhaltensändernde Arbeit sowie Abschlussnachweisen.

Bei der Abnahme einer Verhaltensänderung prüft der Coordinator den konkreten
Red–Green-Nachweis und ob der Test den betroffenen Produktivcode ausführt und
das beobachtbare Ergebnis sinnvoll behauptet. Ein grüner Quelltext-, Struktur-
oder Architekturcheck reicht als Verhaltensnachweis nicht aus. Fehlender
Nachweis bleibt eine offene, blockierende Testlücke; eine begründete Abweichung
wird ausdrücklich ausgewiesen und darf nicht als TDD bezeichnet werden.
Für neue und geänderte Dateien unter `js/` ergänzt
`scripts/check-js-runtime-coverage` den Parent-Schnellcheck um eine frische
Laufzeitmessung je betroffener Datei. Eine Datei mit ausführbaren Zeilen ohne
jede Ausführung blockiert auch dann, wenn die App-Gesamtbaseline grün ist.
Diese technische Mindestprüfung beweist weder sinnvolle Assertions noch die
zeitliche Red–Green-Reihenfolge und ersetzt deren Prüfung nicht.

- Cross-App-Verträge erhalten Provider- und Consumer-Contract-Tests.
- Berührt eine Änderung eine fachliche oder sicherheitsrelevante Schutz- oder
  Zustandsgrenze, belegen Tests den erlaubten und mindestens einen sinnvollen
  verweigerten, ungültigen oder manipulierten Fall einschließlich
  ausbleibender Nebenwirkungen. Existiert kein sinnvoller Negativfall, wird
  keiner künstlich erzeugt; ein nicht automatisierbarer relevanter Pfad wird
  mit geeigneter Integrations- oder manueller Prüfung und verbleibender
  Nachweislücke berichtet.
- Für neuen oder wesentlich geänderten ausführbaren Code werden mindestens
  85 Prozent Line-Coverage angestrebt. PHP und JavaScript werden getrennt
  ausgewiesen; Sicherheitsinvarianten sind vollständig abzudecken.
- Testdaten, Fixtures, Screenshots, Logs, Beispiele und Dokumentation sind
  synthetisch, neutral und datenschutzarm.
- Oberflächen bleiben semantisch, per Tastatur bedienbar und besitzen
  sichtbare Fokuszustände. Bedeutung wird nicht ausschließlich farblich,
  per Hover oder per Zeigerinteraktion vermittelt.
- App-Roots, Tabs, Einstellungen, Adminbereiche und Tabellen erfüllen die in
  `docs/architecture.md` beschriebenen Accessibility- und Scrollverträge.

## Bedienungsbeständigkeit

Verbindliches Entwicklungsprinzip ab 2026-12-04: „Was funktioniert, darf
bleiben.“ Bewährte Navigation, Bezeichnungen, Position und Reihenfolge häufig
benutzter Bedienelemente, Standardwerte und Interaktionen bleiben erhalten;
sichtbare Änderungen brauchen einen konkreten Nutzen (Bedienbarkeit,
Barrierefreiheit, fachliche Korrektheit, Sicherheit, Datenschutz,
Plattformkompatibilität) und erfolgen als kleinste wirksame Änderung.
Wesentliche geplante Änderungen am erlernten Bedienablauf benötigen vor
regulärer Umsetzung bzw. Veröffentlichung die explizite Freigabe durch Simon.
Die vollständige Regel steht in `docs/architecture.md` („UI und
Accessibility“) und im Skill `work-in-nextcloud-app` (Abschnitt „UI and
accessibility contract“); das Release-Gate „Bedienungsregression“ ist je App
im Abschnitt „Bedienungsregression“ seiner manuellen Abnahmeprüfvorschrift
verankert, zentral im Skill `build-flz-full-suite-release` und im
Delivery-Gate der Suite, und wird durch
`tests/check-ui-consistency-contract.sh` geprüft.

## Zustandsmodelle und Migrationen

- Bestehende Datenmodelle werden nur „on touch“ an aktuelle Modellregeln
  angepasst, also wenn dieselbe fachliche Änderung das Modell ohnehin berührt.
  Die Anpassung erhält einen versionierten, idempotenten Upgradepfad und
  passende Bestandsdaten-Tests; sie löst keinen pauschalen Altdaten-Audit aus.
- Für binäre fachliche Bestätigungen wird ein positiv benanntes boolesches
  Merkmal wie `isConfirmed` verwendet: `false` bedeutet Bedingung nicht
  erfüllt, `true` bedeutet erfüllt. Fachstatus bleiben unabhängig; ist die
  Modellierung nicht eindeutig, wird vor der Einführung nachgefragt.
- Vor Kompatibilitäts- oder Migrationsarbeit gilt die kanonische
  Entwicklungsphasenregel in `docs/parent-governance-contract.md`, Abschnitt
  „Entwicklungsphase und Kompatibilitätsbedarf“ (`docs/architecture.md` verweist
  dorthin). Sie bestimmt zuerst, ob ein
  Zustand überhaupt erhalten werden muss. Die folgenden Erhaltungs- und
  Upgradepflichten gelten nur bei einem dort belegten Erhaltungsgrund;
  andernfalls wird das kanonische Ziel über Fresh Install/Reinstall geprüft.
- Vor Funktionen, die persistente Fachobjekte verändern, werden erlaubte und
  verbotene Ausgangszustände, Vorbedingungen, Zielzustand, Nebenwirkungen,
  Fehlerzustände, Wiederholungsverhalten und Nebenläufigkeitskonflikte
  bestimmt.
- Fachlich eingeschränkte Statusübergänge dürfen nicht über frei verwendbare
  allgemeine Setter erfolgen. Sie werden im Fachmodell oder einem eindeutig
  zuständigen Anwendungsservice gekapselt und positiv, negativ sowie im
  Fehlerfall getestet.
- Bei Datenbankänderungen mit möglichen Bestandsdaten werden altes und neues
  Schema, Transformationsregeln, Bestandsvarianten einschließlich `NULL`-,
  Sonder- und Teilmigrationsständen, Integritätsbedingungen,
  Schema-/Code-Kompatibilität, Transaktionsgrenze, Fortsetzbarkeit,
  Wiederholbarkeit sowie Roll-forward- und Rollbackgrenzen dokumentiert.
- Nicht triviale Strukturänderungen prüfen ein additives
  Expand–Migrate/Backfill–Contract-Vorgehen; die alte Struktur entfällt erst
  nach Verifikation von Code und Datenbestand. Triviale additive Migrationen
  erhalten keinen künstlichen Mehrphasenprozess.
- Erforderlich sind Tests der frischen Installation, des Upgrades aus der
  relevanten Vorversion mit synthetischen Bestandsdaten, der fachlichen Daten-
  und Beziehungsintegrität, ungültiger beziehungsweise widersprüchlicher
  Altdaten und der Anwendung auf dem migrierten Schema.
- Migrationen zu produktiv eingesetzten oder anderweitig konkret zu
  erhaltenden Ständen werden nicht nachträglich verändert. Korrekturen erfolgen
  durch eine neue Migration; rein interne Entwicklungsstände folgen der
  genannten Phasenregel.
- Jede neue Migration wird im selben Change von einem Versions-Bump in
  `appinfo/info.xml` begleitet; ohne Bump läuft die Migration in Nextcloud nie
  (App-Migrationen laufen nur bei Versions-Wechsel aus). Das Gate
  `scripts/check-migration-bumps` meldet Migrationen ohne Bump als WARN.

## DDEV, Hosting und Delivery

- DDEV wird ausschließlich aus dem dokumentierten `nextcloud-dev`-Root
  gesteuert. Zustandsändernde DDEV-, Docker-, Nextcloud-, `occ`-, Migrations-,
  Installations- oder Bereinigungsbefehle brauchen einen konkreten Auftrag
  oder ausdrückliche Freigabe.
- DDEV-Pfade, DDEV-Benutzer, Containerpfade, PHP-Binaries, Datenbankzugänge
  und sonstige lokale Annahmen dürfen niemals auf eine Produktiv- oder Hostingumgebung übertragen
  werden. Produktionspfade, Benutzer,
  `apps_paths`, PHP-Binary und CLI-Memory-Limit werden separat ermittelt.
  Ein Wechsel zwischen DDEV und Produktion ist eine Umgebungsgrenze. Bei unklarer Zielumgebung muss Codex stoppen.
- Nextcloud 34 besitzt lokal keinen `occ migrations:migrate`-Befehl.
  App-Migrationen laufen über `occ app:enable <app-id>` beziehungsweise
  `occ upgrade`, wenn `needsDbUpgrade: true` gemeldet wird.
- Core-App-Pfade bleiben read-only. Der vorgesehene `custom_apps`-Pfad ist
  nur für den erforderlichen Runtime-/CLI-Kontext writable. Rechte werden
  minimal korrigiert; niemals pauschal mit `chmod 777`.
- Eine Installation ist erst geliefert, wenn Status, Migration, mindestens
  je ein CSS-/JavaScript-Asset im Static-Webserver-Kontext und über HTTPS mit
  richtigem Content-Type sowie die sichtbare Oberfläche geprüft wurden.
- Jede registrierte App exportiert beim Release ein PDF-Handbuch mit einfachen
  Erklärungen für Nutzer und Admins gemäß
  `docs/contracts/app-manual-v1.md`. `scripts/check-app-manuals` meldet vor
  dem Release je App die noch fehlenden Screenshots und Abschnitte; die
  Release-Gates (`build-flz-full-suite-release.sh`,
  `build-app-store-candidate.sh`, `verify-flz-full-suite-delivery.sh`)
  blockieren bei unvollständigen Handbüchern. Screenshots enthalten
  ausschließlich synthetische Demo-Daten.
- Die lokale Entwicklungsruntime wird regelmäßig gegen die offiziellen Nextcloud-Quellen geprüft und auf der neuesten offiziell veröffentlichten
  stabilen Nextcloud-Version betrieben. Dieser Aktualitätscheck belegt nur den
  Entwicklungsstand und erweitert keine Freigabe für DDEV-, Docker-,
  Nextcloud- oder `occ`-Änderungen. Da `max-version` ausschließlich die
  Nextcloud-Hauptversion als Ganzzahl abbildet, löst ein neues Patch-Release
  innerhalb einer bereits nachgewiesenen Hauptversion keine künstliche
  Metadatenänderung aus.
- Jede neu offiziell veröffentlichte stabile Nextcloud-Hauptversion löst ohne
  Warten auf einen Release-Candidate einen verbindlichen portfolioweiten
  Zukunftskompatibilitätslauf mit dem Skill
  `verify-nextcloud-future-compatibility` aus. Er umfasst jede im
  Workspace-Inventar registrierte deploybare App, den vollständigen
  deklarierten Supportbereich und die neue Hauptversion; zusätzlich werden die
  offiziell benannten testbaren Zukunftsversionen geprüft. Nach lückenlosem
  belastbarem Nachweis wird die höchste zusammenhängend grüne Hauptversion je
  App verpflichtend als ganzzahlige `max-version` in deren `info.xml`
  übernommen. Ein roter oder unvollständiger Nachweis erzeugt stattdessen eine
  sichtbare blockierende Kompatibilitätsaufgabe; er darf weder durch eine
  ungeprüfte Metadatenanhebung noch durch Auslassen einer App kaschiert werden.
- Die vollständige Kompatibilitätsmatrix wird beim Erstellen jedes veröffentlichungsfähigen Release-Candidates erneut ausgeführt. Rote,
  lückenhafte, veraltete oder nur statisch geprüfte Nachweise blockieren die
  Veröffentlichung.
- `min-version` muss die zum Release-Candidate-Zeitpunkt aktuelle openDesk-Nextcloud-Hauptversion enthalten. Die autoritative openDesk-Quelle und die aufgelöste Hauptversion werden im RC-Nachweis festgehalten; ein niedrigeres weiterhin belegtes Minimum darf erhalten bleiben.
- `min-version` wird niemals automatisch angehoben. Ein belegtes Supportende,
  eine nicht mehr sicher reproduzierbare Plattform oder eine notwendige
  Abkehr von riskanten Kompatibilitätsschichten löst nur eine getrennte
  Bewertung mit Folgen, Tests und ausdrücklicher Entscheidung aus. Eine noch
  nicht deklarierte künftige Hauptversion begrenzt nur die Erweiterung nach
  oben; eine bereits deklarierte oder ausdrücklich geforderte Zielversion
  blockiert bei Inkompatibilität den Release-Candidate.
- Kein Release erfolgt mit rotem Delivery-Gate. Filzmann-Full-Suite-Bau und -Abnahme
  folgen ausschließlich dem Skill `build-flz-full-suite-release`.

## Stop-Regeln

Wenn der konkrete Auftrag den Risikobereich nicht bereits ausdrücklich
umfasst, vor der Umsetzung Risiko, Dateien, Tests und Rückbau nennen und
Freigabe einholen bei:

- Datenbankschema, Migrationen oder bestehenden produktiven Daten;
- Berechtigungen, Gruppenlogik, Rollen, CSRF, Authentifizierung oder
  Zugriffsschutz;
- öffentlichen flz_shared-/PublicApi-V1-Verträgen oder mehreren App-Repositories;
- Dateiablage, Dateipfaden, Uploads, Downloads oder Dokumenterzeugung;
- Löschung, Umbenennung oder Verschiebung größerer Codebereiche;
- DDEV-, Docker-, Nextcloud- oder `occ`-Konfiguration;
- breiten Refactorings zur Reparatur roter Tests;
- unklarem Rückbauweg.

Vor einer strukturellen Änderung wird außerdem gestoppt, wenn konkurrierende
Quellen bestehen und ihre künftige Autorität nicht eindeutig ist, wenn kein
sicherer Migrations- oder Roll-forward-Pfad erkennbar ist, Bestandsdaten
destruktiv oder irreversibel gefährdet wären oder wenn eine kritische
Schutzgrenze mangels Diagnostizierbarkeit nicht sicher implementiert oder
verifiziert werden kann. Der Entscheidungsbericht nennt Fundstellen, Konflikt,
Varianten, Auswirkungen, Empfehlung und benötigte Entscheidung.

Ohne Freigabe sind dort nur Lesen, Analyse und ein minimaler Änderungsplan
zulässig. Sofort stoppen, wenn Produktionssysteme, unerwartete externe
Dienste, Git-Historienumschreibung, neue Produktionsdependencies, Änderungen
außerhalb des Auftrags oder der Verlust fachlicher Regeln erforderlich werden.

## Learning Candidates

Beobachtungen werden nicht automatisch verbindlich. Candidates müssen
reproduzierbar oder belegt, wiederverwendbar und der richtigen Ebene
zugeordnet sein. Sie bleiben bis zur ausdrücklichen Freigabe unverbindlich.
Bewertung und Vorschlagsformat folgen dem Skill
`evaluate-learning-candidate`. `docs/learning-candidates.md` enthält
ausschließlich offene, noch nicht entschiedene Candidates. Nach einer
Entscheidung wird der Candidate dort entfernt: Freigegebene Umsetzungen
werden als konkrete Aufgabe im zuständigen Repository geführt, verworfene
oder als Duplikat eingeordnete Candidates werden nicht als Aufgabe
übernommen. Wenn die Entscheidung für spätere Nachvollziehbarkeit relevant
ist, wird sie knapp in einem datierten Änderungsbericht dokumentiert.
Umgesetzte Aufgaben werden über Code, Tests, Dokumentation oder die
verbindliche Regel und nicht über die Candidate-Liste nachgewiesen.

## Git und Definition of Done

- Wenn Simon nach den nächsten offenen Schritten, Prioritäten oder
  Restaufgaben fragt, werden die anwendbaren ausstehenden Migrationen und
  Entscheidungen aus angenommenen ADRs sowie dokumentierten Rolloutplänen
  mit ihrem Status, Auslöser und erforderlichen Freigabegate genannt. Dabei
  werden sofort umsetzbare Schritte, erst bei späterer App-Arbeit ausgelöste
  Schritte und derzeit nicht entscheidbare Punkte getrennt. Die Erwähnung
  erweitert weder den aktuellen Schreibauftrag noch ersetzt sie eine
  erforderliche Freigabe.
- Keine Commits, Pushes, Releases oder Deployments ohne ausdrückliche
  Freigabe durch Simon; niemals `git add .`.
- Bestehende fremde Änderungen bleiben unangetastet. Keine versionierten
  Backupkopien, kein `git reset --hard`, `git clean`, Force-Push oder
  History-Rewrite.
- Vor einem Commit werden aus dem tatsächlich betroffenen Repository
  `git status --short`, `git diff --stat` und `git diff --name-only` gezeigt.
- Relevante lokale Tests und der passende Pfad aus `verify-workspace` sind
  grün. Ein Diagnosemodus ist niemals ein Releaseurteil.
- Der Abschlussbericht nennt Scope, geänderte Dateien, Checks und Ergebnisse,
  ausgelassene Checks mit Grund, Risiken, verbleibende Candidates und die
  Commit-Frage. Nicht ausführbare Prüfungen werden als `teilweise geprüft`
  oder `nicht vollständig verifiziert` benannt.

Die Datei `00_ki_projektkonfiguration_br_nextcloud_apps.md` ist nur ein
Kompatibilitätshinweis und keine zweite Regelquelle.
