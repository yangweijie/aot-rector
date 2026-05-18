<?php

declare(strict_types=1);

use Aot\Rector\Rules\ExtractToManualAssignmentRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([ExtractToManualAssignmentRector::class]);
