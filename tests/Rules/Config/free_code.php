<?php

declare(strict_types=1);

use Aot\Rector\Rules\FreeCodeToFunctionRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([FreeCodeToFunctionRector::class]);
