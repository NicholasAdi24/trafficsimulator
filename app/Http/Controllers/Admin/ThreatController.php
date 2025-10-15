<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Threat;

class ThreatController extends Controller
{
    public function index(Video $video) {
        return view('admin.threats.index', compact('video'));
    }

    public function store(Request $request, Video $video) {
        $validated = $request->validate([
            'second_mark' => 'required|integer|min:0',
            'max_score' => 'required|integer|min:1',
            'pre_awareness_window' => 'required|integer|min:0',
            'decrement_per_second' => 'required|integer|min:0'
        ]);

        $video->threats()->create($validated);

        return back()->with('success', 'Threat mark added successfully');
    }

    public function destroy(Video $video, Threat $threat)
{
    $threat->delete();

    return back()->with('success', 'Threat deleted successfully');
}

}