<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckLaravelIntegrity extends Command
{
    protected $signature = 'check:integrity';
    protected $description = 'Vérifie l’intégrité des fichiers essentiels de Laravel';

    public function handle()
    {
        $fichiersCritiques = [
            'artisan',
            'routes/web.php',
            'app/Http/Kernel.php',
            'app/Http/Controllers/Controller.php',
            'app/Providers/AppServiceProvider.php',
            'config/app.php',
            'bootstrap/app.php',
            'public/index.php',
        ];

        $this->info('🔍 Vérification des fichiers critiques Laravel...');

        $manquants = [];

        foreach ($fichiersCritiques as $fichier) {
            if (!file_exists(base_path($fichier))) {
                $manquants[] = $fichier;
            }
        }

        if (count($manquants)) {
            $this->error('❌ Fichiers manquants :');
            foreach ($manquants as $f) {
                $this->line(" - $f");
            }
            return 1;
        } else {
            $this->info('✅ Tous les fichiers essentiels sont présents.');
            return 0;
        }
    }
}
