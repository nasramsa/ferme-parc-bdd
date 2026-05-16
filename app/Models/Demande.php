<?php
// app/Models/Demande.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Demande extends Model
{
    protected $fillable = [
        'type', 'objet', 'date_reception',
        'statut', 'notes', 'client_id', 'user_id',
    ];

    protected $casts = [
        'date_reception' => 'date',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    // L'utilisateur chargé de traiter la demande
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Une demande peut générer un seul ordre de mission
    public function ordreMission(): HasOne
    {
        return $this->hasOne(OrdreMission::class);
    }

    // ---- MÉTHODES MÉTIER ----

    public function prendreEnCharge(): void
    {
        $this->statut = 'en_cours';
        $this->save();
    }

    public function marquerTraitee(): void
    {
        $this->statut = 'traitee';
        $this->save();
    }

    public function cloturer(): void
    {
        $this->statut = 'cloturee';
        $this->save();
    }
}