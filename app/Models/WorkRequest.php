<?php

namespace App\Models;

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
 * @mixin IdeHelperWorkRequest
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
