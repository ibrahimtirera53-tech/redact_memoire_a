<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Project;
use App\Notifications\NotificationProjet;
use Carbon\Carbon;

class EnvoyerRappelProjet extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:envoyer-rappel-projet';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoie des rappels automatiques aux étudiants sur leurs projets en cours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $aujourdhui = Carbon::now();
        $projets = Project::whereDate('date_fin', '>=', $aujourdhui)->get();

        foreach ($projets as $projet) {
            $joursRestants = $aujourdhui->diffInDays(Carbon::parse($projet->date_fin), false);

            if (in_array($joursRestants, [30, 15, 7, 3, 1])) {
                $projet->user->notify(new NotificationProjet($projet, $joursRestants));
                $this->info("Notification envoyée pour le projet '{$projet->titre}' à l'utilisateur ID {$projet->user_id}");
            }
        }
    }
}
