<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\FormattedDateTime;
use App\Enums\Status\InvoiceStatus;
use App\Observers\InvoiceObserver;
use App\Traits\Blameable;
use Database\Factories\InvoiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Laravel\Scout\Searchable;
use Override;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

/**
 * @property int $id
 * @property string|null $number
 * @property InvoiceStatus $status
 * @property numeric $subtotal
 * @property numeric $discount
 * @property numeric $tax_amount
 * @property numeric $total
 * @property int $worked_minutes
 * @property numeric $amount_due
 * @property numeric $amount_paid
 * @property $due_date
 * @property $paid_at
 * @property $issued_at
 * @property string|null $cancelled_at
 * @property string|null $notes
 * @property int $company_id
 * @property int|null $booking_id
 * @property int|null $workorder_id
 * @property int $vehicle_id
 * @property int $client_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Client|null $client
 * @property-read \App\Models\Company|null $company
 * @property-read Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read Collection<int, \App\Models\InvoiceItem> $items
 * @property-read int|null $items_count
 * @property-read Collection<int, \App\Models\InvoiceStatusHistory> $statuses
 * @property-read int|null $statuses_count
 * @property-read Collection<int, \App\Models\InvoiceTransaction> $transactions
 * @property-read int|null $transactions_count
 * @property-read Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \App\Models\Vehicle|null $vehicle
 * @method static \Database\Factories\InvoiceFactory factory($count = null, $state = [])
 * @method static Builder<static>|Invoice newModelQuery()
 * @method static Builder<static>|Invoice newQuery()
 * @method static Builder<static>|Invoice onlyTrashed()
 * @method static Builder<static>|Invoice query()
 * @method static Builder<static>|Invoice whereAmountDue($value)
 * @method static Builder<static>|Invoice whereAmountPaid($value)
 * @method static Builder<static>|Invoice whereBookingId($value)
 * @method static Builder<static>|Invoice whereCancelledAt($value)
 * @method static Builder<static>|Invoice whereClientId($value)
 * @method static Builder<static>|Invoice whereCompanyId($value)
 * @method static Builder<static>|Invoice whereCreatedAt($value)
 * @method static Builder<static>|Invoice whereCreatedBy($value)
 * @method static Builder<static>|Invoice whereDeletedAt($value)
 * @method static Builder<static>|Invoice whereDeletedBy($value)
 * @method static Builder<static>|Invoice whereDiscount($value)
 * @method static Builder<static>|Invoice whereDueDate($value)
 * @method static Builder<static>|Invoice whereId($value)
 * @method static Builder<static>|Invoice whereIssuedAt($value)
 * @method static Builder<static>|Invoice whereNotes($value)
 * @method static Builder<static>|Invoice whereNumber($value)
 * @method static Builder<static>|Invoice wherePaidAt($value)
 * @method static Builder<static>|Invoice whereStatus($value)
 * @method static Builder<static>|Invoice whereSubtotal($value)
 * @method static Builder<static>|Invoice whereTaxAmount($value)
 * @method static Builder<static>|Invoice whereTotal($value)
 * @method static Builder<static>|Invoice whereUpdatedAt($value)
 * @method static Builder<static>|Invoice whereUpdatedBy($value)
 * @method static Builder<static>|Invoice whereVehicleId($value)
 * @method static Builder<static>|Invoice whereWorkedMinutes($value)
 * @method static Builder<static>|Invoice whereWorkorderId($value)
 * @method static Builder<static>|Invoice withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Invoice withoutTrashed()
 * @mixin \Eloquent
 */
#[ObservedBy(InvoiceObserver::class)]
#[Fillable([
    'status',
    'due_date',
    'paid_at',
    'issued_at',
    'subtotal',
    'discount',
    'tax_amount',
    'total',
    'worked_minutes',
    'amount_due',
    'amount_paid',
    'notes',
])]
class Invoice extends Model
{
    use HasFactory;
    use LogsActivity;
    use SoftDeletes;
    use Blameable;
    use Searchable;

    #[Override]
    protected static function booted(): void
    {
        static::created(function ($model) {
            $model->number = sprintf(
                '%s-%s-%010d',
                $model->company->invoice_prefix,
                Carbon::now()->format('dmY'),
                $model->id
            );
            $model->saveQuietly();
        });
    }

    #[Override]
    protected $attributes = [
        'status' => InvoiceStatus::DRAFT->value,
        'subtotal' => 0.00,
        'discount' => 0.00,
        'tax_amount' => 0.00,
        'total' => 0.00,
        'worked_minutes' => 0,
        'amount_due' => 0.00,
        'amount_paid' => 0.00,
    ];

    protected function casts(): array
    {
        return [
            'status' => InvoiceStatus::class,
            'due_date' => FormattedDateTime::class,
            'paid_at' => FormattedDateTime::class,
            'issued_at' => FormattedDateTime::class,
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'worked_minutes' => 'integer',
            'amount_due' => 'decimal:2',
            'amount_paid' => 'decimal:2',
        ];
    }

    public function toSearchableArray(): array
    {
        return [
            'number' => $this->number,
            'status' => $this->status,
        ];
    }

    public function isLocked(): bool
    {
        return in_array($this->status, [
            InvoiceStatus::PAID,
            InvoiceStatus::CANCELLED,
            InvoiceStatus::ARCHIVED,
            InvoiceStatus::WRITTEN_OFF,
        ], true);
    }

    public function isPartOfMyCompany(User $user): bool
    {
        return (bool) $this->company->users()->find($user->id);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function statuses(): HasMany
    {
        return $this->hasMany(InvoiceStatusHistory::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(InvoiceTransaction::class);
    }
}
