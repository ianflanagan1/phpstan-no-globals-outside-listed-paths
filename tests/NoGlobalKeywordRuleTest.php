<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoGlobalsOutsideListedPaths\Tests;

use IanFlanagan\PhpstanRules\NoGlobalsOutsideListedPaths\ListedPaths;
use IanFlanagan\PhpstanRules\NoGlobalsOutsideListedPaths\NoGlobalKeywordRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoGlobalKeywordRule>
 */
final class NoGlobalKeywordRuleTest extends RuleTestCase
{
    private string $workingDirectory = __DIR__ . '/';

    /**
     * @var list<string>
     */
    private array $paths = ['data/none/*', 'data/listed/*'];

    public function test_global_state_is_reported_outside_the_listed_paths_and_in_a_trait_used_inside_them(): void
    {
        $this->analyse([__DIR__ . '/data/globals.php', __DIR__ . '/data/listed/Listed.php'], [
            ['`global` reads global state, which any code can change.', 9, 'Keep the value in an object, and pass that to the code that needs it.'],
        ]);
    }

    public function test_no_pattern_allows_a_file_outside_the_working_directory(): void
    {
        $this->workingDirectory = __DIR__ . '/data/listed';
        $this->paths = ['*'];

        $this->analyse([__DIR__ . '/data/globals.php', __DIR__ . '/data/listed/Listed.php'], [
            ['`global` reads global state, which any code can change.', 9, 'Keep the value in an object, and pass that to the code that needs it.'],
        ]);
    }

    #[Override]
    protected function getRule(): Rule
    {
        return new NoGlobalKeywordRule(new ListedPaths($this->workingDirectory, $this->paths));
    }
}
