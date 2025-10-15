<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserAttempt;
use App\Models\Video;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // jumlah user dengan role "user"
        $totalUsers = User::where('role', 'user')->count();

        // total video
        $totalVideos = Video::count();

        // rata-rata video yang sudah dites user
        $avgCompleted = 0;
        if ($totalUsers > 0 && $totalVideos > 0) {
            $avgCompleted = User::where('role', 'user')->get()->map(function ($user) use ($totalVideos) {
                $completed = UserAttempt::where('user_id', $user->id)
                    ->distinct('video_id')
                    ->count('video_id');
                return $completed / $totalVideos * 100; // persen progress
            })->avg();
        }

        // rata-rata skor user
        $avgScore = 0;
        if ($totalUsers > 0) {
            $avgScore = User::where('role', 'user')->get()->map(function ($user) {
                return UserAttempt::where('user_id', $user->id)->sum('total_score');
            })->avg();
        }

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'avgCompleted' => round($avgCompleted, 2),
            'avgScore' => round($avgScore, 2),
        ]);
    }
}
