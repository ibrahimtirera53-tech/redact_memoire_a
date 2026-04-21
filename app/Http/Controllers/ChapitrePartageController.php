<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChapitrePartageController extends Controller
{
    public function partager(Request $request,$chapitreId)
    {

        return response()->json([
            'message'=>'Partage OK'
        ]);

    }
}