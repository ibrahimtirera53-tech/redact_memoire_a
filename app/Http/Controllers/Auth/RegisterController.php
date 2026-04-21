<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Encadrant;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Crée une nouvelle instance du contrôleur.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Affiche le formulaire d'inscription
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Valide et crée un nouvel utilisateur
     */
    public function register(Request $request)
    {
        $data = $request->all();

        $validator = Validator::make($data, $this->rules($data), $this->messages());
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Création de l'utilisateur
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'statut' => $data['statut'],
        ]);

        // Création des informations spécifiques
        if ($data['statut'] === 'etudiant') {
            Etudiant::create([
                'user_id' => $user->id,
                'theme' => $data['theme'],
                'filiere' => $data['filiere'],
                'promotion' => $data['promotion'] ?? null,
                'date_soutenance' => $data['date_soutenance'],
            ]);
        } elseif ($data['statut'] === 'encadrant') {
            Encadrant::create([
                'user_id' => $user->id,
                'specialite' => $data['specialite'],
                'grade' => $data['grade'],
            ]);
        }

        // Connexion automatique
        Auth::login($user);

        // Redirection selon le statut
        return redirect($this->redirectTo($user));
    }

    /**
     * Règles de validation dynamiques
     */
    protected function rules(array $data)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required',
                'string',
                'min:12',
                'confirmed',
                // Mot de passe doit contenir au moins une majuscule, un chiffre et un caractère spécial
                'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
            ],
            'statut' => ['required', 'in:etudiant,encadrant,admin'],
        ];

        if (isset($data['statut']) && $data['statut'] === 'etudiant') {
            $rules['theme'] = ['required', 'string', 'max:255'];
            $rules['filiere'] = ['required', 'string', 'max:255'];
            $rules['date_soutenance'] = ['required', 'date'];
        }

        return $rules;
    }

    /**
     * Messages d’erreur personnalisés
     */
    protected function messages()
    {
        return [
            'password.min' => 'Le mot de passe doit contenir au moins 12 caractères.',
            'password.regex' => 'Le mot de passe doit contenir au moins une majuscule, un chiffre et un caractère spécial.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ];
    }

    /**
     * Redirection après inscription selon le statut
     */
    protected function redirectTo(User $user)
    {
        return match ($user->statut) {
            'etudiant' => route('home'),
            'encadrant' => route('encadrant.home'),
            'admin' => route('admin.home'),
            default => '/home',
        };
    }
}
