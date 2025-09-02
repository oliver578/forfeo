<?php

namespace Database\Seeders;

use App\Models\DesignTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DesignTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $templates = [
            [
                'code' => 'adventure_activity',
                'name' => 'Aventure Activités',
                'description' => 'Design dynamique pour les activités sportives et d\'aventure',
                'category' => 'activites',
                'sort_order' => 1,
                'config' => [
                    'primary_color' => '#FF6B35',
                    'secondary_color' => '#004E89',
                    'font_family' => 'Roboto',
                    'background_style' => 'gradient'
                ]
            ],
            [
                'code' => 'luxury_hotel',
                'name' => 'Luxe Hôtelier',
                'description' => 'Design élégant pour les séjours hôteliers de luxe',
                'category' => 'hotels',
                'sort_order' => 1,
                'config' => [
                    'primary_color' => '#D4AF37',
                    'secondary_color' => '#2C3E50',
                    'font_family' => 'Playfair Display',
                    'background_style' => 'elegant'
                ]
            ],
            [
                'code' => 'gourmet_restaurant',
                'name' => 'Gourmet Restaurant',
                'description' => 'Design raffiné pour les expériences culinaires',
                'category' => 'restaurants',
                'sort_order' => 1,
                'config' => [
                    'primary_color' => '#8B4513',
                    'secondary_color' => '#FFD700',
                    'font_family' => 'Merriweather',
                    'background_style' => 'classic'
                ]
            ],
            [
                'code' => 'zen_spa',
                'name' => 'Zen Spa',
                'description' => 'Design apaisant pour les soins spa',
                'category' => 'spa',
                'sort_order' => 1,
                'config' => [
                    'primary_color' => '#7FB069',
                    'secondary_color' => '#F4F3EE',
                    'font_family' => 'Lato',
                    'background_style' => 'zen'
                ]
            ],
            [
                'code' => 'wellness_care',
                'name' => 'Bien-être Naturel',
                'description' => 'Design harmonieux pour le bien-être',
                'category' => 'bien_etre',
                'sort_order' => 1,
                'config' => [
                    'primary_color' => '#9B59B6',
                    'secondary_color' => '#E8F5E8',
                    'font_family' => 'Open Sans',
                    'background_style' => 'natural'
                ]
            ],
            [
                'code' => 'modern_minimalist',
                'name' => 'Moderne Minimaliste',
                'description' => 'Design épuré et contemporain',
                'category' => 'autre',
                'sort_order' => 1,
                'config' => [
                    'primary_color' => '#2C3E50',
                    'secondary_color' => '#ECF0F1',
                    'font_family' => 'Helvetica',
                    'background_style' => 'minimal'
                ]
            ],
            [
                'code' => 'festive_celebration',
                'name' => 'Festif Célébration',
                'description' => 'Design joyeux pour toutes occasions',
                'category' => 'autre',
                'sort_order' => 2,
                'config' => [
                    'primary_color' => '#E74C3C',
                    'secondary_color' => '#F39C12',
                    'font_family' => 'Dancing Script',
                    'background_style' => 'festive'
                ]
            ]
        ];

        foreach ($templates as $template) {
            DesignTemplate::create($template);
        }
    }
}
