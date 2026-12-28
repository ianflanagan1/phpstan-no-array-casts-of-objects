<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data;

use Closure;
use stdClass;

/**
 * @template T
 * @param T $templated
 * @param array<string, mixed> $map
 */
function allowed(
    ?string $text,
    int|float|bool $scalar,
    array $map,
    stdClass $decoded,
    ?stdClass $decodedOrNull,
    Closure $closure,
    mixed $mixed,
    $untyped,
    mixed $templated,
    object $object,
): void {
    var_dump((array) $text, (array) $scalar, (array) $map, (array) null, (array) [1]);
    var_dump((array) $decoded, (array) $decodedOrNull, (array) $closure);
    var_dump((array) $mixed, (array) $untyped, (array) $templated);
    var_dump((string) $text, (object) $map, (int) $scalar);

    if ($object instanceof stdClass) {
        var_dump((array) $object);
    }
}

function decoded(string $json): void
{
    $document = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

    var_dump((array) $document);

    if (is_array($document)) {
        var_dump((array) $document['tags']);
    }

    var_dump((array) json_decode($json));
}

function neverReturns(): never
{
    exit;
}

function unreachable(): void
{
    var_dump((array) neverReturns());
}
