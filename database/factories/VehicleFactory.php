<?php

namespace Database\Factories;

use App\Enums\Status\VehicleStatus;
use App\Enums\Type\FuelType;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {


        return [
            'vin' => fake()->unique()->numerify('BH####YO######'),
            'registration' => fake()->numerify('BH##LOH'),
            'fuel' => fake()->randomElement(FuelType::values()),
            'status' => fake()->randomElement(VehicleStatus::values()),
            'make_id' => 1,
            'model_id' => 1,
            'data_id' => 1,
        ];
    }
}
