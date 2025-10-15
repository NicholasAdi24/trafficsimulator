<?php

namespace App\Exports;

use App\Models\User;
use App\Models\Video;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    protected $videos;

    public function __construct()
    {
        // Ambil semua video kecuali tutorial
        $this->videos = Video::where('is_tutorial', 0)->orderBy('id')->get();
    }

    public function collection()
    {
        $users = User::where('role', 'user')->with('attempts')->get();

        return $users->map(function ($user) {
            $row = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'usia' => $user->usia,
                'jenis_kelamin' => $user->jenis_kelamin,
                'pengalaman_mengemudi' => $user->pengalaman_mengemudi,
                'jumlah_kecelakaan' => $user->jumlah_kecelakaan,
                'completed_videos' => $user->attempts()->distinct('video_id')->count('video_id'),
                'total_score' => $user->attempts()->sum('total_score'),
            ];

            // Tambahkan skor per video (dinamis, kecuali tutorial)
            foreach ($this->videos as $video) {
                $score = $user->attempts
                    ->where('video_id', $video->id)
                    ->sum('total_score'); // bisa diganti ->last() / ->avg() sesuai kebutuhan
                $row[$video->title] = $score > 0 ? $score : null;
            }

            return $row;
        });
    }

    public function headings(): array
    {
        $headings = [
            'ID',
            'Name',
            'Email',
            'Usia',
            'Jenis Kelamin',
            'Pengalaman Mengemudi',
            'Jumlah Kecelakaan',
            'Completed Videos',
            'Total Score',
        ];

        // Tambahkan hanya video non-tutorial
        foreach ($this->videos as $video) {
            $headings[] = $video->title;
        }

        return $headings;
    }
}
