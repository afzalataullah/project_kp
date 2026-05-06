<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Chapter;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        // View all subjects and their chapters
        $subjects = Subject::with('chapters.subchapters.events.material')->get();
        return view('guru.courses.index', compact('subjects'));
    }

    public function create()
    {
        $subjects = Subject::all();
        return view('guru.courses.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Chapter::create($request->all());

        return redirect()->route('guru.courses.index')->with('success', 'Bab baru berhasil ditambahkan.');
    }

    public function destroy(Chapter $course)
    {
        $course->delete();
        return redirect()->route('guru.courses.index')->with('success', 'Bab berhasil dihapus.');
    }
}
