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

        public function registerServiceAlias(string $alias, string $service): void {}
        public function registerMiddleware(string $middleware): void {}
        public function registerNotifierService(string $notifier): void {}
        public function registerCapability(string $capability): void {}
    }

    /** Existing app-local architecture prose owns applicability; no central exception list is kept. */
    function hasDocumentedNonApplicability(string $architecture, string $provider): bool
    {
        $text = preg_replace('/\s+/', ' ', $architecture);
        $name = preg_quote($provider, '/');
        if (preg_match('/' . $name . '[^.!?]{0,240}(?:nicht anwendbar|not applicable)|No `?' . $name . '`? is applicable/i', $text) === 1)
        {
            return true;
        }
        if ($provider === 'ProcessingMetadataProvider')
        {
            return preg_match('/(?:kein|no)\s+`?resources\/privacy-processing\.json`?/i', $architecture) === 1;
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
    foreach ([['', false], ['PersonalDataProvider and PermissionProvider are not applicable. No resources/privacy-processing.json.', false]] as [$architecture, $hasCatalog])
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
    if (hasDocumentedNonApplicability('PersonalDataProvider is implemented. PermissionProvider is not applicable.', 'PersonalDataProvider'))
    {
        throw new RuntimeException('Non-applicability must apply to the named contract itself.');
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
