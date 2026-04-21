<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    protected $fillable = [
        'user_id',
        'subject',   // 🔹 ajouté pour éviter l’erreur SQL
        'data',
        'visited',
    ];

    protected $casts = [
        'data' => 'array',     // 🔹 JSON auto transformé en array
        'visited' => 'boolean',
    ];

    /**
     * Relation avec l'utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
