<?php
// ============================================================
// Model: User
// Proyek: Eco Step – Carbon Tracker
// ============================================================

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'api_key', 'role',
    ];

    protected $hidden = [
        'password',
    ];

    // ---- JWT Interface ----------------------------------------
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'name'  => $this->name,
            'email' => $this->email,
            'role'  => $this->role,
        ];
    }

    // ---- Relasi -----------------------------------------------
    // Satu User memiliki banyak Activity (One-to-Many)
    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
