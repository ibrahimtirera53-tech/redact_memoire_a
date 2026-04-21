<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ChapitreApercuController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->statut !== 'etudiant') {
            abort(403, 'Accès réservé aux étudiants.');
        }

        $memoire = $user->memoire;

        if (!$memoire) {
            return redirect()->route('memoires.create')->with('error', 'Aucun mémoire trouvé.');
        }

        $chapitres = $memoire->chapitres;

        return view('redaction.apercu', compact('memoire', 'chapitres'));
    }
}

