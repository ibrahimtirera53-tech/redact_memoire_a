<?php

namespace App\Http\Controllers;

use App\Models\Chapitre;
use App\Models\ChapitreShare;
use App\Models\ChapitreComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChapitreCommentController extends Controller
{
    // 📌 Liste des commentaires d’un chapitre
    public function index($id)
    {
        $comments = ChapitreComment::where('chapitre_id', $id)
            ->whereNull('parent_id')
            ->with(['replies', 'auteur'])
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($comments);
    }

    // 📌 Poster un commentaire
    public function store(Request $request, $id)
    {
        $request->validate([
            'contenu' => 'nullable|string',
            'audio' => 'nullable|file|mimes:mp3,wav',
            'attachment' => 'nullable|file|max:20480',
            'parent_id' => 'nullable|exists:chapitre_comments,id',
            'share_id' => 'nullable|exists:chapitre_shares,id',
        ]);

        $data = [
            'chapitre_id' => $id,
            'user_id' => Auth::id(),
            'contenu' => $request->contenu,
            'parent_id' => $request->parent_id,
            'share_id' => $request->share_id,
        ];

        if ($request->hasFile('audio')) {
            $data['audio'] = $request->file('audio')->store('audios', 'public');
        }

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $comment = ChapitreComment::create($data);

        return response()->json($comment, 201);
    }
}
