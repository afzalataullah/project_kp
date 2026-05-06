<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Event;
use Illuminate\Http\Request;

class LearningController extends Controller
{
    public function index()
    {
        // For final system demo, get the first Subject and load all its hierarchy
        $subject = Subject::with(['chapters.subchapters.events.material'])->first();
        return view('siswa.learning.map', compact('subject'));
    }

    public function showMaterial(Event $event)
    {
        // Ensure event has material loaded
        $event->load('material.mission');
        
        if (!$event->material) {
            return redirect()->route('siswa.learning.map')->with('error', 'Materi belum tersedia untuk peristiwa ini.');
        }

        return view('siswa.learning.material', compact('event'));
    }
}
