# Änderungsbericht 2026-12-11

Dokumentiert Entscheidungen und Umsetzungen vom 11. Dezember 2026.

## P5 DP-08: fachliche Betroffenenrechte-PDRs entschieden und aufgelöst (12 PRs, alle gemerged)

Simon hat am 11.12.2026 die verbleibenden fachlichen PDRs gruppenweise entschieden:

- **restriction (19 blocking):** einheitlicher Hold-Text — aktive Sperre (Hold)
  blockiert die Löschung und beschränkt die Nutzung auf den Sperrzweck; nur die
  autorisierte Datenschutzrolle setzt/hebt Sperren (konsistent zum bereits
  freigegebenen ADR-0004-/Retention-V2-Text).
- **erasure_or_anonymization (11 blocking + 1 non-blocking):** Standardwortlaut
  „Löschung nach Retention-Policy mit vorheriger Hold-Prüfung und Audit-Nachweis“.
- **international_transfers (7):** Deklaration „appseitig keine
  Drittlandübermittlung; externe Kanäle (E-Mail/IMAP/CalDAV) kundenlokal per AVV“.
- **article_15 (2, brtop):** strukturierte Felder, keine Freitext-Volltextsuche über
  Fremdinhalte (Drittpersonenschutz).
- **rectification (1, flz_permission_matrix Audit):** append-only analog ADR 0004.
- **nicht einschlägig (8 non-blocking):** kein Personenbezug (flz_organization
  holiday_calendar_cache, orgsuite suite_administration), kein Sperrgrund
  vorgesehen (flz_akut, flz_kapazitaet), Korrektur durch erneutes Speichern /
  Trennen (flzcalendar Präferenzen und externe Verbindungen).
- **bewusst offen bleiben (7 blocking, fachliche Kundenentscheidung):**
  recipients (4: brstunden payroll_pdf, brtop meeting_agenda / invitation_snapshot /
  document_generation) und retention (3: brtop council_legislature,
  flz_data_protection retention_execution_profile_configuration, flzbqplanung
  bq_run) bleiben `PRIVACY-DECISION-REQUIRED`.

**PRs (alle CI grün, gemerged):** brstunden #17, brtop #20, flz_akut #9,
flz_kapazitaet #9, flz_organization #8, flz_permission_matrix #18, flzbqplanung
#14, flzcalendar #41, flzplaner #25, flzrecruitment #23, flzurlaub #36, orgsuite
#26. Je App nur `resources/privacy-processing.json` geändert (minimaler Diff, eine
Zeile pro Auflösung).

**PDR-Bilanz workspace-weit: 146 → 99 Marker.** Verbleibend: 92 kundenlokale
(legal_basis 39, backup.relevance 47, business_owner 6) + 4 recipients + 3 retention.
`tests/check-privacy-architecture-contract.sh` exit 0; PHP-Tests aller 12 Apps lokal
grün; `scripts/check-full` exit 0. Feature-Branches nach Merge lokal und remote
gelöscht, 0 offene PRs.

## P5 DP-08, zweiter Teil: letzte 7 fachliche PDRs entschieden (4 PRs, alle gemerged auf main)

Simon hat am 11.12.2026 auch die verbleibenden blocking-PDRs entschieden:

- **recipients (4):** brstunden `payroll_pdf_generation` — PDF nur an betroffene
  Person / fachlich berechtigte BR-Rollen zum Download, nachgelagerte Weitergabe
  kundenlokal; brtop ×3 (meeting_agenda, invitation_snapshot, document_generation)
  — nur serverseitig berechtigte BR-Gremienrollen im geprüften App-Scope,
  Dokument-Shares nur per expliziter Nutzeraktion, externe Kanäle per AVV.
- **retention (3):** brtop `council_legislature_and_roster_management` — Ende der
  Amtsperiode + drei volle Kalenderjahre (analog Protokoll-Policy); flz_data_protection
  `retention_execution_profile_configuration` — P24M nach Supersession;
  flzbqplanung `bq_run_curriculum_and_schedule_management` — P3Y nach
  Durchlaufabschluss; jeweils delete mit Hold-Prüfung und Audit.

**PRs:** brstunden #18, brtop #21, flzbqplanung #15 (jeweils base main), flz_data_protection
#14 (base main; PR #13 war versehentlich auf den Repo-Default `flz-full-rebrand`
gegangen und wurde dort belassen — nur #14 bringt den Change nach main). Contract-Test
`ProcessingMetadataProviderContractTest` in flz_data_protection auf die neue
Profilrevisions-Policy aktualisiert. Alle CI grün, Branches gelöscht.

**PDR-Bilanz: 99 → 92 Marker, davon 0 fachliche.** Verbleibend sind ausschließlich
kundenlokale PDRs (legal_basis 39, backup.relevance 47, business_owner 6), die laut
DP-08-Gate sichtbar bleiben. `check-privacy-architecture-contract.sh` exit 0,
`scripts/check-full` exit 0, 0 offene PRs.

## Repo-Governance: Default-Branch von nextcloud-flz-data-protection korrigiert

Am 11.12.2026 wurde festgestellt, dass `Filzmann/nextcloud-flz-data-protection` als
Default-Branch `flz-full-rebrand` hatte (PR #13 ging dadurch versehentlich dorthin).
Simon hat die Korrektur freigegeben: Default-Branch ist jetzt `main` (verifiziert via
API). `flz-full-rebrand` bleibt als Branch erhalten (5 Commits: 4 Harness-/Staging-
Automation + Merge von PR #13). Alle übrigen 21 Workspace-Repos haben bereits
Default `main` (geprüft). **Offener Befund:** `main` in diesem Repo ist derzeit
nicht branch-geschützt (API 404 auf `/branches/main/protection`) — im Gegensatz zum
Workspace-Standard „main protected, PR + grüne CI“. Separat zu entscheiden.

Store-Uploads/Releases bleiben weiter zurückgehalten (Workflow-Hinweis 09.12.2026).
