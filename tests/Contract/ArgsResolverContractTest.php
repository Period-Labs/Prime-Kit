<?php

declare(strict_types=1);

namespace Period\PrimeKit\Tests\Contract;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Period\PrimeKit\ArgsResolver;

/** R1: integer/numeric-string keys, replacement of maps, and mode handling (legacy behavior pinned). */
final class ArgsResolverContractTest extends TestCase
{
    public function testDeepPreservesIntegerKeysAndOverridesByKey(): void
    {
        $this->assertSame([5 => 'b', 6 => 'x'], (new ArgsResolver())->resolve([5 => 'a', 6 => 'x'], [5 => 'b']));
    }

    public function testDeepAddsNewIntegerKeysWithoutRenumbering(): void
    {
        $this->assertSame([0 => 'a', 3 => 'b'], (new ArgsResolver())->resolve([0 => 'a'], [3 => 'b']));
    }

    public function testShallowRenumbersIntegerKeysAndAppends(): void
    {
        $this->assertSame(['a', 'x', 'b'], (new ArgsResolver())->resolve([5 => 'a', 6 => 'x'], [5 => 'b'], 'shallow'));
    }

    public function testShallowNumericStringKeysAreIntegersAndAreAppended(): void
    {
        $this->assertSame(['a', 'b'], (new ArgsResolver())->resolve(['10' => 'a'], ['10' => 'b'], 'shallow'));
    }

    public function testDeepNumericStringKeyMatchesIntegerKey(): void
    {
        $this->assertSame([10 => 'b'], (new ArgsResolver())->resolve(['10' => 'a'], [10 => 'b']));
    }

    public function testDeepMergesNestedMapsUnderIntegerKeys(): void
    {
        $this->assertSame([5 => ['a' => 1, 'b' => 2]], (new ArgsResolver())->resolve([5 => ['a' => 1]], [5 => ['b' => 2]]));
    }

    /** @return iterable<string, array{mixed}> */
    public static function mapReplacements(): iterable
    {
        yield 'empty array (is a list)' => [[]];
        yield 'null' => [null];
        yield 'false' => [false];
        yield 'list' => [[1, 2]];
        yield 'scalar' => ['x'];
    }

    #[DataProvider('mapReplacements')]
    public function testDeepReplacesDefaultMapWhenArgIsNotANonEmptyMap(mixed $arg): void
    {
        $this->assertSame(['m' => $arg], (new ArgsResolver())->resolve(['m' => ['x' => 1]], ['m' => $arg]));
    }

    public function testDeepReplacesDefaultListWithMap(): void
    {
        $this->assertSame(['m' => ['k' => 1]], (new ArgsResolver())->resolve(['m' => [1, 2]], ['m' => ['k' => 1]]));
    }

    public function testDeepMergesSparseIntegerKeyedMaps(): void
    {
        $this->assertSame(['a' => [1 => 'x', 2 => 'y']], (new ArgsResolver())->resolve(['a' => [1 => 'x']], ['a' => [2 => 'y']]));
    }

    public function testDeepMergesAtArbitraryDepth(): void
    {
        $this->assertSame(
            ['a' => ['b' => ['c' => 2, 'd' => 1]]],
            (new ArgsResolver())->resolve(['a' => ['b' => ['c' => 1, 'd' => 1]]], ['a' => ['b' => ['c' => 2]]])
        );
    }

    public function testModeIsCaseSensitiveAndUnknownModesSilentlyUseDeep(): void
    {
        $defaults = ['a' => ['x' => 1]];
        $args = ['a' => ['y' => 2]];
        $deep = ['a' => ['x' => 1, 'y' => 2]];

        $this->assertSame($deep, (new ArgsResolver())->resolve($defaults, $args, 'Shallow'));
        $this->assertSame($deep, (new ArgsResolver())->resolve($defaults, $args, ''));
        $this->assertSame(['a' => ['y' => 2]], (new ArgsResolver())->resolve($defaults, $args, 'shallow'));
    }

    public function testInputsAreNotModified(): void
    {
        $defaults = ['a' => ['x' => 1]];
        $args = ['a' => ['y' => 2]];
        (new ArgsResolver())->resolve($defaults, $args);

        $this->assertSame(['a' => ['x' => 1]], $defaults);
        $this->assertSame(['a' => ['y' => 2]], $args);
    }
}
