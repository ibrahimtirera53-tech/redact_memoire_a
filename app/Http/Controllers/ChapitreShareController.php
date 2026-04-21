<?php

namespace App\Http\Controllers;

use App\Models\Chapitre;
use App\Models\ChapitreShare;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChapitreShareController extends Controller
{
    public function share(Request $request, $chapitreId)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'permission' => 'required|in:read,write',
            'message' => 'nullable|string'
        ]);

        $share = ChapitreShare::create([
            'chapitre_id' => $chapitreId,
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'permission' => $request->permission,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Chapitre partagé avec succès.',
            'data' => $share
        ]);
    }

    public function receivedShares()
    {
        return ChapitreShare::where('receiver_id', Auth::id())
            ->with('chapitre')
            ->latest()
            ->get();
    }
}
