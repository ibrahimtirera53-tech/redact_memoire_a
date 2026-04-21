<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chapitre;
use App\Models\ChapitreVersion;
use App\Models\Memoire;
use Illuminate\Support\Facades\Auth;

class ChapitreApiController extends Controller
{
    public function index($memoire_id)
    {
        $memoire = Memoire::findOrFail($memoire_id);
        // sécurité : s'assurer que c'est bien le user
        if ($memoire->user_id !== Auth::id()) return response()->json([],403);
        return response()->json($memoire->chapitres()->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'memoire_id' => 'required|exists:memoires,id',
            'titre' => 'required|string|max:255',
            'contenu' => 'nullable|string',
        ]);

        $memoire = Memoire::findOrFail($request->memoire_id);
        if ($memoire->user_id !== Auth::id()) return response()->json(['message'=>'Forbidden'],403);

        $chap = Chapitre::create([
            'memoire_id' => $memoire->id,
            'titre' => $request->titre,
            'contenu' => $request->contenu ?? ''
        ]);

        // créer première version
        ChapitreVersion::create([
            'chapitre_id'=>$chap->id,
            'titre'=>$chap->titre,
            'contenu'=>$chap->contenu,
            'user_id'=>Auth::id()
        ]);

        return response()->json($chap,201);
    }

    public function update(Request $request, $id)
    {
        $chap = Chapitre::findOrFail($id);
        if ($chap->memoire->user_id !== Auth::id()) return response()->json(['message'=>'Forbidden'],403);

        $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'nullable|string',
        ]);

        $chap->update(['titre'=>$request->titre,'contenu'=>$request->contenu ?? '']);

        // create version snapshot
        ChapitreVersion::create([
            'chapitre_id'=>$chap->id,
            'titre'=>$chap->titre,
            'contenu'=>$chap->contenu,
            'user_id'=>Auth::id()
        ]);

        return response()->json(['message'=>'updated','chapitre'=>$chap]);
    }

    public function versions($id)
    {
        $chap = Chapitre::findOrFail($id);
        if ($chap->memoire->user_id !== Auth::id()) return response()->json([],403);
        return response()->json($chap->versions()->orderByDesc('created_at')->get());
    }
}
