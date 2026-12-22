<?php

declare(strict_types=1);

namespace Petecoop\FilamentToolbarFilters;

use Filament\Actions\Concerns\HasKeyBindings;
use Filament\Schemas\Components\Group;

class ToolbarFilterGroup extends Group
{
    use HasKeyBindings;

    public function toSchemaHtml(?bool $isVisible = null): string
    {
        // Keep the group in the native schema for hydration, validation and resets,
        // but render it only through the toolbar hook using toHtml().
        return '';
    }

    /**
     * The Alpine directives, from the Mousetrap plugin bundled with Filament panels, that listen for the key bindings.
     *
     * @return array<string>
     */
    public function getKeyBindingDirectives(): array
    {
        return array_map(
            static function (string $keyBinding): string {
                // Global bindings also fire while typing in a field, which is only safe
                // when a modifier stops the shortcut from being ordinary text.
                $isGlobal = preg_match('/\b(command|meta|ctrl|mod)\+/', $keyBinding) === 1;

                return (
                    'x-mousetrap.'
                    .($isGlobal ? 'global.' : '')
                    .strtr($keyBinding, ['+' => '-', ' ' => '--', '/' => 'slash'])
                );
            },
            $this->getKeyBindings() ?? [],
        );
    }
}
