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
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            // Type de demande
            // achat_animal, achat_produit, renseignement, formation, conseil, sur_commande
            $table->string('type');

            $table->text('objet');                      // Description détaillée de la demande
            $table->date('date_reception');
            $table->string('statut')->default('recue'); // recue, en_cours, traitee, cloturee
            $table->text('notes')->nullable();           // Notes de suivi internes

            // Lié à un client existant
            $table->foreignId('client_id')
                  ->constrained('clients')
                  ->onDelete('restrict');

            // user_id nullable — assigné à un utilisateur une fois prise en charge
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
