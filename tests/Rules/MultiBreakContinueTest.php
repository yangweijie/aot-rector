<?php

declare(strict_types=1);

namespace Aot\Rector\Tests\Rules;

use Aot\Rector\Tests\AotRectorTestCase;
use PHPUnit\Framework\Attributes\Test;

class MultiBreakContinueTest extends AotRectorTestCase
{
    protected string $ruleConfigPath = __DIR__ . '/Config/multi_break_continue.php';

    #[Test]
    public function skip_single_level_break(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/MultiBreakContinue/single_level_break.php.inc');
    }

    #[Test]
    public function annotate_multi_level_break(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/MultiBreakContinue/multi_level_break.php.inc');
    }

    #[Test]
    public function annotate_multi_level_continue(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/MultiBreakContinue/multi_level_continue.php.inc');
    }
}
