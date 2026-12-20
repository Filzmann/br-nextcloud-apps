<?php

declare(strict_types=1);

namespace OCP {
    interface IL10N {
        public function t(string $text, array $parameters = []): string;
    }
}

namespace {
    use OCA\OrgSuite\PublicApi\V1\Contract;
    use OCA\OrgSuite\PublicApi\V1\SuiteCatalogProvider;
    use OCA\OrgSuite\Service\SuiteTargetCatalog;
    use OCP\IL10N;

    $workspace = dirname(__DIR__);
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
    $assertTrue = static function(bool $actual, string $message): void {
        if (!$actual) {
            throw new RuntimeException($message);
        }
    };

    $l10n = new class implements IL10N {
        public function t(string $text, array $parameters = []): string
        {
            return $text;
        }
    };

    // --- Handshake: Vertrags-Identität und Version ---
    $assertSame('orgsuite', Contract::APP_ID, 'Contract::APP_ID muss orgsuite sein.');
    $assertSame('1.0', Contract::VERSION, 'Contract::VERSION muss 1.0 sein.');
    $assertTrue(Contract::supports('1.0'), 'Contract::supports muss 1.0 unterstützen.');
    $assertTrue(!Contract::supports('2.0'), 'Contract::supports darf 2.0 nicht unterstützen.');
    $assertTrue(!Contract::supports('0.9'), 'Contract::supports darf 0.9 nicht unterstützen.');
    $assertTrue(!Contract::supports(''), 'Contract::supports darf leere Version nicht unterstützen.');

    // --- Öffentlicher Provider kapselt den internen Katalog ohne zweite Wahrheit ---
    $internal = new SuiteTargetCatalog(\OCA\OrgSuite\Tests\Support\fakeProductFamilyReader(), $l10n);
    $provider = new SuiteCatalogProvider($internal);

    foreach (['flz', 'br', 'ds'] as $suite) {
        $assertSame($internal->forSuite($suite), $provider->forSuite($suite), "Provider weicht für Suite {$suite} vom Katalog ab.");
        foreach ($provider->forSuite($suite) as $target) {
            if (!isset($target['app'], $target['route'], $target['label']) || $target['app'] === '' || $target['route'] === '' || $target['label'] === '') {
                throw new RuntimeException('Öffentliches Ziel ohne app/route/label: ' . json_encode($target));
            }
        }
    }
    $assertSame([], $provider->forSuite('unknown'), 'Unbekannte Suite muss kontrolliert leer sein (fail-closed).');
    $assertSame($internal->menuAppIdsBySuite(), $provider->menuAppIdsBySuite(), 'menuAppIdsBySuite weicht vom Katalog ab.');
    $assertSame($internal->keysBySuite(), $provider->keysBySuite(), 'keysBySuite weicht vom Katalog ab.');
    $assertSame($internal->adminDefinitions(), $provider->adminDefinitions(), 'adminDefinitions weicht vom Katalog ab.');

    // Deduplizierung nach app bleibt Vertragsbestandteil.
    foreach ($provider->menuAppIdsBySuite() as $suite => $apps) {
        $assertSame(array_values(array_unique($apps)), $apps, "Suite {$suite} ist nicht dedupliziert.");
    }

    // --- Fail-closed ohne Capabilities: leerer Katalog, keine Fehler ---
    $emptyProvider = new SuiteCatalogProvider(new SuiteTargetCatalog(
        \OCA\OrgSuite\Tests\Support\fakeProductFamilyReader([]),
        $l10n
    ));
    $assertSame([], $emptyProvider->forSuite('flz'), 'Ohne Capabilities muss die FLZ-Suite leer sein.');
    $assertSame(['flz' => [], 'br' => [], 'ds' => []], $emptyProvider->menuAppIdsBySuite(), 'Ohne Capabilities müssen alle Suite-Listen leer sein.');

    echo 'Öffentlicher Suite-Katalog-V1-Vertrag (PublicApi) geprüft: orgsuite Contract + SuiteCatalogProvider' . PHP_EOL;
}
