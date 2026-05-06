<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Subchapter;
use App\Models\Event;
use App\Models\Material;
use App\Models\Mission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContentBuilderController extends Controller
{
    public function create()
    {
        $subjects = Subject::with('chapters')->get();
        return view('guru.builder.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'chapter_id' => 'required|exists:chapters,id',
            'subchapter_title' => 'required|string|max:255',
            'subchapter_desc' => 'nullable|string',
            'event_title' => 'required|string|max:255',
            'event_desc' => 'required|string',
            'event_date' => 'nullable|string|max:255',
            'video_url' => 'required|url',
            'video_title' => 'required|string|max:255',
            'mission_title' => 'required|string|max:255',
            'mission_desc' => 'required|string',
            'mission_points' => 'required|integer|min:10|max:1000'
        ]);

        DB::beginTransaction();

        try {
            // 1. Create Subchapter
            $subchapter = Subchapter::create([
                'chapter_id' => $request->chapter_id,
                'title' => $request->subchapter_title,
                'description' => $request->subchapter_desc
            ]);

            // 2. Create Event
            $event = Event::create([
                'subchapter_id' => $subchapter->id,
                'title' => $request->event_title,
                'description' => $request->event_desc,
                'date_marker' => $request->event_date
            ]);

            // 3. Create Material (Video)
            $material = Material::create([
                'event_id' => $event->id,
                'title' => $request->video_title,
                'video_url' => $request->video_url,
                'type' => 'video'
            ]);

            // 4. Create Mission
            Mission::create([
                'material_id' => $material->id,
                'title' => $request->mission_title,
                'description' => $request->mission_desc,
                'point_reward' => $request->mission_points
            ]);

            DB::commit();

            return redirect()->route('guru.courses.index')->with('success', 'Konten video dan misi berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menyimpan konten: ' . $e->getMessage())->withInput();
        }
    }
}
