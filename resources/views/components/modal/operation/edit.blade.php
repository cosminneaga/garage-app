@props(['operation', 'id' => 'operation_edit'])

@php
    $ids = BladeModalHelper::ids($id);
@endphp

<x-modal.wrapper
    id="{{ $ids->get('modal') }}"
    title="Edit operation"
    size="7xl"
>
    @if (count($operation->times))
        <div class="flex flex-row gap-2">
            @foreach ($operation->times as $time)
                <x-card
                    class="max-w-[320px]"
                    description="Allocated time window"
                >
                    <p class="text-sm"><b>Start:</b> {{ $time->start }}</p>
                    <p class="text-sm"><b>End:</b> {!! $time->end ?? '<b class="text-amber-500">currently active</b>' !!}</p>

                    @if ($time->start && $time->end)
                        <x-time.info :start="$time->start" :end="$time->end" />
                    @endif
                </x-card>
            @endforeach
        </div>
    @endif

    <form
        id="operation_update_{{ $operation->id }}_form"
        action="{{ route('operations.update', $operation) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
            <section>
                <x-form.field.select
                    name="type"
                    value="{{ $operation->type->value }}"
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
                        :value="\App\Models\Part::find(old('part_id'))"
                    />
                    @permitted(UserPermission::PART, 'store')
                        <x-button.resource-create
                            id="part_create_button"
                            data-modal-target="part_create_modal"
                            data-modal-toggle="part_create_modal"
                        />
                    @endpermitted
                </x-form.field.wrapper>
                @hasanyrole([UserRole::ADMINISTRATOR, UserRole::MANAGER])
                    <x-form.field.select
                        name="performed_by"
                        value="{{ $operation->performedBy }}"
                        label="Performed By (administration only)"
                        :options="[]"
                        map_value="id"
                        :map_label="['name', 'email']"
                    />
                @endhasanyrole
            </section>
            <section>
                <x-form.field.text
                    name="expected_life_km"
                    type="number"
                    value="{{ $operation->expected_life_km }}"
                    label="Expected life (KM)"
                />
                <x-form.field.text
                    name="expected_life_months"
                    type="number"
                    value="{{ $operation->expected_life_months }}"
                    label="Expected life (Months)"
                />
                <x-form.field.text
                    name="part_installed_odometer"
                    type="number"
                    value="{{ $operation->part_installed_odometer }}"
                    label="Part installed odometer (KM)"
                />
            </section>
            <section>
                <x-form.field.textarea
                    name="notes"
                    value="{{ $operation->notes }}"
                    label="General notes"
                />
            </section>
        </div>

        <div class="mt-4 flex gap-2">
            <x-button
                form="operation_update_{{ $operation->id }}_form"
                type="submit"
                :disabled="$operation->hasActiveTime()"
            >Update</x-button>

            <x-button
                form="operation_starttime_{{ $operation->id }}_form"
                type="submit"
                :disabled="$operation->hasActiveTime()"
            >Start Timer</x-button>

            <x-button
                form="operation_endtime_{{ $operation->id }}_form"
                type="submit"
                :disabled="!$operation->hasActiveTime()"
            >End Timer</x-button>
        </div>
    </form>
</x-modal.wrapper>

<x-modal.part.create id="part_create" />

{{-- START TIME FORM --}}
<form
    id="operation_starttime_{{ $operation->id }}_form"
    action="{{ route('times.operations.start', $operation) }}"
    method="POST"
>
    @csrf
</form>
{{-- END TIME FORM --}}
<form
    id="operation_endtime_{{ $operation->id }}_form"
    action="{{ route('times.operations.end', $operation) }}"
    method="POST"
>
    @csrf
    @method('DELETE')
</form>
