<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChapitreTemplate;
use Illuminate\Http\Request;

class ChapitreTemplateController extends Controller
{
    public function index()
    {
        return response()->json(ChapitreTemplate::all());
    }
}
