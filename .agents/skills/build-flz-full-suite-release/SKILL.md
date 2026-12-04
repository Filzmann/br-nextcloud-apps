---
name: build-flz-full-suite-release
description: Build or validate the Filzmann Full Suite and standalone FLZ-product release bundles with the repository's existing scripts. Use for explicit release-candidate, delivery-gate, installer, manifest, signing, or package requests; do not use for ordinary app development, production deployment, or publishing without explicit authorization.
---

# Build and validate Filzmann Full Suite releases

## Safety gates

1. Read Root `AGENTS.md`, `docs/workspace.md`, `flz-full-suite/AGENTS.md`, and the `AGENTS.md` of every included app.
   Read and apply
   `docs/architecture-decisions/0001-shared-code-runtime-and-app-store.md`.
2. Before a release candidate may be published or handed off as publishable, use the sibling skill `verify-nextcloud-future-compatibility` against the exact included commits. Require its green publication verdict, align every `info.xml` range and the suite ceiling, and rerun it when an upstream moving ref or candidate commit changed. An exploratory failure outside the declared range is acceptable only under that skill's limited-ceiling rule; a declared or explicitly targeted failure blocks the release.
3. Inspect status in Parent, `flz-full-suite`, `localbase`, `orgsuite`, `flzcalendar`, `flzplaner`, `flzurlaub`, `flzroom`, and `flzrecruitment`.
4. Stop on dirty included repositories unless the user explicitly accepts a non-release diagnostic build. Do not silently set `ALLOW_DIRTY=1` or `SKIP_TESTS=1`.
5. Stop the release workflow if the future-compatibility gate, any required fast test, or the applicable target-specific Delivery Gate is red or unverified. A diagnostic build may expose a failure but must not be described or handed off as a release.
6. Building local artifacts is not authorization to sign, publish, deploy, enable apps, upgrade Nextcloud, or contact a production/staging system.
7. Signing requires explicit authorization and user-provided `SIGNING_KEY_DIR`/`NEXTCLOUD_ROOT`; never inspect or expose private key contents.

## Workflow

1. For a release candidate intended for publication, complete `verify-nextcloud-future-compatibility` first and apply its approved metadata and release-contract updates. A diagnostic build may skip this only when it is explicitly labelled non-publishable.
2. Select and name the delivery target before running a gate:
   - **Private Filzmann Full Suite/product delivery:** run
     `scripts/check-flz-full-suite-delivery`, then for an explicitly requested build
     choose a unique `RELEASE_LABEL` and run
     `scripts/build-flz-full-suite-release.sh`. This is the existing multi-app path.
   - **Official App-Store single-app candidate:** work from the named app
     repository, read its local instructions, and require its documented
     reproducible production-build command and app-local Store gate.
     Do not run or cite the Filzmann Full Suite builder or Delivery Gate as proof for this artifact.
     The Parent currently has no generic App-Store builder. If the app has no
     truthful build/gate that produces and tests exactly one app-root archive,
     stop and report that no publishable Store candidate can be produced.
3. For the private Filzmann Full Suite path, the clean Delivery Gate runs the strict
   tracked `scripts/check-fast` path exactly once, so do not prepend a duplicate
   fast run. `scripts/check-full` is deliberately not a release verdict.
4. For either authorized build path, keep generated archives under ignored
   build output; do not stage them in Git.
5. A successful build never removes older release candidates automatically.
   If the user separately authorizes cleanup, first run
   `scripts/prune-flz-full-suite-release-candidates.sh --dist-root <path> --keep-label <label>`
   without `--execute` and review every printed target. Repeat the identical
   command with `--execute` only after that preview is accepted. Cleanup is
   limited to validated local `nc<major>-rcN` artifacts from the selected
   major series, preserves the named RC and
   all final releases, and is not recoverable except from another copy or by
   rebuilding the exact source commits.
6. For the private Filzmann Full Suite path, validate the generated `manifest.tsv`,
   `SHA256SUMS`, outer `.sha256`, nested archive roots, mandatory documentation,
   and absence of `.git`, tests, `AGENTS.md`, symlinks, secrets, internal paths,
   and foreign products.
7. For an official App-Store candidate, validate the exact app-local output:
   one lower-case app root matching `appinfo/info.xml`, no second app root,
   required production files, no Root control/development/secret files, and
   the archive checks implemented by the named app's own Store gate. Do not
   infer a green Store verdict from private-suite manifests or checksums.
8. For every app, classify each dependency as Quellcode-Abhängigkeit,
   gebundelte Produktionsabhängigkeit, or externe Nextcloud-App-Laufzeitabhängigkeit.
   Verify that production dependencies were built, applicable Lock-Dateien
   are present and consistent, and required runtime
   files are contained below the app's single root. Reject a zweite App-Wurzel
   inside an App-Store archive.
9. Require an explicit review that documented runtime-app dependencies match
   the code, no direkten Zugriffe auf Datenbanktabellen anderer Apps or other
   private internals exist, Lizenzinformationen for bundled dependencies are
   complete, and the app passed a sauberen Installation with exactly its
   documented prerequisites. Static grep evidence alone is not a complete
   verdict for these review decisions.
10. The current private Filzmann Full Suite product bundles contain `localbase`,
   `orgsuite`, and exactly one requested FLZ Fachprodukt; the full suite contains
   all supported products. This multi-app delivery model is not an official
   single-app App-Store archive and must not be reported as one.
11. If authorized staging acceptance is in scope, use the real hosting configuration: domain CLI-PHP, configured app paths, PHP-FPM/domain user, and Static-Webserver user/group. Apply only minimal permission changes.
12. A staging installation passes only after `occ` status/app checks, migrations/jobs where relevant, static-server readability, public HTTPS 200 plus correct Content-Type for at least one CSS and JavaScript asset, visible UI, rollback, privacy, and fachliche acceptance checks.
13. Every included app ships its manual PDF per `docs/contracts/app-manual-v1.md`: run `scripts/check-app-manuals` before the release to get the per-app list of still-missing screenshots (synthetic demo data only); the builders and the delivery gate enforce completeness and embed `docs/manual/HANDBUCH.pdf` in each app archive plus `manuals/<app>-handbuch.pdf` in the suite release directory. Release machines need `pandoc` and `lualatex`.
14. Bedienungsregression gate ("Was funktioniert, darf bleiben", binding since 2026-12-04): for every included app with UI changes since its documented reference state, require the per-release impact analysis recorded in that app's `docs/manual-acceptance.md` (section "Bedienungsregression"): reference state (release/tag/commit and platform version, or a clearly marked development reference state), affected roles and core flows, and a per-flow result (bestanden / fehlgeschlagen / nicht geprüft / nicht betroffen, using the app's own status terms where they exist). Check core flows by stable semantic markers — required actions findable, labels and order comprehensible, navigation preserved, permission boundaries intact — and, for relevant changes, keyboard/focus, responsive view, error states, and domain defaults; extend the app's existing interaction/E2E, component, integration, and accessibility tests where useful, and use visual comparisons only with synthetic data after conscious review. An unjustified operational regression or a missing mandatory record blocks the regular release; for allowed changes the app manual, screenshots, and release notes (before / now / why / what to do) must be updated per version. Changes to shared UI components (flz_shared) additionally require the affected consumer list and a per-consumer check in each consuming app repository. Substantial planned changes to the learned workflow require Simon's explicit approval before regular implementation or publication.

## Reporting

List labels, artifact paths, manifest/checksum results, signing state, future-compatibility evidence and per-app/suite ceilings, executed tests, skipped DDEV/HTTP/access checks, repository cleanliness, per-app manual completeness (`scripts/check-app-manuals`, missing screenshots block the release), the Bedienungsregression impact analysis per affected app with its reference state and per-flow results, and any remaining production-release blockers. Never describe a release candidate as production-approved without Simon's explicit approval.
