<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Memoire;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Tableau de bord général
     */
    public function index()
    {
        $user = Auth::user();

        // 🔍 Vérifie si l'utilisateur a déjà un mémoire
        $memoire = Memoire::where('user_id', $user->id)->first();

        // 🚦 Si non, rediriger vers la page de création du mémoire
        if (!$memoire) {
            return redirect()->route('memoire.create');
        }

        // 🎯 Récupère la progression des modules
        $modules = ['introduction', 'recherche', 'redaction', 'quiz', 'messagerie'];

        $progressions = $user->moduleProgress()
            ->whereIn('module', $modules)
            ->pluck('progress', 'module')
            ->toArray();

        // 🧾 Affiche la page d’accueil avec la progression
        return view('home', compact('progressions'));
    }

    /**
     * Tableau de bord pour l'administrateur
     */
    public function adminHome(): View
    {
        return view('adminHome');
    }

    /**
     * Tableau de bord pour le manager
     */
    public function managerHome(): View
    {
        return view('managerHome');
    }
}
