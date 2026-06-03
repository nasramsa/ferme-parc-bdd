<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $table = 'contact_messages';

    protected $fillable = [
        'nom',
        'email',
        'message',
        'statut',
    ];

    public function markAsRead()
    {
        $this->update(['statut' => 'lu']);
    }

    public function markAsProcessed()
    {
        $this->update(['statut' => 'traité']);
    }
}
