<x-layout::index title="Workorder">
    <x-card>
        @if (count($workorder->operations))
            <div class="grid auto-cols-max grid-flow-col gap-1 my-5">
                @foreach ($workorder->operations as $operation)
                    <x-card
                        class="max-w-[320px]"
                        description="Operation: {{ $operation->id }}"
                        modal-trigger="operation_edit_{{ $operation->id }}_modal"
                    >
                        <p class="text-md font-bold">Type: {{ $operation->type->label() }}</p>
                        <p class="text-sm">Performed by: {{ $operation->performedBy->name }}</p>

                        @if ($operation->times->last() && !$operation->times->last()->end)
                            <br>
                            <x-time.active :start="$operation->times->last()->start" />
                        @endif
                    </x-card>

                    <x-modal.operation.edit
                        id="operation_edit_{{ $operation->id }}"
                        :operation="$operation"
                    />
                @endforeach
            </div>
        @endif

        <form
            id="workorder-update-form"
            action="{{ route('workorders.update', $workorder) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
                @hasanyrole([UserRole::SUPER, UserRole::ADMINISTRATOR, UserRole::MANAGER])
                    <x-form.field.select
                        identifier="workorder-update"
                        name="title"
                        value="{{ $workorder->title }}"
                        label="Title"
                        :options="JobName::selectOptions()"
                    />
                    <x-form.field.text
                        identifier="workorder-update"
                        name="number"
                        value="{{ $workorder->number }}"
                        label="Number"
                        disabled
                        readonly
                    />
                    <x-form.field.select
                        identifier="workorder-update"
                        name="status"
                        value="{{ $workorder->status }}"
                        label="Status"
                        :options="WorkRequestStatus::selectOptions()"
                    />
                    <x-form.field.select
                        identifier="workorder-update"
                        name="technician_id"
                        value="{{ $workorder->technician_id }}"
                        label="Assign technician"
                        :options="$technicians"
                        map_value="id"
                        :map_label="['name', 'email']"
                    />
                    <x-form.field.text
                        identifier="workorder-update"
                        name="labour_rate"
                        type="number"
                        value="{{ $workorder->labour_rate }}"
                        label="Labour Rate (hourly)"
                        step="0.01"
                    />
                @endhasanyrole
                <x-form.field.text
                    identifier="workorder-update"
                    name="odometer_on_start"
                    type="number"
                    value="{{ $workorder->odometer_on_start }}"
                    label="Start odometer"
                />
                <x-form.field.text
                    identifier="workorder-update"
                    name="odometer_on_finish"
                    type="number"
                    value="{{ $workorder->odometer_on_finish }}"
                    label="Finish odometer"
                />
            </div>

            <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
                <x-form.field.textarea
                    identifier="workorder-update"
                    name="notes"
                    value="{{ $workorder->notes }}"
                    label="General notes"
                    :rows="5"
                />
                <x-form.field.textarea
                    identifier="workorder-update"
                    name="initial_inspection_notes"
                    value="{{ $workorder->initial_inspection_notes }}"
                    label="Initial inspection notes"
                    :rows="5"
                />
                <x-form.field.textarea
                    identifier="workorder-update"
                    name="part_notes"
                    value="{{ $workorder->part_notes }}"
                    label="Part notes"
                    :rows="5"
                />
                <x-form.field.textarea
                    identifier="workorder-update"
                    name="complaint"
                    value="{{ $workorder->complaint }}"
                    label="Complaint"
                    :rows="5"
                />
            </div>

            <div class="mt-4">
                <x-button
                    id="workorder-update-submit"
                    form="workorder-update-form"
                    type="submit"
                >Update</x-button>
                <x-button
                    id="operation-create-form-trigger"
                    form="operation-create-form"
                    type="button"
                    modal-trigger="operation-create_modal"
                    variant="secondary"
                >Operation +</x-button>
            </div>
        </form>
    </x-card>
</x-layout::index>

<x-modal.operation.create
    id="operation-create"
    action="{{ route('operations.store', $workorder) }}"
/>
