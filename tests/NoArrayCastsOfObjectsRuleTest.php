<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests;

use IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\NoArrayCastsOfObjectsRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoArrayCastsOfObjectsRule>
 */
final class NoArrayCastsOfObjectsRuleTest extends RuleTestCase
{
    public function test_a_cast_of_what_is_or_may_be_an_object_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/reported.php'], [
            self::cast(21, '$this(IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Money)'),
            self::cast(54, 'IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Money'),
            self::cast(55, 'IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Money|null'),
            self::cast(56, 'IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Priced'),
            self::cast(57, 'object'),
            self::cast(58, 'IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Money|string'),
            self::cast(59, 'IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Money|stdClass'),
            self::cast(60, 'IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Suit'),
            self::cast(61, 'ArrayObject'),
            self::cast(62, 'iterable'),
            self::cast(63, 'callable'),
            self::cast(64, 'IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Money|list<int>'),
            self::cast(65, 'T of object'),
            self::cast(68, 'object'),
            self::cast(72, 'IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Money'),
            self::cast(75, 'IanFlanagan\PhpstanRules\NoArrayCastsOfObjects\Tests\data\Money'),
        ]);
    }

    public function test_a_cast_of_what_is_no_object_or_hides_nothing_and_one_of_mixed_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoArrayCastsOfObjectsRule::class);
    }

    /**
     * @return array{string, int, string}
     */
    private static function cast(int $line, string $type): array
    {
        return [
            "The `(array)` cast of `{$type}` gives out an object's private and protected properties, under mangled keys.",
            $line,
            'Read the properties by name, or call a method that builds the array. For an `iterable`, call `iterator_to_array()`.',
        ];
    }
}
