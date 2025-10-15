<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class TutorialController extends Controller
{
    // Tampilkan video tutorial pertama
    public function start()
    {
        $video = Video::where('is_tutorial', 1)->orderBy('id', 'asc')->first();
        return redirect()->route('tutorials.show', $video->id);
    }

    // Tampilkan video tutorial sesuai id
    public function show($id)
    {
        $video = Video::where('id', $id)->where('is_tutorial', 1)->firstOrFail();

        $nextVideo = Video::where('is_tutorial', 1)
            ->where('id', '>', $id)
            ->orderBy('id', 'asc')
            ->first();

        return view('tutorials.show', compact('video', 'nextVideo'));
    }


    // Setelah selesai 1 video tutorial
    public function next($id)
    {
        $nextVideo = Video::where('is_tutorial', 1)
            ->where('id', '>', $id)
            ->orderBy('id', 'asc')
            ->first();

        if ($nextVideo) {
            return redirect()->route('tutorials.show', $nextVideo->id);
        } else {
            // Kalau sudah habis → update user
            $user = Auth::user();
            $user->tutorial_done = true;
            $user->save();

            return redirect()->route('dashboard')
                ->with('success', 'Tutorial selesai! Anda bisa memulai tes.');
        }
    }
}
