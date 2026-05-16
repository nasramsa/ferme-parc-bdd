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
        Schema::create('ordre_missions', function (Blueprint $table) {
            $table->id();

            // Type : livraison_animal, recuperation_aeroport, deplacement_admin, autre
            $table->string('type');

            $table->date('date_prevue');
            $table->string('lieu_depart')->nullable();
            $table->string('destination');
            $table->text('notes')->nullable();

            // Statuts : planifie, en_cours, effectue, annule
            $table->string('statut')->default('planifie');

            // Admin ou superviseur responsable de la mission
            $table->foreignId('responsable_id')
                  ->constrained('users')
                  ->onDelete('restrict');

            // Animal concerné — optionnel (livraison ou récupération)
            $table->foreignId('animal_id')
                  ->nullable()
                  ->constrained('animals')
                  ->onDelete('set null');

            // Demande qui a généré cette mission — optionnel
            $table->foreignId('demande_id')
                  ->nullable()
                  ->constrained('demandes')
                  ->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordre_missions');
    }
};
