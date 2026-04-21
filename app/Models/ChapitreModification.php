<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChapitreModification extends Model
{
    protected $fillable = [
        'chapitre_id',
        'user_id',
        'delta',
        'status'
    ];

    protected $casts = [
        'delta' => 'array'
    ];
}
