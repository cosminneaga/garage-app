@props(['workorder', 'id' => 'workorder_edit'])

@php
    $ids = BladeModalHelper::ids($id);
@endphp

<x-modal.wrapper
    id="{{ $ids->get('modal') }}"
    title="Edit workorder"
    size="7xl"
>
    @if (count($workorder->operations))
        <div class="flex flex-row gap-2">
            @foreach ($workorder->operations as $operation)
                <x-card
                    class="max-w-[320px] text-white"
                    description="Operation: {{ $operation->id }}"
                    modal-trigger="operation_edit_{{$operation->id}}_modal"
                >
                    <p class="text-md font-bold">Type: {{ $operation->type->label() }}</p>
                    <p class="text-sm">Performed by: {{ $operation->performedBy->name }}</p>

                    @if ($operation->times->last() && !$operation->times->last()->end)
                        <br>
                        <x-time.active :start="$operation->times->last()->start" />
                    @endif
                </x-card>

                {{-- <x-modal.wrapper id="hero_{{$operation->id}}_modal">hallo</x-modal.wrapper> --}}
                <x-modal.operation.edit
                    id="operation_edit_{{ $operation->id }}"
                    :operation="$operation"
                />
            @endforeach
        </div>
    @endif

    <form
        action="#"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
            <section>
                <x-form.field.select
                    identifier="workorder"
                    name="title"
                    label="Title"
                    :options="JobName::selectOptions()"
                />
                <x-form.field.text
                    identifier="workorder"
                    name="number"
                    value="{{ $workorder->number }}"
                    label="Number"
                    disabled
                    readonly
                />
                <x-form.field.select
                    identifier="workorder"
                    name="status"
                    label="Status"
                    :options="WorkRequestStatus::selectOptions()"
                />
            </section>
            <section>
                <x-form.field.text
                    identifier="workorder"
                    name="odometer_on_start"
                    type="number"
                    value="{{ $workorder->odometer_on_start }}"
                    label="Start odometer"
                />
                <x-form.field.text
                    identifier="workorder"
                    name="odometer_on_finish"
                    type="number"
                    value="{{ $workorder->odometer_on_finish }}"
                    label="Finish odometer"
                />
                <x-form.field.text
                    name="labour_rate"
                    type="number"
                    value="{{ $workorder->labour_rate }}"
                    label="Labour Rate (hourly)"
                    step="0.01"
                />
            </section>
        </div>

        <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
            <x-form.field.textarea
                name="notes"
                label="General notes"
                :value="old('notes')"
                :rows="5"
            />
            <x-form.field.textarea
                name="initial_inspection_notes"
                value="{{ $workorder->initial_inspection_notes }}"
                label="Initial inspection notes"
                :rows="5"
            />
            <x-form.field.textarea
                name="part_notes"
                value="{{ $workorder->part_notes }}"
                label="Part notes"
                :rows="5"
            />
            <x-form.field.textarea
                name="complaint"
                value="{{ $workorder->complaint }}"
                label="Complaint"
                :rows="5"
            />
        </div>
    </form>
</x-modal.wrapper>
