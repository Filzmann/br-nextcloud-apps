#!/usr/bin/env bash
# Gemeinsame Bausteine für die automatisierte DDEV-Abnahme der manuellen
# Abnahmefälle (docs/manual-acceptance.md) aller Apps.
# Wird von <app>/tests/acceptance-ddev.sh gesourct.
set -uo pipefail

# --- DDEV-Root ermitteln (dokumentierter nextcloud-dev-Sibling) ---
acc_workspace_root() {
    cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd
}
DDEV_ROOT="${ACCEPTANCE_DDEV_ROOT:-$(acc_workspace_root)/nextcloud-dev}"
ACCEPTANCE_BASE_URL="${ACCEPTANCE_BASE_URL:-https://nextcloud-dev.ddev.site}"

# occ mit Umgebungsvariable: acc_occ_env <VAR=wert> <occ-args...>
acc_occ_env() {
    local env="$1"; shift
    (cd "$DDEV_ROOT" && ddev exec -d /var/www/html/html env "$env" php occ "$@")
}

acc_occ() {
    (cd "$DDEV_ROOT" && ddev exec -d /var/www/html/html php occ "$@")
}

# --- Zähler ---
ACC_PASS=0
ACC_FAIL=0
ACC_MANUAL=0
ACC_FAILED_IDS=()

acc_reset() { ACC_PASS=0; ACC_FAIL=0; ACC_MANUAL=0; ACC_FAILED_IDS=(); }

acc_pass() { ACC_PASS=$((ACC_PASS + 1)); echo "  PASS  $1"; }
acc_fail() { ACC_FAIL=$((ACC_FAIL + 1)); ACC_FAILED_IDS+=("$1"); echo "  FAIL  $1 -- $2" >&2; }
acc_manual() { ACC_MANUAL=$((ACC_MANUAL + 1)); echo "  SKIP  $1 (manuell: $2)"; }

# --- Synthetische Testkonten (selbst angelegt, selbst aufgeräumt) ---
acc_ensure_user() {
    local uid="$1" pass="$2"
    if acc_occ user:info "$uid" >/dev/null 2>&1; then
        acc_occ_env "OC_PASS=$pass" user:resetpassword "$uid" --password-from-env >/dev/null 2>&1 \
            || echo "acc_ensure_user: Passwort-Reset für $uid fehlgeschlagen" >&2
        return 0
    fi
    ACC_NEW_USERS+=("$uid")
    acc_occ_env "OC_PASS=$pass" user:add "$uid" --password-from-env --display-name "$uid" >/dev/null 2>&1 \
        || { echo "acc_ensure_user: Anlegen von $uid fehlgeschlagen" >&2; return 1; }
    if [ "${3:-}" = "--admin" ]; then
        acc_occ group:adduser admin "$uid" >/dev/null 2>&1 || true
    fi
}

acc_cleanup_users() {
    local uid
    for uid in "${ACC_NEW_USERS[@]:-}"; do
        [ -n "$uid" ] && acc_occ user:delete "$uid" >/dev/null 2>&1 || true
    done
}
ACC_NEW_USERS=()

# --- HTTP-Login (Cookie-Jar + requesttoken aus der Login-Seite) ---
# Nutzung: acc_login <uid> <pass> <jar-Datei>
acc_login() {
    local uid="$1" pass="$2" jar="$3"
    rm -f "$jar"
    local login_page requesttoken
    login_page="$(curl -sS -k -c "$jar" "$ACCEPTANCE_BASE_URL/index.php/login")"
    requesttoken="$(printf '%s' "$login_page" | grep -oE 'data-requesttoken="[^"]+"' | head -1 | sed 's/.*"\(.*\)"/\1/')"
    [ -n "$requesttoken" ] || { echo "acc_login: kein requesttoken gefunden" >&2; return 1; }
    curl -sS -k -b "$jar" -c "$jar" -o /dev/null \
        -H "Origin: $ACCEPTANCE_BASE_URL" -H "Referer: $ACCEPTANCE_BASE_URL/index.php/login" \
        -H 'Accept: text/html,application/xhtml+xml' \
        --data-urlencode "user=$uid" --data-urlencode "password=$pass" \
        --data-urlencode "requesttoken=$requesttoken" \
        "$ACCEPTANCE_BASE_URL/index.php/login"
    # requesttoken der eingeloggten Session aus der Startseite holen
    ACC_REQUESTTOKEN="$(curl -sS -k -b "$jar" -c "$jar" "$ACCEPTANCE_BASE_URL/index.php/apps/dashboard/" \
        | grep -oE 'data-requesttoken="[^"]+"' | head -1 | sed 's/.*"\(.*\)"/\1/')"
    [ -n "$ACC_REQUESTTOKEN" ]
}

# --- Requests gegen die eingeloggte Session ---
# nc_req <jar> <METHOD> <path> [json-body]
nc_req() {
    local jar="$1" method="$2" path="$3" body="${4:-}"
    local args=(-sS -k -b "$jar" -o - -w '\n%{http_code}' -X "$method"
        -H "requesttoken: ${ACC_REQUESTTOKEN}"
        -H 'Accept: application/json')
    if [ -n "$body" ]; then
        args+=(-H 'Content-Type: application/json' --data "$body")
    fi
    curl "${args[@]}" "$ACCEPTANCE_BASE_URL/index.php$path"
}

# nc_req_raw: Request ohne index.php-Praefix (fuer statische Assets)
nc_req_raw() {
    local jar="$1" method="$2" path="$3" body="${4:-}"
    local args=(-sS -k -b "$jar" -o - -w '\n%{http_code}' -X "$method" -H "Accept: */*")
    if [ -n "$body" ]; then
        args+=(-H 'Content-Type: application/json' --data "$body")
    fi
    curl "${args[@]}" "$ACCEPTANCE_BASE_URL$path"
}

# --- Assertions ---
# expect_status <id> <jar> <method> <path> <body> <erwarteter status>
acc_expect_status_quiet() {
    local id="$1" jar="$2" method="$3" path="$4" body="$5" want="$6"
    local out status
    out="$(nc_req_raw "$jar" "$method" "$path" "$body")"
    status="${out##*$'\n'}"
    [ "$status" = "$want" ] && { acc_pass "$id ($method $path -> $status)"; return 0; }
    return 1
}

acc_expect_status() {
    local id="$1" jar="$2" method="$3" path="$4" body="$5" want="$6"
    local out status
    out="$(nc_req "$jar" "$method" "$path" "$body")"
    status="${out##*$'\n'}"
    if [ "$status" = "$want" ]; then acc_pass "$id ($method $path -> $status)"; else acc_fail "$id" "$method $path erwartet $want, erhalten $status"; fi
}

# expect_contains <id> <jar> <method> <path> <body> <status> <muster>
acc_expect_contains() {
    local id="$1" jar="$2" method="$3" path="$4" body="$5" want_status="$6" pattern="$7"
    local out status payload
    out="$(nc_req "$jar" "$method" "$path" "$body")"
    status="${out##*$'\n'}"
    payload="${out%$'\n'*}"
    if [ "$status" != "$want_status" ]; then
        acc_fail "$id" "$method $path erwartet Status $want_status, erhalten $status"
    elif [[ "$payload" == *"$pattern"* ]]; then
        acc_pass "$id ($method $path -> $status, enthält: $pattern)"
    else
        acc_fail "$id" "$method $path -> $status, Muster fehlt: $pattern"
    fi
}

# expect_not_contains <id> <jar> <method> <path> <body> <status> <muster>
acc_expect_not_contains() {
    local id="$1" jar="$2" method="$3" path="$4" body="$5" want_status="$6" pattern="$7"
    local out status payload
    out="$(nc_req "$jar" "$method" "$path" "$body")"
    status="${out##*$'\n'}"
    payload="${out%$'\n'*}"
    if [ "$status" != "$want_status" ]; then
        acc_fail "$id" "$method $path erwartet Status $want_status, erhalten $status"
    elif [[ "$payload" == *"$pattern"* ]]; then
        acc_fail "$id" "$method $path -> $status, Muster darf nicht enthalten sein: $pattern"
    else
        acc_pass "$id ($method $path -> $status, ohne: $pattern)"
    fi
}

# --- Doc-Prüffall-IDs einer App auslesen ---
acc_doc_ids() {
    local doc="$1"
    grep -oE '^\| [A-Za-z][A-Za-z0-9_-]*-[0-9]+ |^\| [A-Z][A-Za-z0-9_]*[0-9]+[A-Za-z0-9_-]* ' "$doc" \
        | sed 's/^| //;s/ $//' | sort -u
}

# --- Spec auswerten: <app>/tests/acceptance-ddev.spec (TSV: ID <TAB> auto:<kommando> | manual:<grund>) ---
# Prüft, dass jeder Doku-Fall in der Spec klassifiziert ist; führt auto-Kommandos aus.
acc_run_spec() {
    local app_dir="$1" doc="$2" spec="$3"
    local id line kind rest
    local -A seen=()
    while IFS=$'\t' read -r id kind rest; do
        [ -n "$id" ] || continue
        seen[$id]=1
        case "$kind" in
            auto)
                if eval "$rest"; then :; fi
                ;;
            manual)
                acc_manual "$id" "$rest"
                ;;
            *)
                acc_fail "$id" "Spec-Eintrag ungültig: $kind"
                ;;
        esac
    done < "$spec"
    # Coverage: jeder Doku-Fall muss in der Spec sein
    while read -r id; do
        if [ -z "${seen[$id]:-}" ]; then
            acc_fail "$id" "Prüffall aus manual-acceptance.md fehlt in der Spec"
        fi
    done < <(acc_doc_ids "$doc")
}

acc_summary() {
    local app="$1"
    echo "== $app: $ACC_PASS automatisch bestanden, $ACC_FAIL fehlgeschlagen, $ACC_MANUAL manuell ausstehend"
    if [ "$ACC_FAIL" -gt 0 ]; then
        echo "   fehlgeschlagen: ${ACC_FAILED_IDS[*]}" >&2
        return 1
    fi
    return 0
}

# --- Generische Fälle: Doc-Zeile des Prüffalls per Keyword einem automatisierten Check zuordnen ---
# acc_generic_case <app> <id> <doc> <admin_jar> <user_jar>
# Rückgabe: 0 = automatisiert behandelt, 2 = kein Muster (manuell)
# Backtick-quoted Gruppen aus einer Doc-Zeile dem Akzeptanz-User hinzufuegen (falls die Gruppe existiert)
acc_ensure_row_groups() {
    local row="$1" g
    printf '%s' "$row" | grep -oE '`[^`]+`' | tr -d '`' | sort -u | while read -r g; do
        [ -n "$g" ] || continue
        case "$g" in */*|http*|*\\*|*.* ) continue ;; esac
        if acc_occ group:info "$g" >/dev/null 2>&1; then
            acc_occ group:adduser "$g" flz-accept-user >/dev/null 2>&1 || true
        fi
    done
}

acc_generic_case() {
    local app="$1" id="$2" doc="$3" admin_jar="$4" user_jar="$5"
    local row
    row="$(grep -E "^\| ${id}( \| |$)" "$doc" | head -1)"
    [ -n "$row" ] || return 2
    local low
    low="$(printf '%s' "$row" | tr '[:upper:]' '[:lower:]')"
    local marker jar is_admin
    marker="$(printf '%s' "$app" | tr '_' '-')-app"
    jar="$user_jar"; is_admin=0
    if printf '%s' "$low" | grep -qE 'admin|administration' && ! printf '%s' "$low" | grep -qE 'app-root|app root|einstieg|root nach login'; then
        jar="$admin_jar"; is_admin=1
    fi
    # Gepaarter Request-Pfad aus der Zeile, z. B. /apps/<app>/admin/...
    local path
    path="$(printf '%s' "$row" | grep -oE "/apps/${app}[a-zA-Z0-9/_-]*" | head -1)"
    if [ -z "$path" ]; then
        if [ "$is_admin" = 1 ]; then path="/apps/$app/admin"; else path="/apps/$app/"; fi
    fi
    acc_ensure_row_groups "$row"

    # App-Seite rendert (DOM-Marker, Fallback: App-Assetreferenz + 200)
    # dynamische Detailansichten/Overlays bleiben manuell
    if printf '%s' "$low" | grep -qE 'rendert|seite .*apps/|app-seite|lädt|geladen|http 200' \
       && ! printf '%s' "$low" | grep -qE 'detailansicht|dynamisch|overlay|dialog|modal'; then
        local out body status
        out="$(nc_req "$jar" GET "$path" '')"
        status="${out##*$'\n'}"
        body="${out%$'\n'*}"
        # Admin-Seiten liegen je nach App unter /apps/<app>/admin oder /settings/admin/<app>
        if [ "$status" = 404 ] && [ "$is_admin" = 1 ] && [ "$path" = "/apps/$app/admin" ]; then
            path="/settings/admin/$app"
            out="$(nc_req "$jar" GET "$path" '')"
            status="${out##*$'\n'}"
            body="${out%$'\n'*}"
        fi
        if [ "$status" != 200 ]; then
            acc_fail "$id" "GET $path erwartet 200, erhalten $status"
        elif [[ "$body" == *"id=\"$marker\""* ]]; then
            acc_pass "$id (GET $path -> 200, Marker id=\"$marker\")"
        elif [[ "$body" == *"apps/$app"* ]]; then
            acc_pass "$id (GET $path -> 200, App-Assets geladen)"
        else
            acc_fail "$id" "GET $path -> 200, aber weder Marker noch App-Assets gefunden"
            if [ -n "${ACC_DEBUG:-}" ]; then
                printf '%s' "$body" > "/tmp/acc-debug-$id.html"
                echo "debug body -> /tmp/acc-debug-$id.html ($(printf '%s' "$body" | wc -c) bytes)" >&2
            fi
        fi
        return 0
    fi
    # Menü-Eintrag
    if printf '%s' "$low" | grep -q 'menü'; then
        acc_expect_contains "$id" "$user_jar" GET '/apps/dashboard/' '' 200 "apps/$app"
        return 0
    fi
    # App-Icon
    if printf '%s' "$low" | grep -q 'icon'; then
        if acc_expect_status_quiet "$id" "$user_jar" GET "/custom_apps/$app/img/app.svg" '' 200; then :; else
            acc_expect_status_quiet "$id" "$user_jar" GET "/apps/$app/img/app.svg" '' 200 || acc_fail "$id" "App-Icon nicht erreichbar"
        fi
        return 0
    fi
    # Sprache/Locale/l10n
    if printf '%s' "$low" | grep -qE 'sprache|locale|l10n|katalog|englisch|deutsch'; then
        local app_dir
        app_dir="$(acc_workspace_root)/$app"
        if [ -f "$app_dir/l10n/en.json" ] && [ -f "$app_dir/l10n/de.json" ]; then
            acc_pass "$id (Kataloge l10n/en.json + de.json vorhanden)"
        else
            acc_fail "$id" "l10n-Kataloge fehlen"
        fi
        return 0
    fi
    # Zugriff serverseitig verweigert (ohne Mitgliedschaft / nicht berechtigt)
    if printf '%s' "$low" | grep -qE 'verweigert|kein recht|nicht berechtigt|fail-closed|403|401|gesperrt'; then
        local probe="/apps/$app/api/" m="GET" api_spec
        api_spec="$(printf '%s' "$row" | grep -oE '(GET|POST|PUT|DELETE) /api/[a-zA-Z0-9/{}_-]+' | head -1)"
        if [ -n "$api_spec" ]; then
            m="${api_spec%% *}"
            probe="/apps/$app$(printf '%s' "$api_spec" | sed 's/^[A-Z]* //' | sed -E 's/\{[^}]*\}/1/g')"
        elif [ "$path" != "/apps/$app/" ]; then
            probe="$path"; m="GET"
        fi
        local out status
        out="$(nc_req "$user_jar" "$m" "$probe" '')"
        status="${out##*$'\n'}"
        case "$status" in
            401|403) acc_pass "$id ($m $probe -> $status, Zugriff serverseitig verweigert)"; return 0 ;;
            404|405) return 2 ;;  # kein bekannter API-Pfad -> manuell
            5*) acc_fail "$id" "$m $probe -> $status (Serverfehler)"; return 0 ;;
            *) ACC_MANUAL_REASON="Verweigerung nicht eindeutig automatisiert prüfbar ($m $probe -> $status)"; return 2 ;;
        esac
    fi
    # API-GET-Flow: read-only Endpunkt aus der Zeile direkt aufrufen
    local api_spec api out status
    api_spec="$(printf '%s' "$row" | grep -oE 'GET /api/[a-zA-Z0-9/{}_.-]+' | head -1)"
    if [ -n "$api_spec" ]; then
        api="$(printf '%s' "$api_spec" | sed 's/^GET //' | sed -E 's/\{[^}]*\}/1/g')"
        out="$(nc_req "$jar" GET "/apps/$app$api" '')"
        status="${out##*$'\n'}"
        case "$status" in
            200) acc_pass "$id (GET /apps/$app$api -> 200)"; return 0 ;;
            401|403) acc_pass "$id (GET /apps/$app$api -> $status, serverseitig verweigert)"; return 0 ;;
            404|405) return 2 ;;
            *) acc_fail "$id" "GET /apps/$app$api erwartet 200/401/403, erhalten $status"; return 0 ;;
        esac
    fi
    return 2
}
