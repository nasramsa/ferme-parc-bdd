<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Animal;
use App\Models\Espece;
use App\Models\Race;
use App\Models\Categorie;
use Illuminate\Database\Seeder;

class AnimalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupère les espèces, races et catégories par nom
        $paon      = Espece::where('nom', 'Paon')->first();
        $chevre    = Espece::where('nom', 'Chèvre')->first();
        $vache     = Espece::where('nom', 'Vache')->first();
        $zebre     = Espece::where('nom', 'Zèbre')->first();
        $autruche  = Espece::where('nom', 'Autruche')->first();
        $tortue    = Espece::where('nom', 'Tortue')->first();

        $paon_bleu = Race::where('nom', 'Paon bleu')->first();
        $boer      = Race::where('nom', 'Boer')->first();
        $holstein  = Race::where('nom', 'Holstein')->first();
        $sulcata   = Race::where('nom', 'Sulcata')->first();

        $ornement  = Categorie::where('nom', 'Ornement')->first();
        $parc      = Categorie::where('nom', 'Parc')->first();
        $rente     = Categorie::where('nom', 'Rente')->first();
        $reptile   = Categorie::where('nom', 'Reptile')->first();
        $ratite    = Categorie::where('nom', 'Ratite')->first();

        $animaux = [
            [
                'nom'                => 'Azur',
                'espece_id'          => $paon->id,
                'race_id'            => $paon_bleu->id,
                'categorie_id'       => $ornement->id,
                'sexe'               => 'male',
                'date_entree'        => '2023-03-15',
                'pays_origine'       => 'Inde',
                'statut'             => 'disponible',
                'disponible_vitrine' => true,
            ],
            [
                'nom'                => 'Boer',
                'espece_id'          => $chevre->id,
                'race_id'            => $boer->id,
                'categorie_id'       => $rente->id,
                'sexe'               => 'femelle',
                'date_entree'        => '2023-07-10',
                'pays_origine'       => 'Afrique du Sud',
                'statut'             => 'disponible',
                'disponible_vitrine' => true,
            ],
            [
                'nom'                => 'Bella',
                'espece_id'          => $vache->id,
                'race_id'            => $holstein->id,
                'categorie_id'       => $rente->id,
                'sexe'               => 'femelle',
                'date_entree'        => '2023-04-15',
                'pays_origine'       => 'Pays-Bas',
                'statut'             => 'disponible',
                'disponible_vitrine' => false,
            ],
            [
                'nom'                => 'Zara',
                'espece_id'          => $zebre->id,
                'race_id'            => null,
                'categorie_id'       => $parc->id,
                'sexe'               => 'femelle',
                'date_entree'        => '2022-11-05',
                'pays_origine'       => 'Afrique du Sud',
                'statut'             => 'disponible',
                'disponible_vitrine' => true,
            ],
            [
                'nom'                => 'Goliath',
                'espece_id'          => $autruche->id,
                'race_id'            => null,
                'categorie_id'       => $ratite->id,
                'sexe'               => 'male',
                'date_entree'        => '2022-09-30',
                'pays_origine'       => 'Afrique du Sud',
                'statut'             => 'disponible',
                'disponible_vitrine' => true,
            ],
            [
                'nom'                => 'Sulky',
                'espece_id'          => $tortue->id,
                'race_id'            => $sulcata->id,
                'categorie_id'       => $reptile->id,
                'sexe'               => 'inconnu',
                'date_entree'        => '2023-01-15',
                'pays_origine'       => 'Sénégal',
                'statut'             => 'disponible',
                'disponible_vitrine' => true,
            ],
        ];

        foreach ($animaux as $animal) {
            Animal::create($animal);
        }
    }
}
