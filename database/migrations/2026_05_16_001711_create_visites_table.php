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
        Schema::create('visites', function (Blueprint $table) {
            $table->id();
            $table->string('nom_groupe');
            $table->string('type_visiteur');                        // scolaire, famille, groupe, formation, entreprise
            $table->date('date');
            $table->integer('nombre_personnes');
            $table->string('email_contact')->nullable();            // Pour les emails de confirmation
            $table->string('statut')->default('en_attente');       // en_attente, confirmee, effectuee, annulee

            // L'utilisateur qui a enregistré la demande de visite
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
        Schema::dropIfExists('visites');
    }
};
