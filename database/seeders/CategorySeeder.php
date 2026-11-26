<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
        public function run(): void
    {
        // Création des catégories verrouillées
        Categorie::firstOrCreate(['nom' => 'Services'], ['est_verrouille' => true]);
        $this->command->info('✅ Catégories par defaut créées et verrouillées.');
    }
}