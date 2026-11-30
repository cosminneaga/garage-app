<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * @mixin IdeHelperCompanyPaymentMethod
 */
#[Fillable([
    'type',
    'description',
    'data',
    'url',
    'token',
])]
class CompanyPaymentMethod extends Model
{
    #[Override]
    protected $attributes = [
        'type' => PaymentMethod::OTHER,
    ];

    #[Override]
    protected function casts()
    {
        return [
            'type' => PaymentMethod::class,
            'description' => 'string',
            'data' => AsArrayObject::class,
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
