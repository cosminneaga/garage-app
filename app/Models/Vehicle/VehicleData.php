<?php

declare(strict_types=1);

namespace App\Models\Vehicle;

use Database\Factories\Vehicle\VehicleDataFactory;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property int $cylinders
 * @property float $displacement
 * @property string $drive
 * @property string $transmission
 * @property int $make_id
 * @property int $model_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\Vehicle\VehicleDataFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereCylinders($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereDisplacement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereDrive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereMakeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereTransmission($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereUpdatedAt($value)
 * @mixin \Eloquent
 */
#[Connection('vehicles')]
#[Fillable([
    'name',
    'cylinders',
    'displacement',
    'drive',
    'transmission',
])]
#[Table('data')]
class VehicleData extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return VehicleDataFactory::new();
    }

    protected function casts(): array
    {
        return [
            'displacement' => 'float',
        ];
    }
}
