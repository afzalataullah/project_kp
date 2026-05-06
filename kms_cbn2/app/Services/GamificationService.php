<?php

namespace App\Services;

use App\Models\Point;
use App\Models\Level;
use App\Models\Badge;
use App\Models\UserBadge;
use App\Models\ActivityLog;
use App\Models\User;

class GamificationService
{
    /**
     * Berikan poin kepada user.
     */
    public function awardPoints(User $user, int $amount, string $source, string $description = '')
    {
        Point::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'source' => $source,
            'description' => $description
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'earned_points',
            'description' => "Mendapatkan $amount poin dari $source. $description"
        ]);

        $this->checkAndUpdateLevel($user);
        $this->checkBadges($user);
    }

    /**
     * Hitung total poin dan update level jika memenuhi syarat.
     */
    public function checkAndUpdateLevel(User $user)
    {
        $totalPoints = Point::where('user_id', $user->id)->sum('amount');
        
        // Cari level berdasarkan poin, urutkan dari yang paling tinggi min_points-nya
        $newLevel = Level::where('min_points', '<=', $totalPoints)
            ->orderBy('min_points', 'desc')
            ->first();

        // Dalam implementasi nyata, kita bisa menyimpan level_id di tabel users
        // Untuk saat ini, kita bisa mengambil level via relasi atau helper
        return $newLevel;
    }

    /**
     * Cek apakah user berhak mendapatkan badge baru.
     */
    public function checkBadges(User $user)
    {
        $totalPoints = Point::where('user_id', $user->id)->sum('amount');
        
        $badges = Badge::all();

        foreach ($badges as $badge) {
            $hasBadge = UserBadge::where('user_id', $user->id)
                ->where('badge_id', $badge->id)
                ->exists();

            if (!$hasBadge) {
                if ($badge->requirement_type === 'points' && $totalPoints >= $badge->requirement_value) {
                    UserBadge::create([
                        'user_id' => $user->id,
                        'badge_id' => $badge->id
                    ]);

                    ActivityLog::create([
                        'user_id' => $user->id,
                        'action' => 'earned_badge',
                        'description' => "Mendapatkan lencana: {$badge->name}"
                    ]);
                }
            }
        }
    }
}
