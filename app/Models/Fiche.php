<?php

// app/Models/Fiche.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fiche extends Model
{
    protected $fillable = [
        'user_id',
        'destinataire_id',
        'nom_fichier',
        'chemin',
    ];

    public function expediteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function destinataire()
    {
        return $this->belongsTo(User::class, 'destinataire_id');
    }
}
