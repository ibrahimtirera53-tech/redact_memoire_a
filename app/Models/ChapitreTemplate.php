<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChapitreTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'contenu_par_defaut',
    ];
}
