<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Encadrant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialite',
        'departement',
    ];

    // Relation avec User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation avec les étudiants
    public function etudiants()
    {
        // On précise la clé étrangère 'encadrant_id' présente dans la table etudiants
        return $this->hasMany(Etudiant::class, 'encadrant_id');
    }
}
