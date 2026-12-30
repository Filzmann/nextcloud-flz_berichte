<?php

declare(strict_types=1);

namespace OCA\FlzBerichte\Privacy;

use OCA\FlzDataProtection\PublicApi\V1\RegisterProcessingMetadataProvidersEvent;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;

/** @implements IEventListener<RegisterProcessingMetadataProvidersEvent> */
final class BerichteProviderListener implements IEventListener
{
    public function handle(Event $event): void
    {
        if ($event instanceof RegisterProcessingMetadataProvidersEvent)
        {
            $event->register(new BerichteProcessingMetadataProvider());
        }
    }
}
