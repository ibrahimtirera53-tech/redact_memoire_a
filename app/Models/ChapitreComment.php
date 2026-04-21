<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChapitreComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapitre_id',
        'share_id',
        'user_id',
        'contenu',
        'audio',
        'attachment',
        'parent_id',
    ];

    public function chapitre()
    {
        return $this->belongsTo(Chapitre::class);
    }

    public function share()
    {
        return $this->belongsTo(ChapitreShare::class, 'share_id');
    }

    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function parent()
    {
        return $this->belongsTo(ChapitreComment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(ChapitreComment::class, 'parent_id');
    }
}
