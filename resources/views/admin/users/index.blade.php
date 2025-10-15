@extends('layouts.custom')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar User</h2>

    <div class="mb-3">
        <a href="{{ route('admin.users.export') }}" class="btn btn-success">Export to Excel</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Usia</th>
                <th>Email</th>
                <th>Jenis Kelamin</th>
                <th>Pengalaman Mengemudi</th>
                <th>Jumlah Kecelakaan</th>
                <th>Video Diselesaikan</th>
                <th>Total Skor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->usia }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->jenis_kelamin }}</td>
                <td>{{ $user->pengalaman_mengemudi }}</td>
                <td>{{ $user->jumlah_kecelakaan }}</td>
                <td>{{ $user->completed_videos }}</td>
                <td>{{ $user->total_score }}</td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
