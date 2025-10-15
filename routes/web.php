<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\UserAttempt;

use App\Http\Controllers\VideoController;
use App\Http\Controllers\AttemptController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\Admin\ThreatController as AdminThreatController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;

use App\Http\Controllers\TutorialController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
    Route::get('/videos/{id}', [VideoController::class, 'show'])->name('videos.show');
    Route::post('/attempts', [AttemptController::class, 'store'])->name('attempts.store');
    Route::get('/videos/{id}/result', function($id) {
    return view('videos.result');
})->name('videos.result');


Route::get('/attempts/{attempt}', function($attemptId) {
    $attempt = UserAttempt::with('clicks')->findOrFail($attemptId);
    $clicksSummary = json_decode($attempt->clicks_summary, true);

    // cari video random yang belum pernah dicoba user
    $attemptedVideoIds = UserAttempt::where('user_id', $attempt->user_id)->pluck('video_id')->toArray();
    $nextVideo = \App\Models\Video::whereNotIn('id', $attemptedVideoIds)
        ->where('is_tutorial', 0) // exclude video tutorial
        ->inRandomOrder()
        ->first();

    return view('videos.result', [
        'total_score' => $attempt->total_score,
        'clicks_summary' => $clicksSummary,
        'nextVideo' => $nextVideo, // <-- tambahan
    ]);
})->name('attempts.result');



Route::get('/tutorial/start', [TutorialController::class, 'start'])->name('tutorials.start');
Route::get('/tutorial/{id}', [TutorialController::class, 'show'])->name('tutorials.show');
Route::post('/tutorial/{id}/next', [TutorialController::class, 'next'])->name('tutorials.next');

});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function() {
    // Videos
    Route::get('/videos', [AdminVideoController::class, 'index'])->name('admin.videos.index');
    Route::get('/videos/create', [AdminVideoController::class, 'create'])->name('admin.videos.create');
    Route::post('/videos', [AdminVideoController::class, 'store'])->name('admin.videos.store');

    // Tambahan untuk edit, update, delete
    Route::get('/videos/{video}/edit', [AdminVideoController::class, 'edit'])->name('admin.videos.edit');
    Route::put('/videos/{video}', [AdminVideoController::class, 'update'])->name('admin.videos.update');
    Route::delete('/videos/{video}', [AdminVideoController::class, 'destroy'])->name('admin.videos.destroy');

    // Threats
    Route::get('/videos/{video}/threats', [AdminThreatController::class, 'index'])->name('admin.threats.index');
    Route::post('/videos/{video}/threats', [AdminThreatController::class, 'store'])->name('admin.threats.store');
    Route::delete('/videos/{video}/threats/{threat}', [AdminThreatController::class, 'destroy'])->name('admin.threats.destroy');

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/export', [AdminUserController::class, 'export'])->name('admin.users.export');
});



require __DIR__.'/auth.php';
