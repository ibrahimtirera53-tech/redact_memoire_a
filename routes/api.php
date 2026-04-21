<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChapitreController;
use App\Http\Controllers\ChapitreVersionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Api\CollaborateurController;
use App\Http\Controllers\PartageController;
use App\Http\Controllers\ModificationController;

// PUBLIC
Route::post('/agent/recherche', [\App\Http\Controllers\api\AgentRechercheController::class,'rechercher']);
Route::get('/memoires/{memoire}/chapitres', [ChapitreController::class, 'index']);
Route::get('/chapitres/{id}/versions', [ChapitreController::class, 'getVersions']);




// AUTHENTICATED (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Chapitres
    Route::post('/memoires/{memoire}/chapitres', [ChapitreController::class, 'store']);
        
    Route::get('/chapitres/{id}', [ChapitreController::class, 'show']);

    //Route::get('/chapitres/{chapitre}', [ChapitreController::class, 'show']);
    Route::put('/chapitres/{id}', [ChapitreController::class, 'update']);
    Route::delete('/chapitres/{id}', [ChapitreController::class, 'destroy']);
    Route::post('/chapitres/{chapitre_id}/restore/{version_id}', [ChapitreController::class, 'restoreVersion']);

    // Versions/Comments
    Route::post('/chapitres/{chapitre}/versions', [ChapitreVersionController::class, 'store']);
    Route::get('/chapitres/{chapitre}/versions', [ChapitreVersionController::class, 'index']);

    // Partage d’un chapitre
    Route::post('/chapitres/{chapitre}/share', [PartageController::class, 'store']);

    // Liste des partages envoyés
    Route::get('/partages/sent', [PartageController::class, 'index']);
    
    // Accepter / Rejeter un partage
    Route::patch('/partages/{id}/accept', [PartageController::class, 'accept']);
    Route::patch('/partages/{id}/reject', [PartageController::class, 'reject']);

    Route::put('/collaborateurs/{id}', [PartageController::class, 'update']);
    Route::delete('/collaborateurs/{id}', [PartageController::class, 'destroy']);


    Route::get('/chapitres/{memoire_id}', [ChapitreController::class, 'index']);



});


;
