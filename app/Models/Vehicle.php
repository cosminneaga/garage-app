<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Status\VehicleStatus;
use App\Enums\Type\FuelType;
use App\Models\Vehicle\VehicleData;
use App\Models\Vehicle\VehicleMake;
use App\Models\Vehicle\VehicleModel;
use App\Policies\VehiclePolicy;
use App\Traits\Blameable;
use Database\Factories\VehicleFactory;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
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
use Override;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

/**
 * @property int $id
 * @property string $vin
 * @property string|null $registration
 * @property FuelType $fuel
 * @property VehicleStatus $status
 * @property int|null $first_visit_odometer
 * @property string|null $first_registration
 * @property Carbon|null $first_visit
 * @property string|null $technical_notes
 * @property string|null $notes
 * @property string|null $diagnostic_information
 * @property int|null $make_id
 * @property int|null $model_id
 * @property int|null $data_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read Collection<int, \App\Models\Booking> $bookings
 * @property-read int|null $bookings_count
 * @property-read Collection<int, \App\Models\Company> $companies
 * @property-read int|null $companies_count
 * @property-read Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read VehicleData|null $data
 * @property-read Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read VehicleMake|null $make
 * @property-read VehicleModel|null $model
 * @property-read Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read Collection<int, \App\Models\WorkRequest> $workRequests
 * @property-read int|null $work_requests_count
 * @property-read \App\Models\Workorder|null $workorder
 * @method static \Database\Factories\VehicleFactory factory($count = null, $state = [])
 * @method static Builder<static>|Vehicle newModelQuery()
 * @method static Builder<static>|Vehicle newQuery()
 * @method static Builder<static>|Vehicle onlyTrashed()
 * @method static Builder<static>|Vehicle query()
 * @method static Builder<static>|Vehicle whereCreatedAt($value)
 * @method static Builder<static>|Vehicle whereCreatedBy($value)
 * @method static Builder<static>|Vehicle whereDataId($value)
 * @method static Builder<static>|Vehicle whereDeletedAt($value)
 * @method static Builder<static>|Vehicle whereDeletedBy($value)
 * @method static Builder<static>|Vehicle whereDiagnosticInformation($value)
 * @method static Builder<static>|Vehicle whereFirstRegistration($value)
 * @method static Builder<static>|Vehicle whereFirstVisit($value)
 * @method static Builder<static>|Vehicle whereFirstVisitOdometer($value)
 * @method static Builder<static>|Vehicle whereFuel($value)
 * @method static Builder<static>|Vehicle whereId($value)
 * @method static Builder<static>|Vehicle whereMakeId($value)
 * @method static Builder<static>|Vehicle whereModelId($value)
 * @method static Builder<static>|Vehicle whereNotes($value)
 * @method static Builder<static>|Vehicle whereRegistration($value)
 * @method static Builder<static>|Vehicle whereStatus($value)
 * @method static Builder<static>|Vehicle whereTechnicalNotes($value)
 * @method static Builder<static>|Vehicle whereUpdatedAt($value)
 * @method static Builder<static>|Vehicle whereUpdatedBy($value)
 * @method static Builder<static>|Vehicle whereVin($value)
 * @method static Builder<static>|Vehicle withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Vehicle withoutTrashed()
 * @mixin \Eloquent
 */
#[Connection('mariadb')]
#[UsePolicy(VehiclePolicy::class)]
#[Fillable([
    'vin',
    'registration',
    'fuel',
    'status',
    'first_visit_odometer',
    'first_registration',
    'first_visit',
    'technical_notes',
    'notes',
    'diagnostic_information',
    'make_id',
    'model_id',
    'data_id',
])]
class Vehicle extends Model
{
    use Blameable;
    use HasFactory;
    use SoftDeletes;
    use LogsActivity;
    use Searchable;

    #[Override]
    protected $attributes = [
        'fuel' => FuelType::OTHER->value,
        'status' => VehicleStatus::ACTIVE->value,
    ];

    protected function casts(): array
    {
        return [
            'fuel' => FuelType::class,
            'status' => VehicleStatus::class,
            'first_visit' => 'datetime',
        ];
    }

    public function toSearchableArray(): array
    {
        return [
            'vin' => $this->vin,
            'registration' => $this->registration,
            'fuel' => $this->fuel,
            'status' => $this->status,
        ];
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function workorder(): BelongsTo
    {
        return $this->belongsTo(Workorder::class);
    }

    public function make(): BelongsTo
    {
        return $this->belongsTo(VehicleMake::class, 'make_id');
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(VehicleModel::class, 'model_id');
    }

    public function data(): BelongsTo
    {
        return $this->belongsTo(VehicleData::class, 'data_id');
    }

    public function workRequests(): HasMany
    {
        return $this->hasMany(WorkRequest::class);
    }
}
