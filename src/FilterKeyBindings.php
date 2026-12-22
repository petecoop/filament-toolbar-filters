<?php

declare(strict_types=1);

namespace Petecoop\FilamentToolbarFilters;

use Closure;
use Filament\Tables\Filters\BaseFilter;
use WeakMap;

/**
 * Stores the key bindings set through the `keyBindings()` filter macro, as filters have no property to hold them.
 */
class FilterKeyBindings
{
    /** @var WeakMap<BaseFilter, string|array<string>|Closure|null>|null */
    protected static ?WeakMap $bindings = null;

    /** @param string|array<string>|Closure|null $bindings */
    public static function set(BaseFilter $filter, string|array|Closure|null $bindings): void
    {
        self::$bindings ??= new WeakMap;
        self::$bindings[$filter] = $bindings;
    }

    /** @return string|array<string>|null */
    public static function get(BaseFilter $filter): string|array|null
    {
        return $filter->evaluate(self::$bindings[$filter] ?? null);
    }
}
