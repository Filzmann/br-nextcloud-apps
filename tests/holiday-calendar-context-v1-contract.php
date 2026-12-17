<?php

declare(strict_types=1);

namespace OCP\App {
    interface IAppManager {
        public function getEnabledApps(): array;
    }
}

namespace Psr\Log {
    interface LoggerInterface {
        public function warning(string $message, array $context = []): void;
    }
}

namespace {
    use OCA\FlzOrganization\PublicApi\V1\CalendarContextSnapshot;
    use OCA\FlzOrganization\PublicApi\V1\Contract;
    use OCA\FlzOrganization\PublicApi\V1\HolidayCalendarSnapshot;
    use OCA\FlzUrlaub\Service\OrganizationHolidayCalendarService;

    $workspace = dirname(__DIR__);

    $assertSame = static function (mixed $expected, mixed $actual, string $message): void {
        if ($expected !== $actual) {
            throw new RuntimeException($message . ' Erwartet: ' . var_export($expected, true) . '; erhalten: ' . var_export($actual, true));
        }
    };

    // Nur flzurlaub laden — die flz_organization-Vertragsklassen duerfen in Phase A
    // absichtlich nicht autoloadbar sein (Provider fehlt = Standalone).
    spl_autoload_register(static function (string $class) use ($workspace): void {
        $prefix = 'OCA\\FlzUrlaub\\';
        if (str_starts_with($class, $prefix)) {
            $file = $workspace . '/flzurlaub/lib/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) require_once $file;
        }
    });

    $appsEnabled = new class implements \OCP\App\IAppManager {
        public function getEnabledApps(): array { return ['flzurlaub', 'flz_organization']; }
    };
    $appsDisabled = new class implements \OCP\App\IAppManager {
        public function getEnabledApps(): array { return ['flzurlaub']; }
    };
    $logger = new class implements \Psr\Log\LoggerInterface {
        public function warning(string $message, array $context = []): void {}
    };

    // --- Phase A: Consumer fail-closed ohne Provider-Klassen / ohne aktivierte App ---
    $service = new OrganizationHolidayCalendarService($appsEnabled, $logger);
    $assertSame(null, $service->forYear(2026), 'Ohne autoloadbare flz_organization-V1-Klassen muss der Consumer null liefern (fail-closed).');
    $serviceOff = new OrganizationHolidayCalendarService($appsDisabled, $logger);
    $assertSame(null, $serviceOff->forYear(2026), 'Ohne aktivierte Provider-App muss der Consumer null liefern (fail-closed).');
    try {
        $service->forYear(1999);
        throw new RuntimeException('forYear akzeptiert ungültiges Jahr.');
    } catch (InvalidArgumentException) {
    }

    // --- Phase B: Provider-seitige Snapshot-Semantik (echte flz_organization-Klassen) ---
    spl_autoload_register(static function (string $class) use ($workspace): void {
        $prefix = 'OCA\\FlzOrganization\\';
        if (str_starts_with($class, $prefix)) {
            $file = $workspace . '/flz_organization/lib/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) require_once $file;
        }
    });

    $assertSame(true, Contract::supports('1.0'), 'Contract.supports muss 1.0 bestätigen.');
    $assertSame(false, Contract::supports('2.0'), 'Contract.supports muss fremde Versionen ablehnen.');

    foreach (['fresh', 'current', 'stale', 'unavailable'] as $status) {
        $snapshot = new HolidayCalendarSnapshot(2026, 'Europe/Berlin', $status, ['2026-12-25'], '2026-12-01T10:00:00+00:00');
        $assertSame('1.0', $snapshot->contractVersion(), 'HolidayCalendarSnapshot muss contractVersion 1.0 ausweisen.');
        $assertSame($status, $snapshot->cacheStatus(), 'Der Cachestatus muss unverändert durchgereicht werden.');
    }
    try {
        new HolidayCalendarSnapshot(2026, 'Europe/Berlin', 'bogus', [], null);
        throw new RuntimeException('HolidayCalendarSnapshot akzeptiert ungültigen Cachestatus.');
    } catch (InvalidArgumentException) {
    }
    // stale bleibt verwendbar, unavailable nicht — das ist die Vertragsregel für Consumer.
    $assertSame(true, (new HolidayCalendarSnapshot(2026, 'Europe/Berlin', 'stale', [], null))->isUsable(), 'stale muss als verwendbar gelten (Cache-Treffer mit Verfallsdatum).');
    $assertSame(false, (new HolidayCalendarSnapshot(2026, 'Europe/Berlin', 'unavailable', [], null))->isUsable(), 'unavailable darf nicht verwendet werden.');
    $assertSame(true, (new HolidayCalendarSnapshot(2026, 'Europe/Berlin', 'fresh', [], null))->isUsable(), 'fresh muss verwendbar sein.');
    try {
        new HolidayCalendarSnapshot(2026, 'Europe/Berlin', 'fresh', ['25.12.2026'], null);
        throw new RuntimeException('HolidayCalendarSnapshot akzeptiert ungültiges Feiertagsdatum.');
    } catch (InvalidArgumentException) {
    }
    $context = new CalendarContextSnapshot('DE', 'DE-BE', 'Europe/Berlin');
    $assertSame('1.0', $context->contractVersion(), 'CalendarContextSnapshot muss contractVersion 1.0 ausweisen.');
    $assertSame('DE', $context->countryCode(), 'CalendarContextSnapshot muss den Ländercode liefern.');

    // --- Phase C: Consumer-Quelltexte erzwingen die Cache-Regel serverseitig ---
    foreach ([
        'flzurlaub' => $workspace . '/flzurlaub/lib/Service/OrganizationHolidayCalendarService.php',
        'flzcalendar' => $workspace . '/flzcalendar/lib/Service/OrganizationRuntime.php',
    ] as $app => $file) {
        $source = (string)file_get_contents($file);
        if (!str_contains($source, 'isUsable')) {
            throw new RuntimeException("Consumer {$app} prüft isUsable() nicht — unavailable-Cache würde durchschlagen.");
        }
        if (!str_contains($source, 'contractVersion')) {
            throw new RuntimeException("Consumer {$app} prüft die Vertragsversion nicht.");
        }
    }

    echo 'Holiday-Calendar-/Calendar-Context-V1-Vertrag geprüft (Cache-Status, fail-closed): flz_organization -> flzurlaub, flzcalendar' . PHP_EOL;
}
