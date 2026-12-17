<?php

declare(strict_types=1);

namespace OCP {
    interface IAppConfig {
        public function getValueString(string $appId, string $key, string $default = ''): string;
        public function setValueString(string $appId, string $key, string $value): void;
    }

    final class Server {
        public static mixed $service = null;
        public static function get(string $name): mixed { return self::$service; }
    }
}

namespace OCP\App {
    interface IAppManager {
        /** @return list<string> */
        public function getEnabledApps(): array;
    }
}

namespace OCP\EventDispatcher {
    class Event {
        public function __construct() {}
    }

    interface IEventDispatcher {
        public function dispatchTyped(object $event): void;
    }
}

namespace Psr\Log {
    interface LoggerInterface {
        public function emergency($message, array $context = []): void;
        public function alert($message, array $context = []): void;
        public function critical($message, array $context = []): void;
        public function error($message, array $context = []): void;
        public function warning($message, array $context = []): void;
        public function notice($message, array $context = []): void;
        public function info($message, array $context = []): void;
        public function debug($message, array $context = []): void;
        public function log($level, $message, array $context = []): void;
    }
}

namespace OCA\FlzOrganization\AppInfo {
    final class Application {
        public const APP_ID = 'flz_organization';
    }
}

namespace {
    use OCA\FlzPermissionMatrix\Service\OrganizationSnapshotService as MatrixOrganizationSnapshotService;
    use OCA\FlzOrganization\Organization\OrganizationSettingsService;
    use OCA\FlzOrganization\PublicApi\V1\OrganizationSnapshot;
    use OCA\FlzOrganization\PublicApi\V1\OrganizationSnapshotService;
    use OCP\App\IAppManager;
    use OCP\Server;
    use Psr\Log\LoggerInterface;

    $workspace = dirname(__DIR__);
    $prefixes = [
        'OCA\\FlzOrganization\\' => $workspace . '/flz_organization/lib/',
        'OCA\\FlzPermissionMatrix\\' => $workspace . '/flz_permission_matrix/lib/',
        'OCA\\FlzUrlaub\\' => $workspace . '/flzurlaub/lib/',
        'OCA\\FlzCalendar\\' => $workspace . '/flzcalendar/lib/',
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

    $config = new class implements \OCP\IAppConfig {
        public array $values = [];
        public function getValueString(string $appId, string $key, string $default = ''): string {
            return $this->values[$appId][$key] ?? $default;
        }
        public function setValueString(string $appId, string $key, string $value): void {
            $this->values[$appId][$key] = $value;
        }
    };
    $apps = new class implements IAppManager {
        public array $enabled = ['flz_organization'];
        public function getEnabledApps(): array { return $this->enabled; }
    };
    $logger = new class implements LoggerInterface {
        public array $warnings = [];
        public function emergency($message, array $context = []): void {}
        public function alert($message, array $context = []): void {}
        public function critical($message, array $context = []): void {}
        public function error($message, array $context = []): void {}
        public function warning($message, array $context = []): void { $this->warnings[] = [$message, $context]; }
        public function notice($message, array $context = []): void {}
        public function info($message, array $context = []): void {}
        public function debug($message, array $context = []): void {}
        public function log($level, $message, array $context = []): void {}
    };

    $settings = new OrganizationSettingsService($config);
    $settings->save($settings->definition()->toArray());
    $provider = new OrganizationSnapshotService($settings);
    $snapshot = $provider->snapshot();
    $assertSame(OrganizationSnapshot::CONTRACT_VERSION, $snapshot->contractVersion(), 'Unerwartete Organisations-Vertragsversion.');
    $assertSame(true, $snapshot->isValid(), 'Der reale Organisationsprovider liefert keinen gültigen Snapshot.');
    $assertSame(false, isset($snapshot->toArray()['members']), 'Der öffentliche Snapshot enthält Mitgliederlisten.');

    Server::$service = $provider;
    $consumer = new MatrixOrganizationSnapshotService($apps, $logger);
    $valid = $consumer->snapshot();
    $assertSame('VALID', $valid['status'], 'Der reale Matrix-Consumer akzeptiert den echten flz_organization-V1-Vertrag nicht.');
    $assertSame(OrganizationSnapshot::CONTRACT_VERSION, $valid['contract_version'], 'Provider und Consumer verwenden unterschiedliche Vertragsversionen.');
    $assertSame($snapshot->checksum(), $valid['checksum'], 'Der Consumer bewahrt die Provider-Prüfsumme nicht.');

    $apps->enabled = ['brtop'];
    $missing = (new MatrixOrganizationSnapshotService($apps, $logger))->snapshot();
    $assertSame('MISSING', $missing['status'], 'Ein fehlender Organisationsprovider wird nicht kontrolliert ausgewiesen.');
    $assertSame([], $missing['roles'], 'Der Matrix-Consumer fällt fälschlich auf einen anderen Provider zurück.');

    $apps->enabled = ['flz_organization'];
    $incompatible = (new class($apps, $logger) extends MatrixOrganizationSnapshotService {
        protected function readProviderSnapshot(): OrganizationSnapshot {
            throw new UnexpectedValueException('synthetic missing V1 provider');
        }
    })->snapshot();
    $assertSame('INCOMPATIBLE', $incompatible['status'], 'Ein aktivierter Provider ohne V1-Service wird nicht inkompatibel ausgewiesen.');
    $assertSame([], $incompatible['areas'], 'Ein inkompatibler Provider liefert Bereichsbedeutungen.');

    $config->values['flz_organization'][OrganizationSettingsService::CONFIG_KEY] = '{invalid';
    $invalid = (new MatrixOrganizationSnapshotService($apps, $logger))->snapshot();
    $assertSame('INVALID', $invalid['status'], 'Beschädigte kanonische Organisationsdaten werden nicht fail-closed ausgewiesen.');
    $assertSame([], $invalid['roles'], 'Beschädigte Organisationsdaten liefern Rollenbedeutungen.');

    $consumerSource = file_get_contents($workspace . '/flz_permission_matrix/lib/Service/OrganizationSnapshotService.php');
    if ($consumerSource === false || str_contains($consumerSource, 'OCA\\LocalBase\\Organization\\')) {
        throw new RuntimeException('Der Matrix-Consumer verwendet weiterhin interne LocalBase-Organisationsklassen.');
    }

    // --- Event-basierte V1-Verträge (FR-02): fail-closed ohne Listener ---
    use OCA\FlzOrganization\PublicApi\V1\AbsenceEmployeeDiscoveryEvent;
    use OCA\FlzOrganization\PublicApi\V1\AbsenceInterval;
    use OCA\FlzOrganization\PublicApi\V1\AbsenceQueryEvent;
    use OCA\FlzOrganization\PublicApi\V1\IntegrationCapabilityQueryEvent;
    use OCA\FlzOrganization\PublicApi\V1\ScheduleConflict;
    use OCA\FlzOrganization\PublicApi\V1\ScheduleConflictQueryEvent;
    use OCA\FlzUrlaub\Service\IntegrationCapabilityGateway;
    use OCA\FlzCalendar\Service\AbsenceService;
    use OCP\EventDispatcher\IEventDispatcher;

    $noListeners = new class implements IEventDispatcher {
        public function dispatchTyped(object $event): void {}
    };
    $withListener = new class implements IEventDispatcher {
        /** @var list<callable> */
        public array $listeners = [];
        public function dispatchTyped(object $event): void
        {
            foreach ($this->listeners as $listener) {
                $listener($event);
            }
        }
    };

    $start = new DateTimeImmutable('2026-12-14T08:00:00+00:00');
    $end = new DateTimeImmutable('2026-12-14T18:00:00+00:00');

    // Provider-seitige Event-Semantik: Validierung und Filterung.
    try {
        new AbsenceQueryEvent($end, $start, ['u1']);
        throw new RuntimeException('AbsenceQueryEvent akzeptiert ungültigen Zeitraum.');
    } catch (InvalidArgumentException) {
    }
    $absenceEvent = new AbsenceQueryEvent($start, $end, ['u1']);
    $absenceEvent->add(new AbsenceInterval('u-unbekannt', $start, $end, AbsenceInterval::STATUS_APPROVED));
    $absenceEvent->add(new AbsenceInterval('u1', $end, $end->add(new DateInterval('P1D')), AbsenceInterval::STATUS_APPROVED));
    $assertSame([], $absenceEvent->absences(), 'AbsenceQueryEvent nimmt unbekannte UIDs und nicht überlappende Intervalle nicht auf.');
    $absenceEvent->add(new AbsenceInterval('u1', $start, $end, AbsenceInterval::STATUS_APPROVED));
    $assertSame(['u1'], array_map(static fn($a) => $a->employeeUid(), $absenceEvent->absences()), 'AbsenceQueryEvent nimmt nur passende Intervalle auf.');

    try {
        new ScheduleConflictQueryEvent('', $start, $end);
        throw new RuntimeException('ScheduleConflictQueryEvent akzeptiert leere UID.');
    } catch (InvalidArgumentException) {
    }
    $assertSame('1.0', (new ScheduleConflictQueryEvent('u1', $start, $end, 'flzcalendar'))->contractVersion(), 'ScheduleConflictQueryEvent meldet falsche Vertragsversion.');
    $conflictEvent = new ScheduleConflictQueryEvent('u1', $start, $end, 'flzcalendar');
    $conflictEvent->add(new ScheduleConflict('shift', $start, $end, 'Eigen', 'flzcalendar'));
    $conflictEvent->add(new ScheduleConflict('appointment', $start, $end, 'Fremd', 'flzurlaub'));
    $assertSame(['flzurlaub'], array_map(static fn($c) => $c->sourceAppId(), $conflictEvent->conflicts()), 'ScheduleConflictQueryEvent filtert Eigenkonflikte des Requesters nicht.');

    $capEvent = new IntegrationCapabilityQueryEvent(['room_booking_write']);
    try {
        $capEvent->provide('', ['room_booking_write']);
        throw new RuntimeException('IntegrationCapabilityQueryEvent akzeptiert leere Provider-ID.');
    } catch (InvalidArgumentException) {
    }
    $capEvent->provide('flzrooms', ['unbekannte_faehigkeit']);
    $assertSame([], $capEvent->available(), 'IntegrationCapabilityQueryEvent meldet ohne Listener keine Fähigkeiten.');

    // Consumer fail-closed: ohne Listener leeres, kontrolliertes Ergebnis (kein Fehler, kein Fallback).
    $gateway = new IntegrationCapabilityGateway($noListeners);
    $assertSame([], $gateway->query(['room_booking_write']), 'Capability-Gateway fällt ohne Provider nicht leer/fail-closed zurück.');
    $absenceService = new AbsenceService($noListeners);
    $assertSame([], $absenceService->query($start, $end, ['u1']), 'AbsenceService liefert ohne Provider keine Daten.');
    $assertSame([], $absenceService->discover($start, $end), 'AbsenceService-Discovery liefert ohne Provider keine UIDs.');

    // Positivfall: aktiver Listener füllt das Event, Consumer sieht die Daten.
    $withListener->listeners[] = static function (object $event): void {
        if ($event instanceof IntegrationCapabilityQueryEvent) {
            $event->provide('flzrooms', ['room_booking_write']);
        }
        if ($event instanceof AbsenceQueryEvent) {
            $event->add(new AbsenceInterval('u1', $event->start(), $event->end(), AbsenceInterval::STATUS_PLANNED));
        }
    };
    $gatewayActive = new IntegrationCapabilityGateway($withListener);
    $assertSame(['room_booking_write' => ['flzrooms']], $gatewayActive->query(['room_booking_write']), 'Capability-Gateway sieht aktive Provider-Fähigkeit nicht.');
    $absenceActive = new AbsenceService($withListener);
    $assertSame(['u1'], array_map(static fn($a) => $a->employeeUid(), $absenceActive->query($start, $end, ['u1'])), 'AbsenceService sieht aktive Provider-Abwesenheit nicht.');

    echo 'Organisationsprovider-V1-Vertrag geprüft: flz_organization -> flz_permission_matrix' . PHP_EOL;
    echo 'Organisations-Event-V1-Verträge geprüft (fail-closed): AbsenceQuery/Discovery, ScheduleConflict, IntegrationCapability -> flzurlaub, flzcalendar' . PHP_EOL;
}
