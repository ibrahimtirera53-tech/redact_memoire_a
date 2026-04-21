<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\User;
use App\Models\MotivationNotification;
use App\Helpers\MotivationHelper;
use App\Notifications\MotivationNotification as MotivationNotif;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule)
    {
        // Scheduler quotidien à 8h du matin
        $schedule->call(function () {
            $etudiants = User::where('role', 'etudiant')->get();

            foreach ($etudiants as $etudiant) {

                // Calcul du streak
                $tachesHier = $etudiant->taches()
                    ->whereDate('updated_at', now()->subDay()->toDateString())
                    ->where('statut', 'terminée')
                    ->count();

                $etudiant->streak = $tachesHier > 0 ? $etudiant->streak + 1 : 0;

                // Badges
                $badges = $etudiant->badges ?? [];
                if ($etudiant->streak == 3 && !in_array('3 jours consécutifs', $badges)) {
                    $badges[] = '3 jours consécutifs';
                }
                if ($etudiant->streak == 7 && !in_array('7 jours consécutifs', $badges)) {
                    $badges[] = '7 jours consécutifs';
                }
                $etudiant->badges = $badges;
                $etudiant->save();

                // Générer message motivant
                $contenu = MotivationHelper::generate($etudiant);

                // Enregistrer en base dans motivation_notifications
                MotivationNotification::create([
                    'user_id' => $etudiant->id,
                    'contenu' => $contenu,
                    'envoyee' => false,
                ]);

                // Envoyer notification multi-canaux (Web Push, email, database)
                $etudiant->notify(new MotivationNotif($contenu));
            }
        })->dailyAt('08:00'); // Heure d’envoi quotidienne
    }

    /**
     * Register the commands for the application.
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
