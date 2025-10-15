<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    public function index() {
        $videos = Video::all();
        return view('admin.videos.index', compact('videos'));
    }

    public function create() {
        return view('admin.videos.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            // max dalam KB (200 MB = 200 * 1024 = 204800 KB)
            'video_file' => 'required|file|mimes:mp4,mov,avi|max:204800'
        ]);

        $path = $request->file('video_file')->store('videos', 'public');

        Video::create([
            'title' => $validated['title'],
            'file_path' => $path
        ]);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video uploaded successfully (max 200MB).');
    }


    public function edit(Video $video)
{
    return view('admin.videos.edit', compact('video'));
}

public function update(Request $request, Video $video)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
    ]);

    $video->update([
        'title' => $validated['title'],
         'is_tutorial' => $request->has('is_tutorial') ? 1 : 0, // checkbox
    ]);

    return redirect()->route('admin.videos.index')
        ->with('success', 'Video updated successfully.');
}

public function destroy(Video $video)
{
    // hapus file fisik juga
    if (\Storage::disk('public')->exists($video->file_path)) {
        \Storage::disk('public')->delete($video->file_path);
    }

    $video->delete();

    return redirect()->route('admin.videos.index')
        ->with('success', 'Video deleted successfully.');
}

}
