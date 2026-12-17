# Sicherheitsprüfung 2026-11-30

Stand: 30. November 2026. Dieser Bericht fasst die während des beauftragten
Portfolio-Audits belegten Befunde, Behebungen und Nachprüfungen zusammen.
Die Prüfung ist **teilweise geprüft**; eine vollständige Sicherheitsfreigabe
des Portfolios, einer Installation oder einer Hostingumgebung wird daraus
nicht abgeleitet.

## Umfang und Methode

Die Bestandsaufnahme bezog alle 24 Einträge des kanonischen
[Workspace-Inventars](../config/workspace-repositories.tsv) ein. Das
Controller-/Routeninventar umfasste die 18 Apps mit 299 deklarierten Routen.
Vertiefte Quelltextprüfungen erfolgten risikobasiert an Autorisierung, CSRF,
Adminfreigaben, Daten- und Providergrenzen, SQL-/DOM-Ausgaben, Dateiablage,
Uploads/Downloads, temporären Dateien, Protokollierung, CI und externen
Schnittstellen. Das war kein vollständiges manuelles Review jeder Codezeile.

Bestätigte Fehler wurden durch synthetische Reproduktionen am tatsächlichen
Produktivcode eingegrenzt, mit Regressionstests behoben und unabhängig
nachgeprüft. Die nachstehenden Red–Green-Angaben beruhen auf den
Ausführungsberichten der jeweiligen Worker und den vom unabhängigen Review
gelesenen Tests und verfügbaren Logs. Testdaten enthalten keine echten
Personendaten oder Zugangsdaten.

## Bestätigte Befunde und Behebung

Alle folgenden Befunde wurden als P2 eingeordnet und im geprüften
Arbeitsstand behoben. Die betroffenen app-lokalen Architektur-, Processing-
und Änderungsdokumente wurden jeweils mitgeführt.

| ID | Befund und Wirkung | Behebung und konkreter Nachweis |
| --- | --- | --- |
| SEC-01 | Die PDF-Extraktion in Recruitment konnte extrahierten vertraulichen Text mit Dateimodus `0644` im gemeinsamen temporären Verzeichnis ablegen. | [LocalPdfTextExtractor](../flzrecruitment/lib/Service/LocalPdfTextExtractor.php) verwendet eine zufällige private Arbeitsablage mit `0700`; Ein- und Ausgabedateien werden vor der Verarbeitung mit `0600` angelegt. Der bestehende Test war wegen der offenen Arbeitsablage rot, danach grün; er prüft Berechtigungen und Bereinigung bei Erfolg und Enginefehler. |
| SEC-02 | Die Berechtigungsmatrix gab extern beeinflusste CSV-Zelltexte mit Formelpräfix unverändert aus. Ein Tabellenprogramm konnte diese als Formeln interpretieren. | [ExportService](../flz_permission_matrix/lib/Service/ExportService.php) neutralisiert gefährliche Präfixe einschließlich vorangestellter ASCII-Steuer- und Leerzeichen in Headern und Datenzellen durch ein Apostroph. Der Regressionstest war zunächst rot und prüft die echte CSV-Ausgabe; Snapshot und JSON behalten den Originalwert. |
| SEC-03 | Das Nachreview des CSV-Fixes fand eine zusätzliche Zellgrenzenabweichung: Das voreingestellte Backslash-Escape von `fputcsv()` konnte bei standardkonformer Auswertung zusätzliche Zellen erzeugen und damit die Neutralisierung umgehen. | Beide Schreibstellen verwenden explizit ein leeres Escapezeichen. Der erweiterte [Exporttest](../flz_permission_matrix/tests/unit/ExportServiceTest.php) war mit 15 statt 13 Headerzellen rot. Danach prüft er genau 13 Zellen, zwei Datensätze und den Originaltext bei Backslash, Anführungszeichen, Trennzeichen und Zeilenumbruch mit `fgetcsv(..., escape: '')`. |
| SEC-04 | Der Akut-PersonalDataProvider gab ungeprüfte Profilfreitexte und Kürzel aus und meldete `complete`, obwohl diese Drittpersonenangaben enthalten können. Das widersprach dem eigenen Processing-Katalog. | [AkutPersonalDataProvider](../flz_akut/lib/Privacy/AkutPersonalDataProvider.php) projiziert ausschließlich bekannte strukturierte Tags. Freitexte, Kürzel und beschädigte Werte bleiben zurückgehalten; Referenz und Prüfhinweis sind sichtbar, Status ist `partial`. Der echte Provider-Vertragstest war wegen des falschen Vollständigkeitsstatus rot und prüft anschließend ausbleibende Drittpersonentexte, bekannte Tags und ungültige Werte. Gespeicherte Daten bleiben erhalten. |
| SEC-05 | Anonyme oder ungültige Intake-Anfragen konnten das gemeinsame Minutenkontingent des öffentlich erreichbaren Harness-Endpunkts verbrauchen und damit berechtigte Candidate-Ausstellungen blockieren. | Die Admissionprüfung erfolgt erst nach Request-, Repository- und OIDC-Verifikation; Kontingente sind nach verifiziertem Repository getrennt. Ein Semaphore begrenzt gleichzeitige Intake-Verarbeitung, ein Timeout das Body-Lesen. Echte Handler-/Intake-Tests waren rot und prüfen anschließend getrennte Kontingente sowie fehlende Evidence-Nebenwirkungen bei Ablehnung. |
| SEC-06 | Der Harness las einen Git-Protokollblob vollständig ein, bevor er die Grenze von 1 MiB prüfte. Ein autorisierter Repository-Commit konnte dadurch vor seiner Ablehnung erhöhten Prozessspeicherverbrauch auslösen. | Die Blobgröße wird vor dem Inhaltslesen über `git cat-file -s` an einer validierten unveränderlichen Blob-ID geprüft. Ein Test mit echtem synthetischem Git-Repository war wegen vorzeitigen Einlesens rot; übergroße Blobs werden danach ohne Inhaltslesen abgewiesen, die exakte Größenobergrenze bleibt erlaubt. |
| SEC-07 | Unbekannte, noch nicht authentifizierte OIDC-Schlüsselkennungen konnten bei jedem Versuch einen JWKS-Neuabruf auslösen. Fünf synthetische ungültige Tokens erzeugten sechs Ladevorgänge. | [GitHubOidcVerifier](../filzmann-ai-harness/src/filzmann_harness/oidc.py) begrenzt alle Ladeversuche einschließlich Fehlern durch eine monotone Mindestpause von 60 Sekunden und fasst parallele Cachemisses unter einer Sperre zusammen. Drei Regressionen waren rot, danach grün. Der unabhängige Nachtest ergab einen statt sechs Loaderaufrufe; signierte Schlüsselrotation, Fehler und Cacheablauf sind geprüft. |

Der app-eigene [Harness-Auditbericht](../filzmann-ai-harness/docs/security-audit-2026-11-30.md)
beschreibt Intake-, Blob- und JWKS-Verträge sowie deren betriebliche Grenzen
ausführlicher. Er bleibt die Detailquelle für diese Harness-Änderungen.

## Geprüfte Verdachtsfälle und offene fachliche Abgrenzung

Die zunächst vermutete fehlende ASN-Mitgliedschaftsprüfung bei
Akut-Zuweisungen wurde als Sicherheitsbefund zurückgenommen. Der geltende
app-lokale Vertrag erlaubt dort ausdrücklich Freitext und Vertretung;
Tests sichern dieses Verhalten. API und Speicherung unterscheiden derzeit
keine Benutzerkennung von einem freien Text. Eine strengere UID-Policy
braucht zuerst diese fachliche Modellentscheidung und darf erlaubtes
Verhalten nicht still entfernen.

Die Kalender-Adminfreigabe ist eine ausdrücklich dokumentierte lokale
Ausnahme; ihr bloßes Vorhandensein wurde nicht als neuer Rechtebypass
gewertet. Im statischen Routeninventar fand sich keine mutierende Route mit
erkannter `NoCSRFRequired`-Ausnahme und keine `PublicPage`-/CORS-Freigabe.
Das beweist keinen vollständigen HTTP-Middleware- oder Servicepfadschutz.

Freitexte in den PersonalDataProvidern von Urlaub, BRStunden und Kalender
brauchen weiterhin einen fachlichen Abgleich von Eigenbezug,
Fremdautorenschaft und Drittpersoneninhalt. Die jeweiligen lokalen Verträge
verlangen teilweise ausdrücklich eigene Notizen beziehungsweise Titel in
der Auskunft. Roher Inhalt allein belegt dort noch keinen technischen
Regelverstoß. Es wurde keine neue Auskunfts- oder Maskierungspolicy erfunden.

## Ausgeführte Nachweise und Grenzen

- Lokale PHP-Gesamtsuiten für Recruitment, Berechtigungsmatrix und Akut sowie
  Akut-JavaScript-Suite: grün. Die produktivcodeausführenden Regressionen
  prüfen erlaubte und sinnvolle abgelehnte beziehungsweise manipulierte
  Fälle. Es gab keine Änderung unter `js/` in diesem Security-Lauf.
- Harness: vollständige OIDC-Suite mit 22 Tests grün, davon ein bestehender
  Sockettest ausgelassen; Contractsuite mit 31 Tests grün, davon vier
  Sockettests ausgelassen; Viewer mit zehn Tests grün. Ein früherer
  gezielter echter HTTP-Loopbacklauf bestand fünf Fälle. Der abschließende
  OIDC-/Contractnachlauf und `git diff --check` waren grün auf stabilem
  Snapshot aller 24 Repositories.
- Gitleaks wurde mit zuvor hashgeprüftem gecachtem Werkzeug über den
  versionierten Dateiumfang der 24 Repositories ausgeführt. Es wurden keine
  bestätigten Zugangsdaten gefunden. Zwei Treffer waren
  Konfigurationsschlüsselnamen. Das ist keine Aussage über sämtliche
  Git-Historien, ignorierte Dateien oder externe Systeme.
- Der ausgeführte OSV-Lockscan des Coverage-Werkzeugumfangs meldete keine
  Schwachstellen. Er ist kein vollständiger Dependency-Nachweis aller Apps,
  Betriebssysteme oder Laufzeitpakete.
- Die ausgeführten nicht Docker-basierten Teile des Parent-Schnellchecks
  waren nach einem gezielten Nachlauf grün.
  Drei ACL-Verträge benötigten wegen der bekannten Sandboxgrenze einen
  eng begrenzten Wiederholungslauf und waren danach grün. Der
  Docker-Scannervertrag wurde in diesem Audit nicht ausgeführt. Ein
  vollständiger grüner `scripts/check-fast` wird nicht behauptet.

Ein bestehender Strukturfehler betraf den relativen Verweis in
`flzcalendar/docs/store-readiness.md` auf die Delivery-Evidence im selben
Verzeichnis. Der zusätzliche Verzeichnisteil wurde inzwischen korrigiert;
die gezielte Strukturprüfung war danach grün. Das war eine begleitende
Dokumentationskorrektur, kein zusätzlicher Sicherheitsbefund.

Echte PDF-Binaries, Tabellenprogramme, vollständige HTTP-/Browserabläufe,
neue PHP-Coverage, reale GitHub-Schlüsselrotation und Netzlast wurden nicht
frisch geprüft. Die vorhandenen DDEV-/Datenbanknachweise aus früheren
Aufträgen sind kein Ausführungsnachweis für die hier geänderten Grenzen.

## Verbleibende Betriebsgrenzen

Der Git-Fetch des Harness hat noch kein app-eigenes hartes Transfer-,
Objekt- oder Datenträgerbudget. Die Blobvorprüfung begrenzt erst das
anschließende Inhaltslesen. Der Betrieb muss temporären Speicherplatz und
Prozessressourcen begrenzen; ein flacher Fetch garantiert keine begrenzte
Packgröße.

Intake-Kontingente, Semaphore und JWKS-Cache gelten je Prozess. Der
JWKS-Cooldown kann einen neu veröffentlichten Schlüssel um bis zu 60
Sekunden verzögert akzeptieren. Er erweitert keine Schlüsselgültigkeit;
unbekannte oder abgelaufene Schlüssel bleiben bei fehlendem erfolgreichen
Refresh abgewiesen. Verbindungs-, Header-, Gesamtzeit- und anonyme
Netzwerkratenlimits des tatsächlichen Reverse Proxys sind weiterhin
gesondert zu prüfen.

## Bewertung möglicher dauerhafter Regeln

Die Bewertung folgt dem Skill `evaluate-learning-candidate`.

Mögliches Learning:

- Ebene: Parent und betroffene Apps.
- Ziel: vorhandene Regressionstests und app-lokale Architektur-/Betriebsdokumentation.
- Status: verifiziert; zusätzlicher verbindlicher Regeltext als Duplikat verworfen.
- Evidenz: reproduzierte Dateirechte-, CSV-, Provider- und Ressourcenfehler
  sowie die zugehörigen Red–Green- und unabhängigen Reviewnachweise.
- Grund: Die bestehenden Parent-Regeln verlangen bereits Least privilege,
  sichere Dateiablage, minimale Providerprojektionen, erkennbare
  Unvollständigkeit und Negativtests an Schutzgrenzen. Die konkreten
  deterministischen Fehlerklassen sind präziser durch die jetzt erweiterten
  Tests gesichert. Protokollspezifische Quoten- und Cachegrenzen gehören in
  den Harness-Vertrag.
- Vorgeschlagener Inhalt: keine zusätzliche `AGENTS.md`- oder Skillregel;
  vorhandene Regressionstests und die dokumentierten Betriebsgrenzen
  beibehalten. Keine neue offene Candidate-Listenposition erforderlich.

Dieser Bericht ändert keine fachliche Berechtigung, Datenschutzentscheidung
oder Freigabe. Commits, Pushes, Veröffentlichung und Deployment waren kein
Bestandteil dieser Dokumentation.
