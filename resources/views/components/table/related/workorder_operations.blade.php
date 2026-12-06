@props([
    'data' => null,
    'limit' => 10,
    'edit' => false,
    'resource',
])

@php
    $columns = WorkorderOperationColumns::tableColumns();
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
                        identifier="operation_edit"
                        name="workorder_operations"
                        :data="$row"
                        :edit="$edit"
                    >
                        <x-slot:edit_modal>
                            <x-modal.operation.edit
                                id="operation_edit_{{ $row->id }}"
                                :operation="$row"
                            />
                        </x-slot:edit_modal>
                    </x-table.extension.action>
                @endif
            </tr>
        @endforeach
    </x-slot>
</x-table.wrapper>
