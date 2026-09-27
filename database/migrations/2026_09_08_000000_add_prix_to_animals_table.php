<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute le prix catalogue fixe sur un animal.
     * Ce prix sera récupéré automatiquement lors d'une vente
     * et ne pourra pas être modifié manuellement.
     */
    public function up(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            $table->decimal('prix', 12, 2)->nullable()->default(0)->after('disponible_vitrine')
                  ->comment('Prix catalogue en FCFA. Récupéré automatiquement lors d\'une vente.');
        });
    }

    public function down(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            $table->dropColumn('prix');
        });
    }
};
