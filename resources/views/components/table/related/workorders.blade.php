@props([
    'limit' => 10,
    'edit' => false,
    'parent',
])

@php
    $columns = WorkorderColumns::tableColumns();
    $data = $parent->workorders()->get();
@endphp

<x-table.wrapper :data="$data">
    <x-table.extension.thead
        :columns="$columns"
        action_column_enabled="{{ $edit }}"
    />

    <x-slot name="tbody">
        @foreach ($data as $row)
            <tr class="bg-neutral-primary-soft border-default hover:bg-neutral-secondary-medium border-b">
                <!-- GENERIC DATABASE COLUMNS -->
                @foreach ($columns as $column)
                    <td class="px-6 py-4">{{ $row[$column->value] }}</td>
                @endforeach

                <!-- ACTION COLUMNS -->
                @if ($edit)
                    <x-table.extension.action
                        identifier="workorder_edit"
                        name="workorders"
                        :data="$row"
                        :edit="$edit"
                        edit_route="{{ route('workorder.edit', $row) }}"
                    />
                        {{-- <x-slot:edit_modal>
                            <x-modal.workorder.edit
                                id="workorder_edit_{{ $row->id }}"
                                action="{{ route('workorders.update', $row) }}"
                                :workorder="$row"
                                :technicians="$technicians"
                            />
                        </x-slot:edit_modal> --}}
                    {{-- </x-table.extension.action> --}}
                @endif
            </tr>
        @endforeach
    </x-slot>
</x-table.wrapper>
