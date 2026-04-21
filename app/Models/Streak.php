<?php

// app/Models/Streak.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Streak extends Model
{
    protected $fillable = [
        'user_id',
        'current_streak',
        'last_active_date',
        'longest_streak',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

