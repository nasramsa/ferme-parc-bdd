<?php
// app/Models/Animal.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Animal extends Model
{
    protected $fillable = [
        'nom', 'espece_id', 'race_id', 'categorie_id',
        'sexe', 'date_entree', 'pays_origine',
        'statut', 'disponible_vitrine',
        'prix',  // Prix catalogue fixe en FCFA (auto-rempli lors de la création d'une vente)
    ];

    protected $casts = [
        'date_entree'        => 'date',
        'disponible_vitrine' => 'boolean',
    ];

    // ---- RELATIONS ----

    public function espece(): BelongsTo
    {
        return $this->belongsTo(Espece::class);
    }

    public function race(): BelongsTo
    {
        return $this->belongsTo(Race::class);
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function soins(): HasMany
    {
        return $this->hasMany(Soin::class);
    }

    public function vente(): HasOne
    {
        return $this->hasOne(Vente::class);
    }

    public function ordreMissions(): HasMany
    {
        return $this->hasMany(OrdreMission::class);
    }

    // Galerie complète (photos + vidéos + catalogues)
    public function medias(): MorphMany
    {
        return $this->morphMany(Media::class, 'entite');
    }

    // Photo principale uniquement — utilisée dans les listes et la vitrine
    public function photoPrincipale(): MorphMany
    {
        return $this->morphMany(Media::class, 'entite')
                    ->where('type', 'photo')
                    ->where('est_principale', true);
    }

    // ---- MÉTHODES MÉTIER ----

    // Modifie le statut et sauvegarde immédiatement
    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
        $this->save();
    }

    // Marque l'animal comme décédé
    public function archiver(): void
    {
        $this->statut = 'decede';
        $this->save();
    }

    // Vérifie si l'animal est disponible à la vente
    public function estDisponible(): bool
    {
        return $this->statut === 'disponible';
    }

    // Publie l'animal sur la vitrine publique
    public function publierSurVitrine(): void
    {
        $this->disponible_vitrine = true;
        $this->save();
    }

    // Retire l'animal de la vitrine publique
    public function retirerDeLaVitrine(): void
    {
        $this->disponible_vitrine = false;
        $this->save();
    }

    // Nom propre pour la vitrine publique : supprime le suffixe " #N" des lots
    // Ex: "Taureau Brahmane #3" => "Taureau Brahmane"
    public function nomVitrine(): string
    {
        $nom = $this->nom ?? ($this->espece->nom ?? 'Animal');
        return preg_replace('/\s+#\d+$/', '', $nom);
    }
}