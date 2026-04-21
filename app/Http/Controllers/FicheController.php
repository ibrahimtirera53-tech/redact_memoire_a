<?php

// app/Http/Controllers/FicheController.php
namespace App\Http\Controllers;

use App\Models\Fiche;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FicheController extends Controller
{
    public function telecharger($id)
    {
        $fiche = Fiche::findOrFail($id);

        // Vérification : seul l’expéditeur ou le destinataire peut télécharger
        if ($fiche->user_id !== Auth::id() && $fiche->destinataire_id !== Auth::id()) {
            abort(403, "Vous n'avez pas l'autorisation d'accéder à ce fichier.");
        }

        return Storage::download($fiche->chemin, $fiche->nom_fichier);
    }
}

