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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
             $table->string('nom');
            $table->string('type')->nullable();                      // Production, Alimentation, Matériel
            $table->decimal('quantite_stock', 10, 2)->default(0);
            $table->decimal('seuil_alerte', 10, 2)->default(0);     // Déclenche une alerte si stock <=
            $table->decimal('prix', 10, 2)->default(0);             // Prix unitaire de vente
            $table->string('unite')->nullable();                     // kg, litres, unités...
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
