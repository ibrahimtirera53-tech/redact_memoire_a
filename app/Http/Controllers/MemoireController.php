<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memoire;

class MemoireController extends Controller
{
    /**
     * Affiche la liste des mémoires de l'utilisateur connecté
     */
    public function index()
    {
        $memoires = Memoire::where('user_id', auth()->id())->get();
        return view('memoires.index', compact('memoires'));
    }

    /**
     * Affiche le formulaire de création d’un mémoire
     */
    public function create()
    {
        return view('memoires.create');
    }

    /**
     * Enregistre un nouveau mémoire
     */
        public function store(Request $request)
        {
            $validated = $request->validate([
                'titre' => 'required|string|max:255',
                'filiere' => 'required|string|max:255',
            ]);

            $memoire = Memoire::create([
                'titre' => $validated['titre'],
                'filiere' => $validated['filiere'],
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('success', 'Mémoire créé avec succès');
        }


        public function update(Request $request, $id)
        {
            $validated = $request->validate([
                'titre' => 'required|string|max:255',
                'filiere' => 'required|string|max:255',
            ]);

            $memoire = Memoire::findOrFail($id);

            $memoire->update([
                'titre' => $validated['titre'],
                'filiere' => $validated['filiere'],
            ]);

            return redirect()->back()->with('success', 'Mémoire mis à jour');
        }


    /**
     * Affiche un mémoire spécifique
     */
    public function show(Memoire $memoire)
    {
        return view('memoires.show', compact('memoire'));
    }
}
