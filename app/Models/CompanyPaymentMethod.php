<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\ArrayObject;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * @property int $id
 * @property PaymentMethod $type
 * @property string $description
 * @property \Illuminate\Database\Eloquent\Casts\ArrayObject<array-key, mixed>|null $data
 * @property string|null $url
 * @property string|null $token
 * @property int $company_id
 * @property string|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read \App\Models\Company|null $company
 * @method static Builder<static>|CompanyPaymentMethod newModelQuery()
 * @method static Builder<static>|CompanyPaymentMethod newQuery()
 * @method static Builder<static>|CompanyPaymentMethod query()
 * @method static Builder<static>|CompanyPaymentMethod whereCompanyId($value)
 * @method static Builder<static>|CompanyPaymentMethod whereCreatedAt($value)
 * @method static Builder<static>|CompanyPaymentMethod whereData($value)
 * @method static Builder<static>|CompanyPaymentMethod whereDeletedAt($value)
 * @method static Builder<static>|CompanyPaymentMethod whereDescription($value)
 * @method static Builder<static>|CompanyPaymentMethod whereId($value)
 * @method static Builder<static>|CompanyPaymentMethod whereToken($value)
 * @method static Builder<static>|CompanyPaymentMethod whereType($value)
 * @method static Builder<static>|CompanyPaymentMethod whereUpdatedAt($value)
 * @method static Builder<static>|CompanyPaymentMethod whereUrl($value)
 * @mixin \Eloquent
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
