<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Suggestion;

class CoreApiController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q') ?? 'intelligence artificielle';
        $apiKey = env('CORE_API_KEY');

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Accept' => 'application/json'
            ])->get("https://api.core.ac.uk/v3/search/works", [
                'q' => $query,
                'limit' => 10
            ]);

            if ($response->successful()) {
                $results = $response->json();

                // Sauvegarder dans la base
                Suggestion::create([
                    'user_id' => Auth::id(),
                    'subject' => $query,
                    'data' => json_encode($results, JSON_UNESCAPED_UNICODE),
                ]);

                return view('suggestions.index', [
                    'suggestions' => Suggestion::where('user_id', Auth::id())
                        ->latest()->paginate(5)
                ])->with('success', 'Suggestions obtenues avec succès.');
            } else {
                return back()->with('error', 'Erreur API CORE : ' . $response->status());
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur de connexion à l\'API CORE : ' . $e->getMessage());
        }
    }
}
