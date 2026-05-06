<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index()
    {
        // Get students with their total points
        $students = User::where('role', 'siswa')
            ->withSum('points as total_points', 'amount')
            ->orderByDesc('total_points')
            ->take(20)
            ->get();

        return view('siswa.leaderboard', compact('students'));
    }
}
