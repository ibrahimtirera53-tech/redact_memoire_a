<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\ChapitreShare;

class PartageApiController extends Controller
{
    // 🔹 Récupérer les collaborateurs d’un chapitre
    public function collaborateurs($chapitreId)
    {
        return ChapitreShare::with('receiver:id,name', 'sender:id,name')
            ->where('chapitre_id', $chapitreId)
            ->where('status', 'accepted')
            ->get();
    }

    // 🔹 Récupérer les partages reçus
    public function index()
    {
        return ChapitreShare::with('chapitre:id,titre')
            ->where('receiver_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
