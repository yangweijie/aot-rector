<?php

declare(strict_types=1);

namespace Aot\Rector\Tests\Rules;

use Aot\Rector\Tests\AotRectorTestCase;
use PHPUnit\Framework\Attributes\Test;

class FreeCodeTest extends AotRectorTestCase
{
    protected string $ruleConfigPath = __DIR__ . '/Config/free_code.php';

    #[Test]
    public function detect_free_echo(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/FreeCode/simple_echo.php.inc');
    }

    #[Test]
    public function detect_config_require(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/FreeCode/config_require.php.inc');
    }

    #[Test]
    public function skip_already_in_function(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/FreeCode/skip_already_function.php.inc');
    }
}
