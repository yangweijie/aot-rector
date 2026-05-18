<?php

declare(strict_types=1);

use Aot\Rector\Rules\ClosureRefParamToRefvalRector;
use Aot\Rector\Rules\DollarDollarToArrayAccessRector;
use Aot\Rector\Rules\ExtractToManualAssignmentRector;
use Aot\Rector\Rules\FreeCodeToFunctionRector;
use Aot\Rector\Rules\MultiBreakContinueRector;
use Aot\Rector\Rules\StringNullByteRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([
        DollarDollarToArrayAccessRector::class,
        ExtractToManualAssignmentRector::class,
        MultiBreakContinueRector::class,
        StringNullByteRector::class,
        FreeCodeToFunctionRector::class,
        ClosureRefParamToRefvalRector::class,
    ]);
