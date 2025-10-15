<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\UserAttempt;
use App\Exports\UsersExport;

class AdminUserController extends Controller
{
    /**
     * Tampilkan daftar semua user (khusus role user).
     */
    public function index()
    {
        $users = User::where('role', 'user')
            ->with('attempts') // pastikan relasi dibuat di model User
            ->get();

        // hitung tambahan data (video selesai + total skor)
        $users = $users->map(function ($user) {
            $completedVideos = $user->attempts()->distinct('video_id')->count('video_id');
            $totalScore = $user->attempts()->sum('total_score');

            $user->completed_videos = $completedVideos;
            $user->total_score = $totalScore;
            return $user;
        });

        return view('admin.users.index', compact('users'));
    }
    /**
     * Tampilkan detail user berdasarkan ID.
     */
    public function show($id)
    {
        $user = User::where('role', 'user')->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Edit data user (misalnya ubah nama/email).
     */
    public function edit($id)
    {
        $user = User::where('role', 'user')->findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update data user setelah edit.
     */
    public function update(Request $request, $id)
    {
        $user = User::where('role', 'user')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$id}",
        ]);

        $user->update($request->only(['name', 'email']));

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Hapus user.
     */
    public function destroy($id)
    {
        $user = User::where('role', 'user')->findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }

        public function export()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }
}
