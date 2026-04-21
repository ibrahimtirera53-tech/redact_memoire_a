<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotivationNotification extends Model
{
    use HasFactory;

    protected $table = 'motivation_notifications';

    protected $fillable = [
        'user_id',
        'contenu',
        'envoyee',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
