<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Structure extends Model
{
    protected $fillable = ['memoire_id', 'chapitre_id', 'section', 'contenu'];

    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }

    public function chapitre()
    {
        return $this->belongsTo(Chapitre::class);
    }
}
