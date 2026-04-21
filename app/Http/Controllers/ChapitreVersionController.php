<?php

namespace App\Http\Controllers;

use App\Models\ChapitreVersion;
use App\Models\Chapitre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChapitreVersionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // GET /api/chapitres/{chapitre}/versions
    public function index($chapitreId)
    {
        $versions = ChapitreVersion::with('user')
            ->where('chapitre_id', $chapitreId)
            ->orderByDesc('created_at')
            ->get();

        return response()->json($versions);
    }

    // POST /api/chapitres/{chapitre}/versions
    public function store(Request $request, $chapitreId)
    {
        $request->validate([
            'contenu' => 'required|string',
            'commentaire' => 'nullable|string'
        ]);

        $chapitre = Chapitre::findOrFail($chapitreId);

        $version = ChapitreVersion::create([
            'chapitre_id' => $chapitre->id,
            'user_id' => Auth::id(),
            'contenu' => $request->contenu,
            'commentaire' => $request->commentaire,
            'status' => 'submitted'
        ]);

        // notify owner via MessageController
        try {
            $message = [
                'from_id' => Auth::id(),
                'to_id' => $chapitre->user_id ?? $chapitre->owner_id ?? null,
                'subject' => "Nouvelle version soumise for: {$chapitre->titre}",
                'content' => "Une nouvelle version du chapitre <strong>{$chapitre->titre}</strong> a été soumise."
            ];
            if ($message['to_id']) {
                app(\App\Http\Controllers\MessageController::class)->store(new \Illuminate\Http\Request($message));
            }
        } catch (\Throwable $e) {}

        return response()->json($version, 201);
    }

    // POST /api/chapitre-versions/{id}/accept
    public function accept($versionId)
    {
        $version = ChapitreVersion::findOrFail($versionId);
        $chapitre = $version->chapitre;

        // only chapter owner can accept
        $ownerId = $chapitre->user_id ?? $chapitre->owner_id ?? null;
        if ($ownerId !== Auth::id()) return response()->json(['error'=>'Forbidden'], 403);

        // apply content to chapter
        $chapitre->contenu = $version->contenu;
        $chapitre->save();

        $version->status = 'accepted';
        $version->save();

        // notify submitter
        try {
            app(\App\Http\Controllers\MessageController::class)->store(new \Illuminate\Http\Request([
                'from_id' => Auth::id(),
                'to_id' => $version->user_id,
                'subject' => "Version acceptée",
                'content' => "Votre version du chapitre {$chapitre->titre} a été acceptée."
            ]));
        } catch (\Throwable $e) {}

        return response()->json(['success'=>true]);
    }

    // POST /api/chapitre-versions/{id}/reject
    public function reject($versionId)
    {
        $version = ChapitreVersion::findOrFail($versionId);
        $chapitre = $version->chapitre;
        $ownerId = $chapitre->user_id ?? $chapitre->owner_id ?? null;
        if ($ownerId !== Auth::id()) return response()->json(['error'=>'Forbidden'], 403);

        $version->status = 'rejected';
        $version->save();

        try {
            app(\App\Http\Controllers\MessageController::class)->store(new \Illuminate\Http\Request([
                'from_id' => Auth::id(),
                'to_id' => $version->user_id,
                'subject' => "Version rejetée",
                'content' => "La version soumise du chapitre {$chapitre->titre} a été rejetée."
            ]));
        } catch (\Throwable $e) {}

        return response()->json(['success'=>true]);
    }
}
