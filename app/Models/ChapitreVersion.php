<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChapitreVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapitre_id', 'user_id', 'contenu', 'commentaire', 'status'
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

