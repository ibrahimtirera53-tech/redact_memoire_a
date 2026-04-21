<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run()
    {
        Book::create([
            'title' => 'Laravel pour les Débutants',
            'author' => 'Jean Dupont',
            'description' => 'Un guide complet pour apprendre Laravel.'
        ]);

        Book::create([
            'title' => 'Les Bases du Réseau',
            'author' => 'Marie Curie',
            'description' => 'Tout ce qu’il faut savoir sur les réseaux informatiques.'
        ]);
    }
}
