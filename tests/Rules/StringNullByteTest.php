<?php

declare(strict_types=1);

namespace Aot\Rector\Tests\Rules;

use Aot\Rector\Tests\AotRectorTestCase;
use PHPUnit\Framework\Attributes\Test;

class StringNullByteTest extends AotRectorTestCase
{
    protected string $ruleConfigPath = __DIR__ . '/Config/string_null_byte.php';

    #[Test]
    public function replace_single_null_byte(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/StringNullByte/simple_null_byte.php.inc');
    }

    #[Test]
    public function replace_multiple_null_bytes(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/StringNullByte/multiple_null_bytes.php.inc');
    }

    #[Test]
    public function skip_string_without_null(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/StringNullByte/skip_no_null.php.inc');
    }
}
