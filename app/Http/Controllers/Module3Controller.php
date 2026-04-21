<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memoire;
use App\Models\Chapitre;

class Module3Controller extends Controller
{
    public function index($memoire_id = null)
    {
        // Si un mémoir est spécifié dans l’URL
        if ($memoire_id) {
            $memoire = Memoire::with('chapitres')->findOrFail($memoire_id);
        } else {
            // Sinon, on prend le mémoire de l’utilisateur connecté
            $memoire = Memoire::with('chapitres')->where('user_id', auth()->id())->first();
        }

        if (!$memoire) {
            return redirect()->route('memoire.create')
                ->with('error', 'Veuillez créer votre mémoire avant la rédaction.');
        }

        // On envoie le mémoire et ses chapitres à la vue
        return view('redaction.index', compact('memoire'));
    }
    
}
