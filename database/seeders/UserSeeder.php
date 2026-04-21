<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Encadrant;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Étudiant
        $user1 = User::create([
            'name'=>'Boulkassoum Keita',
            'email'=>'etudiant@example.com',
            'password'=>Hash::make('password'),
            'statut'=>'etudiant'
        ]);

        Etudiant::create([
            'user_id'=>$user1->id,
            'filiere'=>'Informatique',
            'promotion'=>2025,
            'date_soutenance'=>'2025-07-30'
        ]);

        // Encadrant
        $user2 = User::create([
            'name'=>'Dr. Diallo',
            'email'=>'encadrant@example.com',
            'password'=>Hash::make('password'),
            'statut'=>'encadrant'
        ]);

        Encadrant::create([
            'user_id'=>$user2->id,
            'specialite'=>'Intelligence Artificielle',
            'grade'=>'Professeur'
        ]);

        // Admin
        User::create([
            'name'=>'Admin',
            'email'=>'admin@example.com',
            'password'=>Hash::make('admin123'),
            'statut'=>'admin'
        ]);
    }
}
