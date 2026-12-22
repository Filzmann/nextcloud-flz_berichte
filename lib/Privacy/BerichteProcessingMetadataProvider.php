<?php

declare(strict_types=1);

namespace OCA\FlzBerichte\Privacy;

use OCA\FlzBerichte\ProductFamily\ProductFamily;
use OCA\FlzBerichte\PublicApi\V1\Contract;
use OCA\FlzDataProtection\PublicApi\V1\ProcessingMetadataCatalog;
use OCA\FlzDataProtection\PublicApi\V1\ProcessingMetadataProvider;
use OCA\FlzDataProtection\PublicApi\V1\ProcessingMetadataProviderDescriptor;

final class BerichteProcessingMetadataProvider implements ProcessingMetadataProvider
{
    public function descriptor(): ProcessingMetadataProviderDescriptor
    {
        return new ProcessingMetadataProviderDescriptor(Contract::APP_ID, ProductFamily::NAVIGATION_LABEL, '1.0');
    }

    public function catalog(): ProcessingMetadataCatalog
    {
        $json = file_get_contents(dirname(__DIR__, 2) . '/resources/privacy-processing.json');
        if ($json === false)
        {
            throw new \DomainException('Der Verarbeitungskatalog ist nicht verfügbar.');
        }
        return ProcessingMetadataCatalog::fromArray(json_decode($json, true, 512, JSON_THROW_ON_ERROR));
    }
}
