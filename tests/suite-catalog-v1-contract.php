<?php

declare(strict_types=1);

namespace OCP {
    interface IL10N {
        public function t(string $text, array $parameters = []): string;
    }
}

namespace OCP\App {
    interface IAppManager {
        public function isInstalled(string $appId): bool;
        /** @return list<string> */
        public function getEnabledApps(): array;
    }
}

namespace {
    use OCA\OrgSuite\Catalog\FlzProductCatalog;
    use OCA\OrgSuite\PublicApi\V1\SuiteCatalogProvider;
    use OCA\OrgSuite\Service\SuiteAvailabilityService;
    use OCA\OrgSuite\Service\SuiteTargetCatalog;
    use OCP\App\IAppManager;
    use OCP\IL10N;

    $workspace = dirname(__DIR__);
    // OC-CapabilitiesManager-Stub und ProductFamily-Fixtures aus dem orgsuite-Repo.
    require_once $workspace . '/orgsuite/tests/Support/oc-stubs.php';
    require_once $workspace . '/orgsuite/tests/Support/ProductFamilyFixtures.php';
    $prefixes = [
        'OCA\\OrgSuite\\' => $workspace . '/orgsuite/lib/',
    ];
    spl_autoload_register(static function(string $class) use ($prefixes): void {
        foreach ($prefixes as $prefix => $directory) {
            if (!str_starts_with($class, $prefix)) continue;
            $file = $directory . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) require_once $file;
            return;
        }
    });

    $assertSame = static function(mixed $expected, mixed $actual, string $message): void {
        if ($expected !== $actual) {
            throw new RuntimeException($message . ' Erwartet: ' . var_export($expected, true) . '; erhalten: ' . var_export($actual, true));
        }
    };

    $l10n = new class implements IL10N {
        public function t(string $text, array $parameters = []): string
        {
            return $text;
        }
    };
    $apps = new class implements IAppManager {
        /** @var array<string,true> */
        public array $installed = [];
        public function isInstalled(string $appId): bool
        {
            return isset($this->installed[$appId]);
        }
        public function getEnabledApps(): array
        {
            return array_keys($this->installed);
        }
    };

    // Echter Produktkatalog des Repos (kanonische Quelle, kein zweiter Katalog).
    $catalog = new FlzProductCatalog();
    $assertSame(1, $catalog->version(), 'FLZ-Produktkatalog meldet unerwartete Version.');
    foreach ($catalog->products() as $product) {
        foreach (['id', 'order', 'suite', 'menu', 'route', 'navigationLabel', 'productBundle'] as $key) {
            if (!array_key_exists($key, $product)) {
                throw new RuntimeException('Produktkatalog-Eintrag ohne Pflichtfeld ' . $key . ': ' . json_encode($product));
            }
        }
    }

    // Menüziele kommen aus den ProductFamily-V1-Capabilities (ProductFamilyReader),
    // nicht mehr aus einem app-lokalen Katalog in OrgSuite.
    $targets = new SuiteTargetCatalog(\OCA\OrgSuite\Tests\Support\fakeProductFamilyReader(), $l10n);

    // BR-Suite: feste BR-Ziele mit app/route/label.
    $br = $targets->forSuite('br');
    $assertSame(['brtop', 'brstunden', 'brsprechstundenbuch'], array_column($br, 'app'), 'BR-Suite-Ziele weichen von den festen BR-Zielen ab.');
    foreach ($br as $target) {
        if (!isset($target['route'], $target['label']) || $target['route'] === '' || $target['label'] === '') {
            throw new RuntimeException('BR-Ziel ohne route/label: ' . json_encode($target));
        }
    }

    // FLZ-Suite: Menüprodukte des Katalogs plus Extra-Ziel, dedupliziert nach app.
    $flz = $targets->forSuite('flz');
    $flzApps = array_column($flz, 'app');
    $assertSame(array_values(array_unique($flzApps)), $flzApps, 'FLZ-Ziele sind nicht dedupliziert.');
    if (!in_array('flz_kapazitaet', $flzApps, true)) {
        throw new RuntimeException('FLZ-Extra-Ziel flz_kapazitaet fehlt im Suite-Katalog.');
    }
    if (in_array('flz_permission_matrix', $flzApps, true) || in_array('flz_data_protection', $flzApps, true)) {
        throw new RuntimeException('Governance-Apps gehören nicht zur FLZ-Suite, sondern zur Datenschutz-Suite (ds).');
    }
    foreach ($flz as $target) {
        if (!isset($target['route'], $target['label']) || $target['route'] === '' || $target['label'] === '') {
            throw new RuntimeException('FLZ-Ziel ohne route/label: ' . json_encode($target));
        }
    }

    // DS-Suite: Governance-Apps Berechtigungsmatrix + Datenschutz-App.
    $ds = $targets->forSuite('ds');
    $assertSame(['flz_permission_matrix', 'flz_data_protection'], array_column($ds, 'app'), 'DS-Suite muss genau die Governance-Apps führen.');
    foreach ($ds as $target) {
        if (!isset($target['route'], $target['label']) || $target['route'] === '' || $target['label'] === '') {
            throw new RuntimeException('DS-Ziel ohne route/label: ' . json_encode($target));
        }
    }

    // Unbekannte Suite: kontrolliert leer (fail-closed).
    $assertSame([], $targets->forSuite('unknown'), 'Unbekannte Suite liefert nicht leer.');

    // Abgeleitete Projektionen stimmen mit dem Zielkatalog überein.
    $assertSame(['flz' => $flzApps, 'br' => array_column($br, 'app'), 'ds' => array_column($ds, 'app')], $targets->menuAppIdsBySuite(), 'menuAppIdsBySuite weicht vom Zielkatalog ab.');

    // Aktivierungsprüfung: Suite verfügbar erst wenn mindestens ein Ziel installiert.
    $availability = new SuiteAvailabilityService($apps, new SuiteCatalogProvider($targets));
    $assertSame(['flz' => false, 'br' => false, 'ds' => false], $availability->availability(), 'Ohne installierte Ziel-App darf keine Suite verfügbar sein.');
    $assertSame(false, $availability->isSuiteAvailable('unknown'), 'Unbekannte Suite ist nicht verfügbar.');
    $apps->installed['brtop'] = true;
    $assertSame(['flz' => false, 'br' => true, 'ds' => false], $availability->availability(), 'BR-Suite muss bei installiertem BR-Ziel verfügbar sein.');
    $apps->installed[$flzApps[0]] = true;
    $assertSame(['flz' => true, 'br' => true, 'ds' => false], $availability->availability(), 'FLZ-Suite muss bei installiertem FLZ-Ziel verfügbar sein.');
    $apps->installed['flz_permission_matrix'] = true;
    $assertSame(['flz' => true, 'br' => true, 'ds' => true], $availability->availability(), 'DS-Suite muss bei installiertem DS-Ziel verfügbar sein.');

    echo 'Suite-Katalog-V1-Vertrag geprüft (Aktivierungsprüfung fail-closed): orgsuite SuiteTargetCatalog' . PHP_EOL;
}
