<?php
// app/Models/Race.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Race extends Model
{
    protected $fillable = [
        'nom', 'type_production', 'origine',
        'caracteristiques', 'espece_id'
    ];

    // Une race appartient à une espèce
    public function espece(): BelongsTo
    {
        return $this->belongsTo(Espece::class);
    }

    // Une race a plusieurs animaux
    public function animaux(): HasMany
    {
        return $this->hasMany(Animal::class);
    }
}