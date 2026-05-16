<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produits = [
            ['nom' => 'Œufs',              'type' => 'Production',   'quantite_stock' => 200, 'seuil_alerte' => 50,  'prix' => 0.5,  'unite' => 'unités'],
            ['nom' => 'Lait de vache',     'type' => 'Production',   'quantite_stock' => 30,  'seuil_alerte' => 10,  'prix' => 1.5,  'unite' => 'litres'],
            ['nom' => 'Aliment volaille',  'type' => 'Alimentation', 'quantite_stock' => 150, 'seuil_alerte' => 30,  'prix' => 0.8,  'unite' => 'kg'],
            ['nom' => 'Complément minéral','type' => 'Alimentation', 'quantite_stock' => 20,  'seuil_alerte' => 5,   'prix' => 3.0,  'unite' => 'kg'],
            ['nom' => 'Abreuvoir',         'type' => 'Matériel',     'quantite_stock' => 5,   'seuil_alerte' => 2,   'prix' => 15.0, 'unite' => 'unités'],
        ];

        foreach ($produits as $produit) {
            Produit::firstOrCreate(['nom' => $produit['nom']], $produit);
        }
    }
}
