<?php

declare(strict_types=1);

namespace App\Models\Vehicle;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Database\Factories\Vehicle\VehicleModelFactory;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $name
 * @property string $class
 * @property int $make_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read \App\Models\Vehicle\VehicleMake $make
 * @method static \Database\Factories\Vehicle\VehicleModelFactory factory($count = null, $state = [])
 * @method static Builder<static>|VehicleModel newModelQuery()
 * @method static Builder<static>|VehicleModel newQuery()
 * @method static Builder<static>|VehicleModel query()
 * @method static Builder<static>|VehicleModel whereClass($value)
 * @method static Builder<static>|VehicleModel whereCreatedAt($value)
 * @method static Builder<static>|VehicleModel whereId($value)
 * @method static Builder<static>|VehicleModel whereMakeId($value)
 * @method static Builder<static>|VehicleModel whereName($value)
 * @method static Builder<static>|VehicleModel whereUpdatedAt($value)
 * @mixin \Eloquent
 */
#[Connection('vehicles')]
#[Table('models')]
class VehicleModel extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return VehicleModelFactory::new();
    }

    public function make(): BelongsTo
    {
        return $this->belongsTo(VehicleMake::class);
    }
}
