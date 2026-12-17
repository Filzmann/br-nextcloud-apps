# Markt-, Wettbewerbs- und Strategieanalyse des BR-/FLZ-Nextcloud-Portfolios

- **Analysestand:** 2026-12-06 (UTC); alle externen Quellen an diesem Tag abgerufen (siehe `quellenverzeichnis.md`).
- **Repo-Stände:** lokale Checkouts vom 2026-12-05/06 (Commit-IDs in `data/produktinventar.csv`, Spalte `repo_commit`). Zum Analysezeitpunkt dirty (uncommitted): `brsprechstundenbuch` (11 Dateien, Rebrand 0.2.1), `flz_akut` (25 Dateien), `flz_permission_matrix` (33 Dateien) — Umfangs-/LOC-Zahlen dieser drei sind Stand HEAD (siehe `arbeitsbaum`-Spalte).
- **Scope:** alle 18 App-Repositories + `flz_shared` (Bibliothek) + `flz-full-suite` (Delivery-Doku) gemäß `config/workspace-repositories.tsv`. Reiner Analyseauftrag — dieser Ordner enthält ausschließlich Analyseartefakte; es wurde kein Anwendungscode, keine Roadmap und keine Architekturentscheidung verändert.
- **Vertraulichkeit:** Externe Recherchen enthielten keine internen Projekt-, Repo- oder App-Namen; Suchanfragen waren kategoriesprachlich (geprüft von den Recherche-Agenten per grep).

## Evidenzgrade (verbindlich für alle Dateien in diesem Ordner)

| Markierung | Bedeutung |
| --- | --- |
| `[FACT]` | Belegte Tatsache mit Quelle (URL + Abrufdatum) oder Datei:Zeile im lokalen Repo |
| `[HERSTELLERANGABE]` | Vom Hersteller/Anbieter selbst publiziert, nicht unabhängig geprüft |
| `[FREMD-SCHAETZUNG]` | Marktforschungs-/Presse-Schätzung, als solche gekennzeichnet |
| `[EIGENE-ANNAHME]` | Eigene, begründete Annahme/Schätzung des Analysten (Rechenweg offengelegt) |
| `[UNBEKANNT]` | Nicht dokumentiert — wird nie als „fehlt" behauptet |
| `[EMPFEHLUNG]` | Abgeleitete Empfehlung, keine Tatsache |

## Management Summary

**Was wir haben (belegt aus Quellcode/Doku/Tests, Stand 2026-12-06):** 18 Apps, davon **4 Production im offiziellen Nextcloud App Store** (`flzrooms` 0.13.4, `flzcalendar` 0.15.5, `flzurlaub` 0.8.2 seit 2026-11-30 lt. ADR 0005; `brsprechstundenbuch` v0.1.0/v0.2.0 seit 04./06.12.2026 lt. CHANGELOG + apps.nextcloud.com). Dazu 7 Store-Kandidaten mit laut Doku gebauten, aber nicht hochgeladenen Store-Paketen (`brstunden`, `flz_organization`, `flz_permission_matrix`, `flzrecruitment`, `flzbqplanung`, `flz_akut`, `flz_kapazitaet` — Zertifikats-PRs offen; die `dist/`-Artefakte selbst sind in den Checkouts nicht vorhanden, Nachweis nur in docs/store-readiness.md/Change-Reports), 2 rc (`flzplaner` 0.7.0-rc.3, `orgsuite` 0.4.0-rc.1), 1 Prototyp mit harten App-Abhängigkeiten (`brtop`, store-inkompatibel), 3 reine Pilot-Scaffolds (`flz_dpa`, `flz_prognose`, `flz_berichte` — `flz_dpa` hat zusätzlich einen Kandidaten laut Doku) und die Governance-/Plattform-Schicht (`flz_organization`, `flz_permission_matrix`, `flz_data_protection`, `orgsuite`, `flz_shared`).

**Zentrale Markterkenntnisse (Recherche, Quellen in `recherche/`):**

1. **Die stärkste Konkurrenz ist nicht SaaS, sondern die bereits bezahlte Plattform** — M365 (Shifts/Places/Bookings inkl. Lizenz, Preiserhöhung 1.7.2026), Exchange-Raumpostfächer, Google-Ressourcen, plus Excel/Word/Outlook als Status quo (besondere bei BR-Apps belegt mit Rechtsrisiken). Im Nextcloud-Store selbst sind die Domänen Urlaub/Raum/Schicht nur mit Nischen-Apps vertreten (0 Bewertungen, Beta/deprecated) `[FACT]` — eine echte Lücke.
2. **Unser belastbares Differenzierungsmerkmal ist Datenhoheit/On-Prem ohne AVV mit US-Cloud** — DSGVO ist Top-Kaufkriterium (Bitkom 2026: 88 % sehen DSGVO als Erschwernis, 60 % stoppten Cloud-Pläne; 53 % bevorzugen deutsche Anbieter), und das BAG hat Beschäftigtendaten auf US-Servern für unzulässig erklärt. Genau hier sitzen wir mit Nextcloud-On-Prem. Gegen SaaS mit EU-Hosting (deskbird, Flexopus, Recruitee) ist das der relevante Vorteil; gegen "gratis im Abo" gewinnen wir nur dort, wo Souveränität gekauft wird (Behörden, Betriebsräte, Pflege mit DSGVO-Sensibilität).
3. **BR-Software ist eine junge, fragmentierte Nische** ohne amtliches Marktvolumen: nur **7 % der Betriebe haben einen BR** (~250 Tsd. Betriebe; vertreten: 43 % der Beschäftigten 2023 bzw. 44 % lt. Destatis-Angabe 2025 — Jahresmix in den Quellen, siehe quellen.csv Q001/Q490) `[FACT]`; >10 deutschsprachige Spezialanbieter (BRbase 25–40 €/BR-Mitglied/Monat, humbee 49,70 €/User/Monat, Sitzungsprofi 18,90 €/Monat …) plus **kostenlose** Gewerkschafts-Tools (ifb Betriebsrat360). Produktlücken am Markt: dedizierte **BR-Sprechstunden-Dokumentation** und **BR-Stundenerfassung** `[FACT aus Marktscan]` — genau unsere beiden Nischen.
4. **Größte adressierbare Segmente:** HR-Software DE ca. 1,2–1,8 Mrd €/Jahr `[EIGENE-ANNAHME aus FACTs]`; WFM/Schichtplanung global ~9,8–10,6 Mrd $ 2026 `[FREMD-SCHAETZUNG]`; Pflege-Segment DE: 32.054 Einrichtungen, 1,26 Mio Beschäftigte `[FACT]` → SAM 60–150 Mio €/Jahr `[EIGENE-ANNAHME]`; ATS global ~3,5–4,8 Mrd $ 2026, SAM DE geschätzt 150–350 Mio €/Jahr `[EIGENE-ANNAHME]`; DSGVO-Tooling/IAM/GRC global zweistellige Mrd.-Bereiche, aber KMU-Kernmodule nur 2.000–12.000 €/Jahr `[FREMD-SCHAETZUNG]`.
5. **Ökonomik der Plattform:** Nextcloud App Store ist **gratis** (keine Provision, AGPL-Pflicht, Zertifikat Pflicht) `[FACT]`; Managed Nextcloud in DE ab ~2,69–6 €/Monat pauschal (Hetzner Storage Share 5,11 €/Monat inkl. MwSt., unbegrenzte Nutzer) `[HERSTELLERANGABE/Preislisten]` vs. Nextcloud Enterprise 53–205 €/Nutzer/Jahr `[FACT nextcloud.com]` und M365 7–58 €/Nutzer/Monat `[FACT]`. Monetarisierung unserer AGPL-Apps läuft daher **ausschließlich über Support/Installation/Hosting-Partnerschaften**, nicht über Lizenzverkauf oder Store-Provision.

**Top-Empfehlungen (Details in `roadmap-empfehlungen.md`, SWOT in `swot-strategie.md`):**

1. **Sofort vermarkten (Store-Production, reif):** `flzurlaub`, `flzcalendar`, `flzrooms` + `brsprechstundenbuch` — Positionierung „DSGVO-souveräne On-Prem-Alternative zu Shifts/Places/Excel"; Lücken schließen: Export/Portabilität bei `flzurlaub`/`flzrooms` (Art. 20 DSGVO / EU Data Act ab 12.09.2027 wird Portabilität zum Wechselargument), `flzrooms` RiskScope konfigurieren.
2. **Nächste Store-Releases (Kandidaten sind gebaut):** `flzrecruitment` (reifstes Repo, 10,3 Tsd. LOC, Zertifikats-PR #1552), `brstunden` (Nischenlücke, PR #1544), dann `flzplaner` als Suite-Teil. Store-Releases erzeugen Production-Pflichten (ADR 0005) — bewusst und früh kommunizieren.
3. **Suite-first statt Einzel-Apps:** Der Mehrwert entsteht durch das Zusammenspiel (flzurlaub als zentrale Abwesenheitsquelle, flzcalendar↔flzplaner Konflikt-Events, flz_akut←flzplaner/flz_kapazitaet, Governance-Trio organization+permission_matrix+data_protection als Compliance-Schicht). `orgsuite` und `flz_shared` nie als Einzelprodukt vermarkten.
4. **Zurückstellen:** `flzbqplanung` (Privacy-Gates offen, nicht releasefähig lt. PRIVACY.md, nicht in Bundles), Piloten `flz_dpa`/`flz_prognose`/`flz_berichte` (nur Scaffolds), `brtop` als Store-Einzelprodukt (harte Deps) — brtop nur als Suite-Bestandteil nach Umbau auf optionale Deps.
5. **Nextcloud-exklusiv bleiben** für alle Fachapps (Portierbarkeit ist gering: OCP-APIs, eigene Tabellen, NC 33–35 — siehe `nextcloud-vs-standalone.md`); eine spätere Entkopplung ist nur über die öffentlichen V1-Verträge vorbereitet, nicht über einen portablen Kern.
6. **Vor Vermarktung klären ( juridique/organisatorische Gates):** Rechtsgrundlagen bei mehreren Apps noch `PRIVACY-DECISION-REQUIRED`; AVV/Datenschutzhinweise für Hosting-Partner; Haftung für Beschlussdokumente (brtop) und DSGVO-Auskunft (flz_data_protection); AI-Act-Abgrenzung (KI-Screening/Transkription bewusst ausgeschlossen — Hochrisiko Anhang III Nr. 4).

## Struktur dieses Ordners

| Pfad | Inhalt |
| --- | --- |
| `README.md` | Dieses Management Summary + Methodik |
| `produktinventar.md` + `data/produktinventar.csv` | Alle 20 Komponenten mit Status (implementiert/getestet/freigegeben/geplant/unbekannt), Repo-Ständen, Umfang |
| inventar/*.md | Quellcode-basierte Detailinventare je App (von Subagenten, mit Datei:Zeile-Nachweisen) |
| recherche/*.md | Wettbewerbs- und Marktrecherche mit Quellenverzeichnissen (6 Dossiers + NC-Store-Rohdaten) |
| `wettbewerberverzeichnis` | siehe `data/wettbewerber.csv` (Konsolidation durch `quellen`-Agent) |
| produkte/*.md + data/funktionsvergleich-*.csv | Einzelanalyse je Produkt mit Funktionsvergleichsmatrix vs. Wettbewerber |
| `marktgroessen-preise.md` + `data/marktgroessen.csv` | TAM/SAM/SOM je Segment, Preisvergleich, Geschäftsmodell-Optionen |
| `nextcloud-vs-standalone.md` + `data/nextcloud-vs-standalone.csv` | Strategie-Entscheidungsmatrix je App auf Basis der Codebasis |
| `swot-strategie.md` + `data/swot.csv` | SWOT je Produkt und Portfolio, Bewertungsmatrix |
| `roadmap-empfehlungen.md` | Priorisierte Handlungsempfehlungen, Roadmap, offene Gates |
| `entwicklungsphilosophie.md` | Kritische Prüfung unserer Entwicklungsprinzipien auf Wettbewerbsrelevanz |
| `quellenverzeichnis.md` + `data/quellen.csv` | Konsolidiertes, dedupliziertes Quellenverzeichnis (Abrufdatum 2026-12-06) |
| `review-2026-12-06.md` | Unabhängiges kritisches Gegenreview (nachgelagert) |

## Methodik und Aktualisierung

- **Eigenes Portfolio:** Inventarisierung durch Lesen von `AGENTS.md`/README/ROADMAP/CHANGELOG/appinfo/info.xml/`routes.php`/lib//`tests/`/`docs/` jedes Repos plus `git log -1`/`git status`; Statusunterscheidung implementiert (Code+Test) / freigegeben (Store lt. ADR 0005 + CHANGELOG + apps.nextcloud.com) / geplant (ROADMAP) / unbekannt. Ausgeführt von vier Subagenten (inv-br, inv-planung, inv-operativ, inv-plattform); Ergebnisse in `inventar/`.
- **Wettbewerber & Markt:** Webrecherche über offizielle Quellen (Hersteller, Preislisten, apps.nextcloud.com-API, Destatis/Bitkom/BSI/BA/EU, Fachmedien, Vergleichsportale) durch fünf Subagenten (res-br, res-planung, res-governance, res-oekosystem, res-markt); Ergebnisse in `recherche/`.
- **Verifikation einzelner Store-Status:** `apps.nextcloud.com` (Store-Seiten für `flzrooms`, `flzurlaub`, `brsprechstundenbuch` per Websuche bestätigt, 2026-12-06).
- **Aktualisierung:** Dieses Verzeichnis ist die zentrale, dauerhaft aktualisierbare Marktanalyse. Bei jeder Aktualisierung: Abrufdatum in `data/quellen.csv` erneuern, Repo-Stände (Commits) in `data/produktinventar.csv` erneuern, Store-Status gegen apps.nextcloud.com und ADR 0005 prüfen, Evidenzgrade beibehalten, Änderungen im Abschnitt „Änderungshistorie" je Datei vermerken. Neue Wettbewerber in `data/wettbewerber.csv` mit qid-Quellen; nie nicht-dokumentierte Funktionen als fehlend markieren. App-relative Pfad-Referenzen in Backticks repo-qualifizieren (z. B. `flzurlaub/docs/architecture.md`), damit `scripts/check-document-references` grün bleibt.
- **Roadmap-Aktionen:** Die abgeleiteten Aktionen liegen als `MKT-<APP>-NN`-Einträge in den `ROADMAP.md` aller 18 App-Repos (Sonderlauf 2026-12-06, siehe `roadmap-empfehlungen.md` „Umsetzungsstand“).
- **Grenzen:** Marktgrößen amtlich nicht ausgewiesen → TAM/SAM/SOM sind wo nötig `[EIGENE-ANNAHME]` mit Rechenweg. App-Store-Downloads sind nicht öffentlich (API liefert keine Download-Zahlen) → Reichweite im Store `[UNBEKANNT]`. Zwei abweichende App-Anzahlen im Store (740 vs. 1.050 Datensätze je nach Abruf/Kanal) sind als Diskrepanz vermerkt, nicht aufgelöst. Zeilenbezüge in inventar/*.md wurden stichprobenweise gegen die Repos verifiziert; einzelne Zähl-/Zeilenabweichungen (±1–3) sind im Review (`review-2026-12-06.md`, F-12/F-13) dokumentiert.

## Review-Korrekturen (2026-12-06, nach CRITICAL_REVIEW)

Behoben: F-1 (dirty-Trees flz_akut/flz_permission_matrix in README + CSV + Inventaren), F-2 (Kandidaten-/rc-Zählung), F-4 (quellenverzeichnis.md aus `data/quellen.csv` neu generiert, qids eindeutig), F-9 (flz-full-suite repo_datum 2026-12-04), F-11a/b/c (CSV-Zeilen repariert; alle 10 CSVs parsen spaltenkonsistent). Angepasst: F-5 (740-vs-1.050-Hinweis auch in `recherche/nextcloud-oekosystem-openDesk.md`), F-6 (M365-Preise konsistent in € lt. Q441/Q442), F-7 (Jahrgänge bei 43/44 %), F-10 (LOC reproduzierbar: 76.485 LOC PHP in lib/, 30.814 LOC JS ohne vendor, 612 *Test.php in 1.099 Dateien unter `tests/`), F-8 (dist-Artefakte als „laut Doku, nicht im Checkout" markiert). Offen documented: F-3 (lokale Zitier-IDs in recherche/produkte beziehen sich auf das jeweilige Datei-eigene Quellenverzeichnis; kanonisch ist `data/quellen.csv` mit `source_datei`-Spalte), F-12/F-13/F-14 (kleine Zähl-/Zeilenabweichungen, siehe Review). Details: `review-2026-12-06.md`.
