# Änderungsbericht 2026-12-03

Dokumentiert Entscheidungen und Umsetzungen vom 3. Dezember 2026.

## Learning Candidate „pdf.js wird von zwei Apps gebündelt" (freigegeben und umgesetzt)

**Auslöser:** Nach dem BR-Stunden-Feature „eigenes PDF-Formular mit markierten
Zahlenfeldern" (Commit `eeff596` in `brstunden`) liegt `pdfjs-dist@6.2.108`
app-lokal gebündelt in zwei Repositories vor: `flzrecruitment/js/vendor/pdfjs`
(bestehend) und `brstunden/js/vendor/pdfjs` (neu). Beide Kopien sind byte-identisch
(Baumhash `1cc5509c014455bf3888eeb413f44e99d2b7a724d0cce8c852b4758e7229a56b`,
202 Dateien).

**Klassifikation nach `classify-shared-code` / ADR 0001:** Kategorie A — gebündelte,
zentral versionierte Build-Abhängigkeit. Belegt: zwei reale Consumer
(`flzrecruitment/js/modules/pdf-lightbox.js`, `brstunden/js/admin-form.js`) mit
identischer Semantik (PDF.js 6.2.108 als ES-Modul im Browser, kein globaler Name,
keine Laufzeitabhängigkeit zwischen Apps) und demselben Änderungsgrund (Pin,
Lizenzinventar, Sicherheitsupdates von pdf.js). Keine Kategorie B (kein geteilter
Zustand, keine Administration, kein Job), nicht Kategorie C (zwei semantisch gleiche
Verwendungen liegen vor).

**Entscheidung (Simon, 2026-12-03):** Freigabe zur Umsetzung als zentrale Quelle in
`flz_shared`.

**Umsetzung:**
- `flz_shared/packages/pdfjs`: zentrale gepinnte Quelle — `dist/` (kuratierte
  Browser-Teilmenge, 202 Dateien), `dist-manifest.json` (PURL, Baumhash, Dateizahl,
  Lizenz), `package.json`/`package-lock.json` (exakter Pin `pdfjs-dist@6.2.108` mit
  sha512-Integrität des npm-Tarballs).
- `flz_shared/scripts/build-app-bundle.php`: neue Komponente `--component=pdfjs`.
  Der Build verifiziert die Quelle gegen das Manifest, kopiert byte-identisch in das
  app-lokale Ziel (`js/vendor/pdfjs`), verweigert bestehende Ziele und benötigt weder
  App-Namespace noch Composer (statische Assets, ES-Modul ohne Global).
- `flz_shared/tests/run.php`: Red-Green-Nachweis — der Build ohne die neue Komponente
  schlägt fehl, danach deterministischer Doppel-Build, bytegleiche Ausgabe, gepinnte
  Dateizahl und Baumhash, Entry-Points, Ablehnung bestehender Ziele.
- Parent `tests/check-security-scanners.sh`: Der Scanner-Scope erzwingt neu pro PURL
  identische `tree_sha256` über alle App-Inventare hinweg — die beiden pdf.js-Bundles
  bleiben also nachweislich derselbe gepinnte Build.
- Consumer (`brstunden`, `flzrecruitment`): keine Codeänderung nötig; die bestehenden
  app-lokalen Bundles sind byte-identisch zum zentralen Build (per `diff -r` gegen
  den gebauten Output verifiziert) und bleiben über die bestehenden
  `PdfJsAssetContractTest`- und CycloneDX-Verträge gepinnt. Dok-Hinweis auf die
  zentrale Quelle in beiden `docs/architecture.md`.
- App-seitige Wahrheit bleibt das jeweilige CycloneDX-Inventar; der Build schreibt
  keine zweite Lock-Datei in das Bundle.

**Auswirkungen:** Ein pdf.js-Update erfordert weiterhin ein neues Release jeder
betroffenen App (ADR 0001 Kategorie A), aber nur noch eine zentrale Versionsanhebung
in `flz_shared/packages/pdfjs` plus Rebuild der Consumer-Bundles. Installation,
Update, Deinstallation und Releasearchive der Apps ändern sich nicht; die Apps laden
weiterhin keine Workspace-Pfade zur Laufzeit.

**Offen:** Keine. Der Candidate war nicht in `docs/learning-candidates.md` eingetragen
(erst im Abschlussbericht erhoben), daher entfällt das Entfernen; dieser Bericht
dokumentiert die Entscheidung.
