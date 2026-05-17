<?php
// app/Models/Media.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'medias';

    protected $fillable = [
        'type', 'path', 'titre',
        'description', 'entite_type', 'entite_id', 'est_principale',
    ];

    protected $casts = [
        'est_principale' => 'boolean',
    ];

    // Relation polymorphique — ce média peut appartenir à n'importe quelle entité
    public function entite(): MorphTo
    {
        return $this->morphTo();
    }

    // Retourne l'URL publique du média
    public function getUrl(): string
    {
        // URL externe (vidéo YouTube, lien externe) — retournée telle quelle
        if (str_starts_with($this->path, 'http')) {
            return $this->path;
        }

        // Fichier local dans storage — génère l'URL via le lien symbolique
        return Storage::url($this->path);
    }

    // Vérifie si c'est une vidéo hébergée en externe
    public function estVideoExterne(): bool
    {
        return $this->type === 'video' && str_starts_with($this->path, 'http');
    }
}