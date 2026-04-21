<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['user_id', 'title', 'keywords'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
//Lier Subject avec SuggestedReading
    public function suggestedReadings()
{
    return $this->hasMany(SuggestedReading::class);
}

}

