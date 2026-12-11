<?php

declare(strict_types=1);

namespace OCP\EventDispatcher {
    class Event {
        public function __construct() {}
    }

    interface IEventDispatcher {
        public function dispatchTyped(object $event): void;
    }
}

namespace {
    use OCA\FlzAkut\Service\CapacityGateway;
    use OCA\FlzKapazitaet\PublicApi\V1\AssistantContext;
    use OCA\FlzKapazitaet\PublicApi\V1\AssistantContextQueryEvent;
    use OCA\FlzKapazitaet\PublicApi\V1\CapacityInterval;
    use OCA\FlzKapazitaet\PublicApi\V1\CapacityQueryEvent;
    use OCP\EventDispatcher\IEventDispatcher;

    $workspace = dirname(__DIR__);
    $prefixes = [
        'OCA\\FlzKapazitaet\\' => $workspace . '/flz_kapazitaet/lib/',
        'OCA\\FlzAkut\\' => $workspace . '/flz_akut/lib/',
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

    $noListeners = new class implements IEventDispatcher {
        public function dispatchTyped(object $event): void {}
    };
    $throwing = new class implements IEventDispatcher {
        public function dispatchTyped(object $event): void
        {
            throw new RuntimeException('synthetic dispatcher failure');
        }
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

    // --- Provider-seitige Event-Semantik (flz_kapazitaet V1) ---
    try {
        new CapacityQueryEvent($end, $start, ['u1']);
        throw new RuntimeException('CapacityQueryEvent akzeptiert ungültigen Zeitraum.');
    } catch (InvalidArgumentException) {
    }
    $event = new CapacityQueryEvent($start, $end, ['u1']);
    $event->add(new CapacityInterval('u-unbekannt', '2026-12-14', 'frueh'));
    $event->add(new CapacityInterval('u1', '2026-12-20', 'frueh')); // Tag außerhalb des Zeitraums
    $assertSame([], $event->capacities(), 'CapacityQueryEvent nimmt unbekannte UIDs und nicht überlappende Tage nicht auf.');
    $event->add(new CapacityInterval('u1', '2026-12-14', 'FRUEH,tag'));
    $assertSame(['frueh,tag'], array_map(static fn($c) => $c->restriction(), $event->capacities()), 'CapacityQueryEvent normalisiert Einschränkungen nicht kanonisch.');

    try {
        new CapacityInterval('u1', '14.12.2026', 'frueh');
        throw new RuntimeException('CapacityInterval akzeptiert ungültiges Tagesformat.');
    } catch (InvalidArgumentException) {
    }
    try {
        new CapacityInterval('u1', '2026-12-14', 'bogus');
        throw new RuntimeException('CapacityInterval akzeptiert ungültige Einschränkung.');
    } catch (InvalidArgumentException) {
    }

    // AssistantContextQueryEvent (provider-seitig reserviert, noch ohne Consumer).
    $ctxEvent = new AssistantContextQueryEvent(['u1']);
    $ctxEvent->add(new AssistantContext('u-unbekannt'));
    $assertSame([], $ctxEvent->contexts(), 'AssistantContextQueryEvent nimmt unbekannte UIDs nicht auf.');
    try {
        new AssistantContext('u1', '2026-12-14x');
        throw new RuntimeException('AssistantContext akzeptiert ungültiges Einstiegsdatum.');
    } catch (InvalidArgumentException) {
    }
    $ctxEvent->add(new AssistantContext('u1', '2026-01-05', true, 'Team A'));
    $assertSame(['u1'], array_keys($ctxEvent->contexts()), 'AssistantContextQueryEvent nimmt bekannte UID nicht auf.');

    // --- Consumer fail-closed (flz_akut CapacityGateway) ---
    $gateway = new CapacityGateway($noListeners);
    $shifts = [['starts_at' => '2026-12-14T08:00:00+00:00', 'ends_at' => '2026-12-14T16:00:00+00:00']];
    $assertSame([], $gateway->forShifts($shifts, ['u1']), 'CapacityGateway liefert ohne Listener keine Daten.');
    $assertSame([], $gateway->forShifts([], ['u1']), 'CapacityGateway liefert bei leeren Schichten nichts.');
    $assertSame([], $gateway->forShifts($shifts, []), 'CapacityGateway liefert bei leeren UIDs nichts.');
    $assertSame([], (new CapacityGateway($throwing))->forShifts($shifts, ['u1']), 'CapacityGateway fängt Provider-Fehler nicht fail-closed ab.');

    // Positivfall: aktiver Listener füllt das Event.
    $withListener->listeners[] = static function (object $event): void {
        if ($event instanceof CapacityQueryEvent) {
            $event->add(new CapacityInterval('u1', '2026-12-14', 'nacht', 'Vertretung'));
        }
    };
    $active = new CapacityGateway($withListener);
    $assertSame(
        [['uid' => 'u1', 'day' => '2026-12-14', 'restriction' => 'nacht', 'note' => 'Vertretung']],
        $active->forShifts($shifts, ['u1']),
        'CapacityGateway sieht aktive Provider-Kapazität nicht.',
    );

    echo 'Kapazitäts-Event-V1-Vertrag geprüft (fail-closed): flz_kapazitaet -> flz_akut' . PHP_EOL;
}
