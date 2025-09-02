<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\GiftCard;
use App\Models\Partner;
use App\Models\User;
use App\Models\City;
use App\Models\Client;
use App\Models\Faq;
use App\Models\GiftCardImage;
use App\Models\Manager;
use App\Models\Testimony;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            PlanSeeder::class,
            PlanItemSeeder::class,
            DesignTemplateSeeder::class,
            FaqSeeder::class,
            TestimonialSeeder::class,
        ]);

        User::factory(10)->withPersonalTeam()->create();

        User::factory()->withPersonalTeam()->create([
            'name' => 'Test User',
            'email' => 'admin@forfeo.com',
            'password' => bcrypt('password')
        ]);

        Manager::factory()->create([
            'name' => 'Test Manager',
            'email' => 'manager@forfeo.com',
            'password' => bcrypt('password')
        ]);

        $giftCards = GiftCard::factory()->count(50)->create();
        //
         $giftCards->each(function ($giftCard) {
                GiftCardImage::factory()
                ->count(5) // Crée 5 images pour chaque forfait cadeau
                ->create(['giftcard_id' => $giftCard->id]);
        });

        // Create categories 
        $faker = \Faker\Factory::create();
        $categories = [
            "Restaurants",
            "Hôtels",
            "SPA",
            "Bien-être",
            "Activités",
            "Autre"
        ];

        $createdCategories = [];
        foreach ($categories as $category) {
            $createdCategories[] = Category::create([
                'name' => $category,
                'image' => 'https://picsum.photos/640/480',
            ]);
        }

        //create city
        $faker = \Faker\Factory::create();
       $cities = [
    // Grandes villes
    'Montréal',
    'Québec',
    'Laval',
    'Gatineau',
    'Longueuil',
    'Sherbrooke',
    'Lévis',
    'Saguenay',
    'Trois-Rivières',
    'Terrebonne',

    // Autres villes importantes
    'Saint-Jean-sur-Richelieu',
    'Brossard',
    'Repentigny',
    'Saint-Jérôme',
    'Drummondville',
    'Granby',
    'Mirabel',
    'Blainville',
    'Saint-Hyacinthe',
    'Châteauguay',
    'Dollard-Des Ormeaux',
    'Shawinigan',
    'Rimouski',
    'Mascouche',
    'Victoriaville',
    'Saint-Eustache',
    'Vaudreuil-Dorion',
    'Rouyn-Noranda',
    'Salaberry-de-Valleyfield',
    'Boucherville',
    'Sorel-Tracy',
    'Côte Saint-Luc',
    'Pointe-Claire',
    'Saint-Georges',
    'Val-d\'Or',
    'Chambly',
    'Alma',
    'Sainte-Julie',
    'Saint-Constant',
    'Magog',
    'Boisbriand',
    'Saint-Bruno-de-Montarville',
    'Sainte-Thérèse',
    'La Prairie',
    'Thetford Mines',
    'Belœil',
    'L\'Assomption',
    'Candiac',
    'Saint-Lambert',
    'Joliette',
    'Saint-Lazare',
    'Varennes',
    'Baie-Comeau',
    'Rivière-du-Loup',
    'Gaspé',
    'Sept-Îles',
    'Amos',
    'Mont-Tremblant',
    'La Tuque',
    'Matane',
    'Dolbeau-Mistassini',
    'Lachute',
    'Sainte-Agathe-des-Monts',
    'Montmagny',
    'Saint-Sauveur',
    'Cowansville',
    'Acton Vale',
    'Pincourt',
    'Mercier',
    'Beauharnois',
    'Sainte-Marie',
    'Bécancour',
    'Prévost',
    'Saint-Raymond',
    'Carignan',
    'Marieville',
    'L\'Île-Perrot',
    'Notre-Dame-de-l\'Île-Perrot',
    'Saint-Amable',
    'Sainte-Adèle'
];

        $createdCities = [];
        foreach ($cities as $cityName) {
            $createdCities[] = City::create([
                'name' => $cityName,
                'country' => 'Canada',
                'postal_code' => $faker->optional(0.8)->regexify('[A-Z][0-9][A-Z] [0-9][A-Z][0-9]'), // Format postal canadien
                'department' => null, // Pas applicable au Canada
                'region' => $faker->optional(0.7)->randomElement(['Alberta', 'Colombie-Britannique']),
            ]);
        }


Partner::factory(20)
    ->create()
    ->each(function ($partner) use ($giftCards, $createdCities, $createdCategories) {
        // Convertir en Collection si ce n'est pas déjà fait
        $cities = $createdCities instanceof Collection ? $createdCities : collect($createdCities);
        $categories = $createdCategories instanceof Collection ? $createdCategories : collect($createdCategories);
        $giftCardsCollection = $giftCards instanceof Collection ? $giftCards : collect($giftCards);

        $updateData = [];

        if ($cities->isNotEmpty()) {
            $randomCity = $cities->random();
            if ($randomCity && $randomCity->id) {
                $updateData['city_id'] = $randomCity->id;
            }
        }

        if ($categories->isNotEmpty() && $partner->isFillable('category_id')) {
            $randomCategory = $categories->random();
            if ($randomCategory && $randomCategory->id) {
                $updateData['category_id'] = $randomCategory->id;
            }
        }

        // Ajout des champs Stripe initialisés à null
        $updateData['stripe_id'] = null;
        $updateData['pm_type'] = null;
        $updateData['pm_last_four'] = null;
        $updateData['trial_ends_at'] = null;

        if (!empty($updateData)) {
            $partner->update($updateData);
        }

        if ($giftCardsCollection->isNotEmpty()) {
            $randomGiftCards = $giftCardsCollection->random(rand(3, 7));
            foreach ($randomGiftCards as $giftCard) {
                $giftCard->update(['partner_id' => $partner->id]);
            }
        }
    });



        // Create clients
        Client::factory(20)->create();
        Testimony::factory(6)->create();
    }
}
