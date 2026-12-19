<?php

declare(strict_types=1);

namespace OCP\Capabilities {
    if (!interface_exists(ICapability::class)) {
        interface ICapability {
            /** @return array<string, mixed> */
            public function getCapabilities(): array;
        }
    }
}

namespace OCP\AppFramework {
    if (!class_exists(App::class)) {
        class App {
            public function __construct(protected string $appId, array $urlParams = []) {}
        }
    }
}

namespace OCP\AppFramework\Bootstrap {
    if (!interface_exists(IBootstrap::class)) {
        interface IBootstrap {}
    }
}

namespace {
    $workspace = dirname(__DIR__);
    $registryFile = $workspace . '/docs/contracts/public-v1-registry.md';

    $fail = static function (string $message): void {
        throw new RuntimeException('Public-V1-Registry verletzt: ' . $message);
    };
    $assertTrue = static function (bool $condition, string $message) use ($fail): void {
        if (!$condition) $fail($message);
    };
    $assertSame = static function (mixed $expected, mixed $actual, string $message) use ($fail): void {
        if ($expected !== $actual) $fail($message . ' Erwartet: ' . var_export($expected, true) . '; erhalten: ' . var_export($actual, true));
    };

    // App-Inventar aus dem kanonischen Workspace-Manifest.
    $rows = file($workspace . '/config/workspace-repositories.tsv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($rows === false) $fail('workspace-repositories.tsv nicht lesbar.');
    $repos = []; // appId => ['path' =>, 'kind' =>]
    foreach ($rows as $row) {
        $cols = explode("\t", $row);
        if ($cols[0] === 'path') continue;
        // Bibliothek (flz_shared) hat app_id '-' im Manifest; dort ist der Pfad die ID.
        $id = ($cols[2] === '-' || $cols[2] === '') ? $cols[0] : $cols[2];
        $repos[$id] = ['path' => $cols[0], 'kind' => $cols[1]];
    }

    // --- Registry einlesen (Markdown-Tabelle: | App-ID | Vertrag | Version | Handshake | Quelle | Doku |) ---
    $assertTrue(is_file($registryFile), 'Kanonische Registry docs/contracts/public-v1-registry.md fehlt.');
    $registry = []; // appId => ['version' =>, 'quelle' =>, 'handshake' =>]
    foreach (file($registryFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        if (!str_starts_with($line, '|')) continue;
        $cells = array_map(static fn(string $c): string => trim($c, " \t`"), explode('|', $line));
        array_shift($cells); array_pop($cells); // führende/leere Spalte vom ersten/letzten |
        if (($cells[0] ?? '') === '' || $cells[0] === 'App-ID') continue;
        if (str_starts_with($cells[0], '---')) continue;
        $assertTrue(count($cells) >= 6, 'Registry-Zeile muss 6 Spalten haben: ' . $line);
        $appId = $cells[0];
        $assertTrue(!isset($registry[$appId]), 'Doppelter Registry-Eintrag für ' . $appId . '.');
        $registry[$appId] = ['vertrag' => $cells[1], 'version' => $cells[2], 'handshake' => $cells[3], 'quelle' => $cells[4], 'doku' => $cells[5]];
    }
    $assertTrue($registry !== [], 'Registry enthält keine Einträge.');

    // --- Vorwärts: jeder Registry-Eintrag muss gegen das App-Repo prüfen ---
    $prefixes = [];
    spl_autoload_register(static function (string $class) use (&$prefixes): void {
        foreach ($prefixes as $prefix => $directory) {
            if (!str_starts_with($class, $prefix)) continue;
            $file = $directory . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) require_once $file;
            return;
        }
    });
    foreach ($registry as $appId => $entry) {
        $assertTrue(isset($repos[$appId]), $appId . ': nicht im workspace-repositories.tsv registriert.');
        $repo = $workspace . '/' . $repos[$appId]['path'];
        $assertTrue(is_dir($repo), $appId . ': Repo-Pfad fehlt: ' . $repos[$appId]['path']);
        // Quelle ist workspace-relativ (mit Repo-Pfad) oder repo-relativ.
        $quelle = $entry['quelle'];
        $quelleFile = str_starts_with($quelle, $repos[$appId]['path'] . '/')
            ? $workspace . '/' . $quelle
            : $repo . '/' . $quelle;
        if (str_contains($quelle, 'Contract.php')) {
            // Handshake über Contract-Klasse: Datei existiert, APP_ID/VERSION/supports stimmen.
            $assertTrue(str_ends_with($quelle, 'lib/PublicApi/V1/Contract.php'), $appId . ': Contract-Quelle muss lib/PublicApi/V1/Contract.php sein, ist: ' . $quelle);
            $contractFile = $quelleFile;
            $assertTrue(is_file($contractFile), $appId . ': Contract-Datei fehlt: ' . $quelle);
            $source = (string)file_get_contents($contractFile);
            $assertTrue(preg_match('/^namespace (OCA\\\\[A-Za-z0-9_]+)\\\\PublicApi\\\\V1;/m', $source, $ns) === 1,
                $appId . ': Contract.php deklariert keinen OCA\\...\\PublicApi\\V1-Namespace.');
            $prefix = $ns[1] . '\\';
            $prefixes[$prefix] = $repo . '/lib/';
            require_once $contractFile;
            $class = $prefix . 'PublicApi\\V1\\Contract';
            $assertTrue(class_exists($class), $appId . ': Contract-Klasse nicht ladbar.');
            $assertSame($appId, constant($class . '::APP_ID'), $appId . ': Contract::APP_ID muss der App-ID entsprechen.');
            $assertSame($entry['version'], constant($class . '::VERSION'), $appId . ': Contract::VERSION muss der Registry-Version entsprechen.');
            $assertTrue($class::supports($entry['version']), $appId . ': Contract::supports muss die eigene VERSION bestätigen.');
            foreach (['', '0.9', '2.0', '1.0.0'] as $foreign) {
                $assertTrue(!$class::supports($foreign), $appId . ': Contract::supports darf fremde Version nicht bestätigen: ' . $foreign);
            }
            // Hat die App eine ProductFamilyCapability, muss diese die Vertragsversion deklarieren.
            $capabilityFile = $repo . '/lib/Capability/ProductFamilyCapability.php';
            if (is_file($capabilityFile)) {
                require_once $capabilityFile;
                $capClass = $prefix . 'Capability\\ProductFamilyCapability';
                $assertTrue(class_exists($capClass), $appId . ': ProductFamilyCapability nicht ladbar.');
                $payload = (new $capClass())->getCapabilities();
                $assertSame([$appId], array_keys($payload), $appId . ': Capability-Top-Level-Key muss die App-ID sein.');
                $assertSame($class::VERSION, $payload[$appId]['product_family']['version'] ?? null,
                    $appId . ': product_family.version muss Contract::VERSION deklarieren.');
            }
        } elseif ($repos[$appId]['kind'] === 'library') {
            // Bibliothek (flz_shared): Paketversion als Quelle.
            $assertTrue(is_file($quelleFile), $appId . ': Paketversions-Datei fehlt: ' . $quelle);
            $assertSame($entry['version'], trim((string)file_get_contents($quelleFile)), $appId . ': Paketversion muss der Registry-Version entsprechen.');
        } else {
            // Ohne Contract-Klasse: die Quelle muss existieren (Capability- oder Doku-Pfad).
            $assertTrue(str_contains($quelle, '/'), $appId . ': Quelle muss ein Repo-Pfad sein: ' . $quelle);
            $assertTrue(is_file($quelleFile) || is_dir($quelleFile), $appId . ': Quelle existiert nicht im Repo: ' . $quelle);
        }
    }

    // --- Rückwärts: jedes App-Repo mit öffentlicher V1-Grenze muss in der Registry stehen ---
    foreach ($repos as $appId => $meta) {
        if ($meta['kind'] !== 'app' && $meta['kind'] !== 'library') continue;
        $repo = $workspace . '/' . $meta['path'];
        $hasContract = is_file($repo . '/lib/PublicApi/V1/Contract.php');
        $hasPublicApi = is_dir($repo . '/lib/PublicApi/V1') && count(glob($repo . '/lib/PublicApi/V1/*.php') ?: []) > 0;
        $hasCapability = is_file($repo . '/lib/Capability/ProductFamilyCapability.php');
        if ($hasContract || $hasPublicApi || $hasCapability || $meta['kind'] === 'library') {
            $assertTrue(isset($registry[$appId]), $appId . ': App mit öffentlicher V1-Grenze (Contract.php=' . var_export($hasContract, true)
                . ', PublicApi=' . var_export($hasPublicApi, true) . ', ProductFamilyCapability=' . var_export($hasCapability, true)
                . ') fehlt in der Registry docs/contracts/public-v1-registry.md.');
        }
        if ($hasContract) {
            $assertTrue(str_contains($registry[$appId]['quelle'], 'Contract.php'),
                $appId . ': Registry-Quelle muss auf lib/PublicApi/V1/Contract.php verweisen.');
        }
    }

    echo 'Public-V1-Registry geprüft: ' . count($registry) . ' Einträge, Handshake und Version gegen die App-Repos verifiziert' . PHP_EOL;
}
