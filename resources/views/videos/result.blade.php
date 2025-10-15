@extends('layouts.user')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Card Skor Utama -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body text-center">
                    <h2 class="fw-bold mb-3">🎯 Hasil Percobaan</h2>
                    <h3>
                        <span class="badge bg-success p-3 fs-4">
                            Skor Total: {{ $total_score }}
                        </span>
                    </h3>
                </div>
            </div>

            <!-- Detail Klik -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📊 Detail Klik</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Detik</th>
                                <th>Skor Diperoleh</th>
                                <th>ID Ancaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clicks_summary as $click)
                                <tr>
                                    <td class="fw-semibold">{{ $click['second'] }}</td>
                                    <td>
                                        <span class="badge {{ $click['score'] > 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $click['score'] }}
                                        </span>
                                    </td>
                                    <td>{{ $click['threat_id'] ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        Tidak ada data klik.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tombol kembali -->
            <div class="text-center mt-4 d-flex justify-content-center gap-3">
                <a href="{{ route('user.dashboard') }}" class="btn btn-lg btn-outline-primary">
                    ⬅ Kembali Menu Utama
                </a>
            </div>

            <!-- Tombol Mulai Tes -->
            <div class="text-center mt-4 d-flex justify-content-center gap-3">
                @if($nextVideo)
                    <a href="{{ url('/videos/'.$nextVideo->id) }}" class="btn btn-lg btn-success">
                        🚀 Mulai Tes
                    </a>
                @else
                    <button class="btn btn-lg btn-secondary" disabled>
                        ✅ Semua video sudah dites
                    </button>
                @endif
            </div>
            


        </div>
    </div>
</div>
@endsection
