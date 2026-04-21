<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Suggestion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Notifications\NewSuggestionNotification;

 use App\Events\SuggestionVisited;


class SuggestionController extends Controller
{
    /**
     * Affiche la liste paginée des suggestions pour l'utilisateur connecté.
     */
    public function index(Request $request)
    {
        $suggestions = Suggestion::where('user_id', Auth::id())
                                 ->orderBy('created_at', 'desc')
                                 ->paginate(5);

        return view('suggestions.index', compact('suggestions'));
    }

    /**
     * Envoie une requête à l’API CORE.ac.uk pour générer des suggestions
     * et crée automatiquement des notifications pour chaque suggestion.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
        ]);

        $subject = $request->input('subject');
        $apiKey = env('CORE_API_KEY');

        // Requête vers l'API CORE
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$apiKey}",
            'Content-Type' => 'application/json'
        ])->get('https://api.core.ac.uk/v3/search/works', [
            'q' => $subject,
            'limit' => 10
        ]);

        if (!$response->successful()) {
            return back()->withErrors(['api' => 'Erreur lors de la requête vers CORE.ac.uk.']);
        }

        $results = $response->json();

        if (!isset($results['results']) || empty($results['results'])) {
            return back()->with('error', 'Aucune suggestion utile n’a pu être récupérée.');
        }

        $items = [];
        foreach ($results['results'] as $result) {
            $items[] = [
                'title'   => $result['title'] ?? 'Titre inconnu',
                'link'    => $result['urls'][0] ?? '#',
                'snippet' => $result['abstract'] ?? 'Aucun résumé disponible.',
            ];
        }

        // Sauvegarde dans la base de données
        $suggestion = Suggestion::create([
            'user_id' => Auth::id(),
            'subject' => $subject,
            'data'    => json_encode(['results' => $items], JSON_UNESCAPED_UNICODE),
        ]);

        // Crée une notification pour chaque suggestion
        foreach ($items as $item) {
            Auth::user()->notify(new NewSuggestionNotification($item));
        }

        return redirect()->route('suggestions.index')
                         ->with('success', 'Suggestions générées et notifications créées avec succès.');
    }

    /**
     * (Optionnel) Marque une suggestion comme lue.
     */
    public function markAsRead(Suggestion $suggestion)
    {
        // Implémentation future
    }





public function visit(Suggestion $suggestion)
{
    // Marquer la suggestion comme visitée
    $suggestion->visited = true;
    $suggestion->save();

    // Rediriger vers le lien principal de la suggestion
    $items = json_decode($suggestion->data, true)['results'] ?? [];
    $firstLink = $items[0]['link'] ?? '#';

    return redirect($firstLink);
}



}
