<?php

namespace App\Listeners;

use App\Events\SuggestionVisited;
use Carbon\Carbon;

class UpdateUserActivity
{
    /**
     * Handle the event.
     */
    public function handle(SuggestionVisited $event): void
    {
        $user = $event->user;
        $today = Carbon::today();

        if ($user->last_activity_date && $user->last_activity_date->eq($today->subDay())) {
            $user->streak += 1;
        } elseif (!$user->last_activity_date || $user->last_activity_date->lt($today)) {
            $user->streak = 1;
        }

        $user->xp += 10;
        $user->last_activity_date = $today;
        $user->save();
    }
}
