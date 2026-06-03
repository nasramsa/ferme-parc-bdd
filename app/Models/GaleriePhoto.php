<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GaleriePhoto extends Model
{
    protected $fillable = [
        'titre', 'description', 'path',
        'categorie', 'ordre', 'active'
    ];

    protected $casts = ['active' => 'boolean'];

    public function getUrl(): string
    {
        return asset('storage/' . $this->path);
    }

    public function scopeActives($query)
    {
        return $query->where('active', true)->orderBy('ordre');
    }
}