<?php

declare(strict_types=1);

namespace App\Models\Vehicle;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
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
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static VehicleDataFactory factory($count = null, $state = [])
 * @method static Builder<static>|VehicleData newModelQuery()
 * @method static Builder<static>|VehicleData newQuery()
 * @method static Builder<static>|VehicleData query()
 * @method static Builder<static>|VehicleData whereCreatedAt($value)
 * @method static Builder<static>|VehicleData whereCylinders($value)
 * @method static Builder<static>|VehicleData whereDisplacement($value)
 * @method static Builder<static>|VehicleData whereDrive($value)
 * @method static Builder<static>|VehicleData whereId($value)
 * @method static Builder<static>|VehicleData whereMakeId($value)
 * @method static Builder<static>|VehicleData whereModelId($value)
 * @method static Builder<static>|VehicleData whereName($value)
 * @method static Builder<static>|VehicleData whereTransmission($value)
 * @method static Builder<static>|VehicleData whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperVehicleData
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
