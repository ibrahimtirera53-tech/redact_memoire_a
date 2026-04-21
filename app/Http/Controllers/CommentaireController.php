<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\Chapitre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CommentaireController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // ou 'auth:sanctum' selon ton usage API
    }

    /**
     * GET /api/chapitres/{chapitre}/commentaires
     */
    public function index($chapitreId)
    {
        $commentaires = Commentaire::with('user')
            ->where('chapitre_id', $chapitreId)
            ->orderBy('created_at', 'asc')
            ->get();

        // ajouter audio_url calculée si nécessaire (accessor)
        $commentaires->transform(function ($c) {
            $c->audio_url = $c->audio_path ? Storage::url($c->audio_path) : null;
            return $c;
        });

        return response()->json($commentaires);
    }

    /**
     * POST /api/chapitres/{chapitre}/commentaires
     * Accepts: type=text|audio, content (string), audio (file), position (JSON)
     */
    public function store(Request $request, $chapitreId)
    {
        $request->validate([
            'type' => ['required', Rule::in(['text','audio'])],
            'content' => 'nullable|string',
            'position' => 'nullable|array',
            'audio' => 'nullable|file|mimetypes:audio/mpeg,audio/mp3,audio/wav|max:5120' // max 5MB
        ]);

        $chapitre = Chapitre::findOrFail($chapitreId);

        $audioPath = null;
        if ($request->filled('type') && $request->type === 'audio') {
            if ($request->hasFile('audio')) {
                $file = $request->file('audio');
                // store in storage/app/public/commentaires
                $audioPath = $file->store('commentaires', 'public');
            } else {
                return response()->json(['error' => 'Fichier audio manquant'], 422);
            }
        }

        $commentaire = Commentaire::create([
            'chapitre_id' => $chapitre->id,
            'user_id' => Auth::id(),
            'type' => $request->type,
            'content' => $request->content ?? null,
            'audio_path' => $audioPath,
            'position' => $request->position ?? null,
            'resolved' => false,
        ]);

        // Fournir URL audio si présent
        $commentaire->audio_url = $audioPath ? Storage::url($audioPath) : null;
        $commentaire->load('user');

        // Optionnel : créer message de notification via MessageController ou Message model
        // app(\App\Http\Controllers\MessageController::class)->store(new \Illuminate\Http\Request([...]));

        return response()->json($commentaire, 201);
    }

    /**
     * POST /api/commentaires/{id}/resolve
     */
    public function resolve($id)
    {
        $commentaire = Commentaire::findOrFail($id);

        // Autorisation : soit auteur du chapitre, soit auteur du commentaire
        $userId = Auth::id();
        $isChapterOwner = $commentaire->chapitre && $commentaire->chapitre->user_id == $userId;
        if ($commentaire->user_id !== $userId && !$isChapterOwner) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $commentaire->resolved = true;
        $commentaire->save();

        return response()->json(['success' => true]);
    }
}
