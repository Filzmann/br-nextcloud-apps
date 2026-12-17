<?php

declare(strict_types=1);

namespace OCP\AppFramework
{
    class App
    {
        public function __construct(string $appId, array $urlParams = []) {}
    }
}

namespace OCP\AppFramework\Bootstrap
{
    interface IBootContext {}
    interface IBootstrap
    {
        public function register(IRegistrationContext $context): void;
        public function boot(IBootContext $context): void;
    }
    interface IRegistrationContext
    {
        public function registerEventListener(string $event, string $listener, int $priority = 0): void;
        public function registerService(string $name, callable $factory, bool $shared = true): void;
        public function registerServiceAlias(string $alias, string $service): void;
        public function registerMiddleware(string $middleware): void;
        public function registerNotifierService(string $notifier): void;
        public function registerCapability(string $capability): void;
    }
}

namespace OCP\EventDispatcher
{
    class Event {}
    interface IEventListener
    {
        public function handle(Event $event): void;
    }
}

namespace
{
    use OCP\AppFramework\Bootstrap\IRegistrationContext;

    /** The probe executes registration only; it does not resolve services or start Nextcloud. */
    final class ProviderRegistrationProbe implements IRegistrationContext
    {
        public array $listeners = [];

        public function registerEventListener(string $event, string $listener, int $priority = 0): void
        {
            $this->listeners[$event][] = $listener;
        }

        public function registerService(string $name, callable $factory, bool $shared = true): void {}
        public function registerServiceAlias(string $alias, string $service): void {}
        public function registerMiddleware(string $middleware): void {}
        public function registerNotifierService(string $notifier): void {}
        public function registerCapability(string $capability): void {}
    }

    /** Only explicit contract declarations count; nearby prose and missing files prove no exemption. */
    function hasDocumentedNonApplicability(string $architecture, string $provider): bool
    {
        $name = '`?(?:PersonalDataProvider|ProcessingMetadataProvider|PermissionProvider)`?';
        $subject = $name . '(?:\s*(?:,|und|and)\s*' . $name . ')*';
        $declaration = '/(?:^|(?<=[.!?;:\n]))[ \t]*(?:'
            . '(?:Ein(?: eigener)?\s+)?(?<german>' . $subject . ')\s+'
            . '(?:gegen den öffentlichen flz_data_protection-V1-Vertrag\s+)?'
            . '(?:ist|sind)\s+(?:aktuell\s+|derzeit\s+|für den aktuellen Umfang\s+)?nicht anwendbar'
            . '|(?<english>' . $subject . ')\s+(?:is|are) not applicable'
            . '|No\s+(?<negative>' . $name . ')\s+is applicable(?: to the initial scope)?'
            . ')[.!?:](?=\s|$)/u';
        preg_match_all($declaration, $architecture, $matches, PREG_SET_ORDER);
        foreach ($matches as $match)
        {
            foreach (['german', 'english', 'negative'] as $group)
            {
                preg_match_all('/PersonalDataProvider|ProcessingMetadataProvider|PermissionProvider/', $match[$group] ?? '', $names);
                if (in_array($provider, $names[0], true))
                {
                    return true;
                }
            }
        }
        return false;
    }

    /** @return array<string, string> */
    function registrationCoverage(array $listeners, string $architecture, bool $hasCatalog): array
    {
        $contracts = [
            'PersonalDataProvider' => 'OCA\\FlzDataProtection\\PublicApi\\V1\\RegisterPersonalDataProvidersEvent',
            'ProcessingMetadataProvider' => 'OCA\\FlzDataProtection\\PublicApi\\V1\\RegisterProcessingMetadataProvidersEvent',
            'PermissionProvider' => 'OCA\\FlzPermissionMatrix\\PublicApi\\V1\\RegisterPermissionProvidersEvent',
        ];
        $coverage = [];
        foreach ($contracts as $provider => $event)
        {
            if (($listeners[$event] ?? []) !== [])
            {
                if ($provider === 'ProcessingMetadataProvider' && !$hasCatalog)
                {
                    throw new RuntimeException('ProcessingMetadataProvider is registered without its canonical catalog.');
                }
                $coverage[$provider] = 'registered';
            }
            elseif (hasDocumentedNonApplicability($architecture, $provider))
            {
                if ($provider === 'ProcessingMetadataProvider' && $hasCatalog)
                {
                    throw new RuntimeException('ProcessingMetadataProvider: catalog without provider registration contradicts documented non-applicability.');
                }
                $coverage[$provider] = 'not-applicable-documented';
            }
            else
            {
                throw new RuntimeException($provider . ': UNKNOWN — registration or app-local non-applicability evidence is missing.');
            }
        }
        return $coverage;
    }

    // Negative fixtures protect against silently skipping a newly registered app.
    $allNonApplicable = 'PersonalDataProvider and PermissionProvider are not applicable. ProcessingMetadataProvider is not applicable.';
    foreach ([
        ['', false],
        [$allNonApplicable, false],
    ] as [$architecture, $hasCatalog])
    {
        try
        {
            registrationCoverage([], $architecture, $hasCatalog);
            if ($architecture === '')
            {
                throw new LogicException('An undocumented app unexpectedly passed provider coverage.');
            }
        }
        catch (RuntimeException $error)
        {
            if ($architecture !== '')
            {
                throw $error;
            }
        }
    }
    foreach ([
        ['PersonalDataProvider is implemented. PermissionProvider is not applicable.', 'PersonalDataProvider'],
        ['PersonalDataProvider ist anwendbar, PermissionProvider ist nicht anwendbar.', 'PersonalDataProvider'],
        ['No resources/privacy-processing.json is present yet because its implementation is pending.', 'ProcessingMetadataProvider'],
        ['PersonalDataProvider may become not applicable after review.', 'PersonalDataProvider'],
    ] as [$architecture, $provider])
    {
        if (hasDocumentedNonApplicability($architecture, $provider))
        {
            throw new RuntimeException('Unproven non-applicability was accepted for ' . $provider . ': ' . $architecture);
        }
    }
    try
    {
        registrationCoverage([], $allNonApplicable, true);
        throw new LogicException('A catalog without provider registration unexpectedly passed as not applicable.');
    }
    catch (RuntimeException $error)
    {
        if (!str_contains($error->getMessage(), 'catalog without provider registration'))
        {
            throw $error;
        }
    }
    try
    {
        registrationCoverage(
            ['OCA\\FlzDataProtection\\PublicApi\\V1\\RegisterProcessingMetadataProvidersEvent' => ['Listener']],
            'PersonalDataProvider and PermissionProvider are not applicable.',
            false,
        );
        throw new LogicException('A registered Processing provider without its catalog unexpectedly passed.');
    }
    catch (RuntimeException $error)
    {
        if (!str_contains($error->getMessage(), 'without its canonical catalog'))
        {
            throw $error;
        }
    }

    $workspace = dirname(__DIR__);
    $handle = fopen($workspace . '/config/workspace-repositories.tsv', 'r');
    if ($handle === false)
    {
        throw new RuntimeException('The canonical workspace inventory is unavailable.');
    }
    $apps = [];
    while (($entry = fgetcsv($handle, 0, "\t", '"', '')) !== false)
    {
        if (($entry[1] ?? null) !== 'app')
        {
            continue;
        }
        $root = $workspace . '/' . $entry[0];
        $info = simplexml_load_file($root . '/appinfo/info.xml');
        $namespace = (string)$info->namespace;
        if ($namespace === '')
        {
            throw new RuntimeException($entry[0] . ': app namespace is missing.');
        }
        $apps[$entry[0]] = ['root' => $root, 'prefix' => 'OCA\\' . $namespace . '\\'];
    }
    fclose($handle);
    if ($apps === [])
    {
        throw new RuntimeException('The canonical inventory contains no deployable apps.');
    }
    spl_autoload_register(static function (string $class) use ($apps): void
    {
        foreach ($apps as $app)
        {
            if (str_starts_with($class, $app['prefix']))
            {
                $file = $app['root'] . '/lib/' . str_replace('\\', '/', substr($class, strlen($app['prefix']))) . '.php';
                if (is_file($file))
                {
                    require_once $file;
                }
                return;
            }
        }
    });

    foreach ($apps as $path => $app)
    {
        $class = $app['prefix'] . 'AppInfo\\Application';
        $context = new ProviderRegistrationProbe();
        (new $class())->register($context);
        $architecture = (string)file_get_contents($app['root'] . '/docs/architecture.md');
        try
        {
            $coverage = registrationCoverage($context->listeners, $architecture, is_file($app['root'] . '/resources/privacy-processing.json'));
            foreach ($context->listeners as $event => $listeners)
            {
                if (!preg_match('/\\\\Register(?:PersonalData|ProcessingMetadata|Permission)ProvidersEvent$/', $event))
                {
                    continue;
                }
                foreach ($listeners as $listener)
                {
                    if (!is_subclass_of($listener, \OCP\EventDispatcher\IEventListener::class))
                    {
                        throw new RuntimeException('Registered provider listener cannot be loaded: ' . $listener);
                    }
                }
            }
        }
        catch (RuntimeException $error)
        {
            throw new RuntimeException($path . ': ' . $error->getMessage(), 0, $error);
        }
        echo $path . ': ' . json_encode($coverage, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . PHP_EOL;
    }
    echo 'Provider registration coverage: OK (registration/applicability evidence only; behavior remains app-local).' . PHP_EOL;
}
