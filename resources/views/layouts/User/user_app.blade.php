<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard | HeartBeat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#0e0e0e; color:#fff; }
        .navbar { background:#111; }
        .emotion-card {
            background:#1c1c1c;
            border-radius:14px;
            padding:22px;
            text-align:center;
            cursor:pointer;
            transition:0.3s;
        }
        .emotion-card:hover {
            background:#ff1a1a;
            color:#fff;
            transform:translateY(-4px);
        }
        .scan-btn {
            background:#ff1a1a;
            color:#fff;
            border:none;
        }
        #scanOverlay {
            position:fixed;
            inset:0;
            background:rgba(0,0,0,.75);
            display:none;
            align-items:center;
            justify-content:center;
            flex-direction:column;
            z-index:9999;
            color:#fff;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-3">
    <span class="navbar-brand fw-bold text-danger">HeartBeat</span>
</nav>

<div class="container mt-4 text-center">

    <h3>Welcome {{ auth()->user()->name }} 👋</h3>

    <div class="card bg-dark border-0 mt-3">
        <div class="card-body">

            <video id="video" width="320" height="240" autoplay muted class="border rounded"></video>

            <p id="cameraStatus" class="mt-2 text-warning">
                🔴 Waiting for camera permission
            </p>

            <button id="scanBtn" class="btn scan-btn px-4" onclick="scanEmotion()" disabled>
                Scan My Face
            </button>

            <h5 class="mt-3">
                Detected Emotion:
                <span id="emotionText" class="badge bg-warning text-dark">Not Detected</span>
            </h5>

        </div>
    </div>

    <div id="actionSection" class="row g-4 mt-3 d-none">
        <div class="col-md-3">
            <div class="emotion-card">🎵<br>Music</div>
        </div>
        <div class="col-md-3">
            <div class="emotion-card">📖<br>Stories</div>
        </div>
        <div class="col-md-3">
            <div class="emotion-card">🎬<br>Videos</div>
        </div>
        <div class="col-md-3">
            <div class="emotion-card">✍️<br>Diary</div>
        </div>
    </div>
</div>

<div id="scanOverlay">
    <div class="spinner-border mb-3"></div>
    Scanning face...
</div>

<script>
const video = document.getElementById("video");
const scanBtn = document.getElementById("scanBtn");
const cameraStatus = document.getElementById("cameraStatus");

// Start webcam
navigator.mediaDevices.getUserMedia({ video: true })
.then(stream => {
    video.srcObject = stream;
    video.onloadedmetadata = () => {
        cameraStatus.innerText = "🟢 Camera ready";
        cameraStatus.className = "text-success";
        scanBtn.disabled = false;
    };
})
.catch(err => {
    cameraStatus.innerText = "⚠️ Camera error: " + err.message;
    cameraStatus.className = "text-danger";
});

// Scan face and detect emotion
async function scanEmotion() {
    document.getElementById("scanOverlay").style.display = "flex";

    const canvas = document.createElement("canvas");
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext("2d").drawImage(video, 0, 0);

    canvas.toBlob(async blob => {
        const formData = new FormData();
        formData.append("image", blob, "face.jpg");

        try {
           const response = await fetch("http://127.0.0.1:5000/predict-emotion", {
    method: "POST",
    body: formData
});

            if (!response.ok) throw new Error("HTTP error " + response.status);

            const data = await response.json();

            if (data.emotion) {
                document.getElementById("emotionText").innerText = data.emotion;
                document.getElementById("actionSection").classList.remove("d-none");
            } else if (data.error) {
                alert("Error: " + data.error);
                document.getElementById("emotionText").innerText = "Error";
            }

        } catch (err) {
            console.error("Fetch error:", err);
            alert("Failed to contact Flask API. Make sure it is running at port 5000.");
            document.getElementById("emotionText").innerText = "Error";
        }

        document.getElementById("scanOverlay").style.display = "none";

    }, "image/jpeg");
}
</script>

</body>
</html>
