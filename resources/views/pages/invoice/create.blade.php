@php
    use function Elegantly\Invoices\format_money;

    $dateFormat = config('invoices.date_format');
    $discounts = $invoice->getDiscounts();
    $taxes = $invoice->getTaxes();
    $columns = 4 + ((int) $discounts->isNotEmpty()) + ((int) $taxes->isNotEmpty());
@endphp
<x-layout::index>
    <div class="grid grid-cols-1 md:grid-cols-4">
        <div class="invoice-action-container p-3">
            <form
                action="{{ route('invoices.bookings.store', [
                    'booking' => $resource,
                    'client' => $resource->client,
                    'vehicle' => $resource->vehicle,
                    'data' => $array,
                ]) }}"
                method="POST"
                x-data="{
                    type: @js(old('type', $invoice->type->value)),
                    state: @js(old('state', $invoice->state->value)),
                    due_at: @js(old('due_at', $invoice->due_at)),
                    tax_percentage: @js(old('tax_percentage', (float) $resource->company->tax_value)),
                    discount_percentage: @js(old('discount_percentage', 0.00)),
                }"
            >
                {{-- @csrf --}}

                <x-form.field.select
                    identifier="invoice-create-field"
                    name="type"
                    label="Type"
                    map_value="value"
                    map_label="name"
                    :options="InvoiceType::cases()"
                    x-model="type"
                />
                <x-form.field.select
                    identifier="invoice-create-field"
                    name="state"
                    label="State"
                    map_value="value"
                    map_label="label"
                    :options="InvoiceState::selectOptions()"
                    x-model="state"
                />
                <x-form.field.datetime
                    identifier="invoice-create-field"
                    name="due_at"
                    label="Due at"
                    x-model="due_at"
                />

                <x-form.field.text
                    identifier="invoice-create-field"
                    name="tax_percentage"
                    label="Tax value (%)"
                    type="number"
                    step="0.50"
                    x-model="tax_percentage"
                />
                <x-form.field.text
                    identifier="invoice-create-field"
                    name="discount_percentage"
                    type="number"
                    label="Discount value (%)"
                    step="0.50"
                    x-model="discount_percentage"
                />

                <x-button
                    type="button"
                    @click="window.location.href =`/invoices/bookings/{{ $resource->id }}?type=${type}&state=${state}&due_at=${due_at}&tax_percentage=${tax_percentage}&discount_percentage=${discount_percentage}`"
                >Update</x-button>
                <x-button
                    type="submit"
                    variant="success"
                >Save</x-button>
            </form>

        </div>
        <div class="invoice-container col-span-3">
            <table class="invoice-header mb-8 w-full">
                <tbody>
                    <tr>
                        <td class="p-0 align-top">
                            <h1 class="mb-1 p-px text-2xl">
                                <strong>{{ $invoice->getTypeLabel() }}</strong>
                            </h1>
                            <p class="mb-5 p-px text-sm">
                                {{ $invoice->getStateLabel() }}
                            </p>

                            <table class="w-full">
                                <tbody>
                                    <tr class="text-xs">
                                        <td class="whitespace-nowrap pr-2">
                                            <strong>{{ __('invoices::invoice.pdf.serial_number') }} </strong>
                                        </td>
                                        <td
                                            class="whitespace-nowrap"
                                            width="100%"
                                        >
                                            <strong>{{ $invoice->serial_number }}</strong>
                                        </td>
                                    </tr>
                                    @if ($invoice->created_at)
                                        <tr class="text-xs">
                                            <td class="whitespace-nowrap pr-2">
                                                {{ __('invoices::invoice.pdf.created_at') }}
                                            </td>
                                            <td
                                                class=""
                                                width="100%"
                                            >
                                                {{ $invoice->created_at }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($invoice->due_at)
                                        <tr class="text-xs">
                                            <td class="whitespace-nowrap pr-2">
                                                {{ __('invoices::invoice.pdf.due_at') }}
                                            </td>
                                            <td
                                                class=""
                                                width="100%"
                                            >
                                                {{ $invoice->due_at }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($invoice->paid_at)
                                        <tr class="text-xs">
                                            <td class="whitespace-nowrap pr-2">
                                                {{ __('invoices::invoice.pdf.paid_at') }}
                                            </td>
                                            <td width="100%">
                                                {{ $invoice->paid_at }}
                                            </td>
                                        </tr>
                                    @endif

                                    <x-invoice.fields :fields="$invoice->fields" />

                                </tbody>
                            </table>
                        </td>
                        @if ($invoice->logo)
                            <td
                                class="flex w-full flex-row justify-end"
                                width="20%"
                            >
                                <img
                                    src="{{ $invoice->logo }}"
                                    alt="logo"
                                    height="100"
                                >
                            </td>
                        @endif
                    </tr>

                </tbody>
            </table>

            {{-- Invoice Parties --}}
            <table class="invoice-parties mb-6 w-full">
                <tbody>
                    <tr>
                        <td
                            class="p-0 align-top"
                            width="33%"
                        >
                            <p class="invoice-party-heading mb-1 whitespace-nowrap p-px">
                                {{ __('invoices::invoice.pdf.from') }}
                            </p>

                            <x-invoice.party :party="$invoice->seller" />
                        </td>
                        <td
                            class="p-0 align-top"
                            width="33%"
                        >
                            <p class="invoice-party-heading mb-1 whitespace-nowrap p-px">
                                {{ __('invoices::invoice.pdf.to') }}
                            </p>

                            <x-invoice.party :party="$invoice->buyer" />
                        </td>

                        @if ($invoice->buyer->shipping_address)
                            <td
                                class="p-0 align-top"
                                width="33%"
                            >

                                <p class="mb-1 whitespace-nowrap p-px text-xs text-gray-500">
                                    {{ __('invoices::invoice.pdf.shipping_to') }}
                                </p>

                                @if ($invoice->buyer->shipping_address)
                                    <x-invoice.address :address="$invoice->buyer->shipping_address" />
                                @endif
                            </td>
                        @endif

                    </tr>
                </tbody>
            </table>

            {{-- Invoice Items --}}
            <table class="invoice-items mb-5 w-full">
                <thead>
                    <tr class="text-gray-500">
                        <th class="whitespace-nowrap border-b border-gray-200 py-2 pr-2 text-left text-xs font-normal">
                            {{ __('invoices::invoice.pdf.items.label') }}
                        </th>
                        <th class="whitespace-nowrap border-b border-gray-200 p-2 text-left text-xs font-normal">
                            {{ __('invoices::invoice.pdf.items.quantity') }}
                        </th>
                        <th class="whitespace-nowrap border-b border-gray-200 p-2 text-left text-xs font-normal">
                            {{ __('invoices::invoice.pdf.items.unit_price') }}
                        </th>

                        @if ($discounts->isNotEmpty())
                            <th class="whitespace-nowrap border-b border-gray-200 p-2 text-left text-xs font-normal">
                                {{ __('invoices::invoice.pdf.items.discount') }}
                            </th>
                        @endif

                        @if ($taxes->isNotEmpty())
                            <th class="whitespace-nowrap border-b border-gray-200 p-2 text-left text-xs font-normal">
                                {{ __('invoices::invoice.pdf.items.tax') }}
                            </th>
                        @endif

                        <th class="whitespace-nowrap border-b border-gray-200 py-2 pl-2 text-right text-xs font-normal">
                            {{ __('invoices::invoice.pdf.items.amount') }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr class="invoice-item-row">
                            <td @class([
                                'align-top py-2 pr-2',
                                'border-b border-gray-200' => !$loop->last,
                            ])>
                                <p class="text-sm"><strong>{{ $item->label }}</strong></p>
                                @if ($item->description)
                                    <p class="pt-1 text-sm">{{ $item->description }}</p>
                                @endif
                            </td>

                            <td class="whitespace-nowrap border-b border-gray-200 p-2 align-top text-lg">
                                <p>
                                    {{ $item->quantity }}

                                    @if ($item->quantity_unit)
                                        {{ $item->quantity_unit }}
                                    @endif
                                </p>
                            </td>

                            <td class="whitespace-nowrap border-b border-gray-200 p-2 align-top text-xs">
                                <p>{{ format_money($item->unit_price) }}</p>
                            </td>

                            @if ($discounts->isNotEmpty())
                                <td class="whitespace-nowrap border-b border-gray-200 p-2 align-top text-xs">
                                    <p>
                                        {{ format_money($item->price_discount) }}

                                        @foreach ($item->discounts as $discount)
                                            <x-invoice.indicator
                                                :index="$discount->getIndex()"
                                                :seed="4"
                                            />
                                        @endforeach
                                    </p>
                                </td>
                            @endif

                            @if ($taxes->isNotEmpty())
                                <td class="whitespace-nowrap border-b border-gray-200 p-2 align-top text-xs">
                                    <p>
                                        {{ format_money($item->price_tax) }}

                                        @foreach ($item->taxes as $tax)
                                            <x-invoice.indicator
                                                :index="$tax->getIndex()"
                                                :seed="104"
                                            />
                                        @endforeach
                                    </p>
                                </td>
                            @endif

                            <td class="whitespace-nowrap border-b border-gray-200 py-2 pl-2 text-right align-top text-xs">
                                <p>{{ format_money($item->price) }}</p>
                            </td>
                        </tr>
                    @endforeach

                    {{-- Subtotal --}}
                    <tr class="invoice-summary-row">
                        {{-- item space --}}
                        <td class="py-2 pr-2"></td>
                        <td
                            class="border-b border-gray-200 p-2 text-xs"
                            colspan="{{ $columns - 2 }}"
                        >
                            {{ __('invoices::invoice.pdf.summary.subtotal') }}
                        </td>
                        <td class="whitespace-nowrap border-b border-gray-200 py-2 pl-2 text-right text-xs">
                            {{ format_money($invoice->subtotal_amount) }}
                        </td>
                    </tr>

                    {{-- Discount --}}
                    @if ($discounts->isNotEmpty())
                        @foreach ($discounts as $discount)
                            <tr class="invoice-summary-row invoice-muted-row">
                                {{-- item space --}}
                                <td class="py-2 pr-2"></td>
                                <td
                                    class="border-b border-gray-200 p-2 text-xs"
                                    colspan="{{ $columns - 2 }}"
                                >
                                    @if ($label = $discount->getLabel())
                                        {{ $label }}
                                    @else
                                        {{ __('invoices::invoice.pdf.summary.discount') }}
                                    @endif

                                    @if ($discount->code)
                                        {{ $discount->code }}
                                    @endif

                                    @if ($discount->percentage)
                                        ({{ Number::percentage($discount->percentage) }})
                                    @endif

                                    <x-invoice.indicator
                                        :index="$discount->getIndex()"
                                        :seed="4"
                                    />

                                </td>
                                <td class="whitespace-nowrap border-b border-gray-200 py-2 pl-2 text-right text-xs">
                                    {{ format_money($discount->amount) }}
                                </td>
                            </tr>
                        @endforeach

                        <tr class="invoice-summary-row">
                            {{-- item space --}}
                            <td class="py-2 pr-2"></td>
                            <td
                                class="border-b border-gray-200 p-2 text-xs"
                                colspan="{{ $columns - 2 }}"
                            >
                                {{ __('invoices::invoice.pdf.summary.discounted') }}
                            </td>
                            <td class="whitespace-nowrap border-b border-gray-200 py-2 pl-2 text-right text-xs">
                                {{ format_money($invoice->subtotal_amount->minus($invoice->discount_amount)) }}
                            </td>
                        </tr>
                    @endif

                    {{-- Taxes --}}
                    @if ($taxes->isNotEmpty())
                        @foreach ($taxes as $tax)
                            <tr class="invoice-summary-row invoice-muted-row">
                                {{-- item space --}}
                                <td class="py-2 pr-2"></td>
                                <td
                                    class="border-b border-gray-200 p-2"
                                    colspan="{{ $columns - 2 }}"
                                >
                                    @if ($label = $tax->getLabel())
                                        {{ $label }}
                                    @elseif($tax->type)
                                        {{ mb_strtoupper($tax->type) }}

                                        @if ($tax->country)
                                            {{ $tax->country }}
                                        @endif

                                        @if ($tax->percentage)
                                            ({{ Number::percentage($tax->percentage) }})
                                        @endif
                                    @else
                                        {{ __('invoices::invoice.pdf.summary.tax') }}

                                        @if ($tax->percentage)
                                            ({{ Number::percentage($tax->percentage) }})
                                        @endif
                                    @endif

                                    <x-invoice.indicator
                                        :index="$tax->getIndex()",
                                        :seed="104"
                                    />

                                </td>
                                <td class="whitespace-nowrap border-b border-gray-200 py-2 pl-2 text-right text-xs">
                                    {{ format_money($tax->amount) }}
                                </td>
                            </tr>
                        @endforeach
                    @endif

                    {{-- Total --}}
                    <tr class="invoice-total-row">
                        {{-- item space --}}
                        <td class="py-2 pr-2"></td>
                        <td
                            class="p-2"
                            colspan="{{ $columns - 2 }}"
                        >
                            <strong>{{ __('invoices::invoice.pdf.summary.total') }}</strong>
                        </td>
                        <td class="whitespace-nowrap py-2 pl-2 text-right">
                            <strong>
                                {{ format_money($invoice->total_amount) }}
                            </strong>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="invoice-description">
                <x-invoice.description :invoice="$invoice" />
            </div>

            @if ($invoice->paymentInstructions)
                <div class="invoice-payment-instructions">
                    @foreach ($invoice->paymentInstructions as $paymentInstruction)
                        <x-invoice.payment-instructions
                            :first="$loop->first"
                            :last="$loop->last"
                            :index="$loop->index"
                            :paymentInstruction="$paymentInstruction"
                        />
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-layout::index>
