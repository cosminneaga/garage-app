<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use App\Policies\CompanyPolicy;
use App\Traits\Blameable;
use Database\Factories\CompanyFactory;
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
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

/**
 * @property int $id
 * @property string $name
 * @property string $registration_number
 * @property string $tax_id
 * @property float $tax_value
 * @property numeric $labour_rate_hourly
 * @property string $invoice_prefix
 * @property string|null $image_path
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
 * @property-read Collection<int, \App\Models\User> $availableTechnicians
 * @property-read int|null $available_technicians_count
 * @property-read Collection<int, \App\Models\Booking> $bookings
 * @property-read int|null $bookings_count
 * @property-read Collection<int, \App\Models\Client> $clients
 * @property-read int|null $clients_count
 * @property-read \App\Models\Contact|null $contact
 * @property-read Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read Collection<int, \App\Models\Invoice> $invoices
 * @property-read int|null $invoices_count
 * @property-read Collection<int, \App\Models\User> $managers
 * @property-read int|null $managers_count
 * @property-read Collection<int, \App\Models\CompanyPaymentMethod> $paymentMethods
 * @property-read int|null $payment_methods_count
 * @property-read Collection<int, \App\Models\CompanySchedule> $schedules
 * @property-read int|null $schedules_count
 * @property-read Collection<int, \App\Models\Supplier> $suppliers
 * @property-read int|null $suppliers_count
 * @property-read Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @property-read Collection<int, \App\Models\Vehicle> $vehicles
 * @property-read int|null $vehicles_count
 * @property-read Collection<int, \App\Models\WorkRequest> $workRequests
 * @property-read int|null $work_requests_count
 * @property-read Collection<int, \App\Models\Workorder> $workorders
 * @property-read int|null $workorders_count
 * @method static \Database\Factories\CompanyFactory factory($count = null, $state = [])
 * @method static Builder<static>|Company newModelQuery()
 * @method static Builder<static>|Company newQuery()
 * @method static Builder<static>|Company onlyTrashed()
 * @method static Builder<static>|Company query()
 * @method static Builder<static>|Company whereAddressId($value)
 * @method static Builder<static>|Company whereContactId($value)
 * @method static Builder<static>|Company whereCreatedAt($value)
 * @method static Builder<static>|Company whereCreatedBy($value)
 * @method static Builder<static>|Company whereDeletedAt($value)
 * @method static Builder<static>|Company whereDeletedBy($value)
 * @method static Builder<static>|Company whereId($value)
 * @method static Builder<static>|Company whereImagePath($value)
 * @method static Builder<static>|Company whereInvoicePrefix($value)
 * @method static Builder<static>|Company whereLabourRateHourly($value)
 * @method static Builder<static>|Company whereName($value)
 * @method static Builder<static>|Company whereRegistrationNumber($value)
 * @method static Builder<static>|Company whereTaxId($value)
 * @method static Builder<static>|Company whereTaxValue($value)
 * @method static Builder<static>|Company whereUpdatedAt($value)
 * @method static Builder<static>|Company whereUpdatedBy($value)
 * @method static Builder<static>|Company withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Company withoutTrashed()
 * @mixin \Eloquent
 */
#[Connection('mariadb')]
#[UsePolicy(CompanyPolicy::class)]
#[Fillable([
    'name',
    'tax_id',
    'tax_value',
    'invoice_prefix',
    'registration_number',
    'image_path',
    'created_by',
    'updated_by',
    'labour_rate_hourly',
])]
class Company extends Model
{
    use HasFactory;
    use LogsActivity;
    use Searchable;
    use SoftDeletes;
    use Blameable;

    protected function casts(): array
    {
        return [
            'tax_value' => 'float',
        ];
    }

    public function toSearchableArray(): array
    {
        return [
            'name' => $this->name,
            'tax_id' => $this->tax_id,
            'registration_number' => $this->registration_number,
        ];
    }

    public function isMyCompany(User $user): bool
    {
        return (bool) $this->users()->find($user->id);
    }

    public function findSupplierByName(string $name): ?Supplier
    {
        return $this->suppliers()->where('name', $name)->first();
    }

    public function findClientByEmail(string $email): ?Client
    {
        return $this->clients()->where('email', $email)->first();
    }

    public function availableTechnicians(): BelongsToMany
    {
        return $this->users()->role([UserRole::MANAGER, UserRole::USER]);
    }

    public function managers(): BelongsToMany
    {
        return $this->users()
            ->role(UserRole::MANAGER);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class);
    }

    public function suppliers(): BelongsToMany
    {
        return $this->belongsToMany(Supplier::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function workorders(): HasMany
    {
        return $this->hasMany(Workorder::class);
    }

    public function vehicles(): BelongsToMany
    {
        return $this->belongsToMany(Vehicle::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(CompanySchedule::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function paymentMethods(): HasMany
    {
        return $this->hasMany(CompanyPaymentMethod::class);
    }

    public function workRequests(): HasMany
    {
        return $this->hasMany(WorkRequest::class);
    }
}
