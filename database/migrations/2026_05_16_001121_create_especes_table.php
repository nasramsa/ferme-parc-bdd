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
        Schema::create('especes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');                   // Chèvre, Vache, Paon, Zèbre...
            $table->text('description')->nullable();

            // Une espèce appartient à une catégorie
            // onDelete('restrict') — interdit de supprimer une catégorie qui a des espèces
            $table->foreignId('categorie_id')
                  ->constrained('categories')
                  ->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('especes');
    }
};
