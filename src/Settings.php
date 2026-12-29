<?php

declare(strict_types=1);

namespace Period\PrimeKit;

use InvalidArgumentException;

/**
 * Layered settings. Shared operation: see docs/shared-operations-spec.md and cases/settings.json.
 */
final class Settings
{
    /**
     * Overwrites the defaults only with the values that are written. Later layers win.
     *
     * @throws InvalidArgumentException when a layer writes a different kind of value, is a list, or is nested too deeply
     */
    public static function compose(array $defaults, array ...$layers): array
    {
        foreach ([$defaults, ...array_values($layers)] as $settings) {
            if (self::kind($settings) === 'list') {
                throw new InvalidArgumentException('Settings must have named keys, but a list was given.');
            }
        }
        foreach ($layers as $layer) {
            $defaults = self::write($defaults, $layer, null);
        }

        return $defaults;
    }

    /** @param ?array $path [path of the parent, key]: linked, so that long keys are not copied at every level */
    private static function write(array $base, array $layer, ?array $path, int $level = 1): array
    {
        if ($level > 512) {
            throw new InvalidArgumentException('Settings are nested more than 512 levels deep.');
        }
        foreach ($layer as $key => $value) {
            if ($value === null) {
                continue;
            }
            $current = $base[$key] ?? null;
            $from = self::kind($current);
            $to = self::kind($value);
            $here = [$path, $key];

            if ($current === null) {
                $base[$key] = $to === 'settings' ? self::write([], $value, $here, $level + 1) : $value;
            } elseif ($from === 'settings' && $to === 'nothing') {
                continue;
            } elseif ($to === 'settings' && ($from === 'settings' || $from === 'nothing')) {
                $base[$key] = self::write($current, $value, $here, $level + 1);
            } elseif ($from === $to || ($from === 'nothing' && $to === 'list') || ($from === 'list' && $to === 'nothing')) {
                $base[$key] = $value;
            } else {
                throw new InvalidArgumentException("Cannot write a $to over a $from at \"" . self::name($here) . '".');
            }
        }

        return $base;
    }

    private static function name(?array $path): string
    {
        for ($keys = []; $path !== null; $path = $path[0]) {
            $keys[] = $path[1];
        }

        return implode('.', array_reverse($keys));
    }

    /** An empty array is "nothing": PHP cannot tell an empty list from empty settings. */
    private static function kind(mixed $value): string
    {
        if (!is_array($value)) {
            return 'value';
        }

        return $value === [] ? 'nothing' : (array_is_list($value) ? 'list' : 'settings');
    }
}
