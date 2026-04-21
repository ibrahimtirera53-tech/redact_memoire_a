<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Version extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapitre_id',
        'titre',
        'contenu',
    ];

    public function chapitre()
    {
        return $this->belongsTo(Chapitre::class);
    }
}
