<?php

declare(strict_types=1);

namespace Aot\Rector\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Stmt\Expression;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Converts dynamic variable access ($$var) to array access ($arr[$key]).
 *
 * AOT compiler does not support $$var syntax. This rule replaces patterns like:
 *   $$name = 'value';
 *   echo $$name;
 * With:
 *   $vars['name'] = 'value';
 *   echo $vars['name'];
 */
final class DollarDollarToArrayAccessRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Convert $$var dynamic variables to array access for AOT compatibility',
            [
                new CodeSample(
                    <<<'CODE'
<?php
$name = 'foo';
$$name = 'hello';
CODE
                    ,
                    <<<'CODE'
<?php
$name = 'foo';
$vars['foo'] = 'hello';
CODE
                ),
            ]
        );
    }

    public function getNodeTypes(): array
    {
        return [
            Node\Expr\Assign::class,
            Node\Expr\Variable::class,
            Node\Expr\PostDec::class,
            Node\Expr\PostInc::class,
            Node\Expr\PreDec::class,
            Node\Expr\PreInc::class,
            Node\Expr\AssignOp::class,
        ];
    }

    public function refactor(Node $node): ?Node
    {
        if ($node instanceof Node\Expr\Assign) {
            return $this->refactorAssign($node);
        }

        // Handle ++/-- operations on dynamic variables
        $varNode = null;
        if ($node instanceof Node\Expr\PostDec || $node instanceof Node\Expr\PostInc
            || $node instanceof Node\Expr\PreDec || $node instanceof Node\Expr\PreInc
        ) {
            $varNode = $node->var;
        }

        if ($node instanceof Node\Expr\AssignOp) {
            $varNode = $node->var;
        }

        if ($varNode instanceof Node\Expr\Variable && $varNode->name instanceof Node\Expr) {
            return new Node\Expr\Assign(
                new ArrayDimFetch(new Variable('_dyn_vars'), $varNode->name),
                $node->expr ?? new Node\Scalar\LNumber(1)
            );
        }

        return null;
    }

    private function refactorAssign(Node\Expr\Assign $assign): ?Node
    {
        // Detect: $$varName = value  →  $assign->var is a Variable whose name is a Variable
        if ($assign->var instanceof Node\Expr\Variable && $assign->var->name instanceof Node\Expr) {
            return new Node\Expr\Assign(
                new ArrayDimFetch(new Variable('_dyn_vars'), $assign->var->name),
                $assign->expr
            );
        }

        return null;
    }
}
