<?php

namespace Database\Factories;

use App\Models\GiftCard;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GiftCardImage>
 */
class GiftCardImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       return [
            'giftcard_id' => GiftCard::factory(),
            'path' => 'https://picsum.photos/640/480?random='.rand(1,1000),
        ];
    }
}
