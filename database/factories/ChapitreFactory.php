<?php

namespace Database\Factories;

use App\Models\Chapitre;
use App\Models\Memoire;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChapitreFactory extends Factory
{
    protected $model = Chapitre::class;

    public function definition()
    {
        return [
            'memoire_id' => Memoire::factory(),
            'titre' => $this->faker->sentence(3),
            'contenu' => $this->faker->paragraphs(3, true),
        ];
    }
}
