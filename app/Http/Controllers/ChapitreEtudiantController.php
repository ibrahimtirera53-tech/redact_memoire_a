<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Memoire;
use App\Models\Chapitre;
use Illuminate\Support\Facades\Auth; // ✅ Pour Auth
use Barryvdh\DomPDF\Facade\Pdf;       // ✅ Pour PDF (barryvdh/laravel-dompdf)
use PhpOffice\PhpWord\PhpWord;        // ✅ Pour Word
use PhpOffice\PhpWord\IOFactory;      // ✅ Pour enregistrer Word


class ChapitreEtudiantController extends Controller
{
    public function index()
    {
        $memoire = Auth::user()->memoire;

        if (!$memoire) {
            return redirect()->back()->with('error', 'Aucun mémoire trouvé.');
        }

        $chapitres = $memoire->chapitres()->orderBy('id')->get();
        return view('etudiant.chapitres', compact('memoire', 'chapitres'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'chapitre_id' => 'required|exists:chapitres,id',
            'contenu' => 'required|string',
        ]);

        $chapitre = Chapitre::find($request->chapitre_id);
        if ($chapitre->memoire->user_id !== Auth::id()) {
            abort(403);
        }

        $chapitre->contenu = $request->contenu;
        $chapitre->save();

        return redirect()->back()->with('success', 'Chapitre mis à jour.');
    }

    public function exportPdf()
    {
        $memoire = Auth::user()->memoire;
        $chapitres = $memoire->chapitres()->orderBy('id')->get();

        $pdf = PDF::loadView('exports.memoire_pdf', compact('memoire', 'chapitres'));
        return $pdf->download('memoire.pdf');
    }

    public function exportWord()
    {
        $memoire = Auth::user()->memoire;
        $chapitres = $memoire->chapitres()->orderBy('id')->get();

        $word = new PhpWord();
        $section = $word->addSection();

        $section->addTitle($memoire->titre, 1);

        foreach ($chapitres as $chapitre) {
            $section->addTitle($chapitre->titre, 2);
            $section->addText(strip_tags($chapitre->contenu));
        }

        $file = tempnam(sys_get_temp_dir(), 'word');
        $writer = IOFactory::createWriter($word, 'Word2007');
        $writer->save($file);

        return response()->download($file, 'memoire.docx')->deleteFileAfterSend(true);
    }
}
