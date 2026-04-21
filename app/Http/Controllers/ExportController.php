<?php

namespace App\Http\Controllers;

use App\Models\Memoire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    /**
     * 🔹 Export du mémoire complet en PDF
     */
    public function exportPDF($id)
    {
        $memoire = Memoire::with('chapitres')->findOrFail($id);

        if ($memoire->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        $data = [
            'titre' => $memoire->titre,
            'chapitres' => $memoire->chapitres
        ];

        $pdf = Pdf::loadView('exports.memoire_pdf', $data)
            ->setPaper('A4', 'portrait');

        return $pdf->download("{$memoire->titre}.pdf");
    }

    /**
     * 🔹 Export du mémoire complet en Word (.docx)
     */
    public function exportDOCX($id)
    {
        $memoire = Memoire::with('chapitres')->findOrFail($id);

        if ($memoire->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        $phpWord = new PhpWord();

        // Style du document
        $section = $phpWord->addSection();
        $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 20]);
        $phpWord->addTitleStyle(2, ['bold' => true, 'size' => 16]);
        $phpWord->addParagraphStyle('content', ['spaceAfter' => 200, 'alignment' => 'both']);

        // Titre principal
        $section->addTitle($memoire->titre, 1);
        $section->addTextBreak(1);

        foreach ($memoire->chapitres as $chapitre) {
            $section->addTitle($chapitre->titre, 2);
            $cleaned = strip_tags($chapitre->contenu, '<b><i><u><strong><em>');
            $section->addText(html_entity_decode($cleaned), [], 'content');
            $section->addTextBreak(1);
        }

        $fileName = $memoire->titre . '.docx';
        $filePath = storage_path('app/public/' . $fileName);

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filePath);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
