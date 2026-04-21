<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modification extends Model
{
    protected $fillable = [
        'chapitre_id',
        'user_id',
        'contenu',
        'delta',
        'type',
        'status',
        'accepted'
    ];

    protected $casts = [
        'delta' => 'array',
    ];

    public function chapitre()
    {
        return $this->belongsTo(Chapitre::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
