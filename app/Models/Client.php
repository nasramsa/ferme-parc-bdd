<?php
// app/Models/Client.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'nom', 'prenom', 'contact', 'email', 'adresse', 'type', 'notes',
    ];

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class);
    }

    // Un client peut avoir plusieurs demandes
    public function demandes(): HasMany
    {
        return $this->hasMany(Demande::class);
    }

    // Retourne le nom complet du client
    public function getNomCompletAttribute(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }
}