<?php
// app/Models/Espece.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Espece extends Model
{
    protected $fillable = ['nom', 'description', 'categorie_id'];

    // Une espèce appartient à une catégorie
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    // Une espèce a plusieurs races
    public function races(): HasMany
    {
        return $this->hasMany(Race::class);
    }

    // Une espèce a plusieurs animaux
    public function animaux(): HasMany
    {
        return $this->hasMany(Animal::class);
    }
}