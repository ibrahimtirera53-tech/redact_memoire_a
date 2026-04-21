<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    // Affiche tous les cours (page d’accueil des cours)
    public function index()
    {
        $courses = Course::latest()->get();
        return view('courses.index', ['courses' => $courses]);
    }

    // Ajoute un nouveau cours
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required|in:pdf,video',
            'file' => 'nullable|file|mimes:pdf,mp4|max:20000',
        ]);

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('courses', 'public');
        }

        Course::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'type' => $request->type,
            'file_path' => $path,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('courses.index')->with('success', 'Cours ajouté avec succès.');
    }

    // Affiche la page de lecture de méthodologie
    public function methodologie()
    {
        $courses = Course::latest()->get();
        return view('courses.methodologie', ['courses' => $courses]);
    }

    // Affiche un cours individuel
    public function show($slug)
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        return view('courses.show', ['course' => $course]);
    }

    // Supprime un cours
    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        if ($course->file_path) {
            Storage::disk('public')->delete($course->file_path);
        }

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Cours supprimé avec succès.');
    }

}
