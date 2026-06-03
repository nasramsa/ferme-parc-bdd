<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'medias';
    
    protected $fillable = [
        'type', 'path', 'titre',
        'description', 'entite_type',
        'entite_id', 'est_principale',
    ];

    protected $casts = [
        'est_principale' => 'boolean',
    ];

    public function entite(): MorphTo
    {
        return $this->morphTo();
    }

    public function getUrl(): string
    {
        if (str_starts_with($this->path, 'http')) {
            return $this->path;
        }
        return asset('storage/' . $this->path);
    }
}