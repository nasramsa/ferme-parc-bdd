<?php
// app/Models/Vente.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vente extends Model
{
    protected $fillable = [
        'date', 'type_vente', 'quantite', 'prix',
        'animal_id', 'produit_id', 'client_id', 'user_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Calcule le montant total de la vente
    public function calculerTotal(): float
    {
        return $this->quantite * $this->prix;
    }
}