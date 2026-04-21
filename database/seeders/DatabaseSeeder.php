<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// 🔧 Ajoute cette ligne :
use Database\Seeders\CourseSeeder;
use Database\Seeders\QuestionSeeder;
use Database\Seeders\MemoireChapitreSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'test@example.com';

        // Supprime l'utilisateur s'il existe déjà
        DB::table('users')->where('email', $email)->delete();

        // Crée un utilisateur test
        User::factory()->create([
            'name' => 'Test User',
            'email' => $email,
            'password' => Hash::make('password'),
        ]);

        // Appelle les seeders
        $this->call([
            QuestionSeeder::class,
            MemoireChapitreSeeder::class,
            CourseSeeder::class,

        ]);
    }
}
