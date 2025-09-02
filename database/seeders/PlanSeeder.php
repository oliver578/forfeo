<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Freemium',
                'monthly_price' => 0,
                'yearly_price' => 0,
                'is_popular' => false,
                'stripe_price_id' => 'price_1RsRvR04OOvHG7qjPX9vmQKH',
                'created_at' => now(), // Bonne pratique
                'updated_at' => now(),
            ],
            [
                'name' => 'Essential',
                'monthly_price' => 49,
                'yearly_price' => 490,
                'is_popular' => false,
                'stripe_price_id' => 'price_1RforB04OOvHG7qjfkDoYoKu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Premium',
                'monthly_price' => 99,
                'yearly_price' => 699,
                'is_popular' => true,
                'stripe_price_id' => 'price_1RfpPf04OOvHG7qjrPCTqq3z',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Elite',
                'monthly_price' => 199,
                'yearly_price' => 1499,
                'is_popular' => false,
                'stripe_price_id' => 'price_1RfpQj04OOvHG7qjlP2x8dlH',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        Plan::insert($plans);
    }
}