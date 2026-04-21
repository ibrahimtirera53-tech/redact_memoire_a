<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Api\AgentRechercheController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RechercheLectureController extends Controller
{
  public function lecture($moteur, Request $request)
{
    $query = $request->query('query');
    $resultats = [];

    try {
        // Appel au contrôleur de recherche
        $rechercheController = new AgentRechercheController();

        // On construit une réponse JSON
        $response = $rechercheController->recherchetext($query, $moteur);

        if ($response) {
            // On décode directement en tableau
            $resultats = json_decode($response->getContent(), true);

            // Log propre : contexte doit être un array
            Log::debug('Résultats agent IA : ', $resultats);
        } else {
            Log::error('Erreur agent IA : réponse vide.');
        }

    } catch (\Exception $e) {
        Log::error('Exception agent IA : ' . $e->getMessage());
    }

    return view('lecture.resultats', compact('query', 'moteur', 'resultats'));
}

}
