<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoGlobalsOutsideListedPaths;

use PHPStan\Analyser\Scope;

/**
 * The files where global state is allowed
 */
final readonly class ListedPaths
{
    /**
     * @param string $workingDirectory the directory the patterns start from
     * @param list<string> $paths fnmatch() patterns
     */
    public function __construct(private string $workingDirectory, private array $paths)
    {
    }

    public function hold(Scope $scope): bool
    {
        // PHPStan reads a trait's code as part of each class that uses it, with that class's file
        // as the scope's.
        $file = $scope->getTraitReflection()?->getFileName() ?? $scope->getFile();
        $directory = rtrim($this->workingDirectory, '/') . '/';

        if (!str_starts_with($file, $directory)) {
            return false;
        }

        $relative = substr($file, strlen($directory));

        foreach ($this->paths as $path) {
            if (fnmatch($path, $relative)) {
                return true;
            }
        }

        return false;
    }
}
