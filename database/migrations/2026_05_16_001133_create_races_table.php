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
        Schema::create('races', function (Blueprint $table) {
            $table->id();
            $table->string('nom');                         // Boer, Saanen, Holstein, Pavo cristatus...
            $table->string('type_production')->nullable();  // viande, lait, ornement, mixte, travail
            $table->string('origine')->nullable();          // Pays d'origine de la race
            $table->text('caracteristiques')->nullable();   // Description libre

            // Une race appartient à une espèce
            $table->foreignId('espece_id')
                  ->constrained('especes')
                  ->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('races');
    }
};
