<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Modification;
use App\Models\ChapitreRevision;

class MigrateModificationsToRevisions extends Command
{
    protected $signature = 'migrate:modifications';

    protected $description = 'Migrer les modifications vers chapitre_revisions';

    public function handle()
    {

        $mods = Modification::all();

        foreach ($mods as $mod) {

            ChapitreRevision::create([

                'chapitre_id' => $mod->chapitre_id,

                'user_id' => $mod->user_id,

                'contenu' => $mod->contenu,

                'commentaire' => 'Migration ancienne modification',

                'status' => $mod->status ?? 'pending',

                'created_at' => $mod->created_at,

                'updated_at' => $mod->updated_at

            ]);

        }

        $this->info("Migration terminée !");

    }
}
