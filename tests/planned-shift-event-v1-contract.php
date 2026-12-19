<?php

declare(strict_types=1);

namespace OCP\EventDispatcher {
    class Event {
        public function __construct() {}
    }

    interface IEventListener {
        public function handle(Event $event): void;
    }

    interface IEventDispatcher {
        public function dispatchTyped(object $event): void;
    }
}

namespace OCP {
    interface IDBConnection {}
}

namespace OCP\App {
    interface IAppManager {
        public function getEnabledApps(): array;
    }
}

namespace {
    use OCA\FlzPlaner\Listener\PlannedShiftQueryListener;
    use OCA\FlzPlaner\PublicApi\V1\PlannedShiftQueryEvent;
    use OCA\FlzPlaner\PublicApi\V1\PlannedShiftSummary;
    use OCA\FlzPlaner\Repository\ShiftPlanRepository;
    use OCA\FlzPrognose\Service\HeadcountForecastService;
    use OCA\FlzPrognose\Service\OrganizationSnapshotGateway;
    use OCA\FlzPrognose\Service\PlanerTeamGateway;
    use OCP\EventDispatcher\IEventDispatcher;

    $workspace = dirname(__DIR__);
    $prefixes = [
        'OCA\\FlzPlaner\\' => $workspace . '/flzplaner/lib/',
        'OCA\\FlzPrognose\\' => $workspace . '/flz_prognose/lib/',
    ];
    spl_autoload_register(static function (string $class) use ($prefixes): void {
        foreach ($prefixes as $prefix => $directory) {
            if (!str_starts_with($class, $prefix)) continue;
            $file = $directory . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) require_once $file;
            return;
        }
    });

    $assertSame = static function (mixed $expected, mixed $actual, string $message): void {
        if ($expected !== $actual) {
            throw new RuntimeException($message . ' Erwartet: ' . var_export($expected, true) . '; erhalten: ' . var_export($actual, true));
        }
    };

    $start = new DateTimeImmutable('2026-12-01T00:00:00+00:00');
    $end = new DateTimeImmutable('2027-02-01T00:00:00+00:00');

    // --- Provider-seitige Event-Semantik (flzplaner V1) ---
    try {
        new PlannedShiftQueryEvent($end, $start);
        throw new RuntimeException('PlannedShiftQueryEvent akzeptiert invertierten Zeitraum.');
    } catch (InvalidArgumentException) {
    }
    $event = new PlannedShiftQueryEvent($start, $end, ['team-a']);
    $event->add(new PlannedShiftSummary('team-b', '2026-12', 3)); // nicht angefragt
    $event->add(new PlannedShiftSummary('team-a', '2027-06', 3)); // Monat außerhalb des Zeitraums
    $assertSame([], $event->summaries(), 'PlannedShiftQueryEvent nimmt nicht angefragte Teams und nicht überlappende Monate nicht auf.');
    $event->add(new PlannedShiftSummary('team-a', '2026-12', 8));
    $assertSame([['teamCode' => 'team-a', 'month' => '2026-12', 'plannedShifts' => 8]], array_map(static fn($s) => $s->toArray(), $event->summaries()), 'PlannedShiftQueryEvent liefert nur passende Aggregate.');
    $assertSame('1.0', (new PlannedShiftSummary('team-a', '2026-12', 1))->contractVersion(), 'PlannedShiftSummary muss contractVersion 1.0 ausweisen.');
    foreach ([['', '2026-12', 1], ['team-a', '2026-1', 1], ['team-a', '2026-12', -1]] as $args) {
        try {
            new PlannedShiftSummary(...$args);
            throw new RuntimeException('PlannedShiftSummary akzeptiert ungültige Werte: ' . json_encode($args));
        } catch (InvalidArgumentException) {
        }
    }

    // --- Provider-Listener antwortet aus dem Plan (Fake-Repository) ---
    $repo = new class extends ShiftPlanRepository {
        public function __construct() {}
        public function distinctTeamCodes(): array { return ['team-a']; }
        public function countEnabledSlots(string $teamCode, string $month): int { return $month === '2026-12' ? 8 : 0; }
    };
    $listener = new PlannedShiftQueryListener($repo);
    $allEvent = new PlannedShiftQueryEvent($start, $end);
    $listener->handle($allEvent);
    $assertSame(
        [['teamCode' => 'team-a', 'month' => '2026-12', 'plannedShifts' => 8], ['teamCode' => 'team-a', 'month' => '2027-01', 'plannedShifts' => 0]],
        array_map(static fn($s) => $s->toArray(), $allEvent->summaries()),
        'PlannedShiftQueryListener muss je Team und Monat im Zeitraum aggregieren (auch 0).'
    );

    // --- Consumer fail-closed (flz_prognose HeadcountForecastService) ---
    $noListeners = new class implements IEventDispatcher {
        public function dispatchTyped(object $event): void {}
    };
    $throwing = new class implements IEventDispatcher {
        public function dispatchTyped(object $event): void { throw new RuntimeException('synthetic dispatcher failure'); }
    };
    $orgFake = new class extends OrganizationSnapshotGateway {
        public function __construct() {}
        public function snapshot(): array { return ['status' => 'AVAILABLE', 'ebGroup' => 'EB', 'areaKeys' => ['b1']]; }
    };
    $teamsFake = new class extends PlanerTeamGateway {
        public function __construct() {}
        public function teamsWithMembers(array $bureauKeys): array { return ['status' => 'AVAILABLE', 'teams' => ['team-a' => ['u1', 'u2', 'u3', 'u4', 'u5']]]; }
    };
    $service = new HeadcountForecastService($noListeners, $orgFake, $teamsFake);
    $result = $service->forecast('2026-12-01', '2026-12-31');
    $assertSame([], $result['rows'], 'Ohne Provider-Listener darf die Prognose keine Zeilen liefern (fail-closed).');
    $assertSame(0, $result['suppressedCells'], 'Ohne Soll-Daten gibt es keine Unterdrückung.');
    $assertSame(5, $result['minGroupSize'], 'Die k-Anonymitätsschwelle muss ausgewiesen werden.');

    $failing = new HeadcountForecastService($throwing, $orgFake, $teamsFake);
    $assertSame([], $failing->forecast('2026-12-01', '2026-12-31')['rows'], 'Provider-Fehler müssen fail-closed abgefangen werden.');

    // Positivfall: Listener befüllt das Event, Consumer aggregiert mit k >= 5
    $withListener = new class implements IEventDispatcher {
        public function dispatchTyped(object $event): void {
            if ($event instanceof PlannedShiftQueryEvent) {
                $event->add(new PlannedShiftSummary('team-a', '2026-12', 9));
            }
        }
    };
    $active = new HeadcountForecastService($withListener, $orgFake, $teamsFake);
    $rows = $active->forecast('2026-12-01', '2026-12-31')['rows'];
    $assertSame([['teamCode' => 'team-a', 'month' => '2026-12', 'members' => 5, 'plannedShifts' => 9, 'reportedDays' => 0, 'gap' => 9, 'coverage' => 0.0]], $rows, 'Consumer muss Soll aus dem Event als Aggregat übernehmen (inkl. Abdeckungsquote, ZM-03).');

    echo 'Planned-Shift-Event-V1-Vertrag geprüft (fail-closed): flzplaner -> flz_prognose' . PHP_EOL;
}
