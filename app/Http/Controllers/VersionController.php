<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Version;

class VersionController extends Controller
{
    /**
     * Récupère toutes les versions d’un chapitre.
     */
    public function index($chapitre_id)
    {
        $versions = Version::where('chapitre_id', $chapitre_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($versions);
    }
}
