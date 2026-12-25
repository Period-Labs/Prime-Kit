<?php

declare(strict_types=1);

namespace Period\PrimeKit;

use InvalidArgumentException;

/**
 * Text with holes. Shared operation: see docs/shared-operations-spec.md and cases/template.json.
 */
final class Template
{
    /**
     * Fills each {{name}} in the text with the given value. Changes nothing else, and does not escape HTML.
     *
     * @throws InvalidArgumentException when a value is missing, or is neither text nor a number
     */
    public static function fill(string $text, array $values): string
    {
        $filled = preg_replace_callback(
            '/\{\{([^{}]*)\}\}/',
            static function (array $hole) use ($values): string {
                $name = trim($hole[1], " \t\r\n");
                $value = $values[$name] ?? null;

                if ($value === null) {
                    throw new InvalidArgumentException("No value for \"$name\".");
                }
                if (is_string($value)) {
                    return $value;
                }
                if (is_int($value)) {
                    return (string) $value;
                }
                if (is_float($value) && is_finite($value)) {
                    // The shortest digits that identify the number, whatever php.ini says about precision.
                    return self::plain(sprintf('%.*H', -1, $value));
                }
                throw new InvalidArgumentException("The value for \"$name\" must be text or a number.");
            },
            $text
        );

        return $filled ?? throw new InvalidArgumentException('The text could not be read: ' . preg_last_error_msg());
    }

    /** Writes a number without an exponent: "1.0E-7" becomes "0.0000001", and "1.0" becomes "1". */
    private static function plain(string $number): string
    {
        preg_match('/^(-?)(\d+)(?:\.(\d+))?(?:e([+-]?\d+))?$/i', $number, $m);
        $digits = $m[2] . ($m[3] ?? '');
        $point = strlen($m[2]) + (int) ($m[4] ?? 0);
        if ($point <= 0) {
            $digits = str_repeat('0', 1 - $point) . $digits;
            $point = 1;
        }
        $digits = str_pad($digits, $point, '0');
        $whole = ltrim(substr($digits, 0, $point), '0');
        $fraction = rtrim(substr($digits, $point), '0');
        $plain = ($whole === '' ? '0' : $whole) . ($fraction === '' ? '' : ".$fraction");

        return $plain === '0' ? '0' : $m[1] . $plain;
    }
}
