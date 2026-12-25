<?php

declare(strict_types=1);

namespace Period\PrimeKit\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Period\PrimeKit\Settings;
use Period\PrimeKit\Value;

/** Runs the cases shared by every language. */
final class SharedCasesTest extends TestCase
{
    private static function read(string $name): array
    {
        return json_decode((string) file_get_contents(dirname(__DIR__) . "/cases/$name.json"), true, flags: JSON_THROW_ON_ERROR);
    }

    public static function emptyCases(): iterable
    {
        foreach (self::read('empty')['cases'] as $i => $case) {
            // Numbered, because [] and {} look the same in PHP.
            yield "$i: " . json_encode($case) => [$case['value'], $case['empty']];
        }
    }

    #[DataProvider('emptyCases')]
    public function testEmpty(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, Value::isEmpty($value));
        $this->assertSame($expected ? 'other' : $value, Value::whenEmpty($value, 'other'));
    }

    public static function settingsCases(): iterable
    {
        foreach (self::read('settings')['cases'] as $case) {
            yield $case['name'] => [$case['defaults'], $case['layers'], $case['result']];
        }
    }

    #[DataProvider('settingsCases')]
    public function testSettings(array $defaults, array $layers, array $result): void
    {
        $this->assertSame(self::sorted($result), self::sorted(Settings::compose($defaults, ...$layers)));
    }

    public static function errorCases(): iterable
    {
        foreach (self::read('settings')['errors'] as $case) {
            yield $case['name'] => [$case['defaults'], $case['layers'], $case['key']];
        }
    }

    #[DataProvider('errorCases')]
    public function testErrors(array $defaults, array $layers, string $key): void
    {
        $this->expectException(InvalidArgumentException::class);
        if ($key !== '') {
            $this->expectExceptionMessage("\"$key\"");
        }
        Settings::compose($defaults, ...$layers);
    }

    public function testGroupingDoesNotMatter(): void
    {
        $all = self::read('settings')['grouping']['settings'];
        foreach ($all as $a) {
            foreach ($all as $b) {
                foreach ($all as $c) {
                    $this->assertSame(
                        self::sorted(Settings::compose(Settings::compose($a, $b), $c)),
                        self::sorted(Settings::compose($a, Settings::compose($b, $c)))
                    );
                }
            }
        }
    }

    /** Key order does not matter, types do. */
    private static function sorted(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (!array_is_list($value)) {
            ksort($value);
        }

        return array_map(self::sorted(...), $value);
    }
}
