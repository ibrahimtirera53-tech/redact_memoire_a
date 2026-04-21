<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'subject',
        'body',
        'attachment',
        'is_report',
        'is_read',
    ];

    // 🔐 Décryptage automatique du sujet
    public function getSubjectAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return $value; // en cas de message non chiffré
        }
    }

    // 🔐 Décryptage automatique du contenu
    public function getBodyAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return $value;
        }
    }

    // 🔐 Chiffrement automatique du sujet
    public function setSubjectAttribute($value)
    {
        $this->attributes['subject'] = Crypt::encryptString($value);
    }

    // 🔐 Chiffrement automatique du contenu
    public function setBodyAttribute($value)
    {
        $this->attributes['body'] = Crypt::encryptString($value);
    }

    // 📎 Lien vers la pièce jointe
    public function getAttachmentUrlAttribute()
    {
        return $this->attachment ? asset('storage/' . $this->attachment) : null;
    }

    // 👤 Relation avec l'expéditeur
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // 👤 Relation avec le destinataire
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
    // Dans Message.php
public function fiche()
{
    return $this->hasOne(Fiche::class, 'message_id'); // ou autre clé selon ta base
}


}
