<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\BookingFactory;
use App\Casts\FormattedDateTime;
use App\Enums\Priority;
use App\Enums\Status\BookingStatus;
use App\Enums\Type\ServiceType;
use App\Enums\UserRole;
use App\Observers\BookingObserver;
use App\Policies\BookingPolicy;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Laravel\Scout\Searchable;
use LogicException;
use Override;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

/**
 * @property int $id
 * @property string|null $number
 * @property BookingStatus $status
 * @property ServiceType $service_type
 * @property Priority $priority
 * @property string|null $current_status_info
 * @property string|null $complaint
 * @property string|null $notes
 * @property float|null $estimated_cost
 * @property int|null $estimated_duration_hours
 * @property $confirmed_at
 * @property $reminder_sent_at
 * @property $checked_in_at
 * @property $cancelled_at
 * @property $completed_at
 * @property $in_review_at
 * @property $in_progress_at
 * @property string|null $client_notes
 * @property int $company_id
 * @property int $client_id
 * @property int $vehicle_id
 * @property int $advisor_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\User|null $advisor
 * @property-read \App\Models\Client|null $client
 * @property-read Collection<int, \App\Models\File> $clientFiles
 * @property-read int|null $client_files_count
 * @property-read \App\Models\Company|null $company
 * @property-read Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read Collection<int, \App\Models\WorkorderOperation> $operations
 * @property-read int|null $operations_count
 * @property-read Collection<int, \App\Models\BookingStatusHistory> $statuses
 * @property-read int|null $statuses_count
 * @property-read Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \App\Models\Vehicle|null $vehicle
 * @property-read Collection<int, \App\Models\Workorder> $workorders
 * @property-read int|null $workorders_count
 * @method static \Database\Factories\BookingFactory factory($count = null, $state = [])
 * @method static Builder<static>|Booking newModelQuery()
 * @method static Builder<static>|Booking newQuery()
 * @method static Builder<static>|Booking onlyTrashed()
 * @method static Builder<static>|Booking query()
 * @method static Builder<static>|Booking whereAdvisorId($value)
 * @method static Builder<static>|Booking whereCancelledAt($value)
 * @method static Builder<static>|Booking whereCheckedInAt($value)
 * @method static Builder<static>|Booking whereClientId($value)
 * @method static Builder<static>|Booking whereClientNotes($value)
 * @method static Builder<static>|Booking whereCompanyId($value)
 * @method static Builder<static>|Booking whereComplaint($value)
 * @method static Builder<static>|Booking whereCompletedAt($value)
 * @method static Builder<static>|Booking whereConfirmedAt($value)
 * @method static Builder<static>|Booking whereCreatedAt($value)
 * @method static Builder<static>|Booking whereCreatedBy($value)
 * @method static Builder<static>|Booking whereCurrentStatusInfo($value)
 * @method static Builder<static>|Booking whereDeletedAt($value)
 * @method static Builder<static>|Booking whereDeletedBy($value)
 * @method static Builder<static>|Booking whereEstimatedCost($value)
 * @method static Builder<static>|Booking whereEstimatedDurationHours($value)
 * @method static Builder<static>|Booking whereId($value)
 * @method static Builder<static>|Booking whereInProgressAt($value)
 * @method static Builder<static>|Booking whereInReviewAt($value)
 * @method static Builder<static>|Booking whereNotes($value)
 * @method static Builder<static>|Booking whereNumber($value)
 * @method static Builder<static>|Booking wherePriority($value)
 * @method static Builder<static>|Booking whereReminderSentAt($value)
 * @method static Builder<static>|Booking whereServiceType($value)
 * @method static Builder<static>|Booking whereStatus($value)
 * @method static Builder<static>|Booking whereUpdatedAt($value)
 * @method static Builder<static>|Booking whereUpdatedBy($value)
 * @method static Builder<static>|Booking whereVehicleId($value)
 * @method static Builder<static>|Booking withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Booking withoutTrashed()
 * @mixin \Eloquent
 */
#[UsePolicy(BookingPolicy::class)]
#[ObservedBy(BookingObserver::class)]
#[Fillable([
    'service_type',
    'priority',
    'estimated_duration_hours',
    'current_status_info',
    'complaint',
    'notes',
    'client_notes',
    'estimated_cost',
    'confirmed_at',
    'checked_in_at',
    'cancelled_at',
    'completed_at',
    'advisor_id',
    'company_id',
    'client_id',
    'vehicle_id',
])]
class Booking extends Model
{
    use Blameable;
    use HasFactory;
    use SoftDeletes;
    use LogsActivity;
    use Searchable;

    #[Override]
    protected static function booted(): void
    {
        static::created(function ($model) {
            $model->number = sprintf('BK-%s-%d', now()->timestamp, $model->id);
            $model->saveQuietly();
        });

        static::updating(function ($model) {
            if ($model->isDirty('completed_at') && $model->getOriginal('completed_at') !== null) {
                throw new LogicException('completed_at can only be set once');
            }
        });
    }

    #[Override]
    protected $attributes = [
        'status' => BookingStatus::PENDING->value,
        'service_type' => ServiceType::SERVICE->value,
        'priority' => Priority::LOW->value,
    ];

    protected function casts(): array
    {
        return [
            'confirmed_at' => FormattedDateTime::class,
            'reminder_sent_at' => FormattedDateTime::class,
            'checked_in_at' => FormattedDateTime::class,
            'completed_at' => FormattedDateTime::class,
            'cancelled_at' => FormattedDateTime::class,
            'in_review_at' => FormattedDateTime::class,
            'in_progress_at' => FormattedDateTime::class,
            'estimated_cost' => 'float',
            'status' => BookingStatus::class,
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
            'confirmed_at' => $this->confirmed_at,
        ];
    }

    public function isPartOfMyCompany(User $user): bool
    {
        return (bool) $this->company->users()->find($user->id);
    }

    public function isMine(User $user): bool
    {
        if ($user->hasAnyRole([UserRole::ADMINISTRATOR->value, UserRole::MANAGER->value])) {
            return $this->isPartOfMyCompany($user);
        }

        return $this->advisor_id === $user->id;
    }

    public function availableTechnicians(): BelongsToMany
    {
        return $this->company->users()->role([UserRole::MANAGER, UserRole::USER]);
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

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clientFiles(): BelongsToMany
    {
        return $this->belongsToMany(File::class, 'booking_client_file');
    }

    public function workorders(): HasMany
    {
        return $this->hasMany(Workorder::class);
    }

    public function operations(): HasManyThrough
    {
        return $this->hasManyThrough(WorkorderOperation::class, Workorder::class);
    }

    public function statuses(): HasMany
    {
        return $this->hasMany(BookingStatusHistory::class);
    }
}
