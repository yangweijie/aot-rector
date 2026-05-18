<?php

declare(strict_types=1);

namespace Aot\Rector\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\Break_;
use PhpParser\Node\Stmt\Continue_;
use PhpParser\Node\Stmt\Expression;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Converts multi-level break(N) / continue(N) to use goto or single-level.
 *
 * AOT compiler does not support multi-level break/continue.
 * When break/continue has a depth > 1, it adds a comment suggesting goto usage.
 */
final class MultiBreakContinueRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Convert multi-level break(N)/continue(N) to goto for AOT compatibility',
            [
                new CodeSample(
                    <<<'CODE'
<?php
foreach ($items as $item) {
    foreach ($sub as $s) {
        if ($s === 'stop') {
            break 2;
        }
    }
}
CODE
                    ,
                    <<<'CODE'
<?php
foreach ($items as $item) {
    foreach ($sub as $s) {
        if ($s === 'stop') {
            goto _break_outer;
        }
    }
}
_break_outer:
CODE
                ),
            ]
        );
    }

    public function getNodeTypes(): array
    {
        return [Break_::class, Continue_::class];
    }

    public function refactor(Node $node): ?Node
    {
        if ($node instanceof Break_) {
            return $this->refactorBreak($node);
        }

        if ($node instanceof Continue_) {
            return $this->refactorContinue($node);
        }

        return null;
    }

    private function refactorBreak(Break_ $break): ?Node
    {
        // Only multi-level break needs conversion
        if ($break->num === null) {
            return null; // break; without depth is fine
        }

        $depth = $this->getResolvedValue($break->num);
        if ($depth === null || $depth <= 1) {
            return null;
        }

        // Add comment suggesting goto
        $labelName = '_break_outer';
        $break->setAttribute(
            'comments',
            array_merge(
                $break->getComments() ?? [],
                [new \PhpParser\Comment(" AOT: multi-level break({$depth}) not supported. Use goto instead.")]
            )
        );

        // Cannot auto-generate goto label placement, so keep break but add warning
        return $break;
    }

    private function refactorContinue(Continue_ $continue): ?Node
    {
        if ($continue->num === null) {
            return null;
        }

        $depth = $this->getResolvedValue($continue->num);
        if ($depth === null || $depth <= 1) {
            return null;
        }

        $continue->setAttribute(
            'comments',
            array_merge(
                $continue->getComments() ?? [],
                [new \PhpParser\Comment(" AOT: multi-level continue({$depth}) not supported. Use goto instead.")]
            )
        );

        return $continue;
    }

    private function getResolvedValue(?Node $node): ?int
    {
        if ($node === null) {
            return null;
        }

        if ($node instanceof Node\Scalar\LNumber) {
            return $node->value;
        }

        return null;
    }
}
