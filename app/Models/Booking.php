<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\FormattedDateTime;
use App\Enums\UserRole;
use App\Policies\BookingPolicy;
use App\Traits\Blameable;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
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
 * @property $confirmed_at
 * @property $reminder_sent_at
 * @property $checked_in_at
 * @property $cancelled_at
 * @property $completed_at
 * @property $in_review_at
 * @property $in_progress_at
 * @property string|null $notes
 * @property string|null $client_notes
 * @property string|null $client_complaint
 * @property int $company_id
 * @property int $client_id
 * @property string|null $bookable_type
 * @property int|null $bookable_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\User|null $advisor
 * @property-read Model|\Eloquent|null $bookable
 * @property-read \App\Models\Client|null $client
 * @property-read Collection<int, \App\Models\File> $clientFiles
 * @property-read int|null $client_files_count
 * @property-read \App\Models\Company|null $company
 * @property-read Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @method static \Database\Factories\BookingFactory factory($count = null, $state = [])
 * @method static Builder<static>|Booking newModelQuery()
 * @method static Builder<static>|Booking newQuery()
 * @method static Builder<static>|Booking onlyTrashed()
 * @method static Builder<static>|Booking query()
 * @method static Builder<static>|Booking whereBookableId($value)
 * @method static Builder<static>|Booking whereBookableType($value)
 * @method static Builder<static>|Booking whereCancelledAt($value)
 * @method static Builder<static>|Booking whereCheckedInAt($value)
 * @method static Builder<static>|Booking whereClientComplaint($value)
 * @method static Builder<static>|Booking whereClientId($value)
 * @method static Builder<static>|Booking whereClientNotes($value)
 * @method static Builder<static>|Booking whereCompanyId($value)
 * @method static Builder<static>|Booking whereCompletedAt($value)
 * @method static Builder<static>|Booking whereConfirmedAt($value)
 * @method static Builder<static>|Booking whereCreatedAt($value)
 * @method static Builder<static>|Booking whereCreatedBy($value)
 * @method static Builder<static>|Booking whereDeletedAt($value)
 * @method static Builder<static>|Booking whereDeletedBy($value)
 * @method static Builder<static>|Booking whereId($value)
 * @method static Builder<static>|Booking whereInProgressAt($value)
 * @method static Builder<static>|Booking whereInReviewAt($value)
 * @method static Builder<static>|Booking whereNotes($value)
 * @method static Builder<static>|Booking whereNumber($value)
 * @method static Builder<static>|Booking whereReminderSentAt($value)
 * @method static Builder<static>|Booking whereUpdatedAt($value)
 * @method static Builder<static>|Booking whereUpdatedBy($value)
 * @method static Builder<static>|Booking withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Booking withoutTrashed()
 * @mixin \Eloquent
 */
#[Connection('mariadb')]
#[UsePolicy(BookingPolicy::class)]
// #[ObservedBy(BookingObserver::class)]
#[Fillable([
    'client_complaint',
    'notes',
    'client_notes',
    'confirmed_at',
    'checked_in_at',
    'cancelled_at',
    'completed_at',
    'company_id',
    'client_id',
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
        ];
    }

    public function toSearchableArray(): array
    {
        return [
            'confirmed_at' => $this->confirmed_at,
            'reminder_sent_at' => $this->reminder_sent_at,
            'checked_in_at' => $this->checked_in_at,
            'cancelled_at' => $this->cancelled_at,
            'completed_at' => $this->completed_at,
            'in_review_at' => $this->in_review_at,
            'in_progress_at' => $this->in_progress_at,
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

        return $this->created_by === $user->id;
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clientFiles(): BelongsToMany
    {
        return $this->belongsToMany(File::class, 'booking_client_file');
    }

    public function bookable(): MorphTo
    {
        return $this->morphTo();
    }
}
