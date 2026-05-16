<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->nullable();                  // Certains animaux n'ont pas de nom individuel

            // Hiérarchie : Categorie → Espece → Race → Animal
            $table->foreignId('espece_id')
                  ->constrained('especes')
                  ->onDelete('restrict');

            // race_id nullable — un animal peut ne pas avoir de race précisée
            $table->foreignId('race_id')
                  ->nullable()
                  ->constrained('races')
                  ->onDelete('set null');

            // categorie_id redondant mais pratique pour les requêtes directes
            $table->foreignId('categorie_id')
                  ->constrained('categories')
                  ->onDelete('restrict');

            $table->string('sexe');                             // male, femelle, inconnu
            $table->date('date_entree');
            $table->string('pays_origine')->nullable();

            // Statuts possibles : disponible, vendu, en_soin, decede, sur_commande
            $table->string('statut')->default('disponible');

            // Contrôle la visibilité sur la vitrine publique
            $table->boolean('disponible_vitrine')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
