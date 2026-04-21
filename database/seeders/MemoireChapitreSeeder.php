<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Memoire;
use App\Models\Chapitre;
use Illuminate\Support\Facades\DB;

class MemoireChapitreSeeder extends Seeder
{
    public function run()
    {
        // Récupère le premier étudiant
        $user = User::where('statut', 'etudiant')->first();

        if (!$user) {
            $this->command->error("❌ Aucun étudiant trouvé dans la base de données.");
            return;
        }

        // Création ou récupération du mémoire associé à l'étudiant
        $memoire = Memoire::firstOrCreate(
            ['user_id' => $user->id],
            [
                'titre' => $user->theme ?? 'Titre de mémoire par défaut',
                'filiere' => $user->filiere ?? 'Filière non précisée',
                'date_soutenance' => $user->date_soutenance ?? now()->addMonths(3),
            ]
        );

        // Liste prédéfinie des chapitres
        $chapitres = [
            'PAGE DE TITRE / PAGE DE COUVERTURE',
            'DEDICACE',
            'REMERCIEMENTS',
            'SOMMAIRE',
            'TABLE DES ILLUSTRATIONS – FIGURES – TABLEAUX',
            'TABLES DES SIGLES ET ABREVIATIONS',
            'RESUME OU AVANT-PROPOS',
            'ABSTRACT (TRADUCTION ANGLAISE DU RESUME)',
            'INTRODUCTION',
            'PARTIE I – CADRE THEORIQUE',
            'CHAPITRE I',
            'SECTION 1',
            'SECTION 2',
            'CHAPITRE II',
            'SECTION 1',
            'SECTION 2',
            'PARTIE II – CADRE ANALYTIQUE OU CAS PRATIQUE',
            'CHAPITRE I',
            'SECTION 1',
            'SECTION 2',
            'CHAPITRE II',
            'SECTION 1',
            'SECTION 2',
            'CONCLUSION',
            'BIBLIOGRAPHIE',
            'ANNEXES',
            'TABLE DES MATIERES',
        ];

        // Création des chapitres si non déjà existants
        foreach ($chapitres as $titre) {
    Chapitre::firstOrCreate(
        [
            'memoire_id' => $memoire->id,
            'titre' => $titre, // ✅ Correction ici
        ],
        [
            'contenu' => "📝 Contenu à compléter pour : $titre",
        ]
    );
}


        $this->command->info("✅ Mémoire et chapitres créés pour : {$user->name} ({$user->email})");
    }
}
