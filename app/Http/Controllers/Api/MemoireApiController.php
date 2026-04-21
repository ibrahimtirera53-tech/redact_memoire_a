<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Memoire;
use Illuminate\Support\Facades\Auth;

class MemoireApiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titre'  => 'required|string|max:255',
            'theme'  => 'required|string|max:255',
            'filiere'=> 'required|string|max:255',
        ]);

        // Un seul mémoire par user
        $user = Auth::user();
        if ($user->memoire) {
            return response()->json(['message'=>'Mémoire déjà créé', 'memoire'=>$user->memoire], 400);
        }

        $memoire = Memoire::create([
            'titre' => $request->titre,
            'theme' => $request->theme,
            'filiere'=> $request->filiere,
            'user_id'=> $user->id
        ]);

        // Optionnel : pré-créer chapitres structurels vides
        $this->createDefaultStructure($memoire);

        return response()->json($memoire,201);
    }

    protected function createDefaultStructure(Memoire $memoire)
    {
        $sections = [
            'PAGE DE TITRE / PAGE DE COUVERTURE', 'DEDICACE', 'REMERCIEMENTS', 'SOMMAIRE',
            'INTRODUCTION', 'CADRE THEORIQUE', 'METHODOLOGIE', 'RESULTATS',
            'DISCUSSION', 'CONCLUSION', 'BIBLIOGRAPHIE', 'ANNEXES'
        ];
        foreach($sections as $s){
            $memoire->chapitres()->create(['titre'=>$s,'contenu'=>'']);
        }
    }
}
