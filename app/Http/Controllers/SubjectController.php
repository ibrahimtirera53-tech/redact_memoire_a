<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;
use App\Services\ReadingSuggestionService;

class SubjectController extends Controller
{
    public function create()
    {
        return view('subjects.create');
    }

public function store(Request $request)
{
    $request->validate([
        'sujet' => 'required|string|max:255',
    ]);

    return redirect()->route('suggestions.index', ['sujet' => $request->input('sujet')]);

}



// Dans SubjectController
public function show(Subject $subject, ReadingSuggestionService $suggestionService)
{
    $suggestionService->generateSuggestionsFor($subject); // <- C'est ici que l'erreur part
    return view('subjects.show', compact('subject'));
}




}
