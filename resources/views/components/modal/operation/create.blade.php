@props(['id' => 'operation-create', 'action' => '#'])

@php
    $ids = BladeModalHelper::ids($id);
@endphp

<x-modal.wrapper
    title="Create operation"
    id="{{ $ids->get('modal') }}"
    size="6xl"
    {{ $attributes->class([]) }}
>
    <form
        action="{{ $action }}"
        method="POST"
    >
        @csrf

        <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
            <x-form.field.select
                name="type"
                label="Operation Type"
                :options="WorkorderOperationType::selectOptions()"
                map_value="value"
                map_label="label"
            />
            <x-form.field.wrapper>
                <x-form.field.search-query
                    name="part_id"
                    label="Part"
                    route="{{ route('parts.search') }}"
                    map_value="id"
                    :map_labels="['name', 'manufacturer', 'code']"
                />
                @permitted(UserPermission::PART, 'store')
                    <x-button.resource-create
                        id="part_create_button"
                        data-modal-target="part_create_modal"
                        data-modal-toggle="part_create_modal"
                    />
                @endpermitted
            </x-form.field.wrapper>
            <x-form.field.text
                name="expected_life_km"
                type="number"
                label="Expected life (KM)"
            />
            <x-form.field.text
                name="expected_life_months"
                type="number"
                label="Expected life (Months)"
            />
            <x-form.field.text
                name="part_installed_odometer"
                type="number"
                label="Part installed odometer (KM)"
            />

            <section>
                <x-form.field.textarea
                    name="notes"
                    label="General notes"
                />
            </section>
        </div>

        <div class="mt-4">
            <x-button type="submit">Create</x-button>
        </div>
    </form>
</x-modal.wrapper>
