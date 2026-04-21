<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['texte', 'choix', 'bonne_reponse'];

    protected $casts = [
        'choix' => 'array',
    ];

public function answers() {
    return $this->hasMany(Answer::class);
}


}
