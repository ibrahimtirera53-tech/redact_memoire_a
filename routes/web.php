<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\TextController;
use App\Http\Controllers\MethodologieController;
use App\Http\Controllers\Module3Controller;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\CoreApiController;
use App\Http\Controllers\MemoireExportController;
use App\Http\Controllers\RechercheLectureController;
use App\Http\Controllers\ChapitreApercuController;
use App\Http\Controllers\Etudiant\ChapitreEtudiantController;
use App\Http\Controllers\RechercheDocumentaireController;
use App\Http\Controllers\DashboardManagerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FicheController;
use App\Http\Controllers\MemoireController;
use App\Http\Controllers\PushController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\EncadrantController;
use App\Http\Controllers\ChapitreController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\PartageController;
use App\Notifications\TestNotification;
use App\Http\Controllers\ModificationController;
use App\Http\Controllers\RevisionController;
use App\Http\Controllers\ChapitrePartageController;





// Page d'accueil redirige vers login
Route::get('/', fn () => redirect()->route('login'));

// Auth Laravel
Auth::routes();
Route::post('/push/subscribe', [PushController::class, 'subscribe'])->name('push.subscribe');

// ----------------- Routes protégées -----------------
Route::middleware(['auth'])->group(function () {

    // ----------------- Accueil & Profil -----------------
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');

    // ----------------- Users -----------------
    Route::resource('users', UserController::class);
    Route::get('/users/list', fn () => view('users.index'));

    // ----------------- Mémoires -----------------
    Route::resource('memoires', MemoireController::class);

    Route::get('/memoire/create', fn () => view('memoire.create'))->name('memoire.create');

    // ----------------- Rédaction / Module 3 -----------------
    Route::get('/redaction/{memoire?}', [Module3Controller::class, 'index'])->name('redaction.index');
    Route::get('/module3', [Module3Controller::class, 'index'])->name('module3.index');
    Route::post('/redaction', [Module3Controller::class, 'store'])->name('redaction.store');

    // Aperçu des chapitres
    Route::get('/redaction/apercu', [ChapitreApercuController::class, 'index'])->name('chapitres.apercu');

    // ----------------- Chapitres (API) -----------------
    Route::prefix('api')->group(function () {
        Route::get('/memoires/{memoire}/chapitres', [ChapitreController::class, 'index'])->name('chapitres.index');
        Route::post('/memoires/{memoire}/chapitres', [ChapitreController::class, 'store'])->name('chapitres.store');
        Route::put('/chapitres/{id}', [ChapitreController::class, 'update'])->name('chapitres.update');
        Route::delete('/chapitres/{id}', [ChapitreController::class, 'destroy'])->name('chapitres.destroy');
        Route::get('/chapitres/{id}/versions', [ChapitreController::class, 'getVersions'])->name('chapitres.versions');
        Route::post('/chapitres/{chapitre_id}/restore/{version_id}', [ChapitreController::class, 'restoreVersion'])->name('chapitres.restore');

        // FORMULAIRE (interfaces)
        Route::get('/chapitres/{id}/share-form', [PartageController::class, 'showShareForm'])
            ->name('chapitres.shareForm');

        // Envoi via formulaire (web)
        Route::post('/chapitres/{id}/share', [PartageController::class, 'store'])
        ->name('chapitres.share');
        Route::get('/partages', [PartageController::class, 'index']);
        Route::post('/partages', [PartageController::class, 'store']);
        //Route::get('/partages/recus', [PartageController::class, 'received']);

    });

    // ----------------- Export Mémoire -----------------
    Route::get('/export/memoire/{memoire}/pdf', [ExportController::class, 'exportPdf'])->name('memoire.export.pdf');
    Route::get('/export/memoire/{memoire}/word', [ExportController::class, 'exportDOCX'])->name('memoire.export.word');
    Route::get('/memoire/{id}/export/pdf', [ExportController::class, 'exportPDF']);
    Route::get('/memoire/{id}/export/docx', [ExportController::class, 'exportDOCX']);


    // ----------------- Cours / Méthodologie -----------------
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', fn () => view('courses.create'))->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/methodologie', [CourseController::class, 'methodologie'])->name('courses.methodologie');
    Route::get('/courses/recherche', fn () => view('courses.recherche'))->name('courses.recherche');
    Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');
    Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');

    Route::get('/methodologie', [MethodologieController::class, 'index'])->name('methodologie.index');

    // ----------------- Livres -----------------
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{slug}', [BookController::class, 'show'])->name('books.show');

    // ----------------- Quiz -----------------
    Route::prefix('quiz')->group(function () {
        Route::get('/methodologie/start', [QuizController::class, 'start'])->name('quiz.methodologie.start');
        Route::get('/methodologie/serie', [QuizController::class, 'serie'])->name('quiz.methodologie.serie');
        Route::post('/methodologie/valider', [QuizController::class, 'valider'])->name('quiz.methodologie.valider');
        Route::get('/resultat', [QuizController::class, 'resultat'])->name('quiz.resultat');
        Route::get('/methodologie/question/{number}', [QuizController::class, 'showQuestion'])->name('quiz.question');
        Route::post('/methodologie/question/{number}', [QuizController::class, 'storeAnswer'])->name('quiz.answer');
        Route::get('/guide', [QuizController::class, 'showGuideQuiz'])->name('quiz.guide');
        Route::post('/guide', [QuizController::class, 'submitGuideQuiz'])->name('quiz.guide.submit');
    });

    // ----------------- Messagerie -----------------
    Route::resource('messages', MessageController::class)->except(['edit', 'update', 'destroy']);

    // ----------------- Projets -----------------
    Route::resource('projects', ProjectController::class);

    // ----------------- Sujet mémoire -----------------
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/redaction/sujet', [SubjectController::class, 'store'])->name('redaction.sujet.store');

    // ----------------- Suggestions -----------------
    Route::get('/suggestions', [SuggestionController::class, 'index'])->name('suggestions.index');
    Route::post('/suggestions', [SuggestionController::class, 'store'])->name('suggestions.store');
    Route::get('/suggestions/generate', [SuggestionController::class, 'generate'])->name('suggestions.generate');
    Route::post('/suggestions/{suggestion}/read', [SuggestionController::class, 'markAsRead'])->name('suggestions.markAsRead');
    Route::get('/suggestions/visit/{suggestion}', [SuggestionController::class, 'visit'])->name('suggestions.visit');

    // ----------------- Notifications -----------------
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::delete('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clearAll');
    Route::get('/suggestions/{suggestion}/visit', [NotificationController::class, 'visitSuggestion'])->name('suggestions.visit');

    // ----------------- CORE API Lecture -----------------
    Route::get('/core-search', [CoreApiController::class, 'search'])->name('core.search');
    Route::get('/lecture/{moteur}', [RechercheLectureController::class, 'lecture'])->name('lecture.resultats');

    // ----------------- Tableau de bord par rôle -----------------
    Route::middleware('user-access:user')->get('/user/home', [HomeController::class, 'index'])->name('user.home');
    Route::middleware('user-access:admin')->get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home');
    Route::middleware('user-access:manager')->get('/manager/home', [HomeController::class, 'managerHome'])->name('manager.home');

    Route::get('/dashboard/manager', [DashboardManagerController::class, 'index'])->name('dashboard.manager');

    // ----------------- Tableau de bord Encadrant -----------------
    Route::get('/encadrant/home', [EncadrantController::class, 'home'])->name('encadrant.home');

    // ----------------- Fiches -----------------
    Route::get('/fiches/{id}/telecharger', [FicheController::class, 'telecharger'])->name('fiches.telecharger');

    // ----------------- Push Notifications -----------------
    Route::get('/test-notif', function () {
        $user = Auth::user();
        if ($user) {
            $user->notify(new TestNotification());
            return redirect()->route('notifications.index')->with('status', 'Notification de test envoyée ✅');
        }
        return "Aucun utilisateur connecté.";
    });

Route::middleware(['auth'])->group(function () {
    Route::get('/chapitres/{chapitre}/collaborateurs', [PartageController::class, 'collaborateurs']);
    Route::post('/chapitres/{chapitre}/collaborateurs', [PartageController::class, 'ajouter']);
    Route::delete('/collaborateurs/{id}', [PartageController::class, 'supprimer']);
});

// routes/web.php
Route::middleware('auth')->get('/users', [UserController::class, 'index']);


Route::middleware(['auth'])->group(function () {
    Route::get('/chapitres/{chapitre}/permission', [ChapitreController::class, 'permission']);
    Route::post('/chapitres/{chapitre}/collaborateurs', [ChapitreController::class, 'addCollaborateur']);

    Route::get('/chapitres/{chapitre}/collaborateurs', [ChapitreController::class, 'collaborateurs']);

    Route::post('/chapitres/{chapitre}/partager', [ChapitreController::class, 'partagerChapitre']);

});



Route::get('/chapitres/partages', [PartageController::class, 'received'])
    ->middleware('auth');


Route::get('/partages', function () {
    return view('partages.index');
})->middleware('auth');







// Historique complet
Route::get('chapitres/{chapitre}/history', [RevisionController::class, 'history'])
    ->name('chapitres.history');    
    

Route::middleware('auth')->group(function () {

    Route::get('/chapitres/{id}/partager', [ChapitreController::class,'partager'])->name('chapitres.partager');
});





});


Route::middleware('auth')->group(function(){

// PAGE REVISION
Route::get(
'/revision/{chapitre}',
[RevisionController::class,'page']
);

// LISTE DES REVISIONS (API)
Route::get(
'/revision/{chapitre}/list',
[RevisionController::class,'list']
);

// ACCEPTER
Route::post(
'/revision/{id}/accept',
[RevisionController::class,'accept']
);

// REFUSER
Route::post(
'/revision/{id}/reject',
[RevisionController::class,'reject']
);

Route::get('/chapitres/{chapitre}/revisions',
[RevisionController::class,'revisions']);

Route::post(
'/redaction/chapitres/{chapitre}/partager',
[ChapitrePartageController::class,'partager']
);


Route::get('/chapitres/{id}', [ChapitreController::class, 'show']);

//Route::post('/revisions/{revision}/accept', [RevisionController::class, 'accept']);
//Route::post('/revisions/{revision}/reject', [RevisionController::class, 'reject']);


Route::post('/chapitres/{chapitre}/revisions', [RevisionController::class, 'store']);



Route::post('/chapitres/{id}/draft', [RevisionController::class, 'saveDraft']);
Route::post('/revisions/{id}/submit', [RevisionController::class, 'submit']);
Route::post('/revisions/{id}/accept', [RevisionController::class, 'accept']);
Route::post('/revisions/{id}/reject', [RevisionController::class, 'reject']);
});