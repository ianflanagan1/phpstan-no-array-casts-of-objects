# phpstan-no-array-casts-of-objects

A PHPStan rule that reports an `(array)` cast of an object. The array holds the object's private and protected properties too, under keys such as `"\0Money\0pence"`, so the cast reads what the class hides, and code that uses the array depends on it.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-array-casts-of-objects
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-array-casts-of-objects/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

An `(array)` cast of an expression that is an object or may be one: a class or interface, `object`, a nullable or a union with one, `callable`, and `iterable`, which may be a `Traversable`. The identifier is `noArrayCastsOfObjects.cast`.

```php
function row(Money $money): array
{
    return (array) $money;       // reported: return ['pence' => $money->pence]
}

function all(iterable $items): array
{
    return (array) $items;       // reported: return iterator_to_array($items)
}
```

## What it allows

- a cast of what can't be an object: `(array) $textOrNull`
- a cast of a `stdClass`, whose properties are all public, such as an object `json_decode()` returns
- a cast of a `Closure`, which PHP puts in an array whole
- a cast of `mixed`, or of a template type with no bound. PHPStan has `mixed` for each value in a decoded JSON document, and none is an object where the document was decoded to arrays. Once code tests that the value is an object, with `is_object()` or `instanceof`, its cast is reported.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
