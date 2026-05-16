<?php
// app/Models/Employe.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employe extends Model
{
    protected $fillable = ['nom', 'prenom', 'role', 'contact', 'user_id'];

    // Un employé peut être lié à un compte utilisateur du système
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}