<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'track_number', 'duration_seconds', 'album_id'];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function formattedDuration(): string
    {
        if (!$this->duration_seconds) return '';
        $m = intdiv($this->duration_seconds, 60);
        $s = $this->duration_seconds % 60;
        return sprintf('%d:%02d', $m, $s);
    }
}