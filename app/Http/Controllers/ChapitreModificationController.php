<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChapitreModificationController extends Controller
{
    public function store(Request $request, Chapitre $chapitre)
    {
        $permission = $chapitre->permissionFor(auth()->user());

        if ($permission !== 'edit') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        ChapitreModification::create([
            'chapitre_id' => $chapitre->id,
            'user_id' => auth()->id(),
            'delta' => $request->delta
        ]);

        return response()->json(['success' => true]);
    }

    public function index(Chapitre $chapitre)
    {
        return ChapitreModification::where('chapitre_id', $chapitre->id)
            ->where('status', 'pending')
            ->with('user:id,name')
            ->latest()
            ->get();
    }

    public function accept(ChapitreModification $modification)
    {
        $this->authorize('accept', $modification);

        $chapitre = $modification->chapitre;

        // appliquer le delta
        $chapitre->applyDelta($modification->delta);

        $modification->update(['status' => 'accepted']);

        return response()->json(['success' => true]);
    }

    public function reject(ChapitreModification $modification)
    {
        $this->authorize('accept', $modification);

        $modification->update(['status' => 'rejected']);

        return response()->json(['success' => true]);
    }
}

