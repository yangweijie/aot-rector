<?php

declare(strict_types=1);

use Aot\Rector\Rules\ClosureRefParamToRefvalRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([ClosureRefParamToRefvalRector::class]);
