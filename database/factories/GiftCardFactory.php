<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GiftCard>
 */
class GiftCardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
     public function definition(): array
    {
        $title = $this->faker->sentence(rand(2, 4));
        $oldPrice = rand(5000, 50000); 
        $discountPercentage = rand(10, 40);
        $price = $oldPrice - ($oldPrice * $discountPercentage / 100);

        return [
            'title' => rtrim($title, '.'), 
            'description' => $this->faker->sentences(rand(3, 6), true),
            'old_price' => $oldPrice / 100, 
            'price' => round($price / 100, 2),
            'quantity' => rand(5, 100),
            'expires_at' => $this->faker->optional(0.8)->dateTimeBetween('now', '+2 years'),
            'is_active' => $this->faker->boolean(85),
            'document_id' => rand(1, 20)
        ];
    }
}
