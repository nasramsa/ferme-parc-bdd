<?php
// app/Models/Produit.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produit extends Model
{
    protected $fillable = [
        'nom', 'type', 'quantite_stock', 'seuil_alerte', 'prix', 'unite',
    ];

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class);
    }

    // Retourne true si le stock est sous le seuil d'alerte
    public function estStockBas(): bool
    {
        return $this->quantite_stock <= $this->seuil_alerte;
    }

    // Met à jour le stock suite à un mouvement entrant ou sortant
    public function mettreAJourStock(float $quantite, string $type): void
    {
        if ($type === 'entree') {
            $this->quantite_stock += $quantite;
        } else {
            $this->quantite_stock -= $quantite;
        }
        $this->save();
    }
}