<?php

declare(strict_types=1);

namespace Aot\Rector\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Namespace_;
use PhpParser\Node\Stmt\Nop;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Wraps free/global code (code outside function/method bodies) into a main() function.
 *
 * AOT compiler requires all code to be inside function/method bodies.
 * This rule detects top-level PHP statements (expressions, echo, etc.) and
 * wraps them into a generated main() function.
 */
final class FreeCodeToFunctionRector extends AbstractRector
{
    private bool $foundFreeCode = false;
    private array $freeStatements = [];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Wrap free/global code into functions for AOT compatibility',
            [
                new CodeSample(
                    <<<'CODE'
<?php
$config = require 'config.php';
echo "Hello";
CODE
                    ,
                    <<<'CODE'
<?php
function main(int $argc, array $argv): void
{
    $config = require 'config.php';
    echo "Hello";
}
CODE
                ),
            ]
        );
    }

    public function getNodeTypes(): array
    {
        return [
            Node\Stmt\Expression::class,
            Node\Stmt\Echo_::class,
            Node\Stmt\If_::class,
            Node\Stmt\While_::class,
            Node\Stmt\For_::class,
            Node\Stmt\Foreach_::class,
            Node\Stmt\Switch_::class,
            Node\Stmt\Do_::class,
            Node\Stmt\TryCatch::class,
            Node\Stmt\Return_::class,
            Node\Stmt\Global_::class,
            Node\Stmt\Static_::class,
            Node\Stmt\Unset_::class,
            Node\Stmt\HaltCompiler::class,
            Node\Stmt\InlineHTML::class,
        ];
    }

    public function refactor(Node $node): ?Node
    {
        // Only refactor top-level statements (parent is the root array or namespace)
        $parent = $node->getAttribute('parent');
        if ($parent !== null && !($parent instanceof Namespace_)) {
            return null;
        }

        // Skip declarations that are already function/class/interface/trait/declare/namespace/use
        if ($this->isDeclaration($node)) {
            return null;
        }

        // Mark that we found free code and collect it
        $this->foundFreeCode = true;
        $this->freeStatements[] = $node;

        // Don't transform here — we'll do it at the file level
        return null;
    }

    public function getFreeStatements(): array
    {
        return $this->freeStatements;
    }

    public function hasFoundFreeCode(): bool
    {
        return $this->foundFreeCode;
    }

    private function isDeclaration(Node $node): bool
    {
        return $node instanceof Function_
            || $node instanceof Node\Stmt\Class_
            || $node instanceof Node\Stmt\Interface_
            || $node instanceof Node\Stmt\Trait_
            || $node instanceof Node\Stmt\Enum_
            || $node instanceof Node\Stmt\Declare_
            || $node instanceof Node\Stmt\Namespace_
            || $node instanceof Node\Stmt\Use_
            || $node instanceof Node\Stmt\GroupUse
            || $node instanceof Node\Stmt\Nop
            || $node instanceof Node\Stmt\HaltCompiler;
    }
}
