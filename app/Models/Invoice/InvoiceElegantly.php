<?php

namespace App\Models\Invoice;

use App\Enums\InvoiceElegantly\InvoiceElegantlyState;
use App\Enums\Status\InvoiceStatus;
use Elegantly\Invoices\Contracts\HasLabel;
use Elegantly\Invoices\Enums\InvoiceType;
use Elegantly\Invoices\Models\Invoice;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

/**
 * @mixin IdeHelperInvoiceElegantly
 */
#[Connection('invoices')]
#[Table('invoices')]
#[Fillable([
    'type',
    'state',
    'serial_number',
    'seller_information',
    'buyer_information',
    'description',
    'payment_instructions',
    'logo',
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
}
