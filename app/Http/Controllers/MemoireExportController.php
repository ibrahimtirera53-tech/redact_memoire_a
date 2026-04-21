<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memoire;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Facades\Storage;



class MemoireExportController extends Controller
{
    /**
     * Exporter le mémoire en PDF
     */
    public function exportPdf($id)
    {
        $memoire = Memoire::with('chapitres')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $pdf = Pdf::loadView('redaction.memoire', compact('memoire'));
        return $pdf->download('memoire-' . $memoire->id . '.pdf');
    }

    /**
     * Exporter le mémoire en Word (.docx)
     */
    public function exportWord($id)
    {
        $memoire = Memoire::with('chapitres')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addTitle($memoire->titre, 1);

        foreach ($memoire->chapitres as $chapitre) {
            $section->addTitle($chapitre->titre, 2);
            $section->addText(strip_tags($chapitre->contenu));
        }

        $filename = 'memoire-' . $memoire->id . '.docx';
        $tempPath = storage_path($filename);
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempPath);

        return response()->download($tempPath)->deleteFileAfterSend(true);
    }
}
