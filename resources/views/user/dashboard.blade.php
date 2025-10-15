@extends('layouts.user')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Progress -->
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <h4 class="fw-bold">📺 Progress Belajar</h4>
                    <p class="fs-5 mb-0">
                        Anda sudah menyelesaikan 
                        <span class="fw-bold text-success">{{ $videosAttempted }}</span>
                        dari 
                        <span class="fw-bold">{{ $totalVideos }}</span> video
                    </p>
                </div>
            </div>

            <!-- Total Skor -->
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <h4 class="fw-bold">🎯 Total Skor</h4>
                    <span class="badge bg-primary p-3 fs-4">
                        {{ $totalScore }}
                    </span>
                </div>
            </div>

        <!-- Tombol Tutorial -->
        <div class="text-center mt-4">
            @if (!Auth::user()->tutorial_done)
                <div class="alert alert-warning">
                    Anda belum melakukan tutorial untuk simulasi ini.
                    <a href="{{ route('tutorials.start') }}" class="btn btn-primary btn-sm ms-2">Mulai Tutorial</a>

                </div>
            @endif
        </div>


            

            <!-- Tombol Mulai Tes -->
            <div class="text-center mt-4">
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
