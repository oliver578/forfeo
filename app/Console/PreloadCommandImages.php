<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\UnsplashService;
use App\Models\Category;

class PreloadImagesCommand extends Command
{
    protected $signature = 'images:preload';
    protected $description = 'Précharge les images Unsplash pour toutes les catégories';

    protected $unsplashService;

    public function __construct(UnsplashService $unsplashService)
    {
        parent::__construct();
        $this->unsplashService = $unsplashService;
    }

    public function handle()
    {
        $this->info('Préchargement des images Unsplash...');

        // Récupérer toutes les catégories
        $categories = Category::all();

        $progressBar = $this->output->createProgressBar($categories->count());

        foreach ($categories as $category) {
            $this->info("Chargement des images pour: {$category->name}");
            
            // Cela va automatiquement mettre les images en cache
            $images = $this->unsplashService->getImagesByCategory($category->name, 6);
            
            $this->line("✓ {$category->name}: " . count($images) . " images chargées");
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine();
        $this->info('Préchargement terminé!');
    }
}