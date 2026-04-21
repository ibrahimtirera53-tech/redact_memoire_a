<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'theme',             // Sujet du mémoire
        'filiere',
        'promotion',
        'date_soutenance',
        'statut',            // ex : 'en cours', 'validé', 'abandonné'
        'note',              // Note finale ou moyenne
        'progression',       // % d'avancement (0 à 100)
        'encadrant_id',      // 🔥 ajout de la colonne pour la relation encadrant
    ];

    protected $casts = [
        'date_soutenance' => 'date',
        'progression' => 'integer',
    ];

    /**
     * Relation vers l'utilisateur (profil de base)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Chaque étudiant possède un mémoire
     */
    public function memoire()
    {
        return $this->hasOne(Memoire::class);
    }

    /**
     * L'encadrant de l'étudiant (lié à un utilisateur)
     */
    public function encadrant()
    {
        return $this->belongsTo(User::class, 'encadrant_id');
    }

}
