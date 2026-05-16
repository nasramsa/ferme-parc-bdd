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
        Schema::create('ventes', function (Blueprint $table) {
            $table->id();
             $table->date('date');
            $table->string('type_vente');               // animal ou produit
            $table->decimal('quantite', 10, 2)->default(1);
            $table->decimal('prix', 10, 2);

            // Une vente concerne SOIT un animal SOIT un produit — l'un des deux sera NULL
            $table->foreignId('animal_id')
                  ->nullable()
                  ->constrained('animals')
                  ->onDelete('set null');

            $table->foreignId('produit_id')
                  ->nullable()
                  ->constrained('produits')
                  ->onDelete('set null');

            $table->foreignId('client_id')
                  ->nullable()
                  ->constrained('clients')
                  ->onDelete('set null');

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
        Schema::dropIfExists('ventes');
    }
};
