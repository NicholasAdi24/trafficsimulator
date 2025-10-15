@extends('layouts.user')
@section('content')
<div class="container text-center">

    <!-- Judul -->
    <h2 class="fw-bold mb-4 text-primary">{{ $video->title }}</h2>

<!-- Wrapper Video -->
<div class="d-flex justify-content-center align-items-stretch mb-3" style="max-width:1200px; margin:auto; gap:20px;">

    <!-- Video -->
    <div style="flex:1; max-width:1000px;">
        <video id="videoPlayer" class="w-100 shadow" style="border-radius:12px;" preload="metadata" controls>
            <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
        </video>

        <!-- Tombol Play Overlay -->
        <div id="playOverlay"
            class="position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center"
            style="width:84px; height:84px; border-radius:50%; background:rgba(0,0,0,0.65); cursor:pointer; z-index:10;">
            <span style="font-size:42px; color:white; line-height:0;">▶</span>
        </div>

        <!-- Countdown -->
        <div id="countdownOverlay"
            class="position-absolute top-50 start-50 translate-middle fw-bold"
            style="font-size:64px; color:white; text-shadow:2px 2px 8px rgba(0,0,0,.9); display:none; z-index:20;">
        </div>
    </div>

    <!-- Tombol Threat sebagai sidebar -->
    <div style="width:180px; display:flex; align-items:center;">
        <button type="button" id="threatButton"
            class="btn btn-danger shadow fw-bold w-100 h-100"
            style="border-radius:12px; font-size:20px; white-space:normal; padding:20px;">
            ⚠️<br> Tandai<br> Threat
        </button>
    </div>
</div>




    <!-- Custom Progress Bar -->
    <div class="mx-auto mb-4 position-relative" style="max-width:1000px; height:10px; background:#e0e0e0; border-radius:5px;">
        <div id="progressBar" style="height:100%; width:0; background:#007bff; border-radius:5px;"></div>
        <!-- Marker ditambahkan via JS -->
    </div>

    <!-- Instruksi -->
    <p class="text-muted mb-3">
        Klik tombol <span class="fw-bold text-danger">Tandai Threat</span> atau klik langsung pada video untuk menambahkan mark.
    </p>

    <!-- Tombol Interaktif -->
    <!-- <button type="button" id="threatButton" 
        class="btn btn-lg btn-danger shadow px-4 py-2 fw-semibold"
        style="border-radius: 50px; transition:0.3s;">
        ⚠️ Tandai Threat
    </button> -->

        <!-- Tombol Navigasi Setelah Video -->
    <div id="nextActions" class="mt-4 d-none">
        @if ($nextVideo)
            <a href="{{ route('tutorials.show', $nextVideo->id) }}" 
            class="btn btn-success btn-lg px-4">
                Lanjut ke Tutorial Berikutnya →
            </a>
        @else
            <a href="{{ route('user.dashboard') }}" 
            class="btn btn-primary btn-lg px-4">
                ⬅️ Kembali ke Main Menu
            </a>
        @endif
    </div>


</div>

<script>
    const video = document.getElementById('videoPlayer');
    const threatButton = document.getElementById('threatButton');
    const progressBar = document.getElementById('progressBar');
    const progressContainer = progressBar.parentElement;

    const playOverlay = document.getElementById('playOverlay');
    const countdownOverlay = document.getElementById('countdownOverlay');

    let clicks = [];

    // Tombol Play Overlay -> Countdown -> Play
    playOverlay.addEventListener('click', () => {
        playOverlay.style.display = "none";
        let count = 5;
        countdownOverlay.style.display = "block";
        countdownOverlay.textContent = count;

        const interval = setInterval(() => {
            count--;
            if (count > 0) {
                countdownOverlay.textContent = count;
            } else {
                clearInterval(interval);
                countdownOverlay.style.display = "none";
                video.play();
            }
        }, 1000);
    });

    // Update progress bar
    video.addEventListener('timeupdate', () => {
        let percent = (video.currentTime / video.duration) * 100;
        progressBar.style.width = percent + "%";
    });

    // Fungsi untuk marker
    function addMarker(time) {
        let marker = document.createElement('div');
        marker.style.position = 'absolute';
        marker.style.top = "50%";
        marker.style.transform = "translate(-50%, -50%)";
        marker.style.width = "12px";
        marker.style.height = "12px";
        marker.style.borderRadius = "50%";
        marker.style.background = "red";
        marker.style.left = ((time / video.duration) * 100) + "%";
        marker.title = `Threat di ${time}s`;
        progressContainer.appendChild(marker);
    }

    // Klik tombol tandai threat
    threatButton.addEventListener('click', () => {
        let currentTime = Math.floor(video.currentTime);
        clicks.push(currentTime);
        addMarker(currentTime);

        // animasi klik
        threatButton.style.transform = "scale(0.95)";
        setTimeout(() => threatButton.style.transform = "scale(1)", 150);
    });

    // Klik langsung di video
    video.addEventListener('click', () => {
        let currentTime = Math.floor(video.currentTime);
        clicks.push(currentTime);
        addMarker(currentTime);
    });

    // Saat video selesai → kirim ke server
    video.addEventListener('ended', () => {
        fetch("{{ route('tutorials.next', $video->id) }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                video_id: {{ $video->id }},
                clicks: clicks
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.redirect_url) {
                window.location.href = data.redirect_url;
            }
        });
    });

    // --- Overlay logic biar smooth ---
    function hidePlayOverlay() {
        playOverlay.style.opacity = '0';
        playOverlay.style.pointerEvents = 'none';
        playOverlay.style.display = 'none';
    }
    function showPlayOverlay() {
        playOverlay.style.display = 'flex';
        requestAnimationFrame(() => {
            playOverlay.style.opacity = '1';
            playOverlay.style.pointerEvents = 'auto';
        });
    }

    async function primePlayback() {
        try {
            video.muted = true;
            await video.play();
            video.pause();
            return true;
        } catch(e) {
            return false;
        }
    }

    function startCountdownThenPlay() {
        let count = 5;
        countdownOverlay.style.display = 'block';
        countdownOverlay.textContent = count;

        const timer = setInterval(async () => {
            count--;
            if (count > 0) {
                countdownOverlay.textContent = count;
            } else {
                clearInterval(timer);
                countdownOverlay.style.display = 'none';
                try {
                    await video.play();
                    video.muted = false;
                } catch (err) {
                    showPlayOverlay();
                    alert('Browser memblokir autoplay. Klik tombol play lagi untuk memulai.');
                }
            }
        }, 1000);
    }

    playOverlay.addEventListener('click', async () => {
        hidePlayOverlay();
        await primePlayback();
        startCountdownThenPlay();
    });

    video.addEventListener('play', hidePlayOverlay);
    video.addEventListener('pause', () => {
        if (video.currentTime === 0 || video.ended) {
            showPlayOverlay();
        }
    });
    video.addEventListener('ended', showPlayOverlay);
    // Saat video selesai → tampilkan tombol navigasi
    video.addEventListener('ended', () => {
        document.getElementById('nextActions').classList.remove('d-none');
    });

</script>
@endsection
