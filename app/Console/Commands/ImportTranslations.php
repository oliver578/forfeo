<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Translation;

class ImportTranslations extends Command
{
    protected $signature = 'translations:import {locale=fr} {group=messages}';
    protected $description = 'Importe les traductions d\'un fichier Laravel vers la base de données';

    public function handle()
    {
        $locale = $this->argument('locale');
        $group = $this->argument('group');

        $file = resource_path("lang/{$locale}/{$group}.php");

        if (!file_exists($file)) {
            $this->error("Fichier non trouvé: $file");
            return;
        }

        $translations = include $file;

        foreach ($this->flatten($translations) as $key => $value) {
            Translation::updateOrCreate(
                ['locale' => $locale, 'group' => $group, 'key' => $key],
                ['value' => $value]
            );
        }

        $this->info("Traductions importées depuis $file");
    }

    private function flatten(array $array, string $prefix = ''): array
    {
        $result = [];

        foreach ($array as $key => $value) {
            $newKey = $prefix === '' ? $key : "{$prefix}.{$key}";

            if (is_array($value)) {
                $result += $this->flatten($value, $newKey);
            } else {
                $result[$newKey] = $value;
            }
        }

        return $result;
    }
}
