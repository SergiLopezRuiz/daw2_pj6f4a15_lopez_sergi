<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Principal;

class PrincipalSeeder extends Seeder
{
    public function run(): void
    {
        $armes = ['Florete', 'Espasa', 'Sabre'];
        $categories = ['Infantil', 'Cadet', 'Junior', 'Senior'];

        for ($i = 1; $i <= 10; $i++) {
            Principal::create([
                'nom_cognoms' => 'Esgrimista ' . $i,
                'num_llicencia' => 'LIC' . $i,
                'edat' => rand(12, 40),
                'pes' => rand(50, 90),
                'altura' => rand(150, 190) / 100,
                'data_naixement' => now()->subYears(rand(12, 40)),
                'arma' => $armes[array_rand($armes)],
                'categoria' => $categories[array_rand($categories)],
                'club' => 'Club ' . $i,
                'ranquing_nacional' => rand(1, 500),
                'actiu' => rand(0, 1),
                'punts_federacio' => rand(100, 2000),
            ]);
        }
    }
}