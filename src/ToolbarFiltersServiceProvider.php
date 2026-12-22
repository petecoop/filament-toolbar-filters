<?php

declare(strict_types=1);

namespace Petecoop\FilamentToolbarFilters;

use Closure;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Table;
use Illuminate\Support\ServiceProvider;

class ToolbarFiltersServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'filament-toolbar-filters');

        // Macroable binds this closure to the Table instance at call time.
        Table::macro('toolbarFilters', fn (array $names): Table => ToolbarFilters::configure($this, $names));

        BaseFilter::macro('keyBindings', function (string|array|Closure|null $bindings): BaseFilter {
            /** @var BaseFilter $this */
            FilterKeyBindings::set($this, $bindings);

            return $this;
        });
    }
}
