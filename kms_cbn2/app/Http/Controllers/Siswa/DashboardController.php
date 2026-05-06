<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $user->load(['points', 'badges', 'missions']);

        $totalPoints = $user->points->sum('amount');
        
        // Cek level (simplified: using service or query)
        $currentLevel = \App\Models\Level::where('min_points', '<=', $totalPoints)
                            ->orderBy('min_points', 'desc')->first();

        // Data dummy untuk streak harian (bisa diimplementasi dengan login_logs nanti)
        $dailyStreak = 5; 

        return view('siswa.dashboard', compact('user', 'totalPoints', 'currentLevel', 'dailyStreak'));
    }
}
