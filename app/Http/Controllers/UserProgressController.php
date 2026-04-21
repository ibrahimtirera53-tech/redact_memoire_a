<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserProgressController extends Controller
{
    public function show($id)
    {
        $user = User::findOrFail($id);

        $modules = ['introduction', 'recherche', 'redaction', 'quiz', 'messagerie'];

        // Pluck renvoie [module => progress]
        $progress = $user->moduleProgress()
            ->whereIn('module', $modules)
            ->pluck('progress', 'module');

        return view('progress.show', compact('user', 'progress', 'modules'));
    }
}
