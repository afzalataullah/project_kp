<?php

namespace App\Services;

use App\Models\Mission;
use App\Models\MissionUser;
use App\Models\User;
use Carbon\Carbon;

class MissionService
{
    protected $gamificationService;

    public function __construct(GamificationService $gamificationService)
    {
        $this->gamificationService = $gamificationService;
    }

    /**
     * Siswa menyelesaikan misi.
     */
    public function completeMission(User $user, Mission $mission)
    {
        $missionUser = MissionUser::firstOrCreate([
            'user_id' => $user->id,
            'mission_id' => $mission->id
        ]);

        if ($missionUser->status !== 'completed') {
            $missionUser->status = 'completed';
            $missionUser->completed_at = Carbon::now();
            $missionUser->save();

            // Berikan poin
            $this->gamificationService->awardPoints(
                $user, 
                $mission->point_reward, 
                'mission', 
                "Menyelesaikan misi: {$mission->title}"
            );

            return true;
        }

        return false;
    }
}
