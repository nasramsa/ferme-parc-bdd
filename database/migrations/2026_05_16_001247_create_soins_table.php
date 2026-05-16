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
        Schema::create('soins', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('type_intervention'); // consultation, vaccination, traitement_medical, chirurgie
            $table->string('produit_utilise')->nullable();
            $table->text('observations')->nullable();

            // onDelete('cascade') — si l'animal est supprimé, ses soins le sont aussi
            $table->foreignId('animal_id')
                  ->constrained('animals')
                  ->onDelete('cascade');

            // L'utilisateur qui a enregistré le soin (vétérinaire ou admin)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soins');
    }
};
