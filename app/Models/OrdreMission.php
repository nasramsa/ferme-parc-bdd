<?php
// app/Models/OrdreMission.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdreMission extends Model
{
    // Force le nom de table — évite les erreurs de pluralisation automatique
    protected $table = 'ordre_missions';

    protected $fillable = [
        'type', 'date_prevue', 'lieu_depart', 'destination',
        'notes', 'statut', 'responsable_id', 'animal_id', 'demande_id',
    ];

    protected $casts = [
        'date_prevue' => 'date',
    ];

    // L'admin ou superviseur responsable de la mission
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    // L'animal concerné par la mission (livraison, récupération...)
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    // La demande qui a déclenché cette mission
    public function demande(): BelongsTo
    {
        return $this->belongsTo(Demande::class);
    }

    // ---- MÉTHODES MÉTIER ----

    public function marquerEffectue(): void
    {
        $this->statut = 'effectue';
        $this->save();
    }

    public function annuler(): void
    {
        $this->statut = 'annule';
        $this->save();
    }
}