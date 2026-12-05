@props(['id', 'action' => '#', 'trigger' => false, 'labour_rate_hourly' => 0.0, 'technicians' => []])

@php
    $ids = BladeModalHelper::ids($id);
@endphp

@if ($trigger)
    <x-button
        id="{{ $ids->get('trigger') }}"
        data-modal-target="{{ $ids->get('modal') }}"
        data-modal-toggle="{{ $ids->get('modal') }}"
        type="button"
    >
        Add workorder
    </x-button>
@endif

<x-modal.wrapper
    id="{{ $ids->get('modal') }}"
    title="Create new workorder"
    size="7xl"
>
    <form
        id="{{ $ids->get('form') }}"
        x-ref="{{ $ids->get('form') }}"
        action="{{ $action }}"
        method="POST"
    >
        @csrf

        <br>
        <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
            <section>
                <x-form.field.select
                    identifier="workorder"
                    name="title"
                    label="Title"
                    :options="JobName::selectOptions()"
                />
                <x-form.field.text
                    name="labour_rate"
                    type="number"
                    value="{{ $labour_rate_hourly }}"
                    label="Labour Rate (hourly)"
                    step="0.01"
                />
                <x-form.field.select
                    name="technician_id"
                    label="Assign technician"
                    :options="$technicians"
                    map_value="id"
                    :map_label="['name', 'email']"
                />
            </section>
            <section>
                <x-form.field.textarea
                    name="notes"
                    label="General notes"
                    rows="5"
                />
                <x-form.field.textarea
                    name="part_notes"
                    label="Part notes"
                    rows="5"
                />
            </section>
        </div>

        <br>
        <x-button
            id="{{ $ids->get('submit') }}"
            form_id="{{ $ids->get('form') }}"
            type="submit"
        >Submit</x-button>
    </form>
</x-modal.wrapper>
