<?php

declare(strict_types=1);

namespace App\Models\Vehicle;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;
use Database\Factories\Vehicle\VehicleMakeFactory;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Scout\Searchable;

/**
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, \App\Models\Vehicle\VehicleModel> $models
 * @property-read int|null $models_count
 * @method static \Database\Factories\Vehicle\VehicleMakeFactory factory($count = null, $state = [])
 * @method static Builder<static>|VehicleMake newModelQuery()
 * @method static Builder<static>|VehicleMake newQuery()
 * @method static Builder<static>|VehicleMake query()
 * @method static Builder<static>|VehicleMake whereCreatedAt($value)
 * @method static Builder<static>|VehicleMake whereId($value)
 * @method static Builder<static>|VehicleMake whereName($value)
 * @method static Builder<static>|VehicleMake whereUpdatedAt($value)
 * @mixin \Eloquent
 */
#[Connection('vehicles')]
#[Fillable([
    'name',
])]
#[Table('makes')]
class VehicleMake extends Model
{
    use HasFactory;
    use Searchable;

    protected static function newFactory()
    {
        return VehicleMakeFactory::new();
    }

    public function toSearchableArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }

    public function models(): HasMany
    {
        return $this->hasMany(VehicleModel::class, 'make_id');
    }
}
