# phpstan-no-globals-outside-listed-paths

PHPStan rules that report the `global` keyword and `$GLOBALS`. Any code can change a global variable, so what a function that reads one gives depends on all the code that ran before it. For static properties and variables, which are global state too, see [phpstan-no-static-state-outside-listed-paths](https://github.com/ianflanagan1/phpstan-no-static-state-outside-listed-paths).

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-globals-outside-listed-paths
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-globals-outside-listed-paths/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## Parameters

`paths`: where global state is allowed, such as a project's tests. It is empty by default. Each is an `fnmatch()` pattern from the directory PHPStan runs in, and its `*` matches a `/` too, so `tests/*` is every file under `tests/`.

```neon
parameters:
    noGlobalsOutsideListedPaths:
        paths:
            - tests/*
```

## What it reports

| Identifier | Reports |
|---|---|
| `noGlobalsOutsideListedPaths.keyword` | A `global` statement |
| `noGlobalsOutsideListedPaths.array` | `$GLOBALS`, read or written |

A trait's code is judged by the trait's own file, wherever the class that uses it is.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
