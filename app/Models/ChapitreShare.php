<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChapitreShare extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapitre_id',
        'sender_id',
        'receiver_id',
        'permission',
        'message',
        'status',
    ];

    public function chapitre()
    {
        return $this->belongsTo(Chapitre::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
