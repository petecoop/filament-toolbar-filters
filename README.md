# Filament Toolbar Filters

Move selected filters into the toolbar.

There have been a few attempts for more configurable filters in Filament e.g. [#20150](https://github.com/filamentphp/filament/pull/20150). And it looks like it will get an official implementation in [#20140](https://github.com/filamentphp/filament/issues/20140), until then this is my implementation to relocate a few filters.

## Installation

```bash
composer require petecoop/filament-toolbar-filters
```

Add the plugin to your Panel:

```php
use Petecoop\FilamentToolbarFilters\ToolbarFiltersPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(ToolbarFiltersPlugin::make());
}
```

## Usage

Define your filters normally and choose which ones to display in the toolbar using `toolbarFilters`.

```php
use Filament\Tables\Filters\Filter;

return $table
    ->columns([
        // ...
    ])
    ->filters([
        Filter::make('is_verified')
            ->label('Verified')
            ->toggle()
            ->query(static fn (Builder $query): Builder => $query->whereNotNull('email_verified_at')),
        Filter::make('another_filter'),
    ])
    ->toolbarFilters(['is_verified']);
```

## Keyboard shortcuts

Use `keyBindings` on a filter to toggle, open or focus it from the keyboard:

```php
SelectFilter::make('status')
    ->options([
        // ...
    ])
    ->keyBindings(['command+shift+s', 'ctrl+shift+s']),
Filter::make('is_verified')
    ->toggle()
    ->keyBindings('v'),
```

This works like [`keyBindings` on Filament actions](https://filamentphp.com/docs/5.x/actions/overview#registering-keybindings)
and uses the same [Mousetrap](https://craig.is/killing/mice) key codes, including
sequences such as `g v`. It also accepts a closure.

- A filter with a single toggle or checkbox is switched on or off.
- Any other filter has its first field focused, without changing its value. If that
  field is a select, its options are opened too.
- Shortcuts using `command`, `ctrl`, `meta` or `mod` also work while typing in
  another field. Any others, such as `v`, are ignored while typing.
- Only filters displayed in the toolbar respond to their shortcut.

## Position

The default is `TablesRenderHook::TOOLBAR_GROUPING_SELECTOR_AFTER`, inside the
start of the toolbar after the grouping selector. It works when search is absent
as well. You can choose another hook when registering the panel plugin:

```php
use Filament\Tables\View\TablesRenderHook;

ToolbarFiltersPlugin::make()
    ->renderHook(TablesRenderHook::TOOLBAR_SEARCH_BEFORE)
```

Use a hook inside the table toolbar.

## Styling

Selects shrink to fit their selected label, which can also squash the dropdown
options. Set a minimum width in your panel's
[custom theme](https://filamentphp.com/docs/5.x/styling/overview#creating-a-custom-theme):

```css
[data-toolbar-filters] .fi-fo-select {
    min-width: 12rem;
}
```

## Current constraints

- The macro sets **all** table filters to apply immediately (`deferFilters(false)`).
  A deferred menu combined with immediate toolbar filters is not supported.
- The macro uses `filtersFormSchema()` and `filtersTriggerAction()` internally.
  Custom callbacks for these methods are not currently supported: callbacks set
  before `toolbarFilters()` are replaced, and callbacks set afterwards replace
  the plugin's callbacks. This can break toolbar rendering and indicator
  suppression, or leave an empty filter menu trigger visible.
