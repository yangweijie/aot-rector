<?php

declare(strict_types=1);

namespace Aot\Rector\Tests\Rules;

use Aot\Rector\Tests\AotRectorTestCase;
use PHPUnit\Framework\Attributes\Test;

class ClosureRefParamTest extends AotRectorTestCase
{
    protected string $ruleConfigPath = __DIR__ . '/Config/closure_ref_param.php';

    #[Test]
    public function skip_closure_without_ref(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/ClosureRefParam/skip_no_ref.php.inc');
    }

    #[Test]
    public function annotate_closure_with_ref_param(): void
    {
        $this->doTestFile(__DIR__ . '/Fixtures/ClosureRefParam/closure_with_ref_param.php.inc');
    }
}
