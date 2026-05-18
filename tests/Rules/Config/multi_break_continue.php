<?php

declare(strict_types=1);

use Aot\Rector\Rules\MultiBreakContinueRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([MultiBreakContinueRector::class]);
