<?php

namespace Database\Factories\Vehicle;

use App\Models\Vehicle\VehicleMake;
use App\Models\Vehicle\VehicleModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VehicleModel>
 */
class VehicleModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['A3', 'Corolla', 'Tiguan', 'RAV4']),
            'class' => fake()->randomElement(['Small/Mini', 'Medium', 'Executive', 'MPV']),
            'make_id' => VehicleMake::factory(),
        ];
    }
}
