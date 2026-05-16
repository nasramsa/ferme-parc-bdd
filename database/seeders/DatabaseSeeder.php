<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // L'ordre est OBLIGATOIRE — chaque seeder dépend du précédent
        $this->call([
            RoleSeeder::class,      // 1. Crée les rôles Spatie
            UserSeeder::class,      // 2. Crée les utilisateurs et leur assigne un rôle
            CategorieSeeder::class, // 3. Crée les catégories
            EspeceSeeder::class,    // 4. Crée les espèces (dépend des catégories)
            RaceSeeder::class,      // 5. Crée les races (dépend des espèces)
            AnimalSeeder::class,    // 6. Crée les animaux (dépend des espèces et races)
            ProduitSeeder::class,   // 7. Crée les produits en stock
        ]);
    }
}
