<?php

declare(strict_types=1);

return [
    'providerRegistrations' => [],
    'uiPath' => '/index.php/apps/flz_berichte/',
    'preGrantUiStatuses' => [200],
    'postGrantUiStatuses' => [200],
    // Native Nextcloud administration intentionally grants no domain access.
    'grantService' => null,
    'permissionProbe' => null,
    'apiSmokes' => [],
];
