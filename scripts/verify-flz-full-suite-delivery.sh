#!/usr/bin/env bash
set -euo pipefail

workspace="$(cd "$(dirname "$0")/.." && pwd)"
catalog_reader="$workspace/scripts/read-flz-product-catalog.php"
support_range_checker="$workspace/scripts/validate-nextcloud-support-range.php"
nextcloud_target_major="${NEXTCLOUD_TARGET_MAJOR:-34}"
php "$catalog_reader" validate >/dev/null
mapfile -t apps < <(php "$catalog_reader" full-suite)
# App-ID -> Repository-Pfad ueber das manuelle Inventar aufloesen (path != app_id ist zulaessig, z. B. flzroom/flzrooms)
declare -A app_repo_dir
while IFS=$'\t' read -r manifest_path manifest_kind manifest_app_id manifest_skills; do
    [[ "$manifest_kind" == "app" ]] || continue
    app_repo_dir["$manifest_app_id"]="$workspace/$manifest_path"
done < "$workspace/config/workspace-repositories.tsv"
mapfile -t products < <(php "$catalog_reader" bundle-products)

if [[ "${FLZ_SUITE_GATE_WRAPPER:-0}" != '1' ]]; then
    echo 'Direkter Aufruf ist nicht freigabefähig; scripts/check-flz-full-suite-delivery verwenden.' >&2
    exit 2
fi
if [[ "${PARENT_FAST_CHECK_VERIFIED:-0}" != '1' ]]; then
    echo 'Der interne Delivery-Verify braucht einen zuvor erfolgreichen Parent-Fast-Check.' >&2
    exit 2
fi
if [[ "${ALLOW_DIRTY:-0}" == '1' && "${DIAGNOSTIC_MODE:-0}" != '1' ]]; then
    echo 'ALLOW_DIRTY ist ausschließlich im expliziten Diagnosemodus zulässig.' >&2
    exit 2
fi
if [[ "${DIAGNOSTIC_MODE:-0}" == '1' && "${ALLOW_DIRTY:-0}" != '1' ]]; then
    echo 'DIAGNOSTIC_MODE braucht den kontrollierten Dirty-Diagnosepfad.' >&2
    exit 2
fi
temporary_dist="$(mktemp -d)"

cleanup() {
    rm -rf "$temporary_dist"
}
trap cleanup EXIT

for command in bash git php node tar sha256sum; do
    if ! command -v "$command" >/dev/null 2>&1; then
        echo "Erforderlicher Befehl fehlt: $command" >&2
        exit 1
    fi
done

for document in README.md LICENSE SECURITY.md docs/INSTALLATION.md docs/OPERATIONS.md docs/ACCEPTANCE.md docs/DELIVERY-GATE.md docs/LDAP-UNIVENTION.md; do
    if [[ ! -f "$workspace/flz-full-suite/$document" ]]; then
        echo "Öffentliche Suite-Dokumentation fehlt: $document" >&2
        exit 1
    fi
done

for app in "${apps[@]}"; do
    repo="${app_repo_dir[$app]:-$workspace/$app}"
    info="$repo/appinfo/info.xml"

    echo "== $app: Metadaten und Repository =="
    if [[ ! -d "$repo/.git" || ! -f "$info" ]]; then
        echo "App-Repository ist unvollständig: $app" >&2
        exit 1
    fi
    if [[ "${ALLOW_DIRTY:-0}" != '1' ]] && [[ -n "$(git -C "$repo" status --porcelain)" ]]; then
        echo "App-Repository ist nicht sauber: $app" >&2
        exit 1
    fi

    php "$support_range_checker" "$info" "$app" 33 "$nextcloud_target_major"
    php -r '
        $xml = simplexml_load_file($argv[1]);
        if ($xml === false) throw new RuntimeException("info.xml ist ungültig");
        $expectedId = $argv[2];
        $required = ["id", "name", "summary", "description", "version", "licence", "author", "website", "bugs", "repository", "namespace"];
        foreach ($required as $field) {
            if (trim((string)$xml->{$field}) === "") throw new RuntimeException("Pflichtfeld fehlt: {$field}");
        }
        if ((string)$xml->id !== $expectedId) throw new RuntimeException("App-ID stimmt nicht mit dem Ordner überein");
        if (strtolower((string)$xml->licence) !== "agpl") throw new RuntimeException("Lizenzmetadatum ist nicht AGPL");
        if (version_compare((string)$xml->dependencies->php["min-version"], "8.3", "<")) throw new RuntimeException("PHP-Minimum liegt unter 8.3");
        $website = (string)$xml->website;
        if ($website !== "https://github.com/Filzmann/flz-full-suite" && $website !== "https://github.com/Filzmann/nextcloud-" . $expectedId) throw new RuntimeException("Zentrale Projektseite oder eigene Repository-Seite fehlt");
        if (!str_starts_with((string)$xml->bugs, "https://github.com/Filzmann/nextcloud-") || !str_ends_with((string)$xml->bugs, "/issues")) throw new RuntimeException("Öffentlicher Fehlerkanal ist ungültig");
        if (!str_starts_with((string)$xml->repository, "https://github.com/Filzmann/nextcloud-")) throw new RuntimeException("Öffentliches Quellrepository ist ungültig");
    ' "$info" "$app"

    for required in LICENSE README.md CHANGELOG.md AGENTS.md tests/run.php tests/run-js.mjs; do
        if [[ ! -f "$repo/$required" ]]; then
            echo "Pflichtdatei fehlt in $app: $required" >&2
            exit 1
        fi
    done

    # Handbuch-Vertrag (docs/contracts/app-manual-v1.md) vor dem Paketbau.
    "$workspace/scripts/check-app-manuals" --workspace "$workspace" --app "$app"
    if ! grep -q 'GNU AFFERO GENERAL PUBLIC LICENSE' "$repo/LICENSE"; then
        echo "AGPL-Lizenztext fehlt in $app/LICENSE" >&2
        exit 1
    fi
    if find "$repo" -path "$repo/.git" -prune -o -type l -print -quit | grep -q .; then
        echo "Symlink im App-Repository gefunden: $app" >&2
        exit 1
    fi

    scan_paths=()
    for path in appinfo lib js templates css README.md CHANGELOG.md; do
        [[ -e "$repo/$path" ]] && scan_paths+=("$repo/$path")
    done
    if rg -n 'example\.invalid|/home/filzmann|nextcloud-dev\.ddev\.site|ChatGPT-Prototyp|Codex-Prototyp|\$wpdb|current_user_can\(|wp_nonce|add_shortcode\(' "${scan_paths[@]}"; then
        echo "Nicht auslieferungsfähiger Entwicklungs- oder WordPress-Verweis in $app" >&2
        exit 1
    fi

    while IFS= read -r script; do
        bash -n "$script"
    done < <(find "$repo/tests" -type f -name '*.sh' | sort)

    echo "== $app: schnelle PHP- und JavaScript-Tests =="
    (cd "$repo" && php tests/run.php)
    (cd "$repo" && node tests/run-js.mjs)
done

if [[ "${RUN_DDEV_CHECKS:-0}" == '1' ]]; then
    echo '== DDEV: Nextcloud- und App-Status =='
    (cd "$workspace/nextcloud-dev" && ddev exec -d /var/www/html/html php occ status)
    app_inventory="$(cd "$workspace/nextcloud-dev" && ddev exec -d /var/www/html/html php occ app:list)"
    for app in "${apps[@]}"; do
        grep -i "$app" <<< "$app_inventory"
    done
fi

if [[ "${RUN_HTTP_SMOKES:-0}" == '1' ]]; then
    : "${FLZ_SUITE_BASE_URL:?FLZ_SUITE_BASE_URL fehlt für HTTP-Smokes}"
    : "${FLZ_SUITE_USER:?FLZ_SUITE_USER fehlt für HTTP-Smokes}"
    : "${FLZ_SUITE_PASSWORD:?FLZ_SUITE_PASSWORD fehlt für HTTP-Smokes}"

    echo '== Authentifizierte HTTP- und CSRF-Smokes =='
    ORGS_BASE_URL="$FLZ_SUITE_BASE_URL" ORGS_ADMIN_USER="$FLZ_SUITE_USER" ORGS_ADMIN_PASSWORD="$FLZ_SUITE_PASSWORD" \
        "$workspace/orgsuite/tests/http-smoke.sh"
    FLZC_BASE_URL="$FLZ_SUITE_BASE_URL" FLZC_USER="$FLZ_SUITE_USER" FLZC_PASSWORD="$FLZ_SUITE_PASSWORD" \
        "$workspace/flzcalendar/tests/http-smoke.sh"
    FLZP_BASE_URL="$FLZ_SUITE_BASE_URL" FLZP_USER="$FLZ_SUITE_USER" FLZP_PASSWORD="$FLZ_SUITE_PASSWORD" \
        "$workspace/flzplaner/tests/http-smoke.sh"
    FLZU_BASE_URL="$FLZ_SUITE_BASE_URL" FLZU_USER="$FLZ_SUITE_USER" FLZU_PASSWORD="$FLZ_SUITE_PASSWORD" \
        "$workspace/flzurlaub/tests/http-smoke.sh"
    FLZR_BASE_URL="$FLZ_SUITE_BASE_URL" FLZR_USER="$FLZ_SUITE_USER" FLZR_PASSWORD="$FLZ_SUITE_PASSWORD" \
        "$workspace/flzroom/tests/http-smoke.sh"
fi

if [[ "${RUN_ACCESS_MATRICES:-0}" == '1' ]]; then
    echo '== Selbstbereinigende DDEV-Rechtematrizen =='
    FLZP_BASE_URL="${FLZ_SUITE_BASE_URL:-https://nextcloud-dev.ddev.site}" \
        "$workspace/flzplaner/tests/access-matrix-ddev-smoke.sh"
    FLZC_BASE_URL="${FLZ_SUITE_BASE_URL:-https://nextcloud-dev.ddev.site}" \
        "$workspace/flzcalendar/tests/access-matrix-ddev-smoke.sh"
    FLZU_BASE_URL="${FLZ_SUITE_BASE_URL:-https://nextcloud-dev.ddev.site}" \
        "$workspace/flzurlaub/tests/access-matrix-ddev-smoke.sh"
fi

if [[ "${RUN_INTEGRATION_SMOKES:-0}" == '1' ]]; then
    echo '== Reale DDEV-Integrations- und Migrations-Smokes =='
    "$workspace/flzplaner/tests/integration-ddev-smoke.sh"
    FLZC_BASE_URL="${FLZ_SUITE_BASE_URL:-https://nextcloud-dev.ddev.site}" \
        "$workspace/flzcalendar/tests/admin-defaults-ddev-smoke.sh"
    "$workspace/flzcalendar/tests/integration-ddev-smoke.sh"
    "$workspace/flzurlaub/tests/migration-schema-ddev-smoke.sh"
    RECR_BASE_URL="${FLZ_SUITE_BASE_URL:-https://nextcloud-dev.ddev.site}" \
        "$workspace/flzrecruitment/tests/ddev-smoke.sh"
fi

echo '== Reproduzierbarer Paketbau =='
DIST_ROOT="$temporary_dist" RELEASE_LABEL='delivery-check' SKIP_TESTS=1 \
    NEXTCLOUD_TARGET_MAJOR="$nextcloud_target_major" \
    "$workspace/scripts/build-flz-full-suite-release.sh"
(cd "$temporary_dist" && sha256sum --check flz-full-suite-delivery-check.tar.gz.sha256)
(cd "$temporary_dist" && sha256sum --check flz-full-suite-delivery-check.release-evidence.json.sha256)
(cd "$temporary_dist/flz-full-suite-delivery-check" && sha256sum --check SHA256SUMS)
evidence_release_mode='candidate'
if [[ "${DIAGNOSTIC_MODE:-0}" == '1' ]]; then
    evidence_release_mode='diagnostic'
fi
php -r '
    $evidence = json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
    $actual = hash_file("sha256", $argv[2]);
    $expectedMode = $argv[3];
    $expectedDirty = $expectedMode === "diagnostic";
    if ($evidence["artifact"]["sha256"] !== $actual) throw new RuntimeException("Suite-Evidence-Hash stimmt nicht");
    if ($evidence["tests"]["builder"] !== "skipped-by-builder") throw new RuntimeException("Builder-Teststatus ist unzutreffend");
    if ($evidence["tests"]["delivery_gate"] !== "not-evaluated-by-builder") throw new RuntimeException("Delivery-Gate-Status ist unzutreffend");
    if ($evidence["security"]["mapping_consistency"] !== "passed") throw new RuntimeException("Mapping-Check fehlt");
    if ($evidence["build_context"]["release_mode"] !== $expectedMode) throw new RuntimeException("Release-Modus ist unzutreffend");
    if ($evidence["build_context"]["dirty_sources"] !== $expectedDirty) throw new RuntimeException("Dirty-Status ist unzutreffend");
    if ($evidence["build_context"]["publishable"] !== false) throw new RuntimeException("Builder behauptet Veröffentlichbarkeit");
    if ($evidence["compliance"]["certification"] !== "not-certified") throw new RuntimeException("Zertifizierungsgrenze fehlt");
' "$temporary_dist/flz-full-suite-delivery-check.release-evidence.json" "$temporary_dist/flz-full-suite-delivery-check.tar.gz" "$evidence_release_mode"
full_bundle_members="$(tar -tzf "$temporary_dist/flz-full-suite-delivery-check.tar.gz")"
for contract in \
    'flz-full-suite-delivery-check/install.sh' \
    'flz-full-suite-delivery-check/flz-product-catalog.json' \
    'flz-full-suite-delivery-check/sbom.cdx.json' \
    'flz-full-suite-delivery-check/LDAP-UNIVENTION.md' \
    'flz-full-suite-delivery-check/manuals/'; do
    if ! grep -Fq "$contract" <<< "$full_bundle_members"; then
        echo "Vollständiger Suite-Bundle-Vertrag fehlt: $contract" >&2
        exit 1
    fi
done
for app in "${apps[@]}"; do
    app_archive="$(find "$temporary_dist/flz-full-suite-delivery-check" -maxdepth 1 -name "$app-*.tar.gz" -print -quit)"
    app_members=""
    if [[ -n "$app_archive" ]]; then
        app_members="$(tar -tzf "$app_archive")"
    fi
    if [[ -z "$app_archive" ]] || ! grep -qFx "$app/docs/manual/HANDBUCH.pdf" <<< "$app_members"; then
        echo "Handbuch-PDF fehlt im App-Archiv: $app" >&2
        exit 1
    fi
    if ! grep -Fq "flz-full-suite-delivery-check/manuals/$app-handbuch.pdf" <<< "$full_bundle_members"; then
        echo "Handbuch-PDF fehlt im Release-Verzeichnis: manuals/$app-handbuch.pdf" >&2
        exit 1
    fi
done
for product in "${products[@]}"; do
    product_bundle="$temporary_dist/flz-product-$product-delivery-check.tar.gz"
    product_hash="$product_bundle.sha256"
    product_evidence="$temporary_dist/flz-product-$product-delivery-check.release-evidence.json"
    product_evidence_hash="$product_evidence.sha256"
    if [[ ! -f "$product_bundle" || ! -f "$product_hash" || ! -f "$product_evidence" || ! -f "$product_evidence_hash" ]]; then
        echo "Produktpaket fehlt: $product" >&2
        exit 1
    fi
    (cd "$temporary_dist" && sha256sum --check "$(basename "$product_hash")")
    (cd "$temporary_dist" && sha256sum --check "$(basename "$product_evidence_hash")")
    php -r '
        $evidence = json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
        if ($evidence["artifact"]["sha256"] !== hash_file("sha256", $argv[2])) throw new RuntimeException("Produkt-Evidence-Hash stimmt nicht");
        if ($evidence["build_context"]["release_mode"] !== $argv[3]) throw new RuntimeException("Produkt-Evidence-Modus ist unzutreffend");
        if ($evidence["build_context"]["publishable"] !== false) throw new RuntimeException("Produkt-Builder behauptet Veröffentlichbarkeit");
    ' "$product_evidence" "$product_bundle" "$evidence_release_mode"
    product_members="$(tar -tzf "$product_bundle")"
    for contract in \
        "flz-product-$product-delivery-check/install.sh" \
        "flz-product-$product-delivery-check/INSTALLATION.md" \
        "flz-product-$product-delivery-check/BETRIEB-UND-RUECKBAU.md" \
        "flz-product-$product-delivery-check/ABNAHMEPROTOKOLL.md" \
        "flz-product-$product-delivery-check/flz-product-catalog.json" \
        "flz-product-$product-delivery-check/sbom.cdx.json" \
        "flz-product-$product-delivery-check/orgsuite-" \
        "flz-product-$product-delivery-check/$product-"; do
        if ! grep -Fq "$contract" <<< "$product_members"; then
            echo "Produktpaketvertrag fehlt für $product: $contract" >&2
            exit 1
        fi
    done
    for other_product in "${products[@]}"; do
        [[ "$other_product" == "$product" ]] && continue
        if grep -Eq "flz-product-$product-delivery-check/$other_product-[^/]+\\.tar\\.gz$" <<< "$product_members"; then
            echo "Fremdes Fachprodukt im Produktpaket $product: $other_product" >&2
            exit 1
        fi
    done
done

if [[ "${DIAGNOSTIC_MODE:-0}" == '1' ]]; then
    echo 'DIAGNOSE ABGESCHLOSSEN – KEIN RELEASE-URTEIL'
else
    echo 'Filzmann Full Suite Delivery-Gate: OK'
fi
