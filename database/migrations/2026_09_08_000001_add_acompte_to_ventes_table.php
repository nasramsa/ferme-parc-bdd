<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute le suivi de l'acompte et du reliquat sur une vente.
     * Permet de générer une facture avec :
     *   TOTAL = quantite * prix
     *   SOLDE À PAYER = TOTAL - acompte + reliquat
     */
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->decimal('acompte', 12, 2)->default(0)->after('prix')
                  ->comment('Acompte versé par le client au moment de la vente');
            $table->decimal('reliquat', 12, 2)->default(0)->after('acompte')
                  ->comment('Montant restant dû suite à une transaction antérieure');
        });
    }

    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropColumn(['acompte', 'reliquat']);
        });
    }
};
