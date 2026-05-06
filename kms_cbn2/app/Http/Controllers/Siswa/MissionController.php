<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\Reflection;
use App\Services\GamificationService;
use App\Services\MissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MissionController extends Controller
{
    protected $gamificationService;
    protected $missionService;

    public function __construct(GamificationService $gamificationService, MissionService $missionService)
    {
        $this->gamificationService = $gamificationService;
        $this->missionService = $missionService;
    }

    public function show(Mission $mission)
    {
        $user = Auth::user();
        
        // Check if already completed
        $isCompleted = $user->missions()->where('mission_id', $mission->id)->where('status', 'completed')->exists();
        
        return view('siswa.mission.show', compact('mission', 'isCompleted'));
    }

    public function submit(Request $request, Mission $mission)
    {
        $request->validate([
            'content' => 'required|string|min:10'
        ]);

        $user = Auth::user();

        // Check if already submitted
        $isCompleted = $user->missions()->where('mission_id', $mission->id)->where('status', 'completed')->exists();
        if ($isCompleted) {
            return redirect()->back()->with('error', 'Misi ini sudah kamu selesaikan.');
        }

        // Save Reflection
        Reflection::create([
            'user_id' => $user->id,
            'mission_id' => $mission->id,
            'content' => $request->content,
            'teacher_feedback' => null
        ]);

        // Complete Mission
        $this->missionService->completeMission($user->id, $mission->id);

        // Award Points based on mission
        // Here we give points immediately as per assumption
        $this->gamificationService->awardPoints($user, $mission->point_reward, 'Menyelesaikan Misi: ' . $mission->title);

        return redirect()->route('siswa.learning.map')->with('success', "Hebat! Kamu berhasil menyelesaikan misi dan mendapatkan {$mission->point_reward} XP!");
    }
}
