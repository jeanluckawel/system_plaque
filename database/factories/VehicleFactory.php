<?php

namespace Database\Factories;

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
            //
            'plate_number' => $this->faker->unique()->ean8(),
            'band' => $this->faker->name(),
            'model' => $this->faker->name(),
            'color' => $this->faker->colorName(),
            'owner_name' => $this->faker->name(),
        ];
    }
}
