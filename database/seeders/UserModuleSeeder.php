<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserModule;

class UserModuleSeeder extends Seeder
{
    public function run(): void
    {
        // On prend un utilisateur existant
        $user = User::first(); // Ou User::find(1) si tu veux un ID précis

        $modules = [
            'introduction' => 80,
            'recherche' => 60,
            'redaction' => 30,
            'quiz' => 50,
            'messagerie' => 10,
        ];

        foreach ($modules as $module => $progress) {
            UserModule::updateOrCreate(
                ['user_id' => $user->id, 'module' => $module],
                ['progress' => 70]
            );
        }




    }
}
