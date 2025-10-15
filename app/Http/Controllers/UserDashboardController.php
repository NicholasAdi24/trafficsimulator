<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\UserAttempt;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // total video
        $totalVideos = Video::count();

        // total video yang sudah pernah dites user
        $videosAttempted = UserAttempt::where('user_id', $user->id)
            ->distinct('video_id')
            ->count('video_id');

        // total skor user
        $totalScore = UserAttempt::where('user_id', $user->id)->sum('total_score');

        // cari video pertama yang belum dites
        $attemptedVideoIds = UserAttempt::where('user_id', $user->id)->pluck('video_id')->toArray();
        $nextVideo = Video::whereNotIn('id', $attemptedVideoIds)
        ->where('is_tutorial', 0) // exclude video tutorial
        ->inRandomOrder()
        ->first();

        $tutorialDone = UserAttempt::where('user_id', $user->id)
        ->whereHas('video', fn($q) => $q->where('is_tutorial', true))
        ->exists();


        return view('user.dashboard', [
            'totalVideos' => $totalVideos,
            'videosAttempted' => $videosAttempted,
            'totalScore' => $totalScore,
            'nextVideo' => $nextVideo,
            'tutorialDone'=>$tutorialDone
        ]);
    }
}
