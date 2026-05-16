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
        Schema::create('medias', function (Blueprint $table) {
            $table->id();

            // Type de média : photo, video, catalogue
            $table->string('type');

            // Chemin local (photos, catalogues) ou URL externe (vidéos YouTube)
            $table->string('path');

            $table->string('titre')->nullable();
            $table->text('description')->nullable();

            // Relation polymorphique — lié à un animal ou indépendant
            // entite_type = 'App\Models\Animal' ou null
            // entite_id   = id de l'animal ou null
            $table->string('entite_type')->nullable();
            $table->unsignedBigInteger('entite_id')->nullable();

            // Une seule photo peut être la photo principale d'un animal
            $table->boolean('est_principale')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medias');
    }
};
