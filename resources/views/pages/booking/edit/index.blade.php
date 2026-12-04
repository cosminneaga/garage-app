@php
    Session::flashInput([
        ...$booking->toArray(),
        ...$work_request->toArray(),
    ]);
@endphp

<x-layout::index title="Booking">
    <x-card>
        <div class="grid gap-2 grid-cols-1 md:grid-cols-2">
            <x-card.booking :booking="$booking" />
            <x-card
                description="Details"
            >
                <p class="text-sm"><b>Company:</b> {{ $work_request->company->name }}</p>
                <p class="text-sm"><b>Client:</b> {{ $work_request->client->name }}</p>
                <p class="text-sm"><b>Vehicle:</b> {{ $work_request->vehicle->registration }}</p>
            </x-card>
        </div>

        @if (count($booking->clientFiles))
            <x-gallery.files :files="$booking->clientFiles" />
        @endif

        {{-- @if (count($workorders))
            <br>
            <h4 class="mb-1 text-xl font-bold">Workorders</h4>
            <x-table.related.workorders
                :data="$workorders"
                :resource="$booking"
                :edit="Permission::can(UserPermission::WORKORDER, 'update')"
            />
            <br>
        @endif --}}

        <form
            method="POST"
            action="{{ route('bookings.companies.update', [$booking, $booking->company]) }}"
        >
            @csrf
            @method('PUT')


            <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
                <section>
                    <x-form.field.datetime
                        name="confirmed_at"
                        value="{{ old('confirmed_at', '') }}"
                        label="Confirmed At"
                    />
                    <x-form.field.datetime
                        name="checked_in_at"
                        value="{{ old('checked_in_at', '') }}"
                        label="Checked In At"
                    />
                    <x-form.field.datetime
                        name="cancelled_at"
                        value="{{ old('cancelled_at', '') }}"
                        label="Cancelled At"
                    />
                </section>
                <section>
                    <x-form.field.select
                        name="service_type"
                        value="{{ old('service_type') }}"
                        label="Service Type"
                        map_value="value"
                        map_label="label"
                        :options="ServiceType::selectOptions()"
                    />
                    <x-form.field.select
                        name="priority"
                        value="{{ old('priority') }}"
                        label="Priority"
                        map_value="value"
                        map_label="label"
                        :options="Priority::selectOptions()"
                    />
                </section>
            </div>
            <div class="grid grid-cols-1 gap-2 md:grid-cols-3">
                <x-form.field.textarea
                    name="notes"
                    value="{{ old('notes', '') }}"
                    label="General notes"
                    rows="5"
                />
                <x-form.field.textarea
                    name="client_notes"
                    value="{{ old('client_notes', '') }}"
                    label="Client Notes"
                    rows="5"
                    disabled
                />
                <x-form.field.textarea
                    name="complaint"
                    value="{{ old('complaint', '') }}"
                    label="Complaint"
                    rows="5"
                    disabled
                />
            </div>

            @permitted(UserPermission::BOOKING, 'update')
                <div class="mt-4 flex gap-2">
                    <x-button type="submit">Update Booking</x-button>

                    {{-- @if (!count($workorders) && $booking->checked_in_at !== null && $booking->cancelled_at === null)
                        <x-button
                            id="booking_create_workorder_button"
                            link="{{ route('workorders.bookings.create', $booking) }}"
                            variant="info"
                        >Create Workorder</x-button>
                    @endif --}}

                    {{-- @if ($booking->status === WorkRequestStatus::IN_REVIEW)
                        <x-button
                            id="booking_approve_button"
                            variant="success"
                            type="button"
                            data-modal-target="booking_approve-modal"
                            data-modal-toggle="booking_approve-modal"
                        >Approve</x-button>
                    @endif --}}

                    {{-- @if ($booking->status === WorkRequestStatus::COMPLETED)
                        <x-button
                            id="booking_create_invoice_button"
                            variant="success"
                            link="{{ route('invoices.bookings.create', $booking) }}"
                        >Invoice It</x-button>
                    @endif --}}
                </div>
            @endpermitted
        </form>
    </x-card>
</x-layout::index>

<x-modal.confirm
    id="booking_approve"
    type="success"
    method="POST"
    action="{{ route('bookings.companies.approve', [$booking, $booking->company]) }}"
    message="Confirm that you want to Approve this booking"
/>
