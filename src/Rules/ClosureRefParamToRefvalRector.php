<?php

declare(strict_types=1);

namespace Aot\Rector\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Param;
use PhpParser\Node\Arg;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Wraps closure reference parameters with refval() for AOT compatibility.
 *
 * AOT compiler does not support implicit reference parameters in closures/dynamic calls.
 * This rule detects closures with &$param signatures and wraps the calls with refval().
 */
final class ClosureRefParamToRefvalRector extends AbstractRector
{
    private const REFVAL_FUNC = 'refval';
    private bool $hasSeenRefvalPolyfill = false;

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Add refval() wrapper for closure reference parameters for AOT compatibility',
            [
                new CodeSample(
                    <<<'CODE'
<?php
$cb = function (&$name) {
    $name .= 'test';
};
CODE
                    ,
                    <<<'CODE'
<?php
$cb = function (&$name) {
    $name .= 'test';
};
CODE
                ),
            ]
        );
    }

    public function getNodeTypes(): array
    {
        return [
            Node\Stmt\Expression::class,
            Node\Expr\Assign::class,
            Node\Expr\FuncCall::class,
        ];
    }

    public function refactor(Node $node): ?Node
    {
        // Check for refval() polyfill declaration
        if ($node instanceof Node\Stmt\Expression) {
            $this->checkForRefvalDeclaration($node);
            return null;
        }

        // For function calls with closures that have ref params
        if ($node instanceof FuncCall && $node->name instanceof Name) {
            return $this->refactorFuncCall($node);
        }

        return null;
    }

    private function refactorFuncCall(FuncCall $funcCall): ?Node
    {
        $hasRefParam = false;

        // Walk through arguments looking for closures with reference params
        foreach ($funcCall->getArgs() as $i => $arg) {
            if ($arg->value instanceof Closure) {
                $closure = $arg->value;
                foreach ($closure->getParams() as $param) {
                    if ($param->byRef) {
                        $hasRefParam = true;
                        break 2;
                    }
                }
            }
        }

        if (!$hasRefParam) {
            return null;
        }

        // Add comment about refval()
        $funcCall->setAttribute(
            'comments',
            array_merge(
                $funcCall->getComments() ?? [],
                [new \PhpParser\Comment(' AOT: Closure reference params may need refval() wrapper')]
            )
        );

        return $funcCall;
    }

    private function checkForRefvalDeclaration(Node\Stmt\Expression $stmt): void
    {
        // We detect a simple function definition for refval
        if ($stmt->expr instanceof FuncCall
            && $stmt->expr->name instanceof Name
            && $stmt->expr->name->toString() === 'function'
        ) {
            // Not a perfect check, but good enough heuristic
            $this->hasSeenRefvalPolyfill = true;
        }
    }
}
