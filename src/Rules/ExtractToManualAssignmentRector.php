<?php

declare(strict_types=1);

namespace Aot\Rector\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Expression;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Replaces extract() calls with a harmless assignment + warning comment.
 *
 * AOT compiler does not support extract() because it creates variables at runtime.
 * This rule replaces extract($arr) with $arr (no-op) so it compiles.
 */
final class ExtractToManualAssignmentRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace extract() with no-op expression for AOT compatibility',
            [
                new CodeSample(
                    <<<'CODE'
<?php
extract($data);
CODE
                    ,
                    <<<'CODE'
<?php
// AOT: extract() is not supported. Manually assign variables.
$data;
CODE
                ),
            ]
        );
    }

    public function getNodeTypes(): array
    {
        return [Expression::class];
    }

    public function refactor(Node $node): ?Node
    {
        if (!$node instanceof Expression) {
            return null;
        }

        $expr = $node->expr;
        if (!$expr instanceof FuncCall) {
            return null;
        }

        if (!$expr->name instanceof Name) {
            return null;
        }

        if (strtolower($expr->name->toString()) !== 'extract') {
            return null;
        }

        // Keep the argument as a bare expression (no-op)
        // e.g. extract($data) -> $data;
        $arg = $expr->getArgs()[0] ?? null;
        if ($arg !== null) {
            $node->expr = $arg->value;
        } else {
            // Just a comment
            $node->expr = new String_('extract() removed for AOT compatibility');
        }

        // Add a comment
        $node->setAttribute(
            'comments',
            [new \PhpParser\Comment(' AOT: extract() is not supported. Manually assign variables.')]
        );

        return $node;
    }
}
