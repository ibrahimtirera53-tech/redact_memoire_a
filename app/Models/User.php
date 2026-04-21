<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use NotificationChannels\WebPush\HasPushSubscriptions;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasPushSubscriptions;

    /**
     * Les champs autorisés en écriture
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'statut', // etudiant | encadrant | admin
    ];

    /**
     * Les champs cachés (non exposés dans les réponses JSON)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts automatiques
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | 🔗 Relations
    |--------------------------------------------------------------------------
    */

    public function etudiant()
    {
        return $this->hasOne(Etudiant::class);
    }

    public function encadrant()
    {
        return $this->hasOne(Encadrant::class);
    }

    public function moduleProgress()
    {
        return $this->hasMany(ModuleProgress::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function streak()
    {
        return $this->hasOne(Streak::class);
    }

    /**
     * 🧠 Relation principale : un utilisateur (étudiant) possède un seul mémoire
     */
    public function memoire()
    {
        return $this->hasOne(Memoire::class, 'user_id');
    }

    /**
     * 🧩 Un utilisateur peut rédiger plusieurs chapitres dans son mémoire
     */
    public function chapitres()
    {
        return $this->hasMany(Chapitre::class, 'auteur_id');
    }

    /**
     * 👥 Chapitres partagés avec cet utilisateur
     */
    public function chapitresPartages()
    {
        return $this->belongsToMany(Chapitre::class)
                    ->withPivot('permission')
                    ->withTimestamps();
    }

    public function taches()
    {
        return $this->hasMany(Tache::class);
    }





    /*
    |--------------------------------------------------------------------------
    | 🎭 Helpers de rôle
    |--------------------------------------------------------------------------
    */

    public function isEtudiant()
    {
        return $this->statut === 'etudiant';
    }

    public function isEncadrant()
    {
        return $this->statut === 'encadrant';
    }

    public function isAdmin()
    {
        return $this->statut === 'admin';
    }

    /**
     * 🔗 Encadrant → Étudiants encadrés
     */
    public function etudiantsEncadres()
    {
        return $this->hasMany(Etudiant::class, 'encadrant_id');
    }

        /**
     * 📤 Partages envoyés
     */
    public function sentShares()
    {
        return $this->hasMany(ChapitreShare::class, 'sender_id');
    }

    /**
     * 📥 Partages reçus
     */
    public function receivedShares()
    {
        return $this->hasMany(ChapitreShare::class, 'receiver_id');
    }

        public function sharedChapitres()
    {
        return $this->hasMany(ChapitreShare::class, 'receiver_id');
    }


    public function memoiresCollaborations()
    {
        return $this->belongsToMany(Memoire::class, 'collaborateur_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }


    public function partagesEnvoyes()
    {
        return $this->hasMany(Partage::class, 'sender_id');
    }

    public function partagesRecus()
    {
        return $this->hasMany(Partage::class, 'receiver_id');
    }

public function modifications() {
    return $this->hasMany(Modification::class);
}




public function user()
{
    return $this->belongsTo(User::class);
}



}
