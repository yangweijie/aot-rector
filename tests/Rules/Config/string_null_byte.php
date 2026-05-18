<?php

declare(strict_types=1);

use Aot\Rector\Rules\StringNullByteRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([StringNullByteRector::class]);
