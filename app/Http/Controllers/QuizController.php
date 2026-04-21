<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class QuizController extends Controller
{
    // Tableau des questions (50 questions, 3 choix chacune)
    private $questions = [
        1 => ['text' => 'Quelle est la première étape dans un mémoire ?', 'name' => 'q1', 'correct' => 'A', 'options' => [
            'A' => 'Définir la problématique',
             'B' => 'Faire la soutenance', 'C' => 'Imprimer le mémoire']],
        2 => ['text' => 'À quoi sert une revue de littérature ?', 'name' => 'q2', 'correct' => 'B', 'options' => [
            'A' => 'Choisir un sujet', 'B' => 'Comprendre les recherches existantes', 'C' => 'Présenter les résultats']],
        3 => ['text' => 'Qu’est-ce qu\'une problématique ?', 'name' => 'q3', 'correct' => 'C', 'options' => [
            'A' => 'Résultat attendu', 'B' => 'Questionnaire', 'C' => 'Question principale du mémoire']],
        4 => ['text' => 'Que contient une introduction ?', 'name' => 'q4', 'correct' => 'A', 'options' => [
            'A' => 'Contexte et objectifs', 'B' => 'Résultats finaux', 'C' => 'Bibliographie']],
        5 => ['text' => 'Quand écrire la conclusion ?', 'name' => 'q5', 'correct' => 'B', 'options' => [
            'A' => 'Avant l\'analyse', 'B' => 'Après avoir fini tout le travail', 'C' => 'Après l\'introduction']],
        6 => ['text' => 'Quel outil permet de collecter des données ?', 'name' => 'q6', 'correct' => 'C', 'options' => [
            'A' => 'Sommaire', 'B' => 'Conclusion', 'C' => 'Questionnaire']],
        7 => ['text' => 'Que contient le cadre théorique ?', 'name' => 'q7', 'correct' => 'A', 'options' => [
            'A' => 'Les concepts et définitions clés', 'B' => 'Les annexes', 'C' => 'Le résumé']],
        8 => ['text' => 'Quelle est l’utilité de la méthodologie ?', 'name' => 'q8', 'correct' => 'B', 'options' => [
            'A' => 'Présenter les résultats', 'B' => 'Décrire comment la recherche est menée', 'C' => 'Donner un avis personnel']],
        9 => ['text' => 'À quoi sert la bibliographie ?', 'name' => 'q9', 'correct' => 'C', 'options' => [
            'A' => 'Présenter les figures', 'B' => 'Donner le plan', 'C' => 'Citer les sources utilisées']],
        10 => ['text' => 'Quel est le rôle de l’introduction ?', 'name' => 'q10', 'correct' => 'A', 'options' => [
            'A' => 'Présenter le sujet et la problématique', 'B' => 'Donner les résultats', 'C' => 'Analyser les données']],
        11 => ['text' => 'Pourquoi formuler une hypothèse ?', 'name' => 'q11', 'correct' => 'A', 'options' => [
    'A' => 'Pour orienter la recherche', 'B' => 'Pour conclure', 'C' => 'Pour décrire la méthodologie']],
12 => ['text' => 'Que permet l’analyse des données ?', 'name' => 'q12', 'correct' => 'C', 'options' => [
    'A' => 'Rédiger l’introduction', 'B' => 'Faire une conclusion', 'C' => 'Interpréter les résultats']],
13 => ['text' => 'Quel est le rôle du plan ?', 'name' => 'q13', 'correct' => 'B', 'options' => [
    'A' => 'Lister les références', 'B' => 'Structurer le travail', 'C' => 'Rédiger l’annexe']],
14 => ['text' => 'Quelle partie contient la question de recherche ?', 'name' => 'q14', 'correct' => 'A', 'options' => [
    'A' => 'Problématique', 'B' => 'Méthodologie', 'C' => 'Bibliographie']],
15 => ['text' => 'Quand utiliser une citation ?', 'name' => 'q15', 'correct' => 'C', 'options' => [
    'A' => 'Dans le sommaire', 'B' => 'Dans le titre', 'C' => 'Pour appuyer une idée']],
16 => ['text' => 'Que sont les annexes ?', 'name' => 'q16', 'correct' => 'B', 'options' => [
    'A' => 'Une introduction', 'B' => 'Des documents complémentaires', 'C' => 'La conclusion']],
17 => ['text' => 'Que trouve-t-on dans la conclusion ?', 'name' => 'q17', 'correct' => 'C', 'options' => [
    'A' => 'La problématique', 'B' => 'Les citations', 'C' => 'Le bilan de la recherche']],
18 => ['text' => 'Quel est l’objectif d’un mémoire ?', 'name' => 'q18', 'correct' => 'A', 'options' => [
    'A' => 'Répondre à une problématique', 'B' => 'Faire plaisir au professeur', 'C' => 'Écrire un roman']],
19 => ['text' => 'Quelle partie explique les méthodes utilisées ?', 'name' => 'q19', 'correct' => 'B', 'options' => [
    'A' => 'Résultats', 'B' => 'Méthodologie', 'C' => 'Conclusion']],
20 => ['text' => 'Quand utiliser un graphique ?', 'name' => 'q20', 'correct' => 'C', 'options' => [
    'A' => 'Dans la bibliographie', 'B' => 'Dans l’introduction', 'C' => 'Pour illustrer les données']],
21 => ['text' => 'À quoi sert le cadre conceptuel ?', 'name' => 'q21', 'correct' => 'A', 'options' => [
    'A' => 'Définir les concepts clés', 'B' => 'Citer des auteurs', 'C' => 'Conclure le travail']],
22 => ['text' => 'Quel est le rôle du résumé ?', 'name' => 'q22', 'correct' => 'C', 'options' => [
    'A' => 'Ajouter des détails', 'B' => 'Proposer une problématique', 'C' => 'Présenter brièvement le travail']],
23 => ['text' => 'Pourquoi faire un plan détaillé ?', 'name' => 'q23', 'correct' => 'B', 'options' => [
    'A' => 'Pour décorer', 'B' => 'Pour organiser les idées', 'C' => 'Pour plaire au jury']],
24 => ['text' => 'Quel est l’intérêt des objectifs ?', 'name' => 'q24', 'correct' => 'C', 'options' => [
    'A' => 'Faire un plan', 'B' => 'Choisir un sujet', 'C' => 'Donner une direction à la recherche']],
25 => ['text' => 'Pourquoi choisir une méthodologie adaptée ?', 'name' => 'q25', 'correct' => 'A', 'options' => [
    'A' => 'Pour garantir la validité des résultats', 'B' => 'Pour aller plus vite', 'C' => 'Pour faire comme les autres']],
26 => ['text' => 'Quelle est la fonction de la problématique ?', 'name' => 'q26', 'correct' => 'B', 'options' => [
    'A' => 'Décrire les résultats', 'B' => 'Orienter la recherche', 'C' => 'Analyser les réponses']],
27 => ['text' => 'Quel élément n’est pas obligatoire dans un mémoire ?', 'name' => 'q27', 'correct' => 'C', 'options' => [
    'A' => 'La bibliographie', 'B' => 'Le cadre théorique', 'C' => 'Les remerciements']],
28 => ['text' => 'Quelle qualité est importante pour un bon mémoire ?', 'name' => 'q28', 'correct' => 'A', 'options' => [
    'A' => 'La clarté', 'B' => 'Le suspens', 'C' => 'L’humour']],
29 => ['text' => 'Quel est le bon ordre des étapes ?', 'name' => 'q29', 'correct' => 'B', 'options' => [
    'A' => 'Conclusion, problématique, résultats', 'B' => 'Problématique, méthodologie, résultats', 'C' => 'Introduction, bibliographie, titre']],
30 => ['text' => 'Pourquoi définir les termes clés ?', 'name' => 'q30', 'correct' => 'C', 'options' => [
    'A' => 'Pour remplir des pages', 'B' => 'Pour plaire au lecteur', 'C' => 'Pour éviter les ambiguïtés']],
31 => ['text' => 'Quel est le rôle de la bibliographie ?', 'name' => 'q31', 'correct' => 'A', 'options' => [
    'A' => 'Lister les sources utilisées', 'B' => 'Résumer les chapitres', 'C' => 'Présenter la problématique']],
32 => ['text' => 'À quoi sert un questionnaire ?', 'name' => 'q32', 'correct' => 'B', 'options' => [
    'A' => 'Analyser les résultats', 'B' => 'Collecter des données', 'C' => 'Rédiger le plan']],
33 => ['text' => 'Comment éviter le plagiat ?', 'name' => 'q33', 'correct' => 'C', 'options' => [
    'A' => 'Copier sans citer', 'B' => 'Ne pas utiliser de sources', 'C' => 'Citer correctement les sources']],
34 => ['text' => 'Quelle est la durée typique d’une soutenance ?', 'name' => 'q34', 'correct' => 'B', 'options' => [
    'A' => '10 minutes', 'B' => '20 à 30 minutes', 'C' => '1 heure']],
35 => ['text' => 'Que doit contenir un sommaire ?', 'name' => 'q35', 'correct' => 'A', 'options' => [
    'A' => 'Liste des chapitres avec pages', 'B' => 'Résumé du mémoire', 'C' => 'Bibliographie']],
36 => ['text' => 'Pourquoi faire une relecture attentive ?', 'name' => 'q36', 'correct' => 'C', 'options' => [
    'A' => 'Pour plaire au jury', 'B' => 'Pour écrire plus vite', 'C' => 'Pour corriger les erreurs']],
37 => ['text' => 'Que permet une bonne introduction ?', 'name' => 'q37', 'correct' => 'B', 'options' => [
    'A' => 'De conclure', 'B' => 'De situer le sujet', 'C' => 'D’ajouter des citations']],
38 => ['text' => 'Qu’est-ce qu’un cadre théorique ?', 'name' => 'q38', 'correct' => 'A', 'options' => [
    'A' => 'Un ensemble de concepts et théories', 'B' => 'Une bibliographie', 'C' => 'Un résumé']],
39 => ['text' => 'Quel est le rôle d’une hypothèse ?', 'name' => 'q39', 'correct' => 'B', 'options' => [
    'A' => 'Décrire la méthodologie', 'B' => 'Proposer une réponse testable', 'C' => 'Présenter le sujet']],
40 => ['text' => 'Que signifie « méthodologie qualitative » ?', 'name' => 'q40', 'correct' => 'C', 'options' => [
    'A' => 'Utilisation de chiffres', 'B' => 'Étude statistique', 'C' => 'Analyse de données non numériques']],
41 => ['text' => 'Quelle partie présente les résultats ?', 'name' => 'q41', 'correct' => 'A', 'options' => [
    'A' => 'Résultats', 'B' => 'Introduction', 'C' => 'Bibliographie']],
42 => ['text' => 'Pourquoi limiter la portée du sujet ?', 'name' => 'q42', 'correct' => 'B', 'options' => [
    'A' => 'Pour gagner du temps', 'B' => 'Pour approfondir l’étude', 'C' => 'Pour impressionner']],
43 => ['text' => 'Que signifie « validité » en recherche ?', 'name' => 'q43', 'correct' => 'C', 'options' => [
    'A' => 'Facilité', 'B' => 'Popularité', 'C' => 'Fiabilité des résultats']],
44 => ['text' => 'Qu’est-ce qu’un biais ?', 'name' => 'q44', 'correct' => 'B', 'options' => [
    'A' => 'Une citation', 'B' => 'Une erreur systématique', 'C' => 'Un résumé']],
45 => ['text' => 'Quel est l’intérêt d’un plan de travail ?', 'name' => 'q45', 'correct' => 'A', 'options' => [
    'A' => 'Organiser le temps et les tâches', 'B' => 'Écrire la conclusion', 'C' => 'Choisir un sujet']],
46 => ['text' => 'Pourquoi choisir un bon titre ?', 'name' => 'q46', 'correct' => 'C', 'options' => [
    'A' => 'Pour remplir des pages', 'B' => 'Pour impressionner', 'C' => 'Pour refléter le contenu']],
47 => ['text' => 'Que contient une revue de littérature ?', 'name' => 'q47', 'correct' => 'B', 'options' => [
    'A' => 'Les résultats', 'B' => 'Les travaux existants sur le sujet', 'C' => 'Le résumé']],
48 => ['text' => 'Comment présenter une source ?', 'name' => 'q48', 'correct' => 'A', 'options' => [
    'A' => 'Avec une citation et une référence', 'B' => 'Sans citer', 'C' => 'Avec un commentaire personnel']],
49 => ['text' => 'Quelle est la dernière étape avant la soutenance ?', 'name' => 'q49', 'correct' => 'B', 'options' => [
    'A' => 'Écrire la problématique', 'B' => 'La relecture et corrections', 'C' => 'Faire un résumé']],
50 => ['text' => 'Pourquoi faire une bibliographie exhaustive ?', 'name' => 'q50', 'correct' => 'C', 'options' => [
    'A' => 'Pour décorer', 'B' => 'Pour plaire au professeur', 'C' => 'Pour reconnaître les sources utilisées']],

    ];

    // Démarre le quiz, initialise les séries (5 séries de 10 questions)
    public function start()
    {
        if (!Session::has('quiz_series')) {
            $questions = collect($this->questions)->shuffle()->take(50)->values();
            $series = $questions->chunk(10);
            Session::put('quiz_series', $series);
            Session::put('quiz_answers', []);
        }

        return redirect()->route('quiz.methodologie.serie', ['serie' => 1, 'page' => 1]);
    }

    // Affiche la question selon la série et la page
    public function serie(Request $request)
    {
        $serie = (int) $request->query('serie', 1);
        $page = (int) $request->query('page', 1);

        $series = Session::get('quiz_series');

        if (!$series || !isset($series[$serie - 1])) {
            return redirect()->route('quiz.methodologie.start');
        }

        $question = $series[$serie - 1][$page - 1] ?? null;

        if (!$question) {
            return redirect()->route('quiz.resultat');
        }

        return view('quiz.methodologie', compact('question', 'serie', 'page'));
    }

    // Enregistre la réponse de l'utilisateur et redirige vers la question suivante ou le résultat
    public function valider(Request $request)
    {
        $serie = (int) $request->input('serie');
        $page = (int) $request->input('page');
        $questionId = $request->input('question_id');
        $reponse = $request->input('reponse');

        $reponses = Session::get('quiz_answers', []);
        $reponses[$questionId] = $reponse;
        Session::put('quiz_answers', $reponses);

        if ($page < 10) {
            return redirect()->route('quiz.methodologie.serie', ['serie' => $serie, 'page' => $page + 1]);
        } elseif ($serie < 5) {
            return redirect()->route('quiz.methodologie.serie', ['serie' => $serie + 1, 'page' => 1]);
        } else {
            return redirect()->route('quiz.resultat');
        }
    }

    // Affiche le résultat final, score et liste des erreurs
    public function resultat()
{
    $series = Session::get('quiz_series', []);
    $reponses = Session::get('quiz_answers', []);
    $fautes = [];

    $score = 0;
    $totalQuestions = 0;

    foreach ($series as $serie) {
        foreach ($serie as $question) {
            $key = $question['name'];

            if (isset($reponses[$key])) {
                $totalQuestions++;
                $userAnswer = $reponses[$key];

                if ($userAnswer === $question['correct']) {
                    $score++;
                } else {
                    $fautes[] = [
                        'question' => $question['text'],
                        'votre_reponse' => $question['options'][$userAnswer] ?? 'Non répondu',
                        'bonne_reponse' => $question['options'][$question['correct']],
                    ];
                }
            }
        }
    }

    // Nettoyer la session
    Session::forget('quiz_series');
    Session::forget('quiz_answers');

    return view('quiz.resultat', [
        'score' => $score,
        'total' => $totalQuestions,
        'fautes' => $fautes,
        'faute_count' => count($fautes),
    ]);
}

}
