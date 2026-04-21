<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Streak;

class StreakService
{
    public static function updateStreak($user)
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $streak = $user->streak;

        if (!$streak) {
            return $user->streak()->create([
                'current_streak' => 1,
                'last_active_date' => $today,
                'longest_streak' => 1,
            ]);
        }

        $lastDate = Carbon::parse($streak->last_active_date);

        if ($lastDate->isToday()) {
            return $streak;
        }

        if ($lastDate->isSameDay($yesterday)) {
            $streak->current_streak += 1;
            $streak->last_active_date = $today;

            if ($streak->current_streak > $streak->longest_streak) {
                $streak->longest_streak = $streak->current_streak;
            }

        } else {
            $streak->current_streak = 1;
            $streak->last_active_date = $today;
        }

        $streak->save();
        return $streak;
    }
}
