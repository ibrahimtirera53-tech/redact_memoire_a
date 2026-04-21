<?php

namespace App\Helpers;

use Carbon\Carbon;

class MotivationHelper
{
    /**
     * Génère un message motivant pour un étudiant.
     *
     * @param  \App\Models\User  $etudiant
     * @return string
     */
    public static function generate($etudiant)
    {
        $joursRestants = Carbon::parse($etudiant->date_soutenance)->diffInDays(now());
        $tachesRestantes = $etudiant->taches()->where('statut', '!=', 'terminée')->count();

        $message = "";

        // Urgence soutenance
        if ($joursRestants <= 7) {
            $message .= "⏰ Plus que $joursRestants jours avant ta soutenance ! ";
        }

        // Avancement des tâches
        if ($tachesRestantes > 0) {
            $message .= "Tu as $tachesRestantes tâches à terminer. ";
        } else {
            $message .= "🎉 Bravo, toutes tes tâches sont terminées ! ";
        }

        // Motivation générale
        if ($tachesRestantes > 5) {
            $message .= "💪 Focus sur les tâches prioritaires. ";
        } else {
            $message .= "✨ Petit progrès chaque jour mène à de grands résultats ! ";
        }

        // Badges selon streak
        $badges = $etudiant->badges ?? [];
        if ($etudiant->streak >= 3 && !in_array('3 jours consécutifs', $badges)) {
            $message .= "🏅 Badge : 3 jours consécutifs ! ";
        }
        if ($etudiant->streak >= 7 && !in_array('7 jours consécutifs', $badges)) {
            $message .= "🏆 Badge : 7 jours consécutifs ! ";
        }

        // Tâches urgentes (les 3 prochaines)
        $tachesUrgentes = $etudiant->taches()
            ->where('statut', '!=', 'terminée')
            ->orderBy('date_limite', 'asc')
            ->take(3)
            ->pluck('titre')
            ->toArray();

        if (count($tachesUrgentes) > 0) {
            $message .= "🔥 Tâches urgentes : " . implode(', ', $tachesUrgentes) . ".";
        }

        return $message;
    }
}
