#!/usr/bin/env bash
set -euo pipefail

workspace="$(cd "$(dirname "$0")/.." && pwd)"
catalog="$workspace/orgsuite/resources/flz-product-catalog.json"
reader="$workspace/scripts/read-flz-product-catalog.php"

[[ -f "$catalog" ]] || { echo 'Kanonischer FLZ-Produktkatalog fehlt.' >&2; exit 1; }
[[ -f "$reader" ]] || { echo 'Maschinenlesbarer FLZ-Produktkatalog-Reader fehlt.' >&2; exit 1; }

# Kanonische Katalogquelle ist ausschließlich OrgSuite; LocalBase ist kein Bundle-Bestandteil mehr.

php "$reader" validate >/dev/null
mapfile -t products < <(php "$reader" products)
expected_products=(flzcalendar flzplaner flzurlaub flzrooms flzrecruitment flzbqplanung flz_akut flzibf flz_organization flz_permission_matrix flz_data_protection)
[[ "${products[*]}" == "${expected_products[*]}" ]] || { echo 'FLZ-Produktliste oder Reihenfolge weicht ab.' >&2; exit 1; }

# Navigation: alle menüfähigen Produkte der Suite flz (flz_organization ist admin-only und menü-frei, MKT-SUITE-02)
mapfile -t navigation < <(php "$reader" menu-products flz)
expected_navigation=(flzcalendar flzplaner flzurlaub flzrooms flzrecruitment flzbqplanung flz_akut flzibf)
[[ "${navigation[*]}" == "${expected_navigation[*]}" ]] || { echo 'FLZ-Navigationsproduktliste oder Reihenfolge weicht ab.' >&2; exit 1; }

# Datenschutz-Suite (ds): Governance-Apps sind eigene Suite, nicht Teil der FLZ-Navigation.
mapfile -t ds_navigation < <(php "$reader" menu-products ds)
expected_ds_navigation=(flz_permission_matrix flz_data_protection)
[[ "${ds_navigation[*]}" == "${expected_ds_navigation[*]}" ]] || { echo 'DS-Navigationsproduktliste oder Reihenfolge weicht ab.' >&2; exit 1; }

mapfile -t full_suite < <(php "$reader" full-suite)
expected_full=(orgsuite flzcalendar flzplaner flzurlaub flzrooms flzrecruitment flz_akut flz_organization flz_permission_matrix flz_data_protection)
[[ "${full_suite[*]}" == "${expected_full[*]}" ]] || { echo 'Vollständige Suite enthält nicht alle katalogisierten Apps.' >&2; exit 1; }

mapfile -t bundle_products < <(php "$reader" bundle-products)
[[ "${bundle_products[*]}" == 'flzcalendar flzplaner flzurlaub flzrooms flzrecruitment flz_akut flz_organization' ]] || { echo 'Freigegebene und ausgeschlossene Produktbundles weichen vom Katalogvertrag ab.' >&2; exit 1; }

mapfile -t recruitment_bundle < <(php "$reader" product-bundle flzrecruitment)
[[ "${recruitment_bundle[*]}" == 'orgsuite flzrecruitment' ]] || { echo 'Recruitment-Produktbundle ist falsch zusammengesetzt.' >&2; exit 1; }
mapfile -t acute_bundle < <(php "$reader" product-bundle flz_akut)
[[ "${acute_bundle[*]}" == 'orgsuite flz_akut' ]] || { echo 'Akut-Produktbundle ist falsch zusammengesetzt.' >&2; exit 1; }
if php "$reader" product-bundle flzbqplanung >/dev/null 2>&1; then
    echo 'flzbqplanung besitzt vor seiner Releasefreigabe unerwartet ein Produktbundle.' >&2
    exit 1
fi
if php "$reader" product-bundle flzibf >/dev/null 2>&1; then
    echo 'flzibf besitzt vor seiner Releasefreigabe unerwartet ein Produktbundle.' >&2
    exit 1
fi

for product in "${products[@]}"; do
    route="$(php "$reader" field "$product" route)"
    route_suffix="${route#"$product".}"
    route_name="${route_suffix/./#}"
    # Rebrand 29.11.2026: App-ID flzrooms liegt im Repo-Pfad flzroom
    repo_dir="$product"; [[ "$product" == flzrooms ]] && repo_dir=flzroom
    if ! rg -q -- "'name'[[:space:]]*=>[[:space:]]*'$route_name'" "$workspace/$repo_dir/appinfo/routes.php"; then
        echo "Katalogroute ist in $product nicht vorhanden: $route" >&2
        exit 1
    fi
done

for product in "${navigation[@]}"; do
    if [[ "$(php "$reader" field "$product" menu)" != 'true' ]]; then
        echo "Katalogisiertes FLZ-Navigationsprodukt ist nicht menüfähig: $product" >&2
        exit 1
    fi
done

for consumer in \
    scripts/build-flz-full-suite-release.sh \
    scripts/install-flz-product-bundle.sh \
    scripts/verify-flz-full-suite-delivery.sh \
    tests/check-flz-full-suite-standalone-contract.sh; do
    if ! grep -Fq 'flz-product-catalog' "$workspace/$consumer"; then
        echo "Katalogverbrauch fehlt: $consumer" >&2
        exit 1
    fi
done

for document in flz-full-suite/README.md flz-full-suite/docs/ARCHITECTURE.md flz-full-suite/docs/INSTALLATION.md; do
    for product in "${bundle_products[@]}"; do
        if ! grep -Fq "$product" "$workspace/$document"; then
            echo "Katalogisiertes Produkt fehlt in öffentlicher Dokumentation: $document -> $product" >&2
            exit 1
        fi
    done
done
for contract in \
    'vollständigen Archiv der Filzmann Full Suite' \
    'eigenes Produktpaket' \
    'Navigation erteilt keine Rechte'; do
    if ! rg -Fq "$contract" "$workspace/flz-full-suite/README.md" "$workspace/flz-full-suite/docs/ARCHITECTURE.md" "$workspace/flz-full-suite/docs/INSTALLATION.md"; then
        echo "Öffentliche Katalog-/Bundle-Abgrenzung fehlt: $contract" >&2
        exit 1
    fi
done

echo 'FLZ-Produktkatalog-Vertrag: OK'
