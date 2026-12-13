<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Activitylog\Models\Activity;
use Elegantly\Invoices\Collections\Eloquent\InvoiceCollection;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\Priority;
use App\Enums\Status\WorkRequestStatus;
use App\Enums\Type\ServiceType;
use App\Enums\WorkRequestSource;
use App\Models\Invoice\InvoiceElegantly;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;
use Override;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

/**
 * @property int $id
 * @property string|null $number
 * @property WorkRequestStatus $status
 * @property WorkRequestSource $source
 * @property ServiceType $service_type
 * @property Priority $priority
 * @property int $company_id
 * @property int $client_id
 * @property int $vehicle_id
 * @property int|null $booking_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Booking|null $booking
 * @property-read \App\Models\Client|null $client
 * @property-read \App\Models\Company|null $company
 * @property-read Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read InvoiceCollection<int, InvoiceElegantly> $invoices
 * @property-read int|null $invoices_count
 * @property-read Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \App\Models\Vehicle|null $vehicle
 * @property-read Collection<int, \App\Models\Workorder> $workorders
 * @property-read int|null $workorders_count
 * @method static Builder<static>|WorkRequest newModelQuery()
 * @method static Builder<static>|WorkRequest newQuery()
 * @method static Builder<static>|WorkRequest onlyTrashed()
 * @method static Builder<static>|WorkRequest query()
 * @method static Builder<static>|WorkRequest whereBookingId($value)
 * @method static Builder<static>|WorkRequest whereClientId($value)
 * @method static Builder<static>|WorkRequest whereCompanyId($value)
 * @method static Builder<static>|WorkRequest whereCreatedAt($value)
 * @method static Builder<static>|WorkRequest whereCreatedBy($value)
 * @method static Builder<static>|WorkRequest whereDeletedAt($value)
 * @method static Builder<static>|WorkRequest whereDeletedBy($value)
 * @method static Builder<static>|WorkRequest whereId($value)
 * @method static Builder<static>|WorkRequest whereNumber($value)
 * @method static Builder<static>|WorkRequest wherePriority($value)
 * @method static Builder<static>|WorkRequest whereServiceType($value)
 * @method static Builder<static>|WorkRequest whereSource($value)
 * @method static Builder<static>|WorkRequest whereStatus($value)
 * @method static Builder<static>|WorkRequest whereUpdatedAt($value)
 * @method static Builder<static>|WorkRequest whereUpdatedBy($value)
 * @method static Builder<static>|WorkRequest whereVehicleId($value)
 * @method static Builder<static>|WorkRequest withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|WorkRequest withoutTrashed()
 * @mixin \Eloquent
 */
#[Connection('mariadb')]
#[Fillable([
    'source',
    'status',
    'service_type',
    'priority',
    'company_id',
    'client_id',
    'vehicle_id',
    'booking_id',
])]
class WorkRequest extends Model
{
    use Blameable;
    use SoftDeletes;
    use LogsActivity;
    use Searchable;

    #[Override]
    protected static function booted(): void
    {
        static::created(function ($model) {
            $model->number = sprintf('WR-%s-%d', now()->timestamp, $model->id);
            $model->saveQuietly();
        });
    }

    #[Override]
    protected $attributes = [
        'status' => WorkRequestStatus::PENDING->value,
        'source' => WorkRequestSource::INTERNAL->value,
        'service_type' => ServiceType::SERVICE->value,
        'priority' => Priority::LOW->value,
    ];

    #[Override]
    protected function casts(): array
    {
        return [
            'status' => WorkRequestStatus::class,
            'source' => WorkRequestSource::class,
            'service_type' => ServiceType::class,
            'priority' => Priority::class,
        ];
    }

    public function toSearchableArray(): array
    {
        return [
            'number' => $this->number,
            'status' => $this->status,
            'service_type' => $this->service_type,
            'priority' => $this->priority,
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function invoices(): MorphMany
    {
        return $this->morphMany(InvoiceElegantly::class, 'invoiceable');
    }

    public function workorders(): HasMany
    {
        return $this->hasMany(Workorder::class);
    }
}
