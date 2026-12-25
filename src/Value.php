<?php

declare(strict_types=1);

namespace Period\PrimeKit;

final class Value
{
    public static function fallback(mixed $value, mixed $fallback, bool $considerZero = true): mixed
    {
        if ($considerZero && $value === 0) {
            return 0;
        }

        if (empty($value)) {
            return $fallback;
        }

        return $value;
    }

    /** Is there nothing here? Zero, false and a space are something. Shared operation: see cases/empty.json. */
    public static function isEmpty(mixed $value): bool
    {
        return $value === null || $value === '' || $value === [];
    }

    /** Uses the replacement when there is nothing here. */
    public static function whenEmpty(mixed $value, mixed $replacement): mixed
    {
        return self::isEmpty($value) ? $replacement : $value;
    }
}
