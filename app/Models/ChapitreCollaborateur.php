<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChapitreCollaborateur extends Model
{
    protected $fillable = [
        'chapitre_id',
        'user_id',
        'added_by',
        'permission',
    ];

    public function chapitre()
    {
        return $this->belongsTo(Chapitre::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
