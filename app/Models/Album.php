<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'artist', 'description', 'release_year', 'cover_image', 'user_id'];

    // --- Relācijas ---

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function songs()
    {
        return $this->hasMany(Song::class)->orderBy('track_number');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    // --- Palīgmetodes ---

    public function averageRating(): float
    {
        return round($this->ratings()->avg('value') ?? 0, 1);
    }

    public function userRating(?User $user): ?int
    {
        if (!$user) return null;
        return $this->ratings()->where('user_id', $user->id)->value('value');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('artist', 'like', "%{$term}%");
        });
    }
}