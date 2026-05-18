<?php

declare(strict_types=1);

namespace Aot\Rector\Rules;

use PhpParser\Node;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Converts literal null bytes (\0) in double-quoted strings to chr(0) concatenation.
 *
 * AOT compiler does not support literal \0 in double-quoted strings.
 * This rule replaces "hello\0world" with "hello" . chr(0) . "world".
 */
final class StringNullByteRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace literal \\0 in strings with chr(0) for AOT compatibility',
            [
                new CodeSample(
                    <<<'CODE'
<?php
$a = "hello\0world";
CODE
                    ,
                    <<<'CODE'
<?php
$a = "hello" . chr(0) . "world";
CODE
                ),
            ]
        );
    }

    public function getNodeTypes(): array
    {
        return [String_::class];
    }

    public function refactor(Node $node): ?Node
    {
        if (!$node instanceof String_) {
            return null;
        }

        // Check if the string contains \0 (null byte)
        if (!str_contains($node->value, "\0")) {
            return null;
        }

        // Split the string by null bytes and create a concatenation chain
        $parts = explode("\0", $node->value);

        if (count($parts) <= 1) {
            return null;
        }

        // Build concat expression: "part1" . chr(0) . "part2" . chr(0) . "part3"
        $expr = null;
        $lastIdx = count($parts) - 1;

        for ($i = 0; $i <= $lastIdx; $i++) {
            $stringPart = new String_($parts[$i], [
                'kind' => $node->getAttribute('kind', String_::KIND_DOUBLE_QUOTED),
            ]);

            if ($expr === null) {
                $expr = $stringPart;
            } else {
                $expr = new Node\Expr\BinaryOp\Concat($expr, $stringPart);
            }

            // Add chr(0) between parts (except after the last part)
            if ($i < $lastIdx) {
                $chrZero = new Node\Expr\FuncCall(
                    new Node\Name('chr'),
                    [new Node\Arg(new Node\Scalar\LNumber(0))]
                );
                $expr = new Node\Expr\BinaryOp\Concat($expr, $chrZero);
            }
        }

        return $expr;
    }
}
