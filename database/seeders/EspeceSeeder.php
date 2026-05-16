<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Espece;
use App\Models\Categorie;
use Illuminate\Database\Seeder;

class EspeceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ornement = Categorie::where('nom', 'Ornement')->first();
        $parc     = Categorie::where('nom', 'Parc')->first();
        $rente    = Categorie::where('nom', 'Rente')->first();
        $volaille = Categorie::where('nom', 'Volaille')->first();
        $ratite   = Categorie::where('nom', 'Ratite')->first();
        $reptile  = Categorie::where('nom', 'Reptile')->first();

        $especes = [
            // Ornement
            ['nom' => 'Paon',       'categorie_id' => $ornement->id],
            ['nom' => 'Cygne',      'categorie_id' => $ornement->id],
            ['nom' => 'Perroquet',  'categorie_id' => $ornement->id],
            ['nom' => 'Pigeon',     'categorie_id' => $ornement->id],
            // Parc
            ['nom' => 'Zèbre',      'categorie_id' => $parc->id],
            ['nom' => 'Lama',       'categorie_id' => $parc->id],
            ['nom' => 'Daim',       'categorie_id' => $parc->id],
            ['nom' => 'Dromadaire', 'categorie_id' => $parc->id],
            ['nom' => 'Gazelle',    'categorie_id' => $parc->id],
            // Rente
            ['nom' => 'Chèvre',     'categorie_id' => $rente->id],
            ['nom' => 'Vache',      'categorie_id' => $rente->id],
            ['nom' => 'Taureau',    'categorie_id' => $rente->id],
            ['nom' => 'Mouton',     'categorie_id' => $rente->id],
            // Volaille
            ['nom' => 'Poule',      'categorie_id' => $volaille->id],
            ['nom' => 'Pintade',    'categorie_id' => $volaille->id],
            ['nom' => 'Canard',     'categorie_id' => $volaille->id],
            ['nom' => 'Oie',        'categorie_id' => $volaille->id],
            // Ratite
            ['nom' => 'Autruche',   'categorie_id' => $ratite->id],
            ['nom' => 'Émeu',       'categorie_id' => $ratite->id],
            // Reptile
            ['nom' => 'Tortue',     'categorie_id' => $reptile->id],
        ];

        foreach ($especes as $espece) {
            Espece::firstOrCreate(['nom' => $espece['nom']], $espece);
        }
    }
}
