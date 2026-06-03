<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class APropos extends Model
{
    protected $table = 'a_propos';

    protected $fillable = [
        'titre', 'contenu', 'photo', 'section', 'ordre'
    ];

    public function getPhotoUrl(): ?string
    {
        if (!$this->photo) return null;
        return asset('storage/' . $this->photo);
    }
}