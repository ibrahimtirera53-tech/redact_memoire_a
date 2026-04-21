<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Où rediriger après la connexion (par défaut).
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Constructeur.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Affiche le formulaire de connexion.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Traitement de la tentative de connexion.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validation
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Préparation des données
        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        // Tentative de connexion
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Redirection selon le rôle (statut)
            switch ($user->statut) {
                case 'admin':
                    return redirect()->route('admin.home');
                case 'encadrant':
                    return redirect()->route('encadrant.home');
                case 'etudiant':
                    return redirect()->route('home');
                default:
                    return redirect()->route('home');
            }
        }

        // Échec d'authentification
        return redirect()->back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'Adresse email ou mot de passe incorrect.',
            ]);
    }

    /**
     * Déconnexion de l'utilisateur.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
