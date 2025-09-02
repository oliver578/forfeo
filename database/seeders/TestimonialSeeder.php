<?php

namespace Database\Seeders;

use App\Models\Testimony;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'image' => 'https://randomuser.me/api/portraits/women/43.jpg',
                'name' => 'Sophie Martin',
                'job' => 'Client',
                'star' => 5,
                'content' => 'J\'ai offert une forfait cadeau pour un spa à ma sœur et elle a adoré l\'expérience. La personnalisation était super facile et le QR code très pratique.'
            ],
            [
                'image' => 'https://randomuser.me/api/portraits/men/32.jpg',
                'name' => 'Jean Tremblay',
                'job' => 'Restaurateur partenaire',
                'star' => 5,
                'content' => 'Depuis que nous proposons nos forfaits cadeaux sur Forfeo, nous avons vu une augmentation de 30% de nouveaux clients. Le tableau de bord est très utile pour suivre les ventes.'
            ],
            [
                'image' => 'https://randomuser.me/api/portraits/women/65.jpg',
                'name' => 'Marie-Claude Gagnon',
                'job' => 'Responsable RH',
                'star' => 5,
                'content' => 'Nous utilisons Forfeo pour nos programmes de reconnaissance des employés. Les cartes personnalisées avec notre logo sont parfaites et nos employés adorent choisir leurs expériences.'
            ],
        ];

        Testimony::insert($testimonials);

        
    }
}