<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Etudiant;

class EncadrantController extends Controller
{
    /**
     * Affiche le tableau de bord de l'encadrant
     */
    public function home()
    {
        $user = Auth::user();

        // Récupère tous les étudiants liés à cet encadrant
        // Supposons que chaque étudiant ait un champ encadrant_id
        $etudiants = Etudiant::where('encadrant_id', $user->id)
                             ->with('user') // pour récupérer les infos de l'utilisateur
                             ->get();

        return view('encadrantHome', compact('etudiants'));
    }
}
