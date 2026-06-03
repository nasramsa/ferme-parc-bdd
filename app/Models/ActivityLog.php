<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'modele',
        'modele_id', 'description', 'ip'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Helper statique pour créer un log facilement
    public static function log(
        string $action,
        string $description,
        string $modele = null,
        int $modeleId = null
    ): void {
        static::create([
            'user_id'     => auth()->id(),
            'action'      => $action,
            'modele'      => $modele,
            'modele_id'   => $modeleId,
            'description' => $description,
            'ip'          => request()->ip(),
        ]);
    }
}