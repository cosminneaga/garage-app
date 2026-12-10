@props(['id', 'action' => '#', 'trigger' => false])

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
        Add part
    </x-button>
@endif


<x-modal.wrapper
    id="{{ $ids->get('modal') }}"
    title="Create new part"
    size="7xl"
    class="z-99"
>

    <form
        id="{{ $ids->get('form') }}"
        x-ref="{{ $ids->get('form') }}"
        action="{{ $action }}"
        method="POST"
    >
        @csrf

        <br>
        <div class="grid grid-rows-1 gap-4 md:grid-cols-2">
            <x-form.content.part />
        </div>

        <br>
        <x-button
            id="{{ $ids->get('submit') }}"
            form_id="{{ $ids->get('form') }}"
            type="submit"
        >Submit</x-button>
    </form>
</x-modal.wrapper>
