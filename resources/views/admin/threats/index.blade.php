@extends('layouts.custom')
@section('content')
<div class="container">
    <div class="mb-4">
        <h2 class="fw-bold">⚡ Mark Threats for: <span class="text-primary">{{ $video->title }}</span></h2>
    </div>

    <!-- Video Player -->
    <div class="card-body d-flex justify-content-center flex-column align-items-center">
        <video id="videoPlayer" class="w-100 mb-3"
               style="max-width:900px; border-radius:12px;" 
               controls preload="metadata">
            <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
        </video>

        <!-- Custom Progress Bar -->
        <div id="videoTimeline" class="position-relative w-100" 
             style="max-width:900px; height:12px; background:#e0e0e0; border-radius:6px; cursor:pointer;">
            <div id="progressBar" style="height:100%; width:0; background:#007bff; border-radius:6px;"></div>

            <!-- Marker dari database -->
            @foreach($video->threats as $threat)
            <div class="marker" 
                style="position:absolute; top:50%; transform:translate(-50%, -50%);
                       width:10px; height:10px; border-radius:50%; background:red; cursor:pointer; z-index:10;"
                data-time="{{ $threat->second_mark }}">
            </div>
            @endforeach
        </div>
    </div>
    <p class="mt-2 text-muted text-center">
        <small>Click on the video to auto-fill the current second and preview a marker.</small>
    </p>

    <!-- Form Add Threat -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white fw-semibold">
            ➕ Add New Threat
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.threats.store', $video) }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Mark Time (sec)</label>
                        <input type="number" name="second_mark" id="secondMark" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Max Score</label>
                        <input type="number" name="max_score" value="5" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Pre Awareness Window</label>
                        <input type="number" name="pre_awareness_window" value="5" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Decrement/sec</label>
                        <input type="number" name="decrement_per_second" value="1" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">✔ Save Threat</button>
            </form>
        </div>
    </div>

    <!-- List of Threats -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white fw-semibold">
            📋 Existing Threats
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Marked Time</th>
                        <th>Max Score</th>
                        <th>Pre Awareness Window</th>
                        <th>Decrement/sec</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($video->threats as $index => $threat)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $threat->second_mark }}s</td>
                            <td>{{ $threat->max_score }}</td>
                            <td>{{ $threat->pre_awareness_window }}s</td>
                            <td>{{ $threat->decrement_per_second }}</td>
                            <td>
                                <form action="{{ route('admin.threats.destroy', [$video->id, $threat->id]) }}" method="POST" onsubmit="return confirm('Yakin hapus threat ini?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No threats marked yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Auto-fill + Timeline Progress + Marker -->
<script>
    const video = document.getElementById("videoPlayer");
    const secondMarkInput = document.getElementById("secondMark");
    const progressBar = document.getElementById("progressBar");
    const timeline = document.getElementById("videoTimeline");
    const markers = document.querySelectorAll(".marker");

    // Update progress bar ketika video berjalan
    video.addEventListener("timeupdate", () => {
        let percent = (video.currentTime / video.duration) * 100;
        progressBar.style.width = percent + "%";
    });

    // Klik timeline → loncat ke waktu tertentu
    timeline.addEventListener("click", (e) => {
        const rect = timeline.getBoundingClientRect();
        const posX = e.clientX - rect.left;
        const percent = posX / rect.width;
        video.currentTime = percent * video.duration;
    });

    // Posisi markers setelah metadata video dimuat
    video.addEventListener("loadedmetadata", () => {
        markers.forEach(marker => {
            const time = parseFloat(marker.getAttribute("data-time"));
            const percent = (time / video.duration) * 100;
            marker.style.left = percent + "%";

            marker.title = `Threat at ${time}s`;

            // Klik marker → loncat ke waktu threat
            marker.addEventListener("click", (e) => {
                e.stopPropagation();
                video.currentTime = time;
            });
        });
    });

    // Klik video → isi input + buat marker preview
    video.addEventListener("click", () => {
        const time = Math.floor(video.currentTime);
        if (secondMarkInput) secondMarkInput.value = time;

        // Preview marker sementara
        const newMarker = document.createElement("div");
        newMarker.className = "marker";
        newMarker.style.position = "absolute";
        newMarker.style.top = "50%";
        newMarker.style.transform = "translate(-50%, -50%)";
        newMarker.style.width = "10px";
        newMarker.style.height = "10px";
        newMarker.style.borderRadius = "50%";
        newMarker.style.background = "red";
        newMarker.style.cursor = "pointer";
        newMarker.style.zIndex = "10";

        const percent = (time / video.duration) * 100;
        newMarker.style.left = percent + "%";
        newMarker.title = `New threat at ${time}s`;

        newMarker.addEventListener("click", (e) => {
            e.stopPropagation();
            video.currentTime = time;
        });

        timeline.appendChild(newMarker);
    });
</script>
@endsection
