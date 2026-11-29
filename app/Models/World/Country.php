<?php

namespace App\Models\World;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property-read Collection<int, \App\Models\World\City> $cities
 * @property-read int|null $cities_count
 * @property-read \App\Models\World\City|null $currency
 * @property-read \App\Models\World\Record|null $record
 * @property-read Collection<int, \App\Models\World\State> $states
 * @property-read int|null $states_count
 * @property-read \App\Models\World\Timezone|null $timezone
 * @method static Builder<static>|Country newModelQuery()
 * @method static Builder<static>|Country newQuery()
 * @method static Builder<static>|Country query()
 * @mixin \Eloquent
 */
#[Connection('world')]
class Country extends Model
{
    public function cities(): HasMany
    {
        return $this->hasMany(City::class, 'country_id');
    }

    public function states(): HasMany
    {
        return $this->hasMany(State::class, 'country_id');
    }

    public function currency(): HasOne
    {
        return $this->hasOne(City::class, 'country_id');
    }

    public function timezone(): HasOne
    {
        return $this->hasOne(Timezone::class, 'country_id');
    }

    public function record(): HasOne
    {
        return $this->hasOne(Record::class, foreignKey: 'record_id');
    }
}
