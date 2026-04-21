<?php

namespace App\Listeners;

use App\Events\SuggestionVisited;
use Carbon\Carbon;

class UpdateUserXPAndStreak
{
    public function handle(SuggestionVisited $event)
    {
        $user = $event->user;

        // Ajouter de l'XP
        $user->xp = ($user->xp ?? 0) + 10;

        // Vérifier streak
        $lastVisit = $user->last_suggestion_at;
        $today = Carbon::today();

        if (!$lastVisit || Carbon::parse($lastVisit)->lt($today)) {
            $user->streak = ($user->streak ?? 0) + 1;
        }

        // Mettre à jour la date du dernier clic
        $user->last_suggestion_at = now();
        $user->save();
    }
}
