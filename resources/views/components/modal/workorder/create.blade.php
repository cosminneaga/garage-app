@props(['id', 'action' => '#', 'labour_rate_hourly' => 0.0, 'technicians' => []])

@php
    $ids = BladeModalHelper::ids($id);
@endphp

<x-modal.wrapper
    id="{{ $ids->get('modal') }}"
    title="Create new workorder"
    size="7xl"
>
    <form
        id="{{ $ids->get('form') }}"
        action="{{ $action }}"
        method="POST"
    >
        @csrf

        <br>
        <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
            <x-form.field.select
                identifier="workorder-create"
                name="title"
                label="Title"
                :options="JobName::selectOptions()"
            />
            <x-form.field.text
                identifier="workorder-create"
                name="labour_rate"
                type="number"
                value="{{ $labour_rate_hourly }}"
                label="Labour Rate (hourly)"
                step="0.01"
            />
            <x-form.field.select
                identifier="workorder-update"
                name="technician_id"
                label="Assign technician"
                :options="$technicians"
                map_value="id"
                :map_label="['name', 'email']"
            />
            <x-form.field.textarea
                identifier="workorder-create"
                name="notes"
                label="General notes"
                rows="5"
            />
            <x-form.field.textarea
                identifier="workorder-create"
                name="part_notes"
                label="Part notes"
                rows="5"
            />
        </div>

        <br>
        <x-button
            id="{{ $ids->get('submit') }}"
            form="{{ $ids->get('form') }}"
            type="submit"
        >Submit</x-button>
    </form>
</x-modal.wrapper>
