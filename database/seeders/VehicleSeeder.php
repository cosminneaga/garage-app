<?php

namespace Database\Seeders;

use App\Models\Vehicle\VehicleData;
use App\Models\Vehicle\VehicleMake;
use App\Models\Vehicle\VehicleModel;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include './database/assets/json/vehicles/makes.php';
        include './database/assets/json/vehicles/models.php';
        include './database/assets/json/vehicles/data.php';

        VehicleMake::factory()->createMany($makes);
        VehicleModel::factory()->createMany($models);
        VehicleData::factory()->createMany($data);
    }
}
