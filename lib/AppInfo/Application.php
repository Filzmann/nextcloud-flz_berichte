<?php

declare(strict_types=1);

namespace OCA\FlzBerichte\AppInfo;

use OCA\FlzBerichte\Listener\SuiteViewProviderListener;
use OCA\FlzBerichte\Privacy\BerichteProviderListener;
use OCA\FlzDataProtection\PublicApi\V1\RegisterProcessingMetadataProvidersEvent;
use OCA\OrgSuite\PublicApi\V1\RegisterSuiteViewProvidersEvent;

use OCA\FlzBerichte\Listener\DemoContentStateChangedListener;
use OCA\FlzBerichte\Listener\StandaloneNavigationListener;
use OCP\App\IAppManager;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCA\FlzBerichte\Vendor\Filzmann\Shared\Event\DemoContentStateChangedEvent;
use OC\CapabilitiesManager;
use OCP\IL10N;
use OCP\INavigationManager;
use OCP\IURLGenerator;
use OCP\IUserSession;
use OCP\Navigation\Events\LoadAdditionalEntriesEvent;
use Throwable;

final class Application extends App implements IBootstrap {
    public const APP_ID = 'flz_berichte';

    public function __construct(array $urlParams = []) {
        require_once dirname(__DIR__, 2) . '/vendor/flz-shared/php/vendor/autoload.php';
        parent::__construct(self::APP_ID, $urlParams);
    }

    public function register(IRegistrationContext $context): void
    {
        $context->registerEventListener(RegisterSuiteViewProvidersEvent::class, SuiteViewProviderListener::class);
        $context->registerEventListener(RegisterProcessingMetadataProvidersEvent::class, BerichteProviderListener::class);
        $context->registerCapability(\OCA\FlzBerichte\Capability\ProductFamilyCapability::class);
        // Standalone-Navigation konsumiert das zentrale SuiteNavigation-Modul aus
        // flz_shared 0.5.0 (Vendor-Bundle); der orgsuite-SuiteMenuCapability-Vertrag
        // wird ausschließlich über die öffentliche OCP-Capabilities-API gelesen.
        $context->registerService(StandaloneNavigationListener::class, static function ($c): StandaloneNavigationListener {
            try {
                $capabilities = $c->get(CapabilitiesManager::class);
            } catch (Throwable) {
                // Kein auflösbarer CapabilitiesManager: Listener fällt auf leere Capabilities zurück.
                $capabilities = null;
            }
            return new StandaloneNavigationListener(
                $c->get(IUserSession::class),
                $c->get(IAppManager::class),
                $c->get(INavigationManager::class),
                $capabilities,
                $c->get(IURLGenerator::class),
                $c->get(IL10N::class),
            );
        });
        $context->registerEventListener(LoadAdditionalEntriesEvent::class, StandaloneNavigationListener::class);
        // Gemeinsamer Demo-Content-Vertrag V1 (DC-01): zentraler Aktiv-/Deaktivierungs-Status wird app-eigen abgebildet.
        $context->registerEventListener(DemoContentStateChangedEvent::class, DemoContentStateChangedListener::class);
    }

    public function boot(\OCP\AppFramework\Bootstrap\IBootContext $context): void {}
}
