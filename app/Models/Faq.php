<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['question', 'reponse', 'categorie', 'ordre', 'active'];

    protected $casts = ['active' => 'boolean'];

    // Scope pour les FAQs actives triées
    public function scopeActives($query)
    {
        return $query->where('active', true)->orderBy('ordre');
    }
}