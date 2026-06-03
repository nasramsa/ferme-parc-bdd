<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galerie extends Model
{
    protected $table = 'galerie_photos';

    protected $fillable = [
        'titre',
        'description',
        'path',
        'categorie',
        'ordre',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'ordre'  => 'integer',
    ];

    public function getPhotoUrl(): string
    {
        return asset('storage/' . $this->path);
    }

    public static function byCategorie(string $categorie = 'ferme')
    {
        return static::where('categorie', $categorie)
                     ->where('active', true)
                     ->orderBy('ordre')
                     ->get();
    }
}
