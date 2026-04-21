<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapitre extends Model
{
    use HasFactory;

    protected $fillable = [
        'memoire_id',
        'user_id',
        'parent_id',
        'shared_with',
        'titre',
        'contenu',
        'permissions',
    ];

    /**
     * 🔗 Un chapitre appartient à un mémoire
     */
    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }

    /**
     * 👤 Un chapitre appartient à un utilisateur (l’auteur)
     */
    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * 👥 Un chapitre peut être partagé avec un autre utilisateur
     */
    public function partageAvec()
    {
        return $this->belongsTo(User::class, 'shared_with');
    }

    /**
     * 🧩 Relation hiérarchique : un chapitre peut avoir un parent
     */
    public function parent()
    {
        return $this->belongsTo(Chapitre::class, 'parent_id');
    }

    /**
     * 🧱 Relation inverse : un chapitre peut avoir plusieurs sous-chapitres
     */
    public function enfants()
    {
        return $this->hasMany(Chapitre::class, 'parent_id');
    }

        /**
     * 📤 Partages envoyés de ce chapitre
     */
        public function shares()
        {
            return $this->hasMany(ChapitreShare::class);
        }

    /**
     * 📥 Partages reçus pour ce chapitre
     */
    public function sharedToMe()
    {
        return $this->hasMany(ChapitreShare::class, 'chapitre_id');
    }


    public function partages()
{
    return $this->hasMany(Partage::class);
}

public function collaborateurs()
{
    return $this->belongsToMany(User::class)
                ->withPivot('permission')
                ->withTimestamps();
}

public function modifications()
{
    return $this->hasMany(ChapitreModification::class);
}

public function permissionFor(User $user)
{
    if ($this->user_id === $user->id) return 'edit';

    return optional(
        $this->collaborateurs()->where('user_id', $user->id)->first()
    )->permission ?? 'read';
}

public function applyDelta(array $delta)
{
    // côté backend on stocke simplement la version validée
    $this->contenu = $this->renderDelta($delta);
    $this->save();
}




}
