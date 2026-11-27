<?php

declare(strict_types=1);

namespace OCA\FlzBerichte\AppInfo;

use OCA\FlzBerichte\Listener\StandaloneNavigationListener;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\Navigation\Events\LoadAdditionalEntriesEvent;

final class Application extends App implements IBootstrap {
    public const APP_ID = 'flz_berichte';

    public function __construct(array $urlParams = []) { parent::__construct(self::APP_ID, $urlParams); }

    public function register(IRegistrationContext $context): void {
        $context->registerEventListener(LoadAdditionalEntriesEvent::class, StandaloneNavigationListener::class);
    }

    public function boot(\OCP\AppFramework\Bootstrap\IBootContext $context): void {}
}
