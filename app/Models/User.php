<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Employe;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = ['name', 'email', 'password', 'photo'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = ['email_verified_at' => 'datetime'];

    // Un utilisateur peut enregistrer plusieurs soins
    public function soins(): HasMany
    {
        return $this->hasMany(Soin::class);
    }

    // Un utilisateur peut être responsable de plusieurs ordres de mission
    public function ordreMissions(): HasMany
    {
        return $this->hasMany(OrdreMission::class, 'responsable_id');
    }

    // Un utilisateur peut traiter plusieurs demandes
    public function demandes(): HasMany
    {
        return $this->hasMany(Demande::class);
    }

    // Un utilisateur peut être lié à un employé
    public function employe(): HasOne
    {
    return $this->hasOne(Employe::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
