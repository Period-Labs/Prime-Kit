<?php

declare(strict_types=1);

namespace Period\PrimeKit\Tests\Contract;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Period\PrimeKit\Value;

/** R5: only integer zero is preserved; every other PHP empty() value falls back. */
final class ValueContractTest extends TestCase
{
    /** @return iterable<string, array{mixed, bool, mixed}> */
    public static function cases(): iterable
    {
        $fb = 'FB';
        yield 'int 0 preserved' => [0, true, 0];
        yield 'int 0 not preserved when disabled' => [0, false, $fb];
        yield 'float 0.0' => [0.0, true, $fb];
        yield 'float -0.0' => [-0.0, true, $fb];
        yield 'string "0"' => ['0', true, $fb];
        yield 'empty string' => ['', true, $fb];
        yield 'false' => [false, true, $fb];
        yield 'null' => [null, true, $fb];
        yield 'empty array' => [[], true, $fb];
        yield 'space kept' => [' ', true, ' '];
        yield 'string "0.0" kept' => ['0.0', true, '0.0'];
        yield 'string "false" kept' => ['false', true, 'false'];
        yield 'negative int kept' => [-1, true, -1];
        yield 'true kept' => [true, true, true];
        yield 'non-empty array kept' => [[0], true, [0]];
    }

    #[DataProvider('cases')]
    public function testFallback(mixed $value, bool $considerZero, mixed $expected): void
    {
        $this->assertSame($expected, Value::fallback($value, 'FB', $considerZero));
    }

    public function testFallbackValueIsReturnedAsIs(): void
    {
        $this->assertNull(Value::fallback(null, null));
        $this->assertSame([], Value::fallback('', []));
    }
}
