@if ($this instanceof \Filament\Tables\Contracts\HasTable)
    @php
        $toolbarGroups = array_filter(
            $this->getTableFiltersForm()->getComponents(),
            static fn ($group) => $group
                instanceof \Petecoop\FilamentToolbarFilters\ToolbarFilterGroup
            && $group->isVisible(),
        );

        // Look the element up by ID, as after a Livewire update `$el` can be the detached copy used for morphing.
        // Skip hint and affix actions, and controls that are disabled or not rendered.
        // A lone switch or checkbox is toggled, a select is opened, anything else is focused.
        $activateFilter = <<<'JS'
                const fields = [...(document.getElementById($el.id)?.querySelectorAll('input, select, textarea, button, [contenteditable=true]') ?? [])]
                    .filter((field) => ! field.disabled && field.getClientRects().length && ! field.matches('[class*=fi-ac-]'))

                const field = fields[0]

                if (fields.length === 1 && field.matches('[role=switch], [type=checkbox]')) {
                    field.click()
                } else {
                    field?.focus()

                    if (field?.matches('.fi-select-input-btn')) field.click()
                    if (field?.matches('select')) field.showPicker?.()
                }
            JS;
    @endphp

    @if ($toolbarGroups)
        <div
            style="display: flex; align-items: center; flex-wrap: wrap; gap: 1rem"
            data-toolbar-filters
        >
            @foreach ($toolbarGroups as $group)
                @php
                    $groupId = "{$this->getId()}.toolbar-filter.{$group->getKey()}";
                @endphp

                <div
                    id="{{ $groupId }}"
                    wire:key="{{ $groupId }}"
                    @foreach ($group->getKeyBindingDirectives() as $directive)
                    {{ $directive }}="{{ $activateFilter }}"
                    @endforeach
                >
                    {!! $group->toHtml() !!}
                </div>
            @endforeach
        </div>
    @endif
@endif
