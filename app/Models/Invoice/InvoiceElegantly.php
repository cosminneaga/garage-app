<?php

namespace App\Models\Invoice;

use Illuminate\Support\Carbon;
use Elegantly\Invoices\Support\Party;
use Brick\Money\Money;
use Illuminate\Support\Collection;
use Elegantly\Invoices\Support\PaymentInstruction;
use Illuminate\Database\Eloquent\Model;
use Elegantly\Invoices\Collections\Eloquent\InvoiceCollection;
use Elegantly\Invoices\Collections\Eloquent\InvoiceItemCollection;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\InvoiceElegantly\InvoiceElegantlyState;
use App\Enums\Status\InvoiceStatus;
use Elegantly\Invoices\Contracts\HasLabel;
use Elegantly\Invoices\Enums\InvoiceType;
use Elegantly\Invoices\Models\Invoice;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Override;

/**
 * @property int $id
 * @property string $serial_number
 * @property string|null $description
 * @property string|null $tax_type
 * @property string|null $tax_exempt
 * @property string|null $logo
 * @property InvoiceElegantlyState $state
 * @property Carbon|null $state_set_at
 * @property Carbon|null $due_at
 * @property \Elegantly\Invoices\Support\Party|null $buyer_information
 * @property \Elegantly\Invoices\Support\Party|null $seller_information
 * @property string|null $invoiceable_type
 * @property int|null $invoiceable_id
 * @property string|null $buyer_type
 * @property int|null $buyer_id
 * @property string|null $seller_type
 * @property int|null $seller_id
 * @property array<array-key, mixed>|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property InvoiceType $type
 * @property int|null $parent_id
 * @property \Brick\Money\Money|null $subtotal_amount
 * @property \Brick\Money\Money|null $discount_amount
 * @property \Brick\Money\Money|null $tax_amount
 * @property \Brick\Money\Money|null $total_amount
 * @property string|null $currency
 * @property string $serial_number_format
 * @property string|null $serial_number_prefix
 * @property int|null $serial_number_serie
 * @property int|null $serial_number_year
 * @property int|null $serial_number_month
 * @property int $serial_number_count
 * @property \Illuminate\Support\Collection<int, PaymentInstruction>|null $payment_instructions
 * @property array<array-key, mixed>|null $fields
 * @property string|null $vehicle_type
 * @property int|null $vehicle_id
 * @property-read \Illuminate\Database\Eloquent\Model|null $buyer
 * @property-read InvoiceCollection<int, InvoiceElegantly> $children
 * @property-read int|null $children_count
 * @property-read InvoiceCollection<int, InvoiceElegantly> $credits
 * @property-read int|null $credits_count
 * @property-read \Illuminate\Database\Eloquent\Model|null $invoiceable
 * @property-read InvoiceItemCollection<int, \App\Models\Invoice\InvoiceItemElegantly> $items
 * @property-read int|null $items_count
 * @property-read InvoiceElegantly|null $parent
 * @property-read InvoiceElegantly|null $quote
 * @property-read \Illuminate\Database\Eloquent\Model|null $seller
 * @property-read Model|\Eloquent|null $vehicle
 * @method static Builder<static>|InvoiceElegantly accepted()
 * @method static InvoiceCollection<int, static> all($columns = ['*'])
 * @method static Builder<static>|InvoiceElegantly canceled()
 * @method static Builder<static>|InvoiceElegantly credit()
 * @method static Builder<static>|InvoiceElegantly draft()
 * @method static Builder<static>|InvoiceElegantly expired()
 * @method static InvoiceCollection<int, static> get($columns = ['*'])
 * @method static Builder<static>|InvoiceElegantly invoice()
 * @method static Builder<static>|InvoiceElegantly newModelQuery()
 * @method static Builder<static>|InvoiceElegantly newQuery()
 * @method static Builder<static>|InvoiceElegantly paid()
 * @method static Builder<static>|InvoiceElegantly partiallyPaid()
 * @method static Builder<static>|InvoiceElegantly partiallyRefunded()
 * @method static Builder<static>|InvoiceElegantly pending()
 * @method static Builder<static>|InvoiceElegantly query()
 * @method static Builder<static>|InvoiceElegantly quote()
 * @method static Builder<static>|InvoiceElegantly refunded()
 * @method static Builder<static>|InvoiceElegantly rejected()
 * @method static Builder<static>|InvoiceElegantly whereBuyerId($value)
 * @method static Builder<static>|InvoiceElegantly whereBuyerInformation($value)
 * @method static Builder<static>|InvoiceElegantly whereBuyerType($value)
 * @method static Builder<static>|InvoiceElegantly whereCreatedAt($value)
 * @method static Builder<static>|InvoiceElegantly whereCurrency($value)
 * @method static Builder<static>|InvoiceElegantly whereDescription($value)
 * @method static Builder<static>|InvoiceElegantly whereDiscountAmount($value)
 * @method static Builder<static>|InvoiceElegantly whereDueAt($value)
 * @method static Builder<static>|InvoiceElegantly whereFields($value)
 * @method static Builder<static>|InvoiceElegantly whereId($value)
 * @method static Builder<static>|InvoiceElegantly whereInvoiceableId($value)
 * @method static Builder<static>|InvoiceElegantly whereInvoiceableType($value)
 * @method static Builder<static>|InvoiceElegantly whereLogo($value)
 * @method static Builder<static>|InvoiceElegantly whereMetadata($value)
 * @method static Builder<static>|InvoiceElegantly whereParentId($value)
 * @method static Builder<static>|InvoiceElegantly wherePaymentInstructions($value)
 * @method static Builder<static>|InvoiceElegantly whereSellerId($value)
 * @method static Builder<static>|InvoiceElegantly whereSellerInformation($value)
 * @method static Builder<static>|InvoiceElegantly whereSellerType($value)
 * @method static Builder<static>|InvoiceElegantly whereSerialNumber($value)
 * @method static Builder<static>|InvoiceElegantly whereSerialNumberCount($value)
 * @method static Builder<static>|InvoiceElegantly whereSerialNumberFormat($value)
 * @method static Builder<static>|InvoiceElegantly whereSerialNumberMonth($value)
 * @method static Builder<static>|InvoiceElegantly whereSerialNumberPrefix($value)
 * @method static Builder<static>|InvoiceElegantly whereSerialNumberSerie($value)
 * @method static Builder<static>|InvoiceElegantly whereSerialNumberYear($value)
 * @method static Builder<static>|InvoiceElegantly whereState($value)
 * @method static Builder<static>|InvoiceElegantly whereStateSetAt($value)
 * @method static Builder<static>|InvoiceElegantly whereSubtotalAmount($value)
 * @method static Builder<static>|InvoiceElegantly whereTaxAmount($value)
 * @method static Builder<static>|InvoiceElegantly whereTaxExempt($value)
 * @method static Builder<static>|InvoiceElegantly whereTaxType($value)
 * @method static Builder<static>|InvoiceElegantly whereTotalAmount($value)
 * @method static Builder<static>|InvoiceElegantly whereType($value)
 * @method static Builder<static>|InvoiceElegantly whereUpdatedAt($value)
 * @method static Builder<static>|InvoiceElegantly whereVehicleId($value)
 * @method static Builder<static>|InvoiceElegantly whereVehicleType($value)
 * @mixin \Eloquent
 */
#[Connection('invoices')]
#[Table('invoices')]
#[Fillable([
    'buyer_information',
    'currency',
    'created_at',
    'description',
    'due_at',
    'logo',
    'type',
    'state',
    'state_set_at',
    'serial_number',
    'serial_number_count',
    'serial_number_format',
    'serial_number_prefix',
    'serial_number_year',
    'seller_information',
    'paid_at',
    'payment_instructions',
])]
class InvoiceElegantly extends Invoice
{
    #[Override]
    protected $attributes = [
        'type' => InvoiceType::Invoice->value,
        'state' => InvoiceStatus::PENDING->value,
        'serial_number_format' => 'PPYYCCCC',
        'serial_number_count' => 1,
    ];

    #[Override]
    protected function casts(): array
    {
        return [
            ...parent::casts(),
            'type' => InvoiceType::class,
            'state' => InvoiceElegantlyState::class,
        ];
    }

    #[Override]
    public function getState(): string|HasLabel
    {
        return $this->state;
    }

    #[Override]
    public function getType(): string|HasLabel
    {
        return $this->type;
    }

    #[Override]
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItemElegantly::class, 'invoice_id', 'id');
    }

    public function vehicle(): MorphTo
    {
        return $this->morphTo();
    }
}
