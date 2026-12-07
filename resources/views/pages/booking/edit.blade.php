@php
    Session::flashInput([...$booking->toArray(), ...$workrequest->toArray()]);
@endphp

<x-layout::index title="Booking">
    <x-card>
        <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
            <x-card.booking :booking="$booking" />
            <x-card.workrequest :workrequest="$workrequest" />
        </div>

        @if (count($booking->clientFiles))
            <x-gallery.files :files="$booking->clientFiles" />
        @endif

        @if (count($workorders))
            <br>
            <h4 class="mb-1 text-xl font-bold">Workorders</h4>
            <x-table.related.workorders
                :parent="$workrequest"
                :technicians="$technicians"
                :edit="Permission::can(UserPermission::WORKORDER, 'update')"
            />
            <br>
        @endif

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
                    @if (!$booking->cancelled_at)
                        <x-button type="submit">Update Booking</x-button>

                        <x-button
                            id="booking-edit-create-workorder-button"
                            data-modal-target="booking-create-workorder_modal"
                            data-modal-toggle="booking-create-workorder_modal"
                            type="button"
                            variant="secondary"
                        >
                            Workorder +
                        </x-button>

                        <x-button
                            id="booking-edit-cancel-button"
                            data-modal-target="booking-cancel-modal"
                            data-modal-toggle="booking-cancel-modal"
                            type="button"
                            variant="danger"
                        >Cancel</x-button>
                    @endif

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
    id="booking-cancel"
    type="delete"
    method="POST"
    message="Confirm that you want to cancel this booking!"
    action="{{ route('bookings.cancel', $booking) }}"
/>

<x-modal.confirm
    id="booking_approve"
    type="success"
    method="POST"
    action="{{ route('bookings.companies.approve', [$booking, $booking->company]) }}"
    message="Confirm that you want to Approve this booking"
/>

<x-modal.workorder.create
    id="booking-create-workorder"
    action="{{ route('workorders.store', $booking->bookable) }}"
    :labour_rate_hourly="$rate"
    :technicians="$technicians"
/>
