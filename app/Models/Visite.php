<?php
// app/Models/Visite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visite extends Model
{
    protected $fillable = [
        'nom_groupe', 'type_visiteur', 'date',
        'nombre_personnes', 'email_contact', 'statut', 'user_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ---- MÉTHODES MÉTIER ----

    public function confirmer(): void
    {
        $this->statut = 'confirmee';
        $this->save();
    }

    public function annuler(): void
    {
        $this->statut = 'annulee';
        $this->save();
    }

    public function marquerEffectuee(): void
    {
        $this->statut = 'effectuee';
        $this->save();
    }
}