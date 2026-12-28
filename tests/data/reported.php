<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data;

use ArrayObject;
use stdClass;

final readonly class Money
{
    public function __construct(private int $pence)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return (array) $this;                                  // reported
    }
}

enum Suit
{
    case Hearts;
}

interface Priced
{
}

/**
 * @template T of object
 * @param T $templated
 * @param list<int>|Money $listOrMoney
 */
function casts(
    Money $money,
    ?Money $nullable,
    Priced $interface,
    object $object,
    Money|string $either,
    stdClass|Money $openOrNot,
    Suit $suit,
    ArrayObject $phps,
    iterable $iterable,
    callable $callable,
    array|Money $listOrMoney,
    object $templated,
    mixed $mixed,
): void {
    var_dump((array) $money);                                  // reported
    var_dump((array) $nullable);                               // reported
    var_dump((array) $interface);                              // reported
    var_dump((array) $object);                                 // reported
    var_dump((array) $either);                                 // reported
    var_dump((array) $openOrNot);                              // reported
    var_dump((array) $suit);                                   // reported
    var_dump((array) $phps);                                   // reported
    var_dump((array) $iterable);                               // reported
    var_dump((array) $callable);                               // reported
    var_dump((array) $listOrMoney);                            // reported
    var_dump((array) $templated);                              // reported

    if (is_object($mixed)) {
        var_dump((array) $mixed);                              // reported
    }

    if ($mixed instanceof Money) {
        var_dump((array) $mixed);                              // reported
    }

    $arrow = static fn (Money $money): array => (array) $money;   // reported
}
