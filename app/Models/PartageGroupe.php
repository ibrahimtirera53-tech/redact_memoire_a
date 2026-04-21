<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartageGroupe extends Model
{
    protected $fillable = [
        'memoire_id',
        'owner_id',
        'collaborator_id',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function collaborator()
    {
        return $this->belongsTo(User::class, 'collaborator_id');
    }

    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }


}


