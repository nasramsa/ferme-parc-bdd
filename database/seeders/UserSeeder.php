<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Deux administrateurs — accès complet
        $admin1 = User::firstOrCreate(
            ['email' => 'admin1@ferme-bdd.com'],
            ['name' => 'Admin Principal', 'password' => Hash::make('password')]
        );
        $admin1->assignRole('admin');

        $admin2 = User::firstOrCreate(
            ['email' => 'admin2@ferme-bdd.com'],
            ['name' => 'Admin Secondaire', 'password' => Hash::make('password')]
        );
        $admin2->assignRole('admin');

        // Superviseur — droits limités
        $superviseur = User::firstOrCreate(
            ['email' => 'superviseur@ferme-bdd.com'],
            ['name' => 'Superviseure', 'password' => Hash::make('password')]
        );
        $superviseur->assignRole('superviseur');

        // Vétérinaire — accès soins uniquement
        $veto = User::firstOrCreate(
            ['email' => 'veto@ferme-bdd.com'],
            ['name' => 'Dr. Vétérinaire', 'password' => Hash::make('password')]
        );
        $veto->assignRole('veterinaire');
    }
}
