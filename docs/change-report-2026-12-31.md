# Änderungsbericht 2026-12-31 (Store-Release-Kandidaten 5 Apps)

Dokumentiert Freigabe und Release-Vorbereitung vom 31. Dezember 2026.

## Freigabe Store-Release (Simon, 2026-12-31)

Simon hat die Freigabe für den Store-Upload der fünf Kandidaten erteilt
("damit sollte die freigabe klar sein", Referenz-SHA `3f2d05cca07889294e5c6723588258a174613b01` —
in keinem Filzmann-Repo auflösbar, die Chat-Freigabe gilt als maßgeblich).
Umfang: brsprechstundenbuch 0.2.4, brstunden 0.5.3, flz_organization 0.1.12,
flzcalendar 0.15.8, flzrooms 0.13.8. **brtop bleibt ohne Store-Release**
(nur RCs, ausdrückliche Entscheidung Simon).

## Kandidaten (gebaut aus jeweiligem `origin/main`, unsigned — Signatur erfolgt serverseitig durch den Store)

| App | Version | Commit | SHA-256 des tar.gz |
|---|---|---|---|
| brsprechstundenbuch | 0.2.4 | `2f991bd` | `2b4a09d21130f6885e5bbb29d8a6b19002cb362d2f0bccc42db9a4da0d46aada` |
| brstunden | 0.5.3 | `545695e` | `8650713b0ffeddff66b6ded0a1f266e8fe9da351c4ed6b885a81a0b1175eba23` |
| flz_organization | 0.1.12 | `9f9e3e5` | `feeef29a454b110c54bd88bc99d3bbd4c3a58abc0afe3b688066152f454f53ab` |
| flzcalendar | 0.15.8 | `103b992` | `c83d82e4c57eecaa874d6f857f323080380a3e44a0bbec31683cc884089ff6cf` |
| flzrooms | 0.13.8 | `b2f50ac` | `a6f6caac8f366a2fe43c52742448c1987b7b1976eecd247dc0ebbd17e2e73fe6` |

Archive + Evidence: `dist/<app>-store-<version>.tar.gz` und
`dist/<app>-store-<version>.evidence.json` (git-ignored).

## Gates (alle grün)

- `scripts/check-app-store-review` lokal (DDEV-Container, gepinnte frische
  NC 35.0.4, SQLite): **5/5 bestanden** — Secret-Scan, Archivvertrag,
  Handbuch inkl. HANDBUCH.pdf, saubere Aktivierung ohne WARN/ERROR im
  nextcloud.log, `occ app:check-code`, info.xml-Vertrag.
- `scripts/check-app-manuals`: 19/19 Apps vollständig.
- Kompatibilität: neuester offizieller NC-Major ist v35.0.0 (Tags
  nextcloud/server) — kein NC 36, daher kein neuer Major-Gate; `min 33 /
  max 35` bleibt, DDEV-Runtime NC 35.0.4.3.
- Bedienungsregression: Records in `docs/manual-acceptance.md` je App
  (flz_organization 0.1.12 mit ausdrücklichem Freigabevermerk Simon
  2026-12-31), PRs nextcloud-flz-organization#16,
  nextcloud-brsprechstundenbuch#32, nextcloud-brstunden#28,
  nextcloud-flzcalendar#50, nextcloud-flzrooms#52 gemerged; veraltete
  nextcloud-flzcalendar#49 als #51 (cherry-pick auf main) gemerged und
  geschlossen. Main-CI (Tests) in allen 5 Repos: success.

## Upload (menschliches Delivery-Ereignis, Simon)

Der Store-POST (`POST https://apps.nextcloud.com/api/v1/apps/releases` mit
Account-API-Token, das nicht im Workspace liegt) wird von Simon ausgeführt:

```bash
curl -s -o /dev/null -w '%{http_code}\n' \
  -u "<APP_ID>:<TOKEN>" \
  -F "download=@dist/<app>-store-<version>.tar.gz" \
  -F "signature=<SIGNATUR>" \
  https://apps.nextcloud.com/api/v1/apps/releases
```

Erwartetes Ergebnis je App: HTTP 201 (200 = Version bereits vorhanden,
400 = XSD-Verstoß — dann info.xml gegen Store-XSD prüfen). Danach Store-Seite
`https://apps.nextcloud.com/app/<app_id>` verifizieren.
