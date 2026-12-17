<?php

declare(strict_types=1);

use OCA\OrgSuite\Catalog\FlzProductCatalog;

$workspace = dirname(__DIR__);
$catalogFile = getenv('FLZ_PRODUCT_CATALOG_FILE') ?: $workspace . '/orgsuite/resources/flz-product-catalog.json';
require_once $workspace . '/orgsuite/lib/Catalog/FlzProductCatalog.php';

$catalog = new FlzProductCatalog($catalogFile);
$command = $argv[1] ?? '';

$writeLines = static function (array $values): void {
    foreach ($values as $value) {
        echo $value, "\n";
    }
};

try {
    switch ($command) {
        case 'validate':
            $catalog->entries();
            echo "FLZ-Produktkatalog: OK\n";
            break;
        case 'products':
            $writeLines(array_column($catalog->products(), 'id'));
            break;
        case 'menu-products':
            $writeLines(array_column($catalog->menuProducts($argv[2] ?? 'flz'), 'id'));
            break;
        case 'bundle-products':
            $writeLines(array_column($catalog->bundleProducts(), 'id'));
            break;
        case 'full-suite':
            $writeLines($catalog->fullSuiteAppIds());
            break;
        case 'product-bundle':
            $writeLines($catalog->productBundleAppIds($argv[2] ?? ''));
            break;
        case 'field':
            $product = $catalog->product($argv[2] ?? '');
            $field = $argv[3] ?? '';
            if (!array_key_exists($field, $product) || is_array($product[$field])) {
                throw new InvalidArgumentException("Unbekanntes oder nicht-skalares Katalogfeld: {$field}");
            }
            $value = $product[$field];
            echo is_bool($value) ? ($value ? 'true' : 'false') : (string)$value;
            echo "\n";
            break;
        default:
            fwrite(STDERR, "Aufruf: read-flz-product-catalog.php validate|products|menu-products <Suite>|bundle-products|full-suite|product-bundle <Produkt>|field <Produkt> <Feld>\n");
            exit(2);
    }
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}
