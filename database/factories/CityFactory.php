<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\City>
 */
class CityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->city(),
            'country' => $this->faker->country(),
            'postal_code' => $this->faker->optional(0.9)->postcode(),
            'department' => $this->faker->departmentName(),
            'region' => $this->faker->region(),

            
        ];
    }
}
