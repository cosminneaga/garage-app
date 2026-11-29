<?php

namespace App\Models\World;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\World\Country|null $country
 * @method static Builder<static>|Timezone newModelQuery()
 * @method static Builder<static>|Timezone newQuery()
 * @method static Builder<static>|Timezone query()
 * @mixin \Eloquent
 */
#[Connection('world')]
class Timezone extends Model
{
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
