<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoGlobalsOutsideListedPaths;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\Variable;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports each use of `$GLOBALS` in a file outside the listed paths
 *
 * @implements Rule<Variable>
 */
final readonly class NoGlobalsArrayRule implements Rule
{
    public function __construct(private ListedPaths $allowed)
    {
    }

    #[Override]
    public function getNodeType(): string
    {
        return Variable::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->name !== 'GLOBALS' || $this->allowed->hold($scope)) {
            return [];
        }

        return [
            RuleErrorBuilder::message('`$GLOBALS` is global state, which any code can change.')
                ->identifier('noGlobalsOutsideListedPaths.array')
                ->tip('Keep the value in an object, and pass that to the code that needs it.')
                ->build(),
        ];
    }
}
