<?php

namespace App\Models\Invoice;

use Brick\Money\Money;
use Illuminate\Support\Carbon;
use Elegantly\Invoices\Collections\InvoiceDiscountCollection;
use Elegantly\Invoices\InvoiceDiscount;
use Elegantly\Invoices\Collections\InvoiceTaxCollection;
use Elegantly\Invoices\InvoiceTax;
use Elegantly\Invoices\Collections\Eloquent\InvoiceItemCollection;
use Illuminate\Database\Eloquent\Builder;
use Elegantly\Invoices\Models\InvoiceItem;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * @property int $id
 * @property int $quantity
 * @property string|null $quantity_unit
 * @property \Brick\Money\Money|null $unit_price
 * @property string|null $currency
 * @property string|null $label
 * @property string|null $description
 * @property int $invoice_id
 * @property array<array-key, mixed>|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property \Brick\Money\Money|null $price_subtotal
 * @property \Brick\Money\Money|null $price_discount
 * @property \Brick\Money\Money|null $price_tax
 * @property \Brick\Money\Money|null $price
 * @property InvoiceDiscountCollection<int, InvoiceDiscount>|null $discounts
 * @property InvoiceTaxCollection<int, InvoiceTax>|null $taxes
 * @property-read \App\Models\Invoice\InvoiceElegantly|null $invoice
 * @method static InvoiceItemCollection<int, static> all($columns = ['*'])
 * @method static InvoiceItemCollection<int, static> get($columns = ['*'])
 * @method static Builder<static>|InvoiceItemElegantly newModelQuery()
 * @method static Builder<static>|InvoiceItemElegantly newQuery()
 * @method static Builder<static>|InvoiceItemElegantly query()
 * @method static Builder<static>|InvoiceItemElegantly whereCreatedAt($value)
 * @method static Builder<static>|InvoiceItemElegantly whereCurrency($value)
 * @method static Builder<static>|InvoiceItemElegantly whereDescription($value)
 * @method static Builder<static>|InvoiceItemElegantly whereDiscounts($value)
 * @method static Builder<static>|InvoiceItemElegantly whereId($value)
 * @method static Builder<static>|InvoiceItemElegantly whereInvoiceId($value)
 * @method static Builder<static>|InvoiceItemElegantly whereLabel($value)
 * @method static Builder<static>|InvoiceItemElegantly whereMetadata($value)
 * @method static Builder<static>|InvoiceItemElegantly wherePrice($value)
 * @method static Builder<static>|InvoiceItemElegantly wherePriceDiscount($value)
 * @method static Builder<static>|InvoiceItemElegantly wherePriceSubtotal($value)
 * @method static Builder<static>|InvoiceItemElegantly wherePriceTax($value)
 * @method static Builder<static>|InvoiceItemElegantly whereQuantity($value)
 * @method static Builder<static>|InvoiceItemElegantly whereQuantityUnit($value)
 * @method static Builder<static>|InvoiceItemElegantly whereTaxes($value)
 * @method static Builder<static>|InvoiceItemElegantly whereUnitPrice($value)
 * @method static Builder<static>|InvoiceItemElegantly whereUpdatedAt($value)
 * @mixin \Eloquent
 */
#[Connection('invoices')]
#[Table('invoice_items')]
#[Fillable([
    'currency',
    'label',
    'quantity',
    'unit_price',
    'price_subtotal',
    'price_discount',
    'price_tax',
    'price',
    'discounts',
    'taxes',
    'description',
])]
class InvoiceItemElegantly extends InvoiceItem
{
    #[Override]
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(InvoiceElegantly::class, 'invoice_id');
    }
}
