<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GiftCard>
 */
class TestimonyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
     public function definition(): array
    {
         $name = $this->faker->sentence(rand(2, 4));
        return [
            'name' => $this->faker->firstName() . ' ' . $this->faker->lastName(), 
            'job' => $this->faker->jobTitle, 
            'content' => $this->faker->sentences(rand(3, 6), true),
            'image' => 'https://picsum.photos/640/480',
            'star' => rand(5, 100)
        ];
    }
}
