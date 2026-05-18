<?php

declare(strict_types=1);

namespace Aot\Rector\Tests\Rules;

use Aot\Rector\Tests\AotRectorTestCase;
use PHPUnit\Framework\Attributes\Test;

class ExtractTest extends AotRectorTestCase
{
    protected string $ruleConfigPath = __DIR__ . '/Config/extract.php';

    #[Test]
    public function replace_simple_extract(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/Extract/simple_extract.php.inc');
    }

    #[Test]
    public function replace_multiple_extract(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/Extract/multiple_extract.php.inc');
    }
}
