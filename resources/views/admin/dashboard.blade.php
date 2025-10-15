@extends('layouts.custom')

@section('content')
<div class="container my-4">
    <h2 class="mb-4 fw-bold">📊 Dashboard Admin</h2>

    <div class="row g-4">
        <!-- Jumlah User -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="fw-bold">👥 Jumlah User</h5>
                    <span class="display-6 text-primary">{{ $totalUsers }}</span>
                </div>
            </div>
        </div>

        <!-- Rata-rata Progress -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="fw-bold">📺 Rata-rata Progress</h5>
                    <p class="mb-1">{{ $avgCompleted }}%</p>
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar" 
                            style="width: {{ $avgCompleted }}%" 
                            aria-valuenow="{{ $avgCompleted }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $avgCompleted }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rata-rata Skor -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="fw-bold">🎯 Rata-rata Skor</h5>
                    <span class="display-6 text-success">{{ $avgScore }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
