<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partage extends Model
{
    protected $fillable = [
        'chapitre_id',
        'sender_id',
        'receiver_id',
        'permission',
        'status',
    ];

    public function chapitre() {
        return $this->belongsTo(Chapitre::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
       public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    
}

