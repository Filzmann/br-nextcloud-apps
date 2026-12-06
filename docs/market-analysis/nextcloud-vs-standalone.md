# Nextcloud vs. Standalone — Entscheidungsmatrix je App

Analysestand 2026-12-06. Codebasis-Fakten aus inventar/*.md (OCP-Nutzung, eigene Tabellen, NC 33–35, PHP 8.3, app-lokale vendor/flz-shared-Bundles); Marktkontext aus `recherche/nextcloud-oekosystem-openDesk.md` und `recherche/nextcloud-app-store-planung.md`. Maschinenlesbar: `data/nextcloud-vs-standalone.csv`.

## Bewertungsrahmen (Optionen)

| Option | Bedeutung | Wann sinnvoll |
| --- | --- | --- |
| A. Native Nextcloud-App (Status quo) | App lebt im NC-Ökosystem, nutzt OCP (User/Gruppen/Session/AppConfig/Share/Calendar/Dateien/Capabilities) | wenn NC-Integration der Kaufgrund ist (Datenhoheit im eigenen NC) |
| B. Vollständig standalone | eigener Auth-/User-/Storage-Kern, kein NC | wenn Zielgruppe kein NC hat und Wettbewerb dort standalone spielt |
| C. Standalone + optionaler NC-Adapter | portabler Fachkern, NC als einer von mehreren Adaptern | wenn derselbe Fachkern mehrere Plattformen bedienen soll |
| D. Vorkonfigurierte NC über Hosting-Partner | Distribution, kein Code-Wechsel | für Kleinstkunden ohne eigene IT |
| E. Plattformunabhängiger Fachkern + Adapter | Architekturentscheidung auf Kern-Ebene | langfristig, nur mit Ressourcen |

## Codebasis-Befund (portfolio-weit, [FACT] aus Inventaren)

- Alle Apps: **ausschließlich OCP\*-APIs**, eigene DB-Tabellen via Migrationen, NC 33–35 / PHP 8.3, serverseitige Rechte über native NC-Gruppen + eigene PermissionProvider, Navigation/Session/Dateiablage/CalDAV alles von NC. `localbase` wurde 2026-11-28 aufgelöst — keine versteckte zweite Plattform mehr im Code.
- Cross-App-Kopplung läuft **nur über öffentliche, versionierte V1-Verträge mit fail-closed Fallback** (ADR 0001/0002) — das ist bereits die „Seam" für eine spätere Entkopplung.
- `flz_shared` (Kategorie A) wird pro App namespace-isoliert gebündelt — kein gemeinsamer Runtime-Layer, der eine Portierung erleichtern würde.
- **Portierbarkeit heute: gering.** Ein Standalone-Betrieb würde erfordern: eigene Auth/Autorisierung (statt NC-Session/Gruppen), eigene Dateiablage (AppData→Storage), eigenen Kalender/CalDAV, Benachrichtigungen, Sharing, Admin-UI, l10n, Berechtigungsmatrix. Das sind genau die Schichten, die NC kostenlos und geprüft liefert.

## Entscheidungsmatrix je App

| App | Plattformabhängigkeit | Strategie heute | Standalone-Sinn? | Begründung |
| --- | --- | --- | --- | --- |
| flzrooms | eigene Tabellen, OCP-Gruppen/AppConfig; UI-eigen | **A** (+D via Hosting) | nein — Raumbuchung ohne Gebäudedaten-Kontext (NC-Dateien/ Kalender) wertlos; OSS-Konkurrenz (MRBS, LibreBooking, Cal.com) ist standalone und stärker verankert | NC-Store-Lücke bleibt aber unser Einfallstor |
| flzcalendar | OCP + CalDAV-Export, eigene Tabellen | **A** | nein — Kalender ohne NC-Kalender/ICS-Interop nicht konkurrenzfähig; native NC-Calendar-App ist direkter Konkurrent | Export-Feature (ICS/CalDAV, export-only) ist die Portabilitäts-Vorsorge |
| flzurlaub | eigene Tabellen, OCP-Gruppen, Feiertage via flz_organization | **A** (+D) | nein — Urlaub ist in M365/Google/Exchange inkludiert; ohne NC-Kontext kein Vorteil | Lücke: Export/Art. 20-Portabilität nachrüsten |
| flzplaner | eigene Tabellen, tiefe Kopplung an flz_organization/flzcalendar/flzurlaub via V1-Events | **A, Suite-only** | nein — Wert entsteht nur im Zusammenspiel (Konflikt-Events); standalone sähe aus wie jeder Schichtplaner (Aplano & Co.) | V1-Verträge sind die Seam |
| flz_akut | konsumiert flzplaner+flz_kapazitaet V1; eigene Tabellen | **A, Bundle-only** | nein | Akutlogik ohne Planer-Daten sinnlos |
| flz_kapazitaet | eigene Tabelle, V1-Events out | **A** | nein — Excel-Ersatz; standalone-Tool wäre wieder eine Insel | Export bewusst entfernt worden → Portabilität hier gering |
| flzrecruitment | 17 Tabellen, PDF-Inbox, eigene Rechte; optionale org-Kopplung | **A** (+C vorbereiten) | mittel — ATS-Markt ist standalone/SaaS; On-Prem-ATS (OpenCATS) existiert. Aber: unser Vorteil ist gerade DSGVO-On-Prem **im NC** | Kern (Bewerber/Pipeline) ist portierbar; Auth/Files/Rechte nicht — C erst nach klarem Nicht-NC-Markt |
| flzbqplanung | eigene Tabellen, V1-Inbox von flzrecruitment | **A** | nein — Nischenprodukt (Pflege-BQ), nur mit NC-Kontext (Feiertage, Dozentenrollen) sinnvoll | — |
| brtop, brsprechstundenbuch, brstunden | eigene Tabellen, NC-Gruppen, PermissionProvider-Vertrag | **A** | nein — BR-Software lebt vom DSGVO-Kontext des AG; standalone-SaaS (BRbase & Co.) ist US/EU-Cloud-abhängig, genau unser Gegensatz | harte Deps bei brtop müssen für Store entfernt werden (Option A kompatibel machen) |
| flz_organization | Config-only (AppConfig), V1-Provider | **A** | nein — ist Definitionsschicht für NC-Instanzen | — |
| flz_permission_matrix | 8 Tabellen, scannt NC-interne Rechte | **A** | grundsätzlich ja (GRC ist plattformübergreifend), aber Kernwert ist NC-spezifische Auslesung (Gruppen, App-Gruppen, Shares) | C langfristig denkbar |
| flz_data_protection | 5 Tabellen, aggregiert Provider anderer Apps | **A** (ADR 0002: standalone-**App** innerhalb NC) | nein — ohne NC-Provider-Ökosystem leer | ADR 0002 hat Standalone-App bewusst gewählt, nicht Standalone-Produkt |
| orgsuite, flz_shared | Navigation/Bibliothek | **A** | nein — per Definition Infrastruktur | — |
| Piloten (flz_dpa, flz_prognose, flz_berichte) | kaum Code | **A** | später prüfbar | — |

## Strategische Einordnung

- **openDesk:** openDesk v1.19.1 (06.10.2026) basiert auf Nextcloud 33.0.9; 8.475 produktive Lizenzen in der Bundesverwaltung, ~200.000 bundesweit abonniert, Partnerprogramm seit 23.09.2026 `[FACT]`. Unser Supportbereich NC 33–35 deckt openDesk ab → **openDesk ist ein Vertriebskanal für Option A, kein Argument für Standalone**. Risiko: openDesk/Nextcloud könnten native Funktionen ausbauen, die unsere Apps adressieren (Kalender, Aufgaben, Forms, Umfragen) — die Domänenlogik (BR-Prozess, Wunschdienstplan, Konflikt-Events, Privacy-Provider) ist davon nicht bedroht `[EIGENE-ANNAHME]`.
- **App-Store-Regeln:** Publikation gratis, AGPL-Pflicht, Zertifikat Pflicht, keine App-App-Abhängigkeiten, un angekündigte Audits `[FACT]`. Option B/C würden den Store-Vertrieb aufgeben — bei 0 € Marge pro Store-Installation ist das kein Erlösverlust, aber ein Reichweitenverlust `[EIGENE-ANNAHME]`.
- **Plattformunabhängigkeit als Verkaufsargument:** EU Data Act (Switching ab 12.09.2027) und DSGVO Art. 20 erhöhen den Wert von **Export/Portabilität** — nicht von Standalone-Neuentwicklung. Empfehlung: in Exporte investieren (ICS/CSV/PDF, maschinenlesbare APIs), nicht in Adapter.
- **Wann C/E neu bewerten:** wenn (a) ein klarer Nicht-NC-Markt mit Budget für ein Produkt nachweisbar ist (z. B. ATS für Pflege-Träger ohne NC), (b) die V1-Verträge sich als stabile Seams bewährt haben, (c) Ressourcen für Doppelpflege vorhanden sind. Heute: nein `[EMPFEHLUNG]`.
- **Vorbereitung für spätere Portierung (kostengünstig, jetzt machbar):** Domänenlogik in Services/Repositories halten (ist bereits so), keine direkten NC-Aufrufe in der Fachlogik (weitgehend erfüllt), Exporte maschinenlesbar halten, V1-Verträge versioniert dokumentieren (erfüllt). `[FACT aus Inventaren + EMPFEHLUNG]`

## Änderungshistorie

- 2026-12-06: Erstfassung.
