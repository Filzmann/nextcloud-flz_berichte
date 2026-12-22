<?php

declare(strict_types=1);

namespace OCP\EventDispatcher
{
    class Event {}
    interface IEventListener {}
}

namespace OCP\AppFramework
{
    class App
    {
        public function __construct(string $appId, array $params = []) {}
    }
}

namespace OCP\AppFramework\Bootstrap
{
    interface IRegistrationContext {}
    interface IBootstrap {}
}

namespace
{
    use OCA\FlzBerichte\AppInfo\Application;
    use OCA\FlzDataProtection\PublicApi\V1\RegisterProcessingMetadataProvidersEvent;
    use OCP\AppFramework\Bootstrap\IRegistrationContext;
    use OCP\EventDispatcher\Event;

    $context = new class implements IRegistrationContext
    {
        public array $listeners = [];

        public function registerEventListener(string $event, string $listener): void
        {
            $this->listeners[$event] = $listener;
        }

        public function registerService(string $name, callable $factory): void {}
        public function registerCapability(string $name): void {}
    };
    (new Application())->register($context);
    $event = new RegisterProcessingMetadataProvidersEvent();
    $listener = $context->listeners[$event::class] ?? null;
    if ($listener !== null)
    {
        $handler = new $listener();
        $handler->handle(new Event());
        $handler->handle($event);
    }
    $provider = $event->providers()[Application::APP_ID] ?? null;
    if ($provider === null || $provider->catalog()->processingIds() !== ['report_view_visibility'])
    {
        throw new RuntimeException('Die Verarbeitung der Demo-Sichtbarkeit fehlt beim Datenschutz-Center.');
    }
    $catalog = $provider->catalog()->toArray();
    if ($catalog['app_id'] !== Application::APP_ID
        || $catalog['processings'][0]['legal_basis']['status'] !== 'PRIVACY-DECISION-REQUIRED'
        || $catalog['processings'][0]['backup']['relevance'] !== 'not_applicable')
    {
        throw new RuntimeException('Die Sichtprüfung darf weder eine Rechtsgrundlage noch gespeicherte Daten voraussetzen.');
    }
}
