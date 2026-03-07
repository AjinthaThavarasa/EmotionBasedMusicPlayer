@extends('layouts.User.user_dashboard')

@section('title', 'Emotion Detect | HeartBeat')

@section('styles')
<style>
/* ========== PAGE ========== */
.page-header {
    margin-bottom: 28px;
}
.page-header h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #fff;
}
.page-header p {
    font-size: 0.9rem;
    color: var(--muted);
    margin-top: 4px;
}

/* ========== GRID ========== */
.detect-grid {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 22px;
    align-items: start;
}

/* ========== CAMERA CARD ========== */
.cam-card {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 18px;
    overflow: hidden;
}

.cam-video-wrap {
    position: relative;
    background: #000;
    aspect-ratio: 4/3;
    overflow: hidden;
}

.cam-video-wrap video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.cam-status-badge {
    position: absolute;
    top: 10px; left: 10px;
    display: flex;
    align-items: center;
    gap: 6px;
    background: rgba(0,0,0,0.65);
    backdrop-filter: blur(6px);
    border-radius: 50px;
    padding: 5px 12px;
    font-size: 0.78rem;
    font-weight: 500;
}

.cam-status-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #888;
    flex-shrink: 0;
}
.cam-status-dot.ready   { background: #22c55e; box-shadow: 0 0 6px #22c55e; animation: pulse-green 1.5s infinite; }
.cam-status-dot.waiting { background: #f59e0b; }
.cam-status-dot.error   { background: #ef4444; }

@keyframes pulse-green {
    0%,100% { opacity:1; } 50% { opacity:0.4; }
}

.cam-footer {
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.emotion-result {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--bg3);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 12px 14px;
}
.emotion-result .label {
    font-size: 0.78rem;
    color: var(--muted);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}
.emotion-badge {
    font-size: 0.88rem;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 50px;
    background: rgba(230,57,70,0.15);
    color: var(--red);
    border: 1px solid rgba(230,57,70,0.3);
    letter-spacing: 0.3px;
}
.emotion-badge.detected {
    background: rgba(34,197,94,0.12);
    color: #4ade80;
    border-color: rgba(34,197,94,0.3);
}

.scan-btn {
    width: 100%;
    padding: 13px;
    background: var(--red);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.25s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    letter-spacing: 0.3px;
}
.scan-btn:hover:not(:disabled) {
    background: var(--red-dark);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(230,57,70,0.35);
}
.scan-btn:disabled {
    opacity: 0.35;
    cursor: not-allowed;
    transform: none;
}

/* ========== ACTION CARDS PANEL ========== */
.action-panel {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 24px;
}

.action-panel .panel-title {
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: var(--muted);
    font-weight: 600;
    margin-bottom: 18px;
}

.content-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.content-card {
    background: var(--bg3);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px 16px;
    text-align: center;
    cursor: pointer;
    transition: 0.25s;
    position: relative;
    overflow: hidden;
    text-decoration: none;
    display: block;
}

.content-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--card-accent, var(--red));
    opacity: 0;
    transition: 0.25s;
    border-radius: 14px;
}

.content-card:hover::before { opacity: 0.08; }
.content-card:hover {
    border-color: var(--card-accent, var(--red));
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.3);
}

.content-card .card-icon {
    font-size: 2.2rem;
    margin-bottom: 10px;
    display: block;
    position: relative;
}
.content-card .card-label {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--text);
    position: relative;
}
.content-card .card-sub {
    font-size: 0.75rem;
    color: var(--muted);
    margin-top: 4px;
    position: relative;
}

.content-card[data-type="music"]   { --card-accent: #a78bfa; }
.content-card[data-type="stories"] { --card-accent: #34d399; }
.content-card[data-type="videos"]  { --card-accent: #60a5fa; }
.content-card[data-type="diary"]   { --card-accent: #fb923c; }

.action-panel .idle-state {
    text-align: center;
    padding: 40px 20px;
    color: var(--muted);
}
.idle-state .idle-icon {
    font-size: 2.5rem;
    margin-bottom: 12px;
    opacity: 0.3;
}
.idle-state p {
    font-size: 0.88rem;
}

/* ========== FACE ALERTS ========== */
.face-alert {
    position: fixed;
    top: 76px;
    left: 50%;
    transform: translateX(-50%) translateY(-8px);
    z-index: 99999;
    min-width: 320px;
    max-width: 460px;
    border-radius: 12px;
    padding: 13px 18px;
    font-size: 0.9rem;
    font-weight: 500;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s, transform 0.25s;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.6);
}
.face-alert.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
    pointer-events: auto;
}
.face-alert.alert-no-face  { background: #1a0f0f; border: 1px solid #ef4444; color: #fca5a5; }
.face-alert.alert-multi-face { background: #1a140a; border: 1px solid #f59e0b; color: #fcd34d; }

.face-alert .alert-icon { font-size: 1.3rem; flex-shrink: 0; margin-top: 1px; }
.face-alert .alert-body { flex: 1; }
.face-alert .alert-title { font-weight: 700; font-size: 0.9rem; margin-bottom: 4px; }
.face-alert .alert-tips { list-style: none; font-size: 0.78rem; opacity: 0.85; }
.face-alert .alert-tips li + li { margin-top: 2px; }
.face-alert .alert-tips li::before { content: "› "; }
.face-alert .btn-close-alert { background:none; border:none; color:inherit; opacity:0.5; cursor:pointer; font-size:0.9rem; padding:0; flex-shrink:0; }
.face-alert .btn-close-alert:hover { opacity: 1; }

/* ========== SCAN OVERLAY ========== */
#scanOverlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.8);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 16px;
    z-index: 9999;
    color: #fff;
}
.scan-spinner {
    width: 52px; height: 52px;
    border: 3px solid rgba(230,57,70,0.2);
    border-top-color: var(--red);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ========== CAMERA CONSENT ========== */
#cameraConsentPopup {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.88);
    backdrop-filter: blur(8px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
}
.consent-box {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 36px 32px;
    text-align: center;
    max-width: 380px;
    width: 90%;
}
.consent-box .consent-icon {
    width: 56px; height: 56px;
    background: var(--red-glow);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
    margin: 0 auto 18px;
    border: 1px solid rgba(230,57,70,0.3);
}
.consent-box h5 {
    font-weight: 700;
    font-size: 1.05rem;
    margin-bottom: 10px;
}
.consent-box p {
    font-size: 0.85rem;
    color: var(--muted);
    line-height: 1.6;
    margin-bottom: 24px;
}
.consent-btn {
    padding: 11px 28px;
    border-radius: 10px;
    border: none;
    font-family: 'Outfit', sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}
.consent-btn.allow   { background: var(--red); color: #fff; }
.consent-btn.allow:hover { background: var(--red-dark); }
.consent-btn.decline { background: var(--bg3); color: var(--muted); border: 1px solid var(--border); }
.consent-btn.decline:hover { color: #fff; }

/* ========== RESPONSIVE ========== */
@media(max-width: 900px) {
    .detect-grid { grid-template-columns: 1fr; }
    .content-grid { grid-template-columns: 1fr 1fr; }
}
@media(max-width: 480px) {
    .content-grid { grid-template-columns: 1fr; }
}

/* ========== MOOD SELFIE POPUP ========== */
#moodSelfieModal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.88);
    backdrop-filter: blur(10px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10001;
    padding: 20px;
}
#moodSelfieModal.show { display: flex; }

.selfie-box {
    background: #111118;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 24px;
    padding: 28px 24px;
    width: 100%;
    max-width: 420px;
    text-align: center;
    position: relative;
}

.selfie-box .selfie-header {
    margin-bottom: 18px;
}
.selfie-box .selfie-header h4 {
    font-size: 1.2rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 4px;
}
.selfie-box .selfie-header p {
    font-size: 0.83rem;
    color: #888898;
}

/* Canvas preview */
.selfie-canvas-wrap {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    background: #000;
    margin-bottom: 16px;
    aspect-ratio: 4/3;
}
#selfieCanvas {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 16px;
}

/* Filter pills */
.filter-row {
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 16px;
}
.filter-pill {
    padding: 6px 14px;
    border-radius: 50px;
    border: 1px solid rgba(255,255,255,0.1);
    background: #18181f;
    color: #888898;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
    display: flex;
    align-items: center;
    gap: 5px;
}
.filter-pill:hover,
.filter-pill.active {
    background: rgba(230,57,70,0.15);
    border-color: #e63946;
    color: #fff;
}

/* Action buttons */
.selfie-actions {
    display: flex;
    gap: 10px;
}
.selfie-btn {
    flex: 1;
    padding: 11px;
    border-radius: 12px;
    border: none;
    font-family: 'Outfit', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.selfie-btn.retake  { background: #18181f; color: #888898; border: 1px solid rgba(255,255,255,0.08); }
.selfie-btn.retake:hover  { color: #fff; border-color: rgba(255,255,255,0.2); }
.selfie-btn.download { background: #e63946; color: #fff; }
.selfie-btn.download:hover { background: #c1121f; transform: translateY(-1px); }
.selfie-btn.skip    { background: transparent; color: #888898; border: none; font-size: 0.8rem; text-decoration: underline; cursor: pointer; flex:none; padding: 11px 6px; }

/* Confetti burst */
.confetti-burst {
    position: absolute;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
    border-radius: 24px;
}
.confetti-piece {
    position: absolute;
    width: 8px; height: 8px;
    border-radius: 2px;
    animation: confettiFall 1.8s ease-in forwards;
    top: -10px;
}
@keyframes confettiFall {
    0%   { transform: translateY(0) rotate(0deg); opacity:1; }
    100% { transform: translateY(500px) rotate(720deg); opacity:0; }
}
</style>
@endsection


@section('content')

<!-- FACE ALERTS -->
<div class="face-alert alert-no-face" id="alertNoFace">
    <span class="alert-icon"><i class="bi bi-camera-video-off"></i></span>
    <div class="alert-body">
        <div class="alert-title">No Face Detected</div>
        <ul class="alert-tips">
            <li>Make sure your face is clearly visible</li>
            <li>Move slightly away for better framing</li>
            <li>Improve lighting — avoid dim or backlit areas</li>
        </ul>
    </div>
    <button class="btn-close-alert" onclick="hideFaceAlert('alertNoFace')"><i class="bi bi-x-lg"></i></button>
</div>

<div class="face-alert alert-multi-face" id="alertMultiFace">
    <span class="alert-icon"><i class="bi bi-people"></i></span>
    <div class="alert-body">
        <div class="alert-title">Multiple Faces Detected</div>
        <ul class="alert-tips">
            <li>Only one person should be in front of the camera</li>
            <li>Make sure others are out of the frame</li>
        </ul>
    </div>
    <button class="btn-close-alert" onclick="hideFaceAlert('alertMultiFace')"><i class="bi bi-x-lg"></i></button>
</div>

<!-- PAGE HEADER -->
<div class="page-header">
    <h2>Welcome back, {{ auth()->user()->username }} 👋</h2>
    <p>Let's check how you're feeling today</p>
</div>

<!-- DETECT GRID -->
<div class="detect-grid">

    <!-- CAMERA CARD -->
    <div class="cam-card">
        <div class="cam-video-wrap">
            <video id="video" autoplay muted playsinline></video>
            <div class="cam-status-badge">
                <div class="cam-status-dot waiting" id="statusDot"></div>
                <span id="cameraStatus">Waiting for camera</span>
            </div>
        </div>
        <div class="cam-footer">
            <div class="emotion-result">
                <span class="label">Detected Emotion</span>
                <span class="emotion-badge" id="emotionBadge">Not Scanned</span>
            </div>
            <button class="scan-btn" id="scanBtn" onclick="scanEmotion()" disabled>
                <i class="bi bi-camera"></i> Scan My Emotion
            </button>
        </div>
    </div>

    <!-- ACTION PANEL -->
    <div class="action-panel" id="actionPanel">
        <div class="panel-title">Choose Your Healing</div>

        <!-- IDLE STATE — before scan -->
        <div class="idle-state" id="idleState">
            <div class="idle-icon">🎯</div>
            <p>Scan your emotion first to<br>unlock personalised content</p>
        </div>

        <!-- CONTENT GRID — after scan -->
        <div class="content-grid d-none" id="contentGrid">
            <a class="content-card" data-type="music" id="cardMusic" href="#">
                <span class="card-icon">🎵</span>
                <div class="card-label">Music</div>
                <div class="card-sub">Mood-matched songs</div>
            </a>
            <a class="content-card" data-type="stories" id="cardStories" href="#">
                <span class="card-icon">📖</span>
                <div class="card-label">Stories</div>
                <div class="card-sub">Calming reads</div>
            </a>
            <a class="content-card" data-type="videos" id="cardVideos" href="#">
                <span class="card-icon">🎬</span>
                <div class="card-label">Videos</div>
                <div class="card-sub">Curated for your mood</div>
            </a>
            <a class="content-card" data-type="diary" href="{{ route('diary.pin') }}">
                <span class="card-icon">✍️</span>
                <div class="card-label">Diary</div>
                <div class="card-sub">Write it out</div>
            </a>
        </div>
    </div>

</div>

<!-- SCAN OVERLAY -->
<div id="scanOverlay">
    <div class="scan-spinner"></div>
    <span style="font-size:0.9rem;color:rgba(255,255,255,0.7);">Analysing your emotion...</span>
</div>

<!-- CAMERA CONSENT -->
<div id="cameraConsentPopup">
    <div class="consent-box">
        <div class="consent-icon">📷</div>
        <h5>Camera Access Required</h5>
        <p>HeartBeat needs your camera to detect your current emotion. Please position your face clearly in front of the webcam.</p>
        <div class="d-flex justify-content-center gap-3">
            <button class="consent-btn allow"   onclick="acceptCamera()">Allow Access</button>
            <button class="consent-btn decline" onclick="declineCamera()">Not Now</button>
        </div>
    </div>
</div>

{{-- ✅ Mood Selfie — only this one line, zero conflict --}}
@include('layouts.User.mood_selfie')

@endsection


@section('scripts')
<script>
const video        = document.getElementById("video");
const scanBtn      = document.getElementById("scanBtn");
const statusEl     = document.getElementById("cameraStatus");
const statusDot    = document.getElementById("statusDot");
let   cameraStream = null;

// Show consent popup on load
setTimeout(()=>{ document.getElementById("cameraConsentPopup").style.display = "flex"; }, 200);

function setStatus(msg, state){
    statusEl.textContent = msg;
    statusDot.className  = 'cam-status-dot ' + state;
}

async function acceptCamera(){
    document.getElementById("cameraConsentPopup").style.display = "none";
    setStatus("Requesting camera...", "waiting");
    try{
        const stream    = await navigator.mediaDevices.getUserMedia({video:true, audio:false});
        cameraStream    = stream;
        video.srcObject = stream;
        setStatus("Camera ready", "ready");
        scanBtn.disabled = false;
    }catch(err){
        const msgs = {
            NotAllowedError:  "Camera blocked in browser settings",
            NotReadableError: "Camera already in use",
            NotFoundError:    "No camera found"
        };
        setStatus(msgs[err.name] || "Camera access failed", "error");
        scanBtn.disabled = true;
    }
}

function declineCamera(){
    document.getElementById("cameraConsentPopup").style.display = "none";
    setStatus("Camera access declined", "error");
    scanBtn.disabled = true;
}

/* ===== FACE ALERTS ===== */
const alertTimers = {};
function showFaceAlert(type){
    const id      = type === 'no-face' ? 'alertNoFace' : 'alertMultiFace';
    const otherId = type === 'no-face' ? 'alertMultiFace' : 'alertNoFace';
    hideFaceAlert(otherId);
    document.getElementById(id)?.classList.add('show');
    if(alertTimers[id]) clearTimeout(alertTimers[id]);
    alertTimers[id] = setTimeout(()=>hideFaceAlert(id), 5000);
}
function hideFaceAlert(id){
    document.getElementById(id)?.classList.remove('show');
    if(alertTimers[id]){ clearTimeout(alertTimers[id]); delete alertTimers[id]; }
}

/* ===== SCAN ===== */
async function scanEmotion(){
    if(!cameraStream){ alert("Please allow camera access first."); return; }
    document.getElementById("scanOverlay").style.display = "flex";

    const canvas = document.createElement("canvas");
    canvas.width  = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext("2d").drawImage(video, 0, 0);

    canvas.toBlob(async blob => {
        const formData = new FormData();
        formData.append("image", blob, "face.jpg");

        try{
            const res  = await fetch("{{ route('detect.emotion') }}", {
                method: "POST",
                headers: {"X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content},
                body: formData
            });
            const data = await res.json();

            document.getElementById("scanOverlay").style.display = "none";

            if(data.emotion === "No Face Detected")        { showFaceAlert('no-face');   return; }
            if(data.emotion === "Multiple Faces Detected") { showFaceAlert('multi-face'); return; }

            hideFaceAlert('alertNoFace');
            hideFaceAlert('alertMultiFace');

            let emotion = (data.emotion || data.predicted_emotion || "neutral").toLowerCase();

            // Save emotion
            await fetch("{{ route('save.emotion') }}", {
                method: "POST",
                headers: {"Content-Type":"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify({emotion})
            });

            // Update badge
            const badge = document.getElementById("emotionBadge");
            badge.textContent = emotion.charAt(0).toUpperCase() + emotion.slice(1);
            badge.classList.add("detected");

            // Show content cards
            document.getElementById("idleState").classList.add("d-none");
            const grid = document.getElementById("contentGrid");
            grid.classList.remove("d-none");

            // Set hrefs
            document.getElementById("cardMusic").href   = `/songs/${emotion}`;
            document.getElementById("cardStories").href = `/stories/${emotion}`;
            document.getElementById("cardVideos").href  = `/videos/${emotion}`;

            // ✅ Happy / Surprise → Mood Selfie popup
            // if(emotion === 'happy' || emotion === 'surprise'){
            //     setTimeout(() => openMoodSelfie(video), 600);
            // }

        }catch(err){
            document.getElementById("scanOverlay").style.display = "none";
            alert("Emotion detection failed. Please try again.");
        }
    }, "image/jpeg");
}
</script>
@endsection