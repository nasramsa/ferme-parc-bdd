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
        // 1. Adapter la table ventes pour supporter le multi-lignes
        Schema::table('ventes', function (Blueprint $table) {
            $table->string('type_vente')->nullable()->change();
            $table->decimal('quantite', 10, 2)->default(1)->nullable()->change();
            $table->decimal('prix', 12, 2)->default(0)->change(); // deviendra le montant_total
            $table->string('numero_facture', 50)->nullable()->unique()->after('id');
        });

        // 2. Créer la table ligne_ventes
        Schema::create('ligne_ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vente_id')->constrained('ventes')->onDelete('cascade');
            
            $table->string('designation'); // Nom du produit ou de l'animal
            $table->string('type_article'); // 'animal' ou 'produit'
            
            $table->foreignId('animal_id')->nullable()->constrained('animals')->onDelete('set null');
            $table->foreignId('produit_id')->nullable()->constrained('produits')->onDelete('set null');
            
            $table->decimal('quantite', 10, 2)->default(1);
            $table->decimal('prix_unitaire', 12, 2)->default(0);
            $table->decimal('sous_total', 12, 2)->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ligne_ventes');

        Schema::table('ventes', function (Blueprint $table) {
            $table->dropColumn('numero_facture');
        });
    }
};
