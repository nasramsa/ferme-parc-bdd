<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Race;
use App\Models\Espece;
use Illuminate\Database\Seeder;

class RaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paon      = Espece::where('nom', 'Paon')->first();
        $chevre    = Espece::where('nom', 'Chèvre')->first();
        $vache     = Espece::where('nom', 'Vache')->first();
        $zebre     = Espece::where('nom', 'Zèbre')->first();
        $autruche  = Espece::where('nom', 'Autruche')->first();
        $tortue    = Espece::where('nom', 'Tortue')->first();

        $races = [
            ['nom' => 'Paon bleu',        'espece_id' => $paon->id,     'type_production' => 'ornement',   'origine' => 'Inde'],
            ['nom' => 'Paon blanc',        'espece_id' => $paon->id,     'type_production' => 'ornement',   'origine' => 'Inde'],
            ['nom' => 'Boer',              'espece_id' => $chevre->id,   'type_production' => 'viande',     'origine' => 'Afrique du Sud'],
            ['nom' => 'Saanen',            'espece_id' => $chevre->id,   'type_production' => 'lait',       'origine' => 'Suisse'],
            ['nom' => 'Holstein',          'espece_id' => $vache->id,    'type_production' => 'lait',       'origine' => 'Pays-Bas'],
            ['nom' => 'Black Angus',       'espece_id' => $vache->id,    'type_production' => 'viande',     'origine' => 'Écosse'],
            ['nom' => 'Equus quagga',      'espece_id' => $zebre->id,    'type_production' => 'ornement',   'origine' => 'Afrique'],
            ['nom' => 'Struthio camelus',  'espece_id' => $autruche->id, 'type_production' => 'mixte',      'origine' => 'Afrique'],
            ['nom' => 'Sulcata',           'espece_id' => $tortue->id,   'type_production' => 'ornement',   'origine' => 'Sénégal'],
        ];

        foreach ($races as $race) {
            Race::firstOrCreate(['nom' => $race['nom']], $race);
        }
    }
}
