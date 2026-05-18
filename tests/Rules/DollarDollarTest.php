<?php

declare(strict_types=1);

namespace Aot\Rector\Tests\Rules;

use Aot\Rector\Tests\AotRectorTestCase;
use PHPUnit\Framework\Attributes\Test;

class DollarDollarTest extends AotRectorTestCase
{
    protected string $ruleConfigPath = __DIR__ . '/Config/dollar_dollar.php';

    #[Test]
    public function convert_simple_assignment(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/DollarDollar/simple_assignment.php.inc');
    }

    #[Test]
    public function convert_multiple_dynamic_vars(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/DollarDollar/multiple_dynamic_vars.php.inc');
    }

    #[Test]
    public function skip_normal_variable(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/DollarDollar/skip_normal_variable.php.inc');
    }
}
