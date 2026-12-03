<?php

namespace App\Models\Invoice;

use Elegantly\Invoices\Models\InvoiceItem;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * @mixin IdeHelperInvoiceItemElegantly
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
