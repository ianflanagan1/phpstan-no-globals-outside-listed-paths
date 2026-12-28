<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoGlobalsOutsideListedPaths;

use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\Global_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports each `global` statement in a file outside the listed paths
 *
 * @implements Rule<Global_>
 */
final readonly class NoGlobalKeywordRule implements Rule
{
    public function __construct(private ListedPaths $allowed)
    {
    }

    #[Override]
    public function getNodeType(): string
    {
        return Global_::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        if ($this->allowed->hold($scope)) {
            return [];
        }

        return [
            RuleErrorBuilder::message('`global` reads global state, which any code can change.')
                ->identifier('noGlobalsOutsideListedPaths.keyword')
                ->tip('Keep the value in an object, and pass that to the code that needs it.')
                ->build(),
        ];
    }
}
