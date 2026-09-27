<?php
// app/Models/Vente.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vente extends Model
{
    protected $fillable = [
        'date', 'type_vente', 'quantite', 'prix',
        'acompte', 'reliquat',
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

    // Calcule le montant total brut de la vente
    public function calculerTotal(): float
    {
        return (float) ($this->quantite * $this->prix);
    }

    // Calcule le reliquat / solde restant à payer (Total - Acompte)
    public function calculerSoldeAPayer(): float
    {
        if ($this->reliquat !== null) {
            return (float) $this->reliquat;
        }
        return max(0, $this->calculerTotal() - (float) ($this->acompte ?? 0));
    }

    // Retourne un numéro de facture lisible : FACT-2026-00001
    public function numeroFacture(): string
    {
        $annee = $this->created_at ? $this->created_at->year : date('Y');
        return 'FACT-' . $annee . '-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }
}