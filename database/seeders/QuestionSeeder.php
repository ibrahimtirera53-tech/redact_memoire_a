<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $questions = [
            [
                'texte' => 'Quelle est la première étape dans un mémoire ?',
                'choix' => json_encode([
                    'A' => 'Définir la problématique',
                    'B' => 'Faire la soutenance',
                    'C' => 'Imprimer le mémoire'
                ]),
                'bonne_reponse' => 'A'
            ],
            [
                'texte' => 'À quoi sert une revue de littérature ?',
                'choix' => json_encode([
                    'A' => 'Choisir un sujet',
                    'B' => 'Comprendre les recherches existantes',
                    'C' => 'Présenter les résultats'
                ]),
                'bonne_reponse' => 'B'
            ],
            [
                'texte' => 'Qu’est-ce qu\'une problématique ?',
                'choix' => json_encode([
                    'A' => 'Résultat attendu',
                    'B' => 'Questionnaire',
                    'C' => 'Question principale du mémoire'
                ]),
                'bonne_reponse' => 'C'
            ],
            [
                'texte' => 'Que contient une introduction ?',
                'choix' => json_encode([
                    'A' => 'Contexte et objectifs',
                    'B' => 'Résultats finaux',
                    'C' => 'Bibliographie'
                ]),
                'bonne_reponse' => 'A'
            ],
            [
                'texte' => 'Quand écrire la conclusion ?',
                'choix' => json_encode([
                    'A' => 'Avant l\'analyse',
                    'B' => 'Après avoir fini tout le travail',
                    'C' => 'Après l\'introduction'
                ]),
                'bonne_reponse' => 'B'
            ],

    [
        'texte' => 'Quelle est l’utilité de la méthodologie ?',
        'choix' => json_encode(['A' => 'Présenter les résultats', 'B' => 'Décrire comment la recherche est menée', 'C' => 'Donner un avis personnel']),
        'bonne_reponse' => 'B'
    ],
    [
        'texte' => 'À quoi sert la bibliographie ?',
        'choix' => json_encode(['A' => 'Présenter les figures', 'B' => 'Donner le plan', 'C' => 'Citer les sources utilisées']),
        'bonne_reponse' => 'C'
    ],
    [
        'texte' => 'Quel est le rôle de l’introduction ?',
        'choix' => json_encode(['A' => 'Présenter le sujet et la problématique', 'B' => 'Donner les résultats', 'C' => 'Analyser les données']),
        'bonne_reponse' => 'A'
    ],
    [
        'texte' => 'Pourquoi formuler une hypothèse ?',
        'choix' => json_encode(['A' => 'Pour orienter la recherche', 'B' => 'Pour conclure', 'C' => 'Pour décrire la méthodologie']),
        'bonne_reponse' => 'A'
    ],
    [
        'texte' => 'Que permet l’analyse des données ?',
        'choix' => json_encode(['A' => 'Rédiger l’introduction', 'B' => 'Faire une conclusion', 'C' => 'Interpréter les résultats']),
        'bonne_reponse' => 'C'
    ],
    [
        'texte' => 'Quel est le rôle du plan ?',
        'choix' => json_encode(['A' => 'Lister les références', 'B' => 'Structurer le travail', 'C' => 'Rédiger l’annexe']),
        'bonne_reponse' => 'B'
    ],
    [
        'texte' => 'Quelle partie contient la question de recherche ?',
        'choix' => json_encode(['A' => 'Problématique', 'B' => 'Méthodologie', 'C' => 'Bibliographie']),
        'bonne_reponse' => 'A'
    ],
    [
        'texte' => 'Quand utiliser une citation ?',
        'choix' => json_encode(['A' => 'Dans le sommaire', 'B' => 'Dans le titre', 'C' => 'Pour appuyer une idée']),
        'bonne_reponse' => 'C'
    ],
    [
        'texte' => 'Que sont les annexes ?',
        'choix' => json_encode(['A' => 'Une introduction', 'B' => 'Des documents complémentaires', 'C' => 'La conclusion']),
        'bonne_reponse' => 'B'
    ],
    [
        'texte' => 'Que trouve-t-on dans la conclusion ?',
        'choix' => json_encode(['A' => 'La problématique', 'B' => 'Les citations', 'C' => 'Le bilan de la recherche']),
        'bonne_reponse' => 'C'
    ],
    [
        'texte' => 'Quel est l’objectif d’un mémoire ?',
        'choix' => json_encode(['A' => 'Répondre à une problématique', 'B' => 'Faire plaisir au professeur', 'C' => 'Écrire un roman']),
        'bonne_reponse' => 'A'
    ],
    [
        'texte' => 'Quelle partie explique les méthodes utilisées ?',
        'choix' => json_encode(['A' => 'Résultats', 'B' => 'Méthodologie', 'C' => 'Conclusion']),
        'bonne_reponse' => 'B'
    ],
    [
        'texte' => 'Quand utiliser un graphique ?',
        'choix' => json_encode(['A' => 'Dans la bibliographie', 'B' => 'Dans l’introduction', 'C' => 'Pour illustrer les données']),
        'bonne_reponse' => 'C'
    ],
    [
        'texte' => 'À quoi sert le cadre conceptuel ?',
        'choix' => json_encode(['A' => 'Définir les concepts clés', 'B' => 'Citer des auteurs', 'C' => 'Conclure le travail']),
        'bonne_reponse' => 'A'
    ],
    [
        'texte' => 'Quel est le rôle du résumé ?',
        'choix' => json_encode(['A' => 'Ajouter des détails', 'B' => 'Proposer une problématique', 'C' => 'Présenter brièvement le travail']),
        'bonne_reponse' => 'C'
    ],
    [
        'texte' => 'Pourquoi faire un plan détaillé ?',
        'choix' => json_encode(['A' => 'Pour décorer', 'B' => 'Pour organiser les idées', 'C' => 'Pour plaire au jury']),
        'bonne_reponse' => 'B'
    ],
    [
        'texte' => 'Quel est l’intérêt des objectifs ?',
        'choix' => json_encode(['A' => 'Faire un plan', 'B' => 'Choisir un sujet', 'C' => 'Donner une direction à la recherche']),
        'bonne_reponse' => 'C'
    ],
    [
        'texte' => 'Pourquoi choisir une méthodologie adaptée ?',
        'choix' => json_encode(['A' => 'Pour garantir la validité des résultats', 'B' => 'Pour aller plus vite', 'C' => 'Pour faire comme les autres']),
        'bonne_reponse' => 'A'
    ],
    [
        'texte' => 'Quelle est la fonction de la problématique ?',
        'choix' => json_encode(['A' => 'Décrire les résultats', 'B' => 'Orienter la recherche', 'C' => 'Analyser les réponses']),
        'bonne_reponse' => 'B'
    ],
    [
        'texte' => 'Quel élément n’est pas obligatoire dans un mémoire ?',
        'choix' => json_encode(['A' => 'La bibliographie', 'B' => 'Le cadre théorique', 'C' => 'Les remerciements']),
        'bonne_reponse' => 'C'
    ],
    [
        'texte' => 'Quelle qualité est importante pour un bon mémoire ?',
        'choix' => json_encode(['A' => 'La clarté', 'B' => 'Le suspens', 'C' => 'L’humour']),
        'bonne_reponse' => 'A'
    ],
    [
        'texte' => 'Quel est le bon ordre des étapes ?',
        'choix' => json_encode(['A' => 'Conclusion, problématique, résultats', 'B' => 'Problématique, méthodologie, résultats', 'C' => 'Introduction, bibliographie, titre']),
        'bonne_reponse' => 'B'
    ],
    [
        'texte' => 'Pourquoi définir les termes clés ?',
        'choix' => json_encode(['A' => 'Pour remplir des pages', 'B' => 'Pour plaire au lecteur', 'C' => 'Pour éviter les ambiguïtés']),
        'bonne_reponse' => 'C'
    ],
    [
        'texte' => 'Quel est le rôle de la bibliographie ?',
        'choix' => json_encode(['A' => 'Lister les sources utilisées', 'B' => 'Résumer les chapitres', 'C' => 'Présenter la problématique']),
        'bonne_reponse' => 'A'
    ],
    [
        'texte' => 'À quoi sert un questionnaire ?',
        'choix' => json_encode(['A' => 'Analyser les résultats', 'B' => 'Collecter des données', 'C' => 'Rédiger le plan']),
        'bonne_reponse' => 'B'
    ],
    [
        'texte' => 'Comment éviter le plagiat ?',
        'choix' => json_encode(['A' => 'Copier sans citer', 'B' => 'Ne pas utiliser de sources', 'C' => 'Citer correctement les sources']),
        'bonne_reponse' => 'C'
    ],
    [
    'texte' => 'Quelle est la durée typique d’une soutenance ?',
    'choix' => json_encode(['A' => '10 minutes', 'B' => '20 à 30 minutes', 'C' => '1 heure']),
    'bonne_reponse' => 'B'
],
[
    'texte' => 'Que doit contenir un sommaire ?',
    'choix' => json_encode(['A' => 'Liste des chapitres avec pages', 'B' => 'Résumé du mémoire', 'C' => 'Bibliographie']),
    'bonne_reponse' => 'A'
],
[
    'texte' => 'Pourquoi faire une relecture attentive ?',
    'choix' => json_encode(['A' => 'Pour plaire au jury', 'B' => 'Pour écrire plus vite', 'C' => 'Pour corriger les erreurs']),
    'bonne_reponse' => 'C'
],
[
    'texte' => 'Que permet une bonne introduction ?',
    'choix' => json_encode(['A' => 'De conclure', 'B' => 'De situer le sujet', 'C' => 'D’ajouter des citations']),
    'bonne_reponse' => 'B'
],
[
    'texte' => 'Qu’est-ce qu’un cadre théorique ?',
    'choix' => json_encode(['A' => 'Un ensemble de concepts et théories', 'B' => 'Une bibliographie', 'C' => 'Un résumé']),
    'bonne_reponse' => 'A'
],
[
    'texte' => 'Quel est le rôle d’une hypothèse ?',
    'choix' => json_encode(['A' => 'Décrire la méthodologie', 'B' => 'Proposer une réponse testable', 'C' => 'Présenter le sujet']),
    'bonne_reponse' => 'B'
],
[
    'texte' => 'Que signifie « méthodologie qualitative » ?',
    'choix' => json_encode(['A' => 'Utilisation de chiffres', 'B' => 'Étude statistique', 'C' => 'Analyse de données non numériques']),
    'bonne_reponse' => 'C'
],
[
    'texte' => 'Quelle partie présente les résultats ?',
    'choix' => json_encode(['A' => 'Résultats', 'B' => 'Introduction', 'C' => 'Bibliographie']),
    'bonne_reponse' => 'A'
],
[
    'texte' => 'Pourquoi limiter la portée du sujet ?',
    'choix' => json_encode(['A' => 'Pour gagner du temps', 'B' => 'Pour approfondir l’étude', 'C' => 'Pour impressionner']),
    'bonne_reponse' => 'B'
],
[
    'texte' => 'Que signifie « validité » en recherche ?',
    'choix' => json_encode(['A' => 'Facilité', 'B' => 'Popularité', 'C' => 'Fiabilité des résultats']),
    'bonne_reponse' => 'C'
],
[
    'texte' => 'Qu’est-ce qu’un biais ?',
    'choix' => json_encode(['A' => 'Une citation', 'B' => 'Une erreur systématique', 'C' => 'Un résumé']),
    'bonne_reponse' => 'B'
],
[
    'texte' => 'Quel est l’intérêt d’un plan de travail ?',
    'choix' => json_encode(['A' => 'Organiser le temps et les tâches', 'B' => 'Écrire la conclusion', 'C' => 'Choisir un sujet']),
    'bonne_reponse' => 'A'
],
[
    'texte' => 'Pourquoi choisir un bon titre ?',
    'choix' => json_encode(['A' => 'Pour remplir des pages', 'B' => 'Pour impressionner', 'C' => 'Pour refléter le contenu']),
    'bonne_reponse' => 'C'
],
[
    'texte' => 'Que contient une revue de littérature ?',
    'choix' => json_encode(['A' => 'Les résultats', 'B' => 'Les travaux existants sur le sujet', 'C' => 'Le résumé']),
    'bonne_reponse' => 'B'
],
[
    'texte' => 'Comment présenter une source ?',
    'choix' => json_encode(['A' => 'Avec une citation et une référence', 'B' => 'Sans citer', 'C' => 'Avec un commentaire personnel']),
    'bonne_reponse' => 'A'
],
[
    'texte' => 'Quelle est la dernière étape avant la soutenance ?',
    'choix' => json_encode(['A' => 'Écrire la problématique', 'B' => 'La relecture et corrections', 'C' => 'Faire un résumé']),
    'bonne_reponse' => 'B'
],
[
    'texte' => 'Pourquoi faire une bibliographie exhaustive ?',
    'choix' => json_encode(['A' => 'Pour décorer', 'B' => 'Pour plaire au professeur', 'C' => 'Pour reconnaître les sources utilisées']),
    'bonne_reponse' => 'C'
],
[
    'texte' => 'Quelle partie permet de poser la question principale ?',
    'choix' => json_encode(['A' => 'La problématique', 'B' => 'Le plan', 'C' => 'L’annexe']),
    'bonne_reponse' => 'A'
],
[
    'texte' => 'Que signifie une analyse descriptive ?',
    'choix' => json_encode(['A' => 'Un test de corrélation', 'B' => 'Une analyse textuelle', 'C' => 'Une présentation des données brutes']),
    'bonne_reponse' => 'C'
],
[
    'texte' => 'Pourquoi utiliser des sources fiables ?',
    'choix' => json_encode(['A' => 'Pour décorer le mémoire', 'B' => 'Pour donner du poids à son argumentation', 'C' => 'Pour remplir des pages']),
    'bonne_reponse' => 'B'
]

        ];

        foreach ($questions as $q) {
            Question::create($q);
        }
    }
}
