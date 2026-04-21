<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Memoire extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titre',
        'filiere',
        'theme',
        'description',
        'statut',
    ];

    /**
     * 👤 Un mémoire appartient à un utilisateur (l’auteur principal)
     */
    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * 📚 Un mémoire contient plusieurs chapitres
     */
    public function chapitres()
    {
        return $this->hasMany(Chapitre::class, 'memoire_id');
    }

    /**
     * 🧩 Récupère les chapitres racines (ceux sans parent)
     */
    public function chapitresPrincipaux()
    {
        return $this->hasMany(Chapitre::class, 'memoire_id')
                    ->whereNull('parent_id');
    }

    /**
     * 🧩 la relation vers les collaborateurs.
     */

    public function collaborateurs()
    {
        return $this->belongsToMany(User::class, 'collaborateur_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }




    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
