<?php
// app/Models/MouvementStock.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementStock extends Model
{
    // Force le nom de table — évite toute ambiguïté avec l'auto-pluralisation Laravel
    protected $table = 'mouvement_stocks';

    protected $fillable = [
        'date', 'type', 'quantite', 'motif', 'produit_id', 'user_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}