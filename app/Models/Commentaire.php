<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    protected $fillable = [
        'chapitre_id',
        'user_id',
        'type',
        'content',
        'audio_path',
        'position',
        'resolved'
    ];

    protected $casts = [
        'position' => 'array',
        'resolved' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chapitre()
    {
        return $this->belongsTo(Chapitre::class);
    }

    // Accessor URL automatique si tu veux
    public function getAudioUrlAttribute()
    {
        return $this->audio_path ? asset('storage/' . $this->audio_path) : null;
    }
}
