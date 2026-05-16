<?php
// app/Models/Soin.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Soin extends Model
{
    protected $fillable = [
        'date', 'type_intervention', 'produit_utilise',
        'observations', 'animal_id', 'user_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    // L'utilisateur qui a enregistré le soin (vétérinaire en général)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}