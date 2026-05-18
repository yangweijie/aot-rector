<?php

declare(strict_types=1);

use Aot\Rector\Rules\DollarDollarToArrayAccessRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([DollarDollarToArrayAccessRector::class]);
