<?php

declare(strict_types=1);

namespace Aot\Rector\Tests;

use Rector\Testing\PHPUnit\AbstractRectorTestCase;

/**
 * Base test case for AOT Rector rules.
 *
 * Subclasses set $this->ruleConfigPath before running tests.
 */
class AotRectorTestCase extends AbstractRectorTestCase
{
    protected string $ruleConfigPath = '';

    public function provideConfigFilePath(): string
    {
        return $this->ruleConfigPath;
    }
}
