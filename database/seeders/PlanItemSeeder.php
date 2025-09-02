<?php

namespace Database\Seeders;

use App\Models\PlanItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $list = [
            [
                'name' => "Commission de 20% sur les ventes",
                'plan_id' => 2
            ],
            [
                'name' => "Jusqu'à 5 offres",
                'plan_id' => 2
            ],
            [
                'name' => 'Tableau de bord de base',
                'plan_id' => 2
            ],
            [
                'name' => 'Support par email',
                'plan_id' => 2
            ],
            [
                'name' => "Commission de 15% sur les ventes",
                'plan_id' => 3
            ],
            [
                'name' => "Jusqu'à 15 offres",
                'plan_id' => 3
            ],
            [
                'name' => 'Tableau de bord avancé',
                'plan_id' => 3
            ],
            [
                'name' => 'Support prioritaire',
                'plan_id' => 3
            ],
            [
                'name' => 'Statistiques détaillées',
                'plan_id' => 3
            ],
            [
                'name' => "Commission de 10% sur les ventes",
                'plan_id' => 4
            ],
            [
                'name' => "Offres illimitées",
                'plan_id' => 4
            ],
            [
                'name' => 'Tableau de bord complet',
                'plan_id' => 4
            ],
            [
                'name' => 'Support 24/7',
                'plan_id' => 4
            ],
            [
                'name' => 'Marketing personnalisé',
                'plan_id' => 4
            ],
            [
                'name' => 'Intégration API',
                'plan_id' => 4
            ]
        ];
        PlanItem::query()->insert($list);
    }
}
