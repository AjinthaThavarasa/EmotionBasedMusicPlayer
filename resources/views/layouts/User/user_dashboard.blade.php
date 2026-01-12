@extends('layouts.User.user_app')

@section('title', 'User Dashboard | HeartBeat')

@section('content')

<div class="container">

    <!-- Welcome -->
    <div class="text-center mb-4">
        <h3>Welcome {{ auth()->user()->name }} 👋</h3>
        <p class="text-muted">Let HeartBeat understand how you feel</p>
    </div>

    <!-- Emotion Scan -->
    <div class="card bg-dark border-0 mb-4">
        <div class="card-body text-center">

            <video id="video" width="320" height="240" autoplay class="rounded border"></video>

            <div class="mt-3">
                <button class="btn scan-btn px-4" onclick="scanEmotion()">
                    Scan My Face
                </button>
            </div>

            <h5 class="mt-3">
                Detected Emotion:
                <span id="emotionText" class="badge bg-warning text-dark">
                    Not Detected
                </span>
            </h5>

        </div>
    </div>

    <!-- Options -->
    <div id="actionSection" class="row g-4 d-none">

        <div class="col-md-3">
            <div class="emotion-card" onclick="go()">
                <h1>🎵</h1>
                <h5>Music</h5>
                <small>Listen based on mood</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="emotion-card" onclick="go()">
                <h1>📖</h1>
                <h5>Stories / Quotes</h5>
                <small>Read something meaningful</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="emotion-card" onclick="go()">
                <h1>🎬</h1>
                <h5>Short Videos</h5>
                <small>Watch mood videos</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="emotion-card" onclick="go()">
                <h1>✍️</h1>
                <h5>Write Diary</h5>
                <small>Express your feelings</small>
            </div>
        </div>

    </div>

    <!-- Re-scan -->
    <div id="rescanSection" class="text-center mt-4 d-none">
        <button class="btn btn-outline-light" onclick="scanEmotion()">
            🔄 Scan Emotion Again
        </button>
    </div>

</div>

<script>
    const video = document.getElementById('video');

    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => video.srcObject = stream)
        .catch(() => alert('Camera permission denied'));

    function scanEmotion() {
        const emotions = [
            'Happy 😊',
            'Sad 😢',
            'Calm 😌',
            'Angry 😠',
            'Neutral 😐'
        ];

        const detected = emotions[Math.floor(Math.random() * emotions.length)];

        document.getElementById('emotionText').innerText = detected;
        document.getElementById('actionSection').classList.remove('d-none');
        document.getElementById('rescanSection').classList.remove('d-none');
    }

    function go(url) {
        window.location.href = url;
    }
</script>

@endsection
