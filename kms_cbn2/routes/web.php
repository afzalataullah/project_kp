<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirect default dashboard route based on role
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') return redirect()->route('admin.dashboard');
    if ($role === 'guru') return redirect()->route('guru.dashboard');
    return redirect()->route('siswa.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('subjects', \App\Http\Controllers\Admin\SubjectController::class);
});

// Guru Routes
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Guru\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('courses', \App\Http\Controllers\Guru\CourseController::class);
    Route::resource('missions', \App\Http\Controllers\Guru\MissionController::class);
});

// Siswa Routes
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Siswa\DashboardController::class, 'index'])->name('dashboard');
    
    // Learning Flow
    Route::get('/map', [\App\Http\Controllers\Siswa\LearningController::class, 'index'])->name('learning.map');
    Route::get('/material/{event}', [\App\Http\Controllers\Siswa\LearningController::class, 'showMaterial'])->name('learning.material');
    
    // Missions & Reflections
    Route::get('/mission/{mission}', [\App\Http\Controllers\Siswa\MissionController::class, 'show'])->name('mission.show');
    Route::post('/mission/{mission}/submit', [\App\Http\Controllers\Siswa\MissionController::class, 'submit'])->name('mission.submit');
    
    // Leaderboard
    Route::get('/leaderboard', [\App\Http\Controllers\Siswa\LeaderboardController::class, 'index'])->name('leaderboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
