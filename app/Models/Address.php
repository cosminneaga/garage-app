<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AddressFactory;
use App\Dto\Coordinates;
use App\Models\World\City;
use App\Models\World\Country;
use App\Models\World\State;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

/**
 * @property int $id
 * @property string $number
 * @property string $name
 * @property string $postcode
 * @property string|null $building
 * @property string|null $floor
 * @property string|null $unit
 * @property \App\Dto\Coordinates|null $coordinates
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read Collection<int, Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read City|null $city
 * @property-read \App\Models\Client|null $client
 * @property-read \App\Models\Company|null $company
 * @property-read Country|null $country
 * @property-read State|null $state
 * @property-read \App\Models\Supplier|null $supplier
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\AddressFactory factory($count = null, $state = [])
 * @method static Builder<static>|Address newModelQuery()
 * @method static Builder<static>|Address newQuery()
 * @method static Builder<static>|Address onlyTrashed()
 * @method static Builder<static>|Address query()
 * @method static Builder<static>|Address whereBuilding($value)
 * @method static Builder<static>|Address whereCityId($value)
 * @method static Builder<static>|Address whereCoordinates($value)
 * @method static Builder<static>|Address whereCountryId($value)
 * @method static Builder<static>|Address whereCreatedAt($value)
 * @method static Builder<static>|Address whereDeletedAt($value)
 * @method static Builder<static>|Address whereFloor($value)
 * @method static Builder<static>|Address whereId($value)
 * @method static Builder<static>|Address whereName($value)
 * @method static Builder<static>|Address whereNumber($value)
 * @method static Builder<static>|Address wherePostcode($value)
 * @method static Builder<static>|Address whereStateId($value)
 * @method static Builder<static>|Address whereUnit($value)
 * @method static Builder<static>|Address whereUpdatedAt($value)
 * @method static Builder<static>|Address withCoordinates()
 * @method static Builder<static>|Address withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Address withoutTrashed()
 * @mixin \Eloquent
 */
#[Fillable([
    'number',
    'name',
    'postcode',
    'building',
    'floor',
    'unit',
    'country_id',
    'state_id',
    'city_id',
    'coordinates',
    'coordinates->latitude',
    'coordinates->longitude',
])]
class Address extends Model
{
    use HasFactory;
    use LogsActivity;
    use SoftDeletes;


    protected static function booted(): void
    {
        static::saving(function ($model) {
            $errors = Collection::make();

            if (blank($model->country_id)) {
                $errors->put('country_id', 'Country is required');
            }

            if (blank($model->state_id)) {
                $errors->put('state_id', 'State is required');
            }

            if (blank($model->city_id)) {
                $errors->put('city_id', 'City is required');
            }

            if ($errors->isNotEmpty()) {
                throw ValidationException::withMessages($errors->toArray());
            }
        });
    }

    /**
     * $address = Address::query()->create([
     *  'coordinates' => [
     *      'longitude' => 4.895168,
     *      'latitude' => 52.370216,
     * ]
     * ]);
     *
     * $address->coordinates->longitude;
     * $address->coordinates->latitude;
     */
    public function coordinates(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes): Coordinates|null {
                if (!$attributes['coordinates']) {
                    return null;
                }

                $result = $this
                    ->whereKey($this->getKey())
                    ->selectRaw('ST_Y(coordinates) as latitude, ST_X(coordinates) as longitude')
                    ->first();

                return new Coordinates(
                    latitude: (float) $result->latitude,
                    longitude: (float) $result->longitude
                );
            },
            set: function (mixed $value): Expression|null {
                $value = Coordinates::format($value);
                if ($value instanceof Coordinates) {
                    return DB::raw("ST_GeomFromText('POINT({$value->longitude} {$value->latitude})', 4326)");
                }

                return null;
            },
        );
    }

    #[Scope]
    protected function withCoordinates(Builder $query): Builder
    {
        return $query->select('*')->addSelect([
            'latitude' => DB::raw('ST_Y(coordinates) as latitude'),
            'longitude' => DB::raw('ST_X(coordinates) as longitude'),
        ]);
    }

    public static function updateOrCreateByCoordinates(
        string|float $latitude,
        string|float $longitude,
        array $attributes
    ): Address {
        $instance = self::query()
            ->whereRaw('ST_Y(coordinates) = ?', [$latitude], 'and')
            ->whereRaw('ST_X(coordinates) = ?', [$longitude], 'and')
            ->first();

        if ($instance) {
            $instance->update($attributes);
        } else {
            $instance = self::create([
                ...$attributes,
                'coordinates' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                ],
            ]);
        }

        return $instance;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }


    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

}
