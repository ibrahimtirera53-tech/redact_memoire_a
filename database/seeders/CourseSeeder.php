<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('courses')->insert([
            [
                'title' => 'Méthodologie de la recherche et rédaction de mémoire',
                'slug' => Str::slug('Méthodologie de la recherche'),
                'description' => 'Ce cours vous guide à travers les étapes de la recherche académique et de la rédaction d’un mémoire.',
                'type' => 'pdf',
                'file_path' => 'courses/COURS_METHODE_RECHERCHE.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Guide de structuration du mémoire',
                'slug' => Str::slug('Guide de structuration du mémoire'),
                'description' => 'Un guide complet pour organiser les chapitres et sections de votre mémoire.',
                'type' => 'pdf',
                'file_path' => 'courses/guide_redaction_memoire.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
