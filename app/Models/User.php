<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // --- Relācijas ---

    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    // --- Lomu palīgmetodes ---

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return in_array($this->role, ['user', 'admin']);
    }

    public function canEdit(Album $album): bool
    {
        return $this->isAdmin() || $this->id === $album->user_id;
    }
}