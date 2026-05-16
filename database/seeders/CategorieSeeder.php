<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nom' => 'Ornement', 'description' => 'Animaux décoratifs — paons, cygnes, perroquets, pigeons'],
            ['nom' => 'Parc',     'description' => 'Animaux sauvages — zèbres, gazelles, élands, lamas, daims'],
            ['nom' => 'Rente',    'description' => 'Bétail — bovins, caprins, ovins'],
            ['nom' => 'Volaille', 'description' => 'Poules, pintades, canards, oies, coqs'],
            ['nom' => 'Ratite',   'description' => 'Grands oiseaux coureurs — autruches, émeus'],
            ['nom' => 'Reptile',  'description' => 'Tortues, serpents'],
        ];

        foreach ($categories as $cat) {
            Categorie::firstOrCreate(['nom' => $cat['nom']], $cat);
        }
    }
}
