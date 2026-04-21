<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Etudiant;
use App\Models\Encadrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Liste tous les utilisateurs avec leur profil
    /*public function index()
    {
        $users = User::with(['etudiant', 'encadrant'])->get();
        return response()->json($users);
    }*/

        public function index()
    {
        return User::select('id', 'name', 'email')->get();
    }

    // Créer un utilisateur + son profil étudiant/encadrant
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:6',
            'statut'=>'required|in:etudiant,encadrant,admin'
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'statut'=>$request->statut
        ]);

        if ($request->statut === 'etudiant') {
            Etudiant::create([
                'user_id'=>$user->id,
                'filiere'=>$request->filiere ?? null,
                'promotion'=>$request->promotion ?? null,
                'date_soutenance'=>$request->date_soutenance ?? null,
            ]);
        }

        if ($request->statut === 'encadrant') {
            Encadrant::create([
                'user_id'=>$user->id,
                'specialite'=>$request->specialite ?? null,
                'grade'=>$request->grade ?? null,
            ]);
        }

        return response()->json($user->load(['etudiant','encadrant']), 201);
    }

    // Affiche un utilisateur spécifique
    public function show($id)
    {
        $user = User::with(['etudiant','encadrant'])->findOrFail($id);
        return response()->json($user);
    }

    // Supprimer un utilisateur
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé avec succès']);
    }
}
