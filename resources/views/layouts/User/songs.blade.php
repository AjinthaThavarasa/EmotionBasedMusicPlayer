<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title id="pageTitle">{{ $songs[0]->title ?? 'Music' }} Mp3 Song Download - HeartBeat</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Roboto',sans-serif; background:#f5f5f5; color:#333; }
.header { background:#fff; box-shadow:0 2px 5px rgba(0,0,0,0.1); padding:15px 0; position:sticky; top:0; z-index:100; }
.header-content { max-width:1400px; margin:0 auto; padding:0 20px; display:flex; align-items:center; justify-content:space-between; }
.logo { font-size:24px; font-weight:700; color:#e74c3c; text-decoration:none; }
.mood-tag { background:#e74c3c; color:#fff; padding:8px 20px; border-radius:5px; font-size:13px; font-weight:600; text-transform:uppercase; }
.search-bar { max-width:400px; width:100%; display:flex; margin-left:20px; }
.search-bar input { flex:1; padding:8px 12px; border:1px solid #ccc; border-radius:4px 0 0 4px; outline:none; }
.search-bar button { padding:8px 12px; border:none; background:#e74c3c; color:#fff; border-radius:0 4px 4px 0; cursor:pointer; }
.breadcrumb { max-width:1400px; margin:20px auto; padding:0 20px; font-size:13px; color:#666; }
.breadcrumb a { color:#e74c3c; text-decoration:none; }
.container { max-width:1400px; margin:0 auto; padding:20px; display:grid; grid-template-columns:1fr 350px; gap:25px; }
.main-content { background:#fff; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); overflow:hidden; }
.song-header { display:grid; grid-template-columns:280px 1fr; gap:30px; padding:30px; border-bottom:1px solid #e0e0e0; }
.album-cover { position:relative; }
.album-image { width:100%; border-radius:8px; box-shadow:0 5px 20px rgba(0,0,0,0.2); }
.favorite-btn { position:absolute; bottom:-20px; left:50%; transform:translateX(-50%); width:50px; height:50px; background:#fff; border:3px solid #e74c3c; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 3px 10px rgba(0,0,0,0.2); }
.favorite-btn i { color:#e74c3c; font-size:24px; }
.uploader { text-align:center; margin-top:15px; font-size:13px; color:#666; }
.song-info { display:flex; flex-direction:column; justify-content:center; }
.song-title { font-size:28px; font-weight:600; margin-bottom:20px; color:#333; }
.info-list { list-style:none; }
.info-item { display:flex; align-items:center; padding:12px 0; border-bottom:1px solid #f0f0f0; font-size:14px; }
.info-item i { width:30px; color:#666; font-size:16px; }
.info-item strong { color:#333; margin-right:8px; }
.info-value { color:#666; }
.action-buttons { display:flex; gap:15px; margin-top:25px; }
.btn { padding:12px 30px; border:none; border-radius:5px; font-size:15px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:8px; text-decoration:none; transition:0.3s; }
.btn-download { background:#e74c3c; color:#fff; }
.btn-download:hover { background:#c0392b; }
.btn-share { background:#27ae60; color:#fff; }
.btn-share:hover { background:#229954; }
.sidebar { display:flex; flex-direction:column; gap:25px; }
.player-widget { background:#fff; border-radius:8px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1); position:sticky; top:110px; z-index:10; }
.now-playing { font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#999; margin-bottom:10px; }
.player-song-title { font-size:16px; font-weight:600; margin-bottom:5px; }
.player-song-artist { font-size:13px; color:#666; margin-bottom:20px; }
.progress-bar { width:100%; height:8px; background:#e0e0e0; border-radius:4px; cursor:pointer; margin-bottom:8px; position:relative; user-select:none; }
.progress-fill { height:100%; background:#e74c3c; border-radius:4px; width:0%; pointer-events:none; }
.progress-bar::after { content:''; position:absolute; top:50%; transform:translateY(-50%); width:14px; height:14px; background:#e74c3c; border-radius:50%; left:var(--thumb-pos,0%); margin-left:-7px; box-shadow:0 0 4px rgba(0,0,0,0.3); pointer-events:none; }
.time-display { display:flex; justify-content:space-between; font-size:11px; color:#999; margin-bottom:20px; }
.player-controls { display:flex; align-items:center; justify-content:center; gap:15px; margin-bottom:20px; }
.control-btn { background:none; border:none; color:#333; font-size:20px; cursor:pointer; padding:8px; transition:0.3s; }
.control-btn:hover { color:#e74c3c; }
.play-btn { width:50px; height:50px; background:#e74c3c; color:#fff; border-radius:50%; font-size:20px; }
.play-btn:hover { background:#c0392b; }
.volume-control { display:flex; align-items:center; gap:10px; }
.volume-icon { color:#e74c3c; font-size:16px; }
.volume-slider { flex:1; height:4px; -webkit-appearance:none; background:#e0e0e0; border-radius:2px; outline:none; }
.volume-slider::-webkit-slider-thumb { -webkit-appearance:none; width:14px; height:14px; background:#e74c3c; border-radius:50%; cursor:pointer; }
.audio-player { display:none; }

/* ==========================================================
   TRENDING LIST SCROLL FIX
   - display:block  → offsetTop works correctly per item
   - overflow-y:auto → list itself scrolls, NOT the page
   - trending-item has no flex-shrink issue since parent=block
   ========================================================== */
.trending-widget { background:#fff; border-radius:8px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
.widget-title { font-size:15px; font-weight:700; margin-bottom:15px; display:flex; align-items:center; gap:8px; color:#e74c3c; }
.trending-list {
    display: block;
    max-height: 420px;
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 4px;
    -webkit-overflow-scrolling: touch;
}
.trending-list::-webkit-scrollbar { width:5px; }
.trending-list::-webkit-scrollbar-track { background:#f1f1f1; border-radius:10px; }
.trending-list::-webkit-scrollbar-thumb { background:#e74c3c; border-radius:10px; }
.trending-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    margin-bottom: 2px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.2s;
}
.trending-item:hover { background:#f7f7f7; }
.trending-item.active-song { background:#fff0f0; border-left:3px solid #e74c3c; }
.trending-thumb { width:55px; height:55px; border-radius:6px; object-fit:cover; flex-shrink:0; }
.trending-info { flex:1; min-width:0; }
.trending-title { font-size:14px; font-weight:600; margin-bottom:5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.trending-meta { font-size:11px; color:#777; display:flex; gap:10px; }

.improvement-bar-wrap { background:#1f2937; border-radius:8px; height:18px; overflow:hidden; margin:12px 0 6px; }
.improvement-bar-fill { height:100%; border-radius:8px; transition:width 1s ease; background:#22c55e; }
.improvement-bar-fill.negative { background:#ef4444; }
.improvement-bar-fill.neutral  { background:#facc15; }

/* MOOD SELFIE */
#moodSelfieModal { position:fixed; inset:0; background:rgba(0,0,0,0.92); backdrop-filter:blur(14px); display:none; align-items:center; justify-content:center; z-index:10002; padding:16px; }
#moodSelfieModal.show { display:flex; }
.ms-box { background:#111118; border:1px solid rgba(255,255,255,0.09); border-radius:26px; padding:24px 22px; width:100%; max-width:400px; text-align:center; position:relative; overflow:hidden; }
.ms-confetti { position:absolute; inset:0; pointer-events:none; overflow:hidden; border-radius:26px; z-index:0; }
.ms-confetti span { position:absolute; border-radius:2px; top:-14px; animation:cfall 2s ease-in forwards; }
@keyframes cfall { 0%{transform:translateY(0) rotate(0deg);opacity:1;} 100%{transform:translateY(530px) rotate(600deg);opacity:0;} }
.ms-head { position:relative; z-index:1; margin-bottom:14px; }
.ms-head h4 { font-size:1.1rem; font-weight:700; color:#fff; margin-bottom:3px; }
.ms-head p  { font-size:0.8rem; color:#888898; }
.ms-canvas-wrap { position:relative; border-radius:16px; overflow:hidden; background:#000; margin-bottom:13px; aspect-ratio:4/3; z-index:1; }
#selfieCanvas { width:100%; height:100%; object-fit:cover; display:block; }
.ms-emoji-layer { position:absolute; inset:0; pointer-events:none; }
.ms-emoji-layer span { position:absolute; font-size:1.55rem; user-select:none; animation:floatE 2.8s ease-in-out infinite alternate; }
@keyframes floatE { 0%{transform:translateY(0) scale(1);} 100%{transform:translateY(-9px) scale(1.12);} }
.ms-filters { display:flex; gap:6px; justify-content:center; flex-wrap:wrap; margin-bottom:14px; position:relative; z-index:1; }
.ms-pill { padding:5px 12px; border-radius:50px; cursor:pointer; border:1px solid rgba(255,255,255,0.09); background:#18181f; color:#888898; font-size:0.76rem; font-weight:600; transition:0.2s; }
.ms-pill:hover,.ms-pill.on { background:rgba(230,57,70,0.15); border-color:#e63946; color:#fff; }
.ms-actions { display:flex; gap:8px; align-items:center; position:relative; z-index:1; }
.ms-btn { flex:1; padding:11px; border-radius:12px; border:none; font-family:'Roboto',sans-serif; font-size:0.86rem; font-weight:600; cursor:pointer; transition:0.2s; display:flex; align-items:center; justify-content:center; gap:6px; }
.ms-btn.retake { background:#18181f; color:#888898; border:1px solid rgba(255,255,255,0.08); }
.ms-btn.retake:hover { color:#fff; }
.ms-btn.save { background:#e63946; color:#fff; }
.ms-btn.save:hover { background:#c1121f; transform:translateY(-1px); box-shadow:0 6px 18px rgba(230,57,70,0.4); }
.ms-skip { background:none; border:none; color:#555; font-size:0.76rem; cursor:pointer; text-decoration:underline; padding:0 4px; white-space:nowrap; }
#selfieSavedToast { position:fixed; bottom:28px; left:50%; transform:translateX(-50%) translateY(16px); background:#18181f; border:1px solid rgba(34,197,94,0.35); color:#4ade80; padding:9px 22px; border-radius:50px; font-size:0.84rem; font-weight:600; opacity:0; transition:opacity 0.3s,transform 0.3s; z-index:10020; pointer-events:none; }
#selfieSavedToast.show { opacity:1; transform:translateX(-50%) translateY(0); }

@media(max-width:1024px){.container{grid-template-columns:1fr;}.song-header{grid-template-columns:1fr;text-align:center;}.player-widget{position:static;}}
@media(max-width:768px){.song-header{padding:20px;}.album-cover{max-width:250px;margin:0 auto;}.action-buttons{flex-direction:column;}}
</style>
</head>
<body>

<div class="header">
    <div class="header-content">
        <a href="#" class="logo">🎵 HEARTBEAT</a>
        <div style="display:flex;align-items:center;gap:15px;">
            <div class="mood-tag">{{ ucfirst($emotion) }} Mood</div>
             <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit" style="padding:8px 18px;background:#ef4444;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:14px;font-weight:600;">
            🚪 Logout
        </button>
    </form>
            <form class="search-bar" onsubmit="return false;">
                <input type="text" id="search-input" placeholder="Search songs...">
                <button type="button"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>
</div>

<div class="breadcrumb">
    <a href="#">Home</a> / <a href="#">Songs</a> /
    <a href="#">{{ ucfirst($emotion) }} Mood</a> /
    <span id="bc-song">{{ $songs[0]->title ?? 'Song' }}</span>
</div>

@if($songs->isEmpty())
<div class="container">
    <div style="text-align:center;padding:60px;background:#fff;border-radius:8px;">
        <i class="fas fa-music" style="font-size:60px;color:#ddd;margin-bottom:20px;"></i>
        <h3>No Songs Available</h3><p style="color:#999;">Check back later!</p>
    </div>
</div>
@else
<div class="container">

    <div class="main-content">
        <div class="song-header">
            <div class="album-cover">
                <img id="main-album-image"
                     src="{{ asset('storage/image/'.$songs[0]->image_url) }}"
                     alt="{{ $songs[0]->title }}" class="album-image"
                     onerror="this.style.display='none';document.getElementById('main-album-placeholder').style.display='flex';">
                <div id="main-album-placeholder" class="album-image"
                     style="display:none;width:100%;aspect-ratio:1;background:linear-gradient(135deg,#e74c3c,#c0392b);border-radius:8px;align-items:center;justify-content:center;font-size:80px;color:#fff;">
                    <i class="fas fa-music"></i>
                </div>
                <div class="uploader">Uploaded by <strong>@HEARTBEAT</strong></div>
            </div>
            <div class="song-info">
                <h1 class="song-title" id="main-title">{{ $songs[0]->title }} Mp3 Song Download</h1>
                <ul class="info-list">
                    <li class="info-item"><i class="fas fa-clock"></i><strong>Duration:</strong><span class="info-value" id="main-duration">--:-- Min</span></li>
                    <li class="info-item"><i class="fas fa-calendar"></i><strong>Added On:</strong><span class="info-value">{{ date('d, M Y') }}</span></li>
                    <li class="info-item"><i class="fas fa-film"></i><strong>Album/Movie:</strong><span class="info-value" id="main-album">{{ ucfirst($emotion) }} Collection</span></li>
                    <li class="info-item"><i class="fas fa-download"></i><strong>Downloads:</strong><span class="info-value">{{ rand(1000,50000) }}+</span></li>
                </ul>
                <div class="action-buttons">
                    <a href="{{ asset('storage/songs/'.$songs[0]->mp3_url) }}" download class="btn btn-download" id="download-btn">
                        <i class="fas fa-download"></i> Download
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar">
        <div class="player-widget">
            <div class="now-playing">NOW PLAYING</div>
            <div class="player-song-title" id="player-title">{{ $songs[0]->title }}</div>
            <div class="player-song-artist" id="player-artist">{{ $songs[0]->artist ?? 'Unknown Artist' }}</div>
            <audio id="audio-player" class="audio-player" src="{{ asset('storage/songs/'.$songs[0]->mp3_url) }}"></audio>
            <div class="progress-bar" id="progress-bar"><div class="progress-fill" id="progress"></div></div>
            <div class="time-display"><span id="current-time">0:00</span><span id="total-time">0:00</span></div>
            <div class="player-controls">
                <button class="control-btn" id="prev-btn"><i class="fas fa-step-backward"></i></button>
                <button class="control-btn play-btn" id="play-btn"><i class="fas fa-play"></i></button>
                <button class="control-btn" id="next-btn"><i class="fas fa-step-forward"></i></button>
            </div>
            <div class="volume-control">
                <i class="fas fa-volume-up volume-icon"></i>
                <input type="range" class="volume-slider" id="volume-slider" min="0" max="100" value="70">
            </div>
        </div>

        <div class="trending-widget">
            <h3 class="widget-title"><i class="fas fa-fire"></i> TRENDING SONGS ({{ $songs->count() }})</h3>
            <div class="trending-list" id="trending-list">
                @foreach($songs as $index => $song)
                <div class="trending-item {{ $index===0?'active-song':'' }}" data-index="{{ $index }}">
                    <img src="{{ asset('storage/image/'.$song->image_url) }}" class="trending-thumb"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="trending-thumb" style="display:none;background:linear-gradient(135deg,#e74c3c,#c0392b);align-items:center;justify-content:center;color:#fff;border-radius:6px;font-size:22px;">
                        <i class="fas fa-music"></i>
                    </div>
                    <div class="trending-info">
                        <div class="trending-title">{{ $song->title }}</div>
                        <div class="trending-meta"><span><i class="fas fa-music"></i> {{ ucfirst($emotion) }}</span></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div id="moodSelfieModal">
    <div class="ms-box">
        <div class="ms-confetti" id="msConfetti"></div>
        <div class="ms-head">
            <h4>📸 Capture This Happy Moment!</h4>
            <p>You're glowing today — freeze this vibe forever ✨</p>
        </div>
        <div class="ms-canvas-wrap">
            <canvas id="selfieCanvas"></canvas>
            <div class="ms-emoji-layer" id="msEmojiLayer"></div>
        </div>
        <div class="ms-filters">
            <div class="ms-pill on"  data-f="none"       onclick="msPill(this)">😊 Clean</div>
            <div class="ms-pill"     data-f="hearts"     onclick="msPill(this)">❤️ Hearts</div>
            <div class="ms-pill"     data-f="stars"      onclick="msPill(this)">⭐ Stars</div>
            <div class="ms-pill"     data-f="party"      onclick="msPill(this)">🎉 Party</div>
            <div class="ms-pill"     data-f="sunglasses" onclick="msPill(this)">😎 Cool</div>
            <div class="ms-pill"     data-f="rainbow"    onclick="msPill(this)">🌈 Rainbow</div>
        </div>
        <div class="ms-actions">
            <button class="ms-btn retake" onclick="msRetake()">🔄 Retake</button>
            <button class="ms-btn save"   onclick="msSave()">⬇️ Save Photo</button>
            <button class="ms-skip"       onclick="msClose()">Skip</button>
        </div>
    </div>
</div>
<div id="selfieSavedToast">✅ Photo saved!</div>

@endif

<script>
const SONGS   = {!! json_encode($songs ?? []) !!};
const EMOTION = "{{ strtolower($emotion ?? '') }}";
const CSRF    = document.querySelector('meta[name="csrf-token"]').content;
const NEG_EMOTIONS   = ['sad','angry','fear','disgust'];
const HAPPY_EMOTIONS = ['happy','surprise'];
let currentIndex    = 0;
let isPlaying       = false;
let isSeeking       = false;
let audioWasPlaying = false;
const audio       = document.getElementById('audio-player');
const playBtn     = document.getElementById('play-btn');
const progressBar = document.getElementById('progress-bar');
const progFill    = document.getElementById('progress');
const curTimeEl   = document.getElementById('current-time');
const totTimeEl   = document.getElementById('total-time');
const volSlider   = document.getElementById('volume-slider');
</script>

<script>
function fmt(s){ const m=Math.floor(s/60),sec=Math.floor(s%60); return m+':'+(sec<10?'0':'')+sec; }
function setPUI(pct){ progFill.style.width=pct+'%'; progressBar.style.setProperty('--thumb-pos',pct+'%'); }
function pauseAudioForPopup(){ audioWasPlaying=!audio.paused; if(audioWasPlaying) audio.pause(); }
function resumeAudioAfterPopup(){ if(audioWasPlaying){ audio.play().catch(()=>{}); playBtn.innerHTML='<i class="fas fa-pause"></i>'; isPlaying=true; } }

function seekFrom(e){
    const r=progressBar.getBoundingClientRect();
    const cx=e.touches?e.touches[0].clientX:e.clientX;
    const p=Math.max(0,Math.min(1,(cx-r.left)/r.width));
    if(audio.duration){ audio.currentTime=p*audio.duration; curTimeEl.textContent=fmt(audio.currentTime); setPUI(p*100); }
}
progressBar.addEventListener('mousedown',  e=>{ isSeeking=true; seekFrom(e); });
document.addEventListener('mousemove',     e=>{ if(isSeeking) seekFrom(e); });
document.addEventListener('mouseup',       ()=> isSeeking=false);
progressBar.addEventListener('touchstart', e=>{ isSeeking=true; seekFrom(e); },{passive:true});
document.addEventListener('touchmove',     e=>{ if(isSeeking) seekFrom(e); },{passive:true});
document.addEventListener('touchend',      ()=> isSeeking=false);

function loadSong(index, autoplay=true){
    if(!SONGS[index]) return;
    currentIndex=index;
    const s=SONGS[index];

    audio.src="{{ asset('storage/songs') }}/"+s.mp3_url;
    audio.load();

    document.getElementById('player-title').textContent  = s.title;
    document.getElementById('player-artist').textContent = s.artist||'Unknown Artist';
    document.getElementById('main-title').textContent    = s.title+' Mp3 Song Download';
    document.getElementById('main-album').textContent    = s.album||'{{ ucfirst($emotion) }} Collection';
    document.getElementById('download-btn').href         = "{{ asset('storage/songs') }}/"+s.mp3_url;
    document.getElementById('bc-song').textContent       = s.title;
    document.title = s.title+' Mp3 Song Download - HeartBeat';

    const img=document.getElementById('main-album-image');
    const ph =document.getElementById('main-album-placeholder');
    img.src=s.image_url ? "{{ asset('storage/image') }}/"+s.image_url : '';
    img.style.display=''; ph.style.display='none';
    img.onerror=()=>{ img.style.display='none'; ph.style.display='flex'; };

    setPUI(0); curTimeEl.textContent='0:00'; totTimeEl.textContent='0:00';
    audio.onloadedmetadata=()=>{
        totTimeEl.textContent=fmt(audio.duration);
        document.getElementById('main-duration').textContent=fmt(audio.duration)+' Min';
    };

    /* =====================================================
       SCROLL FIX — scroll the LIST BOX, never the page
       display:block on .trending-list makes offsetTop
       relative to the list container itself.
       ===================================================== */
    const tList = document.getElementById('trending-list');
    document.querySelectorAll('.trending-item').forEach((el,i)=>{
        el.classList.toggle('active-song', i===index);
    });
    const activeEl = tList.querySelector('.active-song');
    if(activeEl){
        const elTop  = activeEl.offsetTop;
        const elBot  = elTop + activeEl.offsetHeight;
        const visTop = tList.scrollTop;
        const visBot = visTop + tList.clientHeight;
        if(elBot > visBot)       tList.scrollTop = elBot - tList.clientHeight + 8;
        else if(elTop < visTop)  tList.scrollTop = elTop - 8;
    }

    window.healingShown=false;

    if(autoplay){ audio.play().catch(()=>{}); playBtn.innerHTML='<i class="fas fa-pause"></i>'; isPlaying=true; }
    else        { playBtn.innerHTML='<i class="fas fa-play"></i>'; isPlaying=false; }
}

playBtn.onclick=()=>{
    if(isPlaying){ audio.pause(); playBtn.innerHTML='<i class="fas fa-play"></i>'; }
    else         { audio.play();  playBtn.innerHTML='<i class="fas fa-pause"></i>'; }
    isPlaying=!isPlaying;
};
document.getElementById('prev-btn').onclick=()=> loadSong(currentIndex>0 ? currentIndex-1 : SONGS.length-1);
document.getElementById('next-btn').onclick=()=> loadSong(currentIndex<SONGS.length-1 ? currentIndex+1 : 0);

audio.ontimeupdate=()=>{
    if(!audio.duration||isSeeking) return;
    const pct=(audio.currentTime/audio.duration)*100;
    setPUI(pct); curTimeEl.textContent=fmt(audio.currentTime);
    if(!window.healingShown && pct>=70 && NEG_EMOTIONS.includes(EMOTION)){
        window.healingShown=true;
        pauseAudioForPopup();
        showHealingPopup();
    }
};

audio.onended=()=> loadSong(currentIndex<SONGS.length-1 ? currentIndex+1 : 0);
volSlider.oninput=e=>{ audio.volume=e.target.value/100; };
audio.volume=0.7;

document.querySelectorAll('.trending-item').forEach(item=>{
    item.addEventListener('click',()=> loadSong(parseInt(item.dataset.index)));
});

document.getElementById('search-input').addEventListener('input',function(){
    const f=this.value.toLowerCase();
    document.querySelectorAll('.trending-item').forEach(el=>{
        el.style.display=el.querySelector('.trending-title').textContent.toLowerCase().includes(f)?'flex':'none';
    });
});

if(SONGS.length) loadSong(0,false);
</script>

<script>
document.addEventListener('DOMContentLoaded',()=>{
    if(NEG_EMOTIONS.includes(EMOTION)){
        fetch('/start-healing',{
            method:'POST',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
            body:JSON.stringify({emotion:EMOTION})
        });
        setTimeout(()=>{
            if(!window.healingShown){ window.healingShown=true; pauseAudioForPopup(); showHealingPopup(); }
        }, 180000);
    }
    if(HAPPY_EMOTIONS.includes(EMOTION)){
        setTimeout(()=>{ pauseAudioForPopup(); showHappySatisfactionPopup(); }, 180000);
    }
});
</script>

<script>
function showHealingPopup(){
    if(document.getElementById('healingModal')) return;
    const p=document.createElement('div'); p.id='healingModal';
    p.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.7);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:30px;border-radius:20px;text-align:center;width:350px;color:white;">
            <h4 style="margin-bottom:15px;">Are you feeling better now? ❤️</h4>
            <div style="margin-top:20px;display:flex;justify-content:space-around;">
                <button onclick="sendResponse(true)"  style="padding:10px 20px;border:none;border-radius:10px;background:#22c55e;color:white;cursor:pointer;">Yes 👍</button>
                <button onclick="sendResponse(false)" style="padding:10px 20px;border:none;border-radius:10px;background:#ef4444;color:white;cursor:pointer;">Not Yet 👎</button>
            </div>
        </div></div>`;
    document.body.appendChild(p);
}

function sendResponse(ok){
    fetch('/healing-response',{
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body:JSON.stringify({satisfied:ok})
    }).then(r=>r.json()).then(()=>{
        document.getElementById('healingModal').remove();
        ok ? requestCameraAccess() : openAIConsult();
    });
}
</script>

<script>
function showHappySatisfactionPopup(){
    if(document.getElementById('happySatModal')) return;
    const el=document.createElement('div'); el.id='happySatModal';
    el.innerHTML=`
    <div style="position:fixed;inset:0;background:rgba(0,0,0,.75);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:32px 28px;border-radius:22px;text-align:center;width:360px;color:#fff;">
            <div style="font-size:2.2rem;margin-bottom:10px;">🎵</div>
            <h4 style="font-size:1.1rem;margin-bottom:8px;">Are you satisfied?</h4>
            <p style="font-size:13px;opacity:.6;margin-bottom:24px;">You've been listening for a while. How do you feel?</p>
            <div style="display:flex;gap:12px;justify-content:center;">
                <button onclick="happySatResponse(true)"
                    style="flex:1;padding:12px;border:none;border-radius:12px;background:#22c55e;color:#fff;font-size:15px;font-weight:600;cursor:pointer;">Yes 😊</button>
                <button onclick="happySatResponse(false)"
                    style="flex:1;padding:12px;border:none;border-radius:12px;background:#ef4444;color:#fff;font-size:15px;font-weight:600;cursor:pointer;">Not Really 😐</button>
            </div>
        </div>
    </div>`;
    document.body.appendChild(el);
}

function happySatResponse(ok){
    document.getElementById('happySatModal')?.remove();
    ok ? captureForSelfie() : openAIConsultHappy();
}
</script>

<script>
let _msRaw    = null;
let _msFilter = 'none';

async function captureForSelfie(){
    const spin=document.createElement('div'); spin.id='captureSpin';
    spin.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.65);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:10001;color:#fff;">
        <div style="width:52px;height:52px;border:4px solid #e74c3c;border-top-color:transparent;border-radius:50%;animation:cspn .8s linear infinite;margin-bottom:14px;"></div>
        <p style="font-size:14px;">Opening camera...</p></div>
        <style>@keyframes cspn{to{transform:rotate(360deg)}}</style>`;
    document.body.appendChild(spin);
    try{
        const stream=await navigator.mediaDevices.getUserMedia({video:true});
        const vid=document.createElement('video'); vid.srcObject=stream; vid.playsInline=true; await vid.play();
        setTimeout(()=>{
            const canvas=document.getElementById('selfieCanvas');
            canvas.width=vid.videoWidth||640; canvas.height=vid.videoHeight||480;
            const ctx=canvas.getContext('2d');
            ctx.save(); ctx.scale(-1,1); ctx.drawImage(vid,-canvas.width,0,canvas.width,canvas.height); ctx.restore();
            _msRaw=ctx.getImageData(0,0,canvas.width,canvas.height);
            stream.getTracks().forEach(t=>t.stop());
            document.getElementById('captureSpin')?.remove();
            msApplyFilter('none'); resetMsPills(); msConfettiBurst();
            document.getElementById('moodSelfieModal').classList.add('show');
        },2000);
    }catch(e){
        document.getElementById('captureSpin')?.remove();
        const errEl=document.createElement('div');
        errEl.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.7);display:flex;justify-content:center;align-items:center;z-index:9999;">
            <div style="background:#111827;padding:24px;border-radius:14px;width:320px;text-align:center;color:#fff;">
                <p style="color:#ef4444;margin-bottom:16px;">⚠ Camera permission denied.</p>
                <button onclick="this.closest('div').parentElement.remove();resumeAudioAfterPopup();"
                    style="padding:9px 22px;border:none;border-radius:8px;background:#e74c3c;color:#fff;cursor:pointer;">OK</button>
            </div></div>`;
        document.body.appendChild(errEl);
    }
}
</script>

<script>
const MS_FILTERS={
    none:      {emojis:[],                           tint:null,rainbow:false},
    hearts:    {emojis:['❤️','💕','💖','💗','💓'],  tint:'rgba(255,80,120,0.12)',rainbow:false},
    stars:     {emojis:['⭐','✨','🌟','💫','⚡'],  tint:'rgba(255,220,50,0.10)',rainbow:false},
    party:     {emojis:['🎉','🥳','🎊','🎈','🍾'],  tint:'rgba(120,80,255,0.10)',rainbow:false},
    sunglasses:{emojis:['😎','🕶️','🤙','🔥','👑'], tint:'rgba(0,0,0,0.15)',    rainbow:false},
    rainbow:   {emojis:['🌈','☀️','🦄','💜','🌸'],  tint:null,                  rainbow:true},
};
const MS_POS=[[.05,.04],[.22,.07],[.42,.03],[.62,.06],[.80,.04],[.10,.78],[.30,.82],[.55,.80],[.72,.75],[.88,.79]];

function msApplyFilter(f){
    _msFilter=f; const c=document.getElementById('selfieCanvas'); const ctx=c.getContext('2d'); const cfg=MS_FILTERS[f];
    if(_msRaw) ctx.putImageData(_msRaw,0,0);
    if(cfg.rainbow){
        const g=ctx.createLinearGradient(0,0,c.width,c.height);
        g.addColorStop(0,'rgba(255,80,80,.15)'); g.addColorStop(.33,'rgba(80,255,80,.15)');
        g.addColorStop(.66,'rgba(80,80,255,.15)'); g.addColorStop(1,'rgba(255,200,50,.15)');
        ctx.fillStyle=g; ctx.fillRect(0,0,c.width,c.height);
    } else if(cfg.tint){ ctx.fillStyle=cfg.tint; ctx.fillRect(0,0,c.width,c.height); }
    const layer=document.getElementById('msEmojiLayer'); layer.innerHTML='';
    cfg.emojis.forEach((em,i)=>{ const s=document.createElement('span'); s.textContent=em; const p=MS_POS[i]||[Math.random(),Math.random()]; s.style.left=p[0]*100+'%'; s.style.top=p[1]*100+'%'; s.style.animationDelay=i*.28+'s'; layer.appendChild(s); });
}
function msPill(el){ document.querySelectorAll('.ms-pill').forEach(p=>p.classList.remove('on')); el.classList.add('on'); msApplyFilter(el.dataset.f); }
function msRetake(){ document.getElementById('moodSelfieModal').classList.remove('show'); setTimeout(()=>captureForSelfie(),300); }
function msSave(){
    const src=document.getElementById('selfieCanvas'); const tmp=document.createElement('canvas'); tmp.width=src.width; tmp.height=src.height;
    const ctx=tmp.getContext('2d'); ctx.drawImage(src,0,0);
    const emojis=MS_FILTERS[_msFilter].emojis;
    if(emojis.length){ ctx.font=Math.round(src.width*.085)+'px serif'; ctx.textBaseline='top'; emojis.forEach((em,i)=>{ const p=MS_POS[i]||[.05+i*.17,.04]; ctx.fillText(em,src.width*p[0],src.height*p[1]); }); }
    ctx.font=Math.round(src.width*.032)+'px Roboto,sans-serif'; ctx.fillStyle='rgba(255,255,255,.5)'; ctx.textAlign='right'; ctx.textBaseline='bottom'; ctx.fillText('❤️ HeartBeat',src.width-10,src.height-8);
    const a=document.createElement('a'); a.download='heartbeat-happy-'+Date.now()+'.jpg'; a.href=tmp.toDataURL('image/jpeg',.93); a.click();
    const t=document.getElementById('selfieSavedToast'); t.classList.add('show'); setTimeout(()=>t.classList.remove('show'),2800);
}
function msClose(){ document.getElementById('moodSelfieModal').classList.remove('show'); document.getElementById('msEmojiLayer').innerHTML=''; resumeAudioAfterPopup(); }
function resetMsPills(){ document.querySelectorAll('.ms-pill').forEach(p=>p.classList.remove('on')); document.querySelector('.ms-pill[data-f="none"]')?.classList.add('on'); _msFilter='none'; }
function msConfettiBurst(){
    const w=document.getElementById('msConfetti'); w.innerHTML='';
    const cols=['#e63946','#fde047','#4ade80','#60a5fa','#c4b5fd','#fdba74'];
    for(let i=0;i<30;i++){ const s=document.createElement('span'); const sz=5+Math.random()*7; s.style.cssText=`left:${Math.random()*100}%;width:${sz}px;height:${sz}px;background:${cols[Math.floor(Math.random()*cols.length)]};border-radius:${Math.random()>.5?'50%':'2px'};animation-delay:${(Math.random()*.7).toFixed(2)}s;animation-duration:${(1.5+Math.random()*.9).toFixed(2)}s;`; w.appendChild(s); }
}
</script>

<script>
function requestCameraAccess(){
    if(document.getElementById('cameraConsentModal')) return;
    const m=document.createElement('div'); m.id='cameraConsentModal';
    m.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.75);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:30px;border-radius:20px;text-align:center;width:380px;color:white;">
            <h4 style="margin-bottom:15px;">Emotion Re-Check 📷</h4>
            <p style="font-size:14px;opacity:.8;margin-bottom:20px;">We will scan your face again to measure improvement.</p>
            <div style="display:flex;justify-content:space-around;">
                <button onclick="approveCamera()" style="padding:10px 20px;border:none;border-radius:10px;background:#22c55e;color:white;cursor:pointer;">Allow</button>
                <button onclick="denyCamera()"    style="padding:10px 20px;border:none;border-radius:10px;background:#ef4444;color:white;cursor:pointer;">Cancel</button>
            </div>
        </div></div>`;
    document.body.appendChild(m);
}
function approveCamera(){ document.getElementById('cameraConsentModal').remove(); startEmotionRecheck(); }
function denyCamera()   { document.getElementById('cameraConsentModal').remove(); resumeAudioAfterPopup(); }

async function startEmotionRecheck(){
    try{
        const stream=await navigator.mediaDevices.getUserMedia({video:true});
        const vid=document.createElement('video'); vid.srcObject=stream; await vid.play();
        const spin=document.createElement('div'); spin.id='recheckSpin';
        spin.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.6);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:9999;color:white;">
            <div style="border:4px solid #e74c3c;border-top-color:transparent;border-radius:50%;width:50px;height:50px;animation:spin .8s linear infinite;margin-bottom:15px;"></div>
            <p>Scanning your emotion...</p></div>
            <style>@keyframes spin{to{transform:rotate(360deg)}}</style>`;
        document.body.appendChild(spin);
        setTimeout(async()=>{
            const canvas=document.createElement('canvas'); canvas.width=vid.videoWidth; canvas.height=vid.videoHeight;
            canvas.getContext('2d').drawImage(vid,0,0); stream.getTracks().forEach(t=>t.stop());
            document.getElementById('recheckSpin')?.remove();
            const res=await fetch('/detect-emotion-from-image',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({image:canvas.toDataURL('image/jpeg')})});
            const result=await res.json();
            if(result.emotion==='No Face Detected'){ showRecheckError('No face detected. Please try in better lighting.'); return; }
            if(result.emotion==='Multiple Faces Detected'){ showRecheckError('Multiple faces detected. Only you should be in frame.'); return; }
            if(result.emotion) await compareEmotionFromDB(result.emotion, result.confidence??0.5);
        },3000);
    }catch(e){ alert('Camera permission denied.'); resumeAudioAfterPopup(); }
}

function showRecheckError(msg){
    const el=document.createElement('div');
    el.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.7);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:25px;border-radius:15px;width:340px;text-align:center;color:white;">
            <p style="color:#ef4444;font-size:15px;margin-bottom:15px;">⚠ ${msg}</p>
            <button onclick="this.closest('div').parentElement.remove();requestCameraAccess();" style="padding:8px 20px;border:none;border-radius:8px;background:#e74c3c;color:white;cursor:pointer;">Try Again</button>
            <button onclick="this.closest('div').parentElement.remove();resumeAudioAfterPopup();" style="margin-left:10px;padding:8px 20px;border:none;border-radius:8px;background:#555;color:white;cursor:pointer;">Skip</button>
        </div></div>`;
    document.body.appendChild(el);
}
</script>

<script>
async function compareEmotionFromDB(newEmotion, newConfidence){
    const oldRes=await fetch('/emotion/latest-scan',{headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}});
    const oldData=await oldRes.json();
    const oldEmotion=(oldData.emotion||'neutral').toLowerCase().trim();
    const oldConfidence=parseFloat(oldData.confidence??0.5);
    newEmotion=newEmotion.toLowerCase().trim(); newConfidence=isNaN(newConfidence)?0.5:newConfidence;
    const severity={angry:85,disgust:80,fear:75,sad:70,neutral:40,surprise:30,happy:10};
    const eShift=((severity[oldEmotion]??40)-(severity[newEmotion]??40))/75*100;
    const cShift=(newConfidence-oldConfidence)*100;
    const improvement=Math.round(Math.max(-100,Math.min(100,eShift*0.70+cShift*0.30)));
    fetch('/store-emotion-log',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body:JSON.stringify({old_emotion:oldEmotion,old_confidence:oldConfidence,new_emotion:newEmotion,new_confidence:newConfidence,improvement,source:'songs'})});
    showResultModal(oldEmotion,newEmotion,oldConfidence,newConfidence,improvement);
}

function showResultModal(oldE,newE,oldC,newC,imp){
    let msg,color,barClass;
    if(imp>10)        {msg='✅ Great improvement! Music is working for you 🎵';color='#22c55e';barClass='';}
    else if(imp>=-10) {msg='⚖ Your emotional state is stable.';               color='#facc15';barClass='neutral';}
    else              {msg='⚠ Emotional state needs more attention.';           color='#ef4444';barClass='negative';}
    const modal=document.createElement('div'); modal.id='resultModal';
    modal.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.75);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:28px;border-radius:16px;width:370px;text-align:center;color:white;">
            <h4 style="margin-bottom:6px;">🧠 Emotion Improvement Report</h4>
            <p style="font-size:12px;opacity:.6;margin-bottom:18px;">Based on AI model confidence scores</p>
            <div style="display:flex;justify-content:space-between;background:#1f2937;padding:12px;border-radius:10px;margin-bottom:14px;">
                <div><div style="font-size:11px;opacity:.6;margin-bottom:4px;">BEFORE</div><div style="font-size:15px;font-weight:600;text-transform:capitalize;">${oldE}</div><div style="font-size:12px;color:#e74c3c;">${(oldC*100).toFixed(1)}% confidence</div></div>
                <div style="font-size:22px;align-self:center;">→</div>
                <div><div style="font-size:11px;opacity:.6;margin-bottom:4px;">AFTER</div><div style="font-size:15px;font-weight:600;text-transform:capitalize;">${newE}</div><div style="font-size:12px;color:#22c55e;">${(newC*100).toFixed(1)}% confidence</div></div>
            </div>
            <div style="font-size:13px;opacity:.7;margin-bottom:6px;">Emotional Improvement Score</div>
            <div class="improvement-bar-wrap"><div class="improvement-bar-fill ${barClass}" id="iBar" style="width:0%"></div></div>
            <div style="font-size:26px;font-weight:700;color:${color};margin:6px 0;">${imp>0?'+':''}${imp}%</div>
            <p style="margin-top:8px;color:${color};font-weight:600;font-size:14px;">${msg}</p>
            <button id="continueBtn" style="margin-top:18px;padding:10px 30px;border:none;border-radius:10px;background:#22c55e;color:white;font-weight:600;cursor:pointer;">Continue Listening 🎵</button>
        </div></div>`;
    document.body.appendChild(modal);
    setTimeout(()=>{ const b=document.getElementById('iBar'); if(b) b.style.width=Math.abs(imp)+'%'; },200);
    document.getElementById('continueBtn').addEventListener('click',()=>{ document.getElementById('resultModal').remove(); resumeAudioAfterPopup(); });
}
</script>

<script>
function openAIConsult(){
    if(document.getElementById('aiConsultModal')) return;
    const m=document.createElement('div'); m.id='aiConsultModal';
    m.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.8);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:25px;border-radius:15px;width:400px;color:white;">
            <h4 style="margin-bottom:15px;">AI Emotional Support 🤖</h4>
            <div id="aiChatBox" style="height:200px;overflow-y:auto;background:#1f2937;padding:10px;border-radius:10px;margin-bottom:10px;"></div>
            <input type="text" id="aiMessageInput" placeholder="Type your message..." style="width:100%;padding:8px;border-radius:8px;border:none;margin-bottom:10px;" onkeydown="if(event.key==='Enter')sendAIMessage()">
            <button onclick="sendAIMessage()" style="width:100%;padding:8px;border-radius:8px;background:#22c55e;color:white;border:none;margin-bottom:6px;cursor:pointer;">Send</button>
            <button onclick="closeAIConsult()" style="width:100%;padding:8px;border-radius:8px;background:#ef4444;color:white;border:none;cursor:pointer;">Close &amp; Re-Check Emotion</button>
        </div></div>`;
    document.body.appendChild(m);
}
function closeAIConsult(){ document.getElementById('aiConsultModal')?.remove(); setTimeout(()=>requestCameraAccess(),1000); }
function sendAIMessage(){
    const inp=document.getElementById('aiMessageInput'); const msg=inp.value.trim(); if(!msg) return;
    const box=document.getElementById('aiChatBox');
    box.innerHTML+=`<div style="margin-bottom:6px;"><strong>You:</strong> ${msg}</div>`; inp.value='';
    fetch('/ai-chat',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({message:msg})})
    .then(r=>r.json()).then(d=>{ box.innerHTML+=`<div style="margin-bottom:6px;color:#22c55e;"><strong>AI:</strong> ${d.reply}</div>`; box.scrollTop=box.scrollHeight; });
}
</script>

<script>
function openAIConsultHappy(){
    if(document.getElementById('aiConsultHappyModal')) return;
    const m=document.createElement('div'); m.id='aiConsultHappyModal';
    m.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.8);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:25px;border-radius:15px;width:400px;color:white;">
            <h4 style="margin-bottom:15px;">AI Emotional Support 🤖</h4>
            <div id="aiChatBoxH" style="height:200px;overflow-y:auto;background:#1f2937;padding:10px;border-radius:10px;margin-bottom:10px;font-size:13px;"></div>
            <input type="text" id="aiMessageInputH" placeholder="Type your message..." style="width:100%;padding:8px;border-radius:8px;border:none;margin-bottom:10px;" onkeydown="if(event.key==='Enter')sendAIMessageHappy()">
            <button onclick="sendAIMessageHappy()" style="width:100%;padding:8px;border-radius:8px;background:#22c55e;color:white;border:none;margin-bottom:6px;cursor:pointer;font-weight:600;">Send</button>
            <button onclick="closeAIConsultHappy()" style="width:100%;padding:8px;border-radius:8px;background:#ef4444;color:white;border:none;cursor:pointer;font-weight:600;">Close</button>
        </div></div>`;
    document.body.appendChild(m);
}
function closeAIConsultHappy(){ document.getElementById('aiConsultHappyModal')?.remove(); window.location.href='/user/dashboard'; }
function sendAIMessageHappy(){
    const inp=document.getElementById('aiMessageInputH'); const msg=inp.value.trim(); if(!msg) return;
    const box=document.getElementById('aiChatBoxH');
    box.innerHTML+=`<div style="margin-bottom:6px;"><strong>You:</strong> ${msg}</div>`; inp.value='';
    fetch('/ai-chat',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({message:msg})})
    .then(r=>r.json()).then(d=>{ box.innerHTML+=`<div style="margin-bottom:6px;color:#22c55e;"><strong>AI:</strong> ${d.reply}</div>`; box.scrollTop=box.scrollHeight; });
}
</script>

</body>
</html>