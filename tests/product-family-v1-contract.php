<?php

declare(strict_types=1);

namespace OCP {
    if (!interface_exists(IL10N::class)) {
        interface IL10N {
            public function t(string $text, array $parameters = []): string;
        }
    }
}

namespace OCP\Capabilities {
    if (!interface_exists(ICapability::class)) {
        interface ICapability {
            /** @return array<string, mixed> */
            public function getCapabilities(): array;
        }
    }
}

namespace OCP\AppFramework {
    if (!interface_exists(IApp::class)) {
        interface IApp {}
    }
    if (!class_exists(App::class)) {
        class App {
            public function __construct(protected string $appId, array $urlParams = []) {}
        }
    }
}

namespace OCP\AppFramework\Bootstrap {
    if (!interface_exists(IBootstrap::class)) {
        interface IBootstrap {
            public function register(IRegistrationContext $context): void;
            public function boot(IBootContext $context): void;
        }
    }
    if (!interface_exists(IRegistrationContext::class)) {
        interface IRegistrationContext {}
    }
    if (!interface_exists(IBootContext::class)) {
        interface IBootContext {}
    }
}

namespace OC {
    if (!class_exists(CapabilitiesManager::class)) {
        class CapabilitiesManager {
            public function registerCapability(callable $callable): void {}
            /** @return array<string, mixed> */
            public function getCapabilities(bool $public = false, bool $initialState = false): array { return []; }
        }
    }
}

namespace {
    use OCA\OrgSuite\Service\ProductFamilyReader;
    use OCA\OrgSuite\Service\SuiteTargetCatalog;
    use OCP\Capabilities\ICapability;
    use OCP\IL10N;

    $workspace = dirname(__DIR__);

    // Autoloader: orgsuite-lib plus je App-Repo der app-lokale lib/-Pfad.
    $prefixes = [
        'OCA\\OrgSuite\\' => $workspace . '/orgsuite/lib/',
    ];
    spl_autoload_register(static function(string $class) use (&$prefixes): void {
        foreach ($prefixes as $prefix => $directory) {
            if (!str_starts_with($class, $prefix)) continue;
            $file = $directory . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) require_once $file;
            return;
        }
    });

    $fail = static function(string $message): void {
        throw new RuntimeException('ProductFamily-V1-Vertrag verletzt: ' . $message);
    };
    $assertTrue = static function(bool $condition, string $message) use ($fail): void {
        if (!$condition) $fail($message);
    };

    // App-Repositories aus dem kanonischen Inventar.
    $rows = file($workspace . '/config/workspace-repositories.tsv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($rows === false) $fail('workspace-repositories.tsv nicht lesbar.');
    $apps = [];
    foreach ($rows as $row) {
        $cols = explode("\t", $row);
        if ($cols[0] === 'path') continue;
        if (($cols[1] ?? '') !== 'app') continue;
        $apps[$cols[2]] = $cols[0];
    }
    // orgsuite ist Infrastruktur und deklariert keine Produktfamilie.
    unset($apps['orgsuite']);

    $capabilities = [];
    $declarations = [];
    foreach ($apps as $appId => $repoPath) {
        $repo = $workspace . '/' . $repoPath;
        $familyFile = $repo . '/lib/ProductFamily/ProductFamily.php';
        $capabilityFile = $repo . '/lib/Capability/ProductFamilyCapability.php';
        $assertTrue(is_file($familyFile), $appId . ': lib/ProductFamily/ProductFamily.php fehlt.');
        $assertTrue(is_file($capabilityFile), $appId . ': lib/Capability/ProductFamilyCapability.php fehlt.');

        // App-lokalen Autoloader über den Namespace der Deklaration registrieren.
        $familySource = (string)file_get_contents($familyFile);
        if (!preg_match('/^namespace (OCA\\\\[A-Za-z0-9_]+)\\\\ProductFamily;/m', $familySource, $nsMatch)) {
            $fail($appId . ': ProductFamily.php deklariert keinen OCA\\...\\ProductFamily-Namespace.');
        }
        $prefix = $nsMatch[1] . '\\';
        $prefixes[$prefix] = $repo . '/lib/';
        require_once $familyFile;
        require_once $capabilityFile;

        $familyClass = $prefix . 'ProductFamily\\ProductFamily';
        $capabilityClass = $prefix . 'Capability\\ProductFamilyCapability';
        $assertTrue(class_exists($familyClass), $appId . ': ProductFamily-Klasse nicht ladbar.');
        $assertTrue(class_exists($capabilityClass), $appId . ': ProductFamilyCapability nicht ladbar.');
        $assertTrue(is_subclass_of($capabilityClass, ICapability::class), $appId . ': ProductFamilyCapability implementiert nicht OCP\\Capabilities\\ICapability.');

        // Deklaration: Pflichtkonstanten mit gültigen Werten.
        $family = constant($familyClass . '::FAMILY');
        $label = constant($familyClass . '::NAVIGATION_LABEL');
        $order = constant($familyClass . '::ORDER');
        $route = constant($familyClass . '::ROUTE');
        $menu = constant($familyClass . '::MENU');
        $assertTrue(is_string($family) && in_array($family, ProductFamilyReader::FAMILIES, true), $appId . ': FAMILY muss in [' . implode(',', ProductFamilyReader::FAMILIES) . '] liegen.');
        $labelLength = is_string($label) ? preg_match_all('/./us', $label) : false;
        $assertTrue(is_string($label) && $label !== '' && $labelLength !== false && $labelLength <= 80, $appId . ': NAVIGATION_LABEL muss 1-80 Zeichen haben.');
        $assertTrue(is_int($order) && $order >= 0, $appId . ': ORDER muss int >= 0 sein.');
        $assertTrue(is_string($route) && preg_match('/^[a-z0-9_]+(\.[a-z0-9_]+){2}$/', $route) === 1, $appId . ': ROUTE muss <app>.<controller>.<action> sein.');
        $assertTrue(is_bool($menu), $appId . ': MENU muss bool sein.');

        // Capability-Payload: Top-Level-Key ist die App-ID, Payload spiegelt die Deklaration.
        $payload = (new $capabilityClass())->getCapabilities();
        $assertTrue(array_keys($payload) === [$appId], $appId . ': Capability-Payload muss genau den Top-Level-Key <appId> haben.');
        $pf = $payload[$appId]['product_family'] ?? null;
        $assertTrue(is_array($pf), $appId . ': product_family-Payload fehlt.');
        $assertTrue(($pf['family'] ?? null) === $family && ($pf['navigationLabel'] ?? null) === $label
            && ($pf['order'] ?? null) === $order && ($pf['route'] ?? null) === $route && ($pf['menu'] ?? null) === $menu,
            $appId . ': Capability-Payload weicht von der ProductFamily-Deklaration ab.');

        // Versionshandshake (FR-02): Hat die App eine öffentliche Contract-Klasse, muss die
        // Capability die Vertragsversion deklarieren und der Handshake muss stimmen.
        $contractFile = $repo . '/lib/PublicApi/V1/Contract.php';
        if (is_file($contractFile)) {
            require_once $contractFile;
            $contractClass = $prefix . 'PublicApi\\V1\\Contract';
            $assertTrue(class_exists($contractClass), $appId . ': Contract-Klasse nicht ladbar.');
            $assertTrue(constant($contractClass . '::APP_ID') === $appId, $appId . ': Contract::APP_ID muss der App-ID entsprechen.');
            $assertTrue(constant($contractClass . '::VERSION') === '1.0', $appId . ': Contract::VERSION muss 1.0 sein.');
            $assertTrue($contractClass::supports('1.0'), $appId . ': Contract::supports muss die eigene VERSION bestätigen.');
            $assertTrue(!$contractClass::supports('2.0') && !$contractClass::supports('0.9') && !$contractClass::supports(''),
                $appId . ': Contract::supports darf fremde/ leere Versionen nicht bestätigen.');
            $assertTrue(($pf['version'] ?? null) === $contractClass::VERSION,
                $appId . ': product_family.version muss Contract::VERSION deklarieren (Handshake im Capability-Payload).');
        }

        // Wiring: Application registriert die Capability, Listener nutzt ProductFamily::FAMILY.
        $applicationSource = (string)file_get_contents($repo . '/lib/AppInfo/Application.php');
        $assertTrue(str_contains($applicationSource, 'registerCapability(') && str_contains($applicationSource, 'ProductFamilyCapability::class'),
            $appId . ': Application.php muss die ProductFamilyCapability registrieren.');
        $listenerFile = $repo . '/lib/Listener/StandaloneNavigationListener.php';
        if (is_file($listenerFile)) {
            $listenerSource = (string)file_get_contents($listenerFile);
            // Nur Vendor-Subklassen reichen eine Suite an den Vendor-Listener;
            // rein lokale Listener (ältere Piloten) haben keinen Suite-Parameter.
            if (str_contains($listenerSource, 'extends SuiteStandaloneNavigationListener')) {
                $assertTrue(str_contains($listenerSource, 'ProductFamily::FAMILY'), $appId . ': StandaloneNavigationListener muss ProductFamily::FAMILY an den Vendor-Listener reichen.');
            }
        }

        // Capabilities werden von NC via array_replace_recursive pro App-Top-Level-Key gemergt.
        $capabilities = array_replace_recursive($capabilities, $payload);
        $declarations[$appId] = ['family' => $family, 'label' => $label, 'order' => $order, 'route' => $route, 'menu' => $menu];
    }

    // Drift-Prüfung gegen den Bundle-/Release-Katalog (orgsuite/resources/flz-product-catalog.json).
    $catalog = json_decode((string)file_get_contents($workspace . '/orgsuite/resources/flz-product-catalog.json'), true, 512, JSON_THROW_ON_ERROR);
    foreach ($catalog['entries'] as $entry) {
        if (($entry['kind'] ?? '') !== 'product') continue;
        $entryId = $entry['id'];
        $assertTrue(isset($declarations[$entryId]), 'Katalog-Produkt ' . $entryId . ' hat keine ProductFamily-Deklaration im App-Repo.');
        $decl = $declarations[$entryId];
        $assertTrue($decl['family'] === $entry['suite'], $entryId . ': Familie weicht vom Katalog (suite) ab.');
        $assertTrue($decl['order'] === $entry['order'], $entryId . ': Order weicht vom Katalog ab.');
        $assertTrue($decl['route'] === $entry['route'], $entryId . ': Route weicht vom Katalog ab.');
        $assertTrue($decl['label'] === $entry['navigationLabel'], $entryId . ': navigationLabel weicht vom Katalog ab.');
        $assertTrue($decl['menu'] === $entry['menu'], $entryId . ': menu-Flag weicht vom Katalog ab.');
    }

    // OrgSuite liest die Capabilities über den ProductFamilyReader (fail-closed) und
    // projiziert daraus die Suite-Menüs; menu=false-Apps tauchen nicht auf.
    $reader = new ProductFamilyReader(new class($capabilities) extends \OC\CapabilitiesManager {
        public function __construct(private array $caps) {}
        public function getCapabilities(bool $public = false, bool $initialState = false): array { return $this->caps; }
    });
    $menuTargets = $reader->menuTargetsByFamily();
    foreach (ProductFamilyReader::FAMILIES as $familyKey) {
        $expected = array_values(array_filter($declarations, static fn(array $d): bool => $d['family'] === $familyKey && $d['menu']));
        usort($expected, static fn(array $l, array $r): int => [$l['order'], $l['route']] <=> [$r['order'], $r['route']]);
        $actualApps = array_column($menuTargets[$familyKey], 'app');
        $expectedApps = array_keys(array_filter($declarations, static fn(array $d): bool => $d['family'] === $familyKey && $d['menu']));
        sort($expectedApps);
        sort($actualApps);
        $assertTrue($actualApps === $expectedApps, 'Familie ' . $familyKey . ': Menüziele weichen von den menu=true-Deklarationen ab.');
    }
    $l10n = new class implements IL10N {
        public function t(string $text, array $parameters = []): string { return $text; }
    };
    $targets = new SuiteTargetCatalog($reader, $l10n);
    foreach (ProductFamilyReader::FAMILIES as $familyKey) {
        $suiteApps = array_column($targets->forSuite($familyKey), 'app');
        $readerApps = array_column($menuTargets[$familyKey], 'app');
        $assertTrue($suiteApps === $readerApps, 'SuiteTargetCatalog projiziert Familie ' . $familyKey . ' abweichend vom ProductFamilyReader.');
    }
    // Governance-Paar der Datenschutz-Suite bleibt stabil.
    $assertTrue(array_column($targets->forSuite('ds'), 'app') === ['flz_permission_matrix', 'flz_data_protection'],
        'DS-Suite muss genau [flz_permission_matrix, flz_data_protection] führen.');

    // Versionshandshake consumer-seitig (FR-02): eine deklarierte, nicht unterstützte
    // Vertragsversion muss fail-closed verworfen werden (kein Menüziel, keine Rechte).
    $manipulated = $capabilities;
    $manipulated['flzcalendar']['product_family']['version'] = '2.0';
    $manipulatedReader = new ProductFamilyReader(new class($manipulated) extends \OC\CapabilitiesManager {
        public function __construct(private array $caps) {}
        public function getCapabilities(bool $public = false, bool $initialState = false): array { return $this->caps; }
    });
    $manipulatedTargets = $manipulatedReader->menuTargetsByFamily();
    $assertTrue(!in_array('flzcalendar', array_column($manipulatedTargets['flz'], 'app'), true),
        'Ein Capability-Eintrag mit deklarierter, nicht unterstützter Version (2.0) darf kein Menüziel werden (fail-closed).');
    $assertTrue(in_array('flzcalendar', array_column($menuTargets['flz'], 'app'), true),
        'Ohne Manipulation muss flzcalendar als Menüziel erscheinen (Kontrollfall).');

    echo 'ProductFamily-V1-Vertrag geprüft: ' . count($declarations) . ' Apps deklarieren Familie+Capability, Katalog driftfrei, OrgSuite liest nur aus' . PHP_EOL;
}
