<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class HomepageSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupère les valeurs par défaut et les écrit dans la table settings
        $defaults = Setting::getHomepageSettings();

        Setting::updateOrCreate(
            ['key' => 'homepage_settings'],
            [
                'value' => $defaults,
                'group' => 'homepage'
            ]
        );
    }
}
