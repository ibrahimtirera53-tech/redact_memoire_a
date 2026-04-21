<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChapitreTemplate;

class ChapitreTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'titre' => 'Introduction',
                'contenu_par_defaut' => '<h2>Introduction</h2><p>Ce chapitre présente le contexte général du mémoire, la problématique, les objectifs et la méthodologie adoptée.</p>'
            ],
            [
                'titre' => 'Cadre Théorique',
                'contenu_par_defaut' => '<h2>Cadre Théorique</h2><p>Ce chapitre expose les fondements théoriques et les principaux concepts relatifs au sujet du mémoire.</p>'
            ],
            [
                'titre' => 'Méthodologie',
                'contenu_par_defaut' => '<h2>Méthodologie</h2><p>Ce chapitre décrit les méthodes de recherche, les instruments de collecte de données et les approches d’analyse.</p>'
            ],
            [
                'titre' => 'Résultats et Analyse',
                'contenu_par_defaut' => '<h2>Résultats et Analyse</h2><p>Ce chapitre présente les résultats obtenus et leur interprétation à la lumière du cadre théorique.</p>'
            ],
            [
                'titre' => 'Conclusion Générale',
                'contenu_par_defaut' => '<h2>Conclusion Générale</h2><p>Ce chapitre résume les principaux résultats, propose des recommandations et ouvre sur de nouvelles perspectives.</p>'
            ]
        ];

        foreach ($templates as $t) {
            ChapitreTemplate::create($t);
        }
    }
}
