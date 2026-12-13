<?php

declare(strict_types=1);

namespace App\Models;

use Override;
use App\Enums\Type\SupplierType;
use App\Traits\Blameable;
use Database\Factories\SupplierFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Laravel\Scout\Searchable;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Throwable;

/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property SupplierType $type
 * @property string $tax_id
 * @property string $registration_number
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $address_id
 * @property int|null $contact_id
 * @property-read Collection<int, Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Address|null $address
 * @property-read Collection<int, \App\Models\Company> $companies
 * @property-read int|null $companies_count
 * @property-read \App\Models\Contact|null $contact
 * @property-read Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read Collection<int, \App\Models\Part> $parts
 * @property-read int|null $parts_count
 * @property-read Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @method static \Database\Factories\SupplierFactory factory($count = null, $state = [])
 * @method static Builder<static>|Supplier newModelQuery()
 * @method static Builder<static>|Supplier newQuery()
 * @method static Builder<static>|Supplier onlyTrashed()
 * @method static Builder<static>|Supplier query()
 * @method static Builder<static>|Supplier whereAddressId($value)
 * @method static Builder<static>|Supplier whereCode($value)
 * @method static Builder<static>|Supplier whereContactId($value)
 * @method static Builder<static>|Supplier whereCreatedAt($value)
 * @method static Builder<static>|Supplier whereCreatedBy($value)
 * @method static Builder<static>|Supplier whereDeletedAt($value)
 * @method static Builder<static>|Supplier whereDeletedBy($value)
 * @method static Builder<static>|Supplier whereId($value)
 * @method static Builder<static>|Supplier whereName($value)
 * @method static Builder<static>|Supplier whereRegistrationNumber($value)
 * @method static Builder<static>|Supplier whereTaxId($value)
 * @method static Builder<static>|Supplier whereType($value)
 * @method static Builder<static>|Supplier whereUpdatedAt($value)
 * @method static Builder<static>|Supplier whereUpdatedBy($value)
 * @method static Builder<static>|Supplier withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Supplier withoutTrashed()
 * @mixin \Eloquent
 */
#[Fillable([
    'name',
    'code',
    'type',
    'tax_id',
    'registration_number',
])]
class Supplier extends Model
{
    use HasFactory;
    use LogsActivity;
    use SoftDeletes;
    use Searchable;
    use Blameable;

    #[Override]
    protected $attributes = [
        'type' => SupplierType::DISTRIBUTOR->value,
    ];

    public function toSearchableArray(): array
    {
        return [
            'name' => $this->name,
            'code' => $this->code,
            'type' => $this->type,
            'tax_id' => $this->tax_id,
            'registration_number' => $this->registration_number,
        ];
    }

    public function isMySupplier(User $user): Throwable|bool
    {
        $company = $this->companies()->first();
        if (!$company) {
            return false;
        }

        return (bool) $company->users()->find($user->id);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }

    public function parts(): HasMany
    {
        return $this->hasMany(Part::class);
    }
    protected function casts(): array
    {
        return [
            'type' => SupplierType::class,
        ];
    }
}
