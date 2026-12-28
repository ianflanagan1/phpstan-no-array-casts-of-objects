<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoArrayCastsOfObjects;

use Closure;
use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\Cast\Array_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\MixedType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use PHPStan\Type\VerbosityLevel;
use stdClass;

/**
 * Reports an `(array)` cast of what is, or may be, an object. The array holds the object's private
 * and protected properties too, under mangled keys. A cast of mixed is left alone: a value in a
 * decoded JSON document is mixed to PHPStan, and is no object where the document is decoded to
 * arrays.
 *
 * @implements Rule<Array_>
 */
final readonly class NoArrayCastsOfObjectsRule implements Rule
{
    /**
     * The classes whose cast gives out nothing hidden: every property of a stdClass is public, and a
     * closure is put in an array whole
     */
    private const array OPEN = [stdClass::class, Closure::class];

    #[Override]
    public function getNodeType(): string
    {
        return Array_::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $type = $scope->getType($node->expr);

        if ($type instanceof MixedType || self::withoutOpenClasses($type)->isObject()->no()) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                'The `(array)` cast of `%s` gives out an object\'s private and protected properties, under mangled keys.',
                $type->describe(VerbosityLevel::typeOnly()),
            ))
                ->identifier('noArrayCastsOfObjects.cast')
                ->tip('Read the properties by name, or call a method that builds the array. For an `iterable`, call `iterator_to_array()`.')
                ->build(),
        ];
    }

    private static function withoutOpenClasses(Type $type): Type
    {
        foreach (self::OPEN as $class) {
            $type = TypeCombinator::remove($type, new ObjectType($class));
        }

        return $type;
    }
}
