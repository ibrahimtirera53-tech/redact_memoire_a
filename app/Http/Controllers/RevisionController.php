<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Revision;
use App\Models\Chapitre;
use App\Models\ChapitreVersion;
use SebastianBergmann\Diff\Differ;
use SebastianBergmann\Diff\Parser;


class RevisionController extends Controller
{

    public function revisions($chapitreId)
    {
        $chapitre = Chapitre::findOrFail($chapitreId);

        $revisions = Revision::with('user')
        ->where('chapitre_id',$chapitreId)
        ->where('status','pending')
        ->orderBy('created_at','desc')
        ->get();

        return response()->json([
        'revisions'=>$revisions,
        'contenu'=>$chapitre->contenu
        ]);
    }

    public function page($chapitreId)
    {
        $chapitre = Chapitre::findOrFail($chapitreId);

        return view('revision.index', compact('chapitre'));
    }

    public function list($chapitreId)
    {

    $chapitre = Chapitre::findOrFail($chapitreId);

    $revisions = Revision::with('user')
    ->where('chapitre_id',$chapitreId)
    ->where('status','pending')
    ->latest()
    ->get();

    return response()->json([
    'revisions'=>$revisions,
    'contenu'=>$chapitre->contenu
    ]);

    }


    public function history($chapitreId)
    {
        $versions = ChapitreVersion::with('user')
            ->where('chapitre_id',$chapitreId)
            ->latest()
            ->get();

        return view('chapitres.history',compact('versions'));
    }    


public function store(Request $request, $chapitreId)
{
    $chapitre = Chapitre::findOrFail($chapitreId);

    $revision = Revision::create([
        'chapitre_id' => $chapitreId,
        'user_id' => auth()->id(),
        'old' => $request->old,
        'new' => $request->new,
        'start' => $request->start,
        'end' => $request->end,
        'status' => 'pending'
    ]);

    return response()->json($revision);
}





public function saveDraft(Request $request, $chapitreId)
{
    $revision = Revision::updateOrCreate(
        [
            'chapitre_id' => $chapitreId,
            'user_id' => auth()->id(),
            'status' => 'draft'
        ],
        [
            'contenu' => $request->contenu
        ]
    );

    return response()->json($revision);
}

public function submit($id)
{
    $revision = Revision::findOrFail($id);

    $revision->update([
        'status' => 'submitted'
    ]);

    return response()->json(['success' => true]);
}


public function accept($id)
{
    $revision = Revision::findOrFail($id);

    $revision->chapitre->update([
        'contenu' => $revision->contenu
    ]);

    $revision->update([
        'status' => 'accepted'
    ]);

    return response()->json(['success' => true]);
}


public function reject($id)
{
    $revision = Revision::findOrFail($id);

    $revision->update([
        'status' => 'rejected'
    ]);

    return response()->json(['success' => true]);
}


}