<?php

namespace Database\Factories\Vehicle;

use App\Models\Vehicles\VehicleMake;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VehicleMake>
 */
class VehicleMakeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Mazda', 'Nissan', 'Peugeot']),
        ];
    }
}
