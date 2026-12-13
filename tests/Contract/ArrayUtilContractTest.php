<?php

declare(strict_types=1);

namespace Period\PrimeKit\Tests\Contract;

use PHPUnit\Framework\TestCase;
use Period\PrimeKit\ArrayUtil;

/** R2: makeAssociative is a by-key projection, not a positional combine; plus key-coercion boundaries. */
final class ArrayUtilContractTest extends TestCase
{
    public function testMakeAssociativeLooksUpByKeyNotByPosition(): void
    {
        $this->assertSame(['a' => null, 'b' => null], ArrayUtil::makeAssociative(['a', 'b'], [1, 2]));
    }

    public function testMakeAssociativeWithIntegerKeysSelectsByIndex(): void
    {
        $this->assertSame([1 => 'y', 0 => 'x'], ArrayUtil::makeAssociative([1, 0], ['x', 'y']));
    }

    public function testMakeAssociativeNumericStringKeyMatchesIntegerKey(): void
    {
        $this->assertSame([1 => 'y', 'a' => null], ArrayUtil::makeAssociative(['1', 'a'], ['x', 'y']));
    }

    public function testMakeAssociativeDuplicateKeysCollapse(): void
    {
        $this->assertSame(['a' => 1, 'b' => null], ArrayUtil::makeAssociative(['a', 'b', 'a'], ['a' => 1]));
    }

    public function testMakeAssociativePreservesExplicitNullAndFalsyValues(): void
    {
        $this->assertSame(
            ['n' => null, 'f' => false, 'z' => 0],
            ArrayUtil::makeAssociative(['n', 'f', 'z'], ['n' => null, 'f' => false, 'z' => 0])
        );
    }

    public function testMakeAssociativeWithNoKeysReturnsEmptyArray(): void
    {
        $this->assertSame([], ArrayUtil::makeAssociative([], ['a' => 1]));
    }

    public function testMakeAssociativeFractionalFloatKeyIsTruncatedWithDeprecation(): void
    {
        $deprecations = [];
        set_error_handler(static function (int $errno, string $message) use (&$deprecations): bool {
            $deprecations[] = $errno;
            return true;
        }, E_DEPRECATED);
        try {
            $result = ArrayUtil::makeAssociative([1.5], [1 => 'one']);
        } finally {
            restore_error_handler();
        }

        $this->assertSame([1 => 'one'], $result);
        $this->assertNotEmpty($deprecations);
        $this->assertSame([E_DEPRECATED], array_values(array_unique($deprecations)));
    }

    public function testMakeAssociativeArrayKeyThrowsTypeError(): void
    {
        $this->expectException(\TypeError::class);
        ArrayUtil::makeAssociative([['nested']], []);
    }

    public function testGetNumericStringKeyMatchesIntegerKey(): void
    {
        $this->assertSame('a', ArrayUtil::get([1 => 'a'], '1', 'd'));
    }

    public function testGetPreservesFalsyValues(): void
    {
        $this->assertFalse(ArrayUtil::get(['k' => false], 'k', 'd'));
        $this->assertSame(0, ArrayUtil::get(['k' => 0], 'k', 'd'));
        $this->assertSame('', ArrayUtil::get(['k' => ''], 'k', 'd'));
    }

    public function testFlattenDiscardsKeysAtEveryLevel(): void
    {
        $this->assertSame([1, 2, null], ArrayUtil::flatten(['a' => 1, 'b' => ['c' => 2, 'd' => [null]]]));
    }

    public function testIsEmptyValuesUsesPhpEmptySemantics(): void
    {
        $this->assertTrue(ArrayUtil::isEmptyValues(['0', 0.0, null, false, '']));
        $this->assertTrue(ArrayUtil::isEmptyValues([]));
        $this->assertFalse(ArrayUtil::isEmptyValues([' ']));
        $this->assertFalse(ArrayUtil::isEmptyValues([['']]), 'non-recursive: a non-empty nested array is a value');
    }
}
