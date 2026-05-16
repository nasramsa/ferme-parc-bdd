<?php
// app/Models/Categorie.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $fillable = ['nom', 'description'];

    // Une catégorie a plusieurs espèces
    public function especes(): HasMany
    {
        return $this->hasMany(Espece::class);
    }

    // Raccourci direct vers les animaux de cette catégorie
    public function animaux(): HasMany
    {
        return $this->hasMany(Animal::class);
    }
}