{{--
=======================================================
  MOOD SELFIE PARTIAL
  Place: resources/views/partials/mood_selfie.blade.php
  Use:   @include('partials.mood_selfie')  in user_app.blade.php
  Trigger from scanEmotion():
    if(emotion === 'happy' || emotion === 'surprise'){
        setTimeout(() => openMoodSelfie(video), 600);
    }
=======================================================
--}}

<style>
#moodSelfieModal {
    position:fixed; inset:0;
    background:rgba(0,0,0,0.92);
    backdrop-filter:blur(14px);
    display:none; align-items:center;
    justify-content:center; z-index:10002; padding:16px;
}
#moodSelfieModal.show { display:flex; }

.ms-box {
    background:#111118;
    border:1px solid rgba(255,255,255,0.09);
    border-radius:26px; padding:24px 22px 22px;
    width:100%; max-width:400px;
    text-align:center; position:relative; overflow:hidden;
}

/* confetti */
.ms-confetti { position:absolute; inset:0; pointer-events:none; overflow:hidden; border-radius:26px; z-index:0; }
.ms-confetti span {
    position:absolute; border-radius:2px; top:-14px;
    animation:cfall 2s ease-in forwards;
}
@keyframes cfall {
    0%   { transform:translateY(0) rotate(0deg) scale(1);       opacity:1; }
    100% { transform:translateY(530px) rotate(600deg) scale(0.5); opacity:0; }
}

/* header */
.ms-head { position:relative; z-index:1; margin-bottom:14px; }
.ms-head h4 { font-size:1.1rem; font-weight:700; color:#fff; margin-bottom:3px; }
.ms-head p  { font-size:0.8rem; color:#888898; }

/* canvas */
.ms-canvas-wrap {
    position:relative; border-radius:16px; overflow:hidden;
    background:#000; margin-bottom:13px; aspect-ratio:4/3; z-index:1;
}
#selfieCanvas { width:100%; height:100%; object-fit:cover; display:block; }
.ms-emoji-layer { position:absolute; inset:0; pointer-events:none; }
.ms-emoji-layer span {
    position:absolute; font-size:1.55rem; user-select:none;
    animation:floatE 2.8s ease-in-out infinite alternate;
}
@keyframes floatE {
    0%   { transform:translateY(0) scale(1); }
    100% { transform:translateY(-9px) scale(1.12); }
}

/* filter pills */
.ms-filters {
    display:flex; gap:6px; justify-content:center;
    flex-wrap:wrap; margin-bottom:14px; position:relative; z-index:1;
}
.ms-pill {
    padding:5px 12px; border-radius:50px; cursor:pointer;
    border:1px solid rgba(255,255,255,0.09); background:#18181f;
    color:#888898; font-size:0.76rem; font-weight:600; transition:0.2s;
}
.ms-pill:hover, .ms-pill.on {
    background:rgba(230,57,70,0.15); border-color:#e63946; color:#fff;
}

/* action buttons */
.ms-actions { display:flex; gap:8px; align-items:center; position:relative; z-index:1; }
.ms-btn {
    flex:1; padding:11px; border-radius:12px; border:none;
    font-family:'Outfit',sans-serif; font-size:0.86rem; font-weight:600;
    cursor:pointer; transition:0.2s;
    display:flex; align-items:center; justify-content:center; gap:6px;
}
.ms-btn.retake { background:#18181f; color:#888898; border:1px solid rgba(255,255,255,0.08); }
.ms-btn.retake:hover { color:#fff; }
.ms-btn.save   { background:#e63946; color:#fff; }
.ms-btn.save:hover   { background:#c1121f; transform:translateY(-1px); box-shadow:0 6px 18px rgba(230,57,70,0.4); }
.ms-skip {
    background:none; border:none; color:#555; font-size:0.76rem;
    cursor:pointer; text-decoration:underline;
    font-family:'Outfit',sans-serif; padding:0 4px; white-space:nowrap;
}
.ms-skip:hover { color:#888; }

/* toast */
#selfieSavedToast {
    position:fixed; bottom:28px; left:50%;
    transform:translateX(-50%) translateY(16px);
    background:#18181f; border:1px solid rgba(34,197,94,0.35);
    color:#4ade80; padding:9px 22px; border-radius:50px;
    font-size:0.84rem; font-weight:600; opacity:0;
    transition:opacity 0.3s, transform 0.3s;
    z-index:10020; pointer-events:none;
}
#selfieSavedToast.show { opacity:1; transform:translateX(-50%) translateY(0); }
</style>

{{-- ── HTML ── --}}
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

{{-- ── SCRIPT ── --}}
<script>
(function(){

    /* emoji sets + tint per filter */
    const FILTERS = {
        none:       { emojis:[], tint:null, rainbow:false },
        hearts:     { emojis:['❤️','💕','💖','💗','💓'],  tint:'rgba(255,80,120,0.12)', rainbow:false },
        stars:      { emojis:['⭐','✨','🌟','💫','⚡'],  tint:'rgba(255,220,50,0.10)', rainbow:false },
        party:      { emojis:['🎉','🥳','🎊','🎈','🍾'],  tint:'rgba(120,80,255,0.10)', rainbow:false },
        sunglasses: { emojis:['😎','🕶️','🤙','🔥','👑'],  tint:'rgba(0,0,0,0.15)',      rainbow:false },
        rainbow:    { emojis:['🌈','☀️','🦄','💜','🌸'],  tint:null,                    rainbow:true  },
    };

    /* fixed emoji positions (fraction of w/h) */
    const POS = [
        [0.05,0.04],[0.22,0.07],[0.42,0.03],[0.62,0.06],[0.80,0.04],
        [0.10,0.78],[0.30,0.82],[0.55,0.80],[0.72,0.75],[0.88,0.79],
    ];

    let _rawData = null;
    let _filter  = 'none';

    /* ── called from scanEmotion() ── */
    window.openMoodSelfie = function(videoEl){
        _capture(videoEl);
        _applyFilter('none');
        _resetPills();
        _confetti();
        document.getElementById('moodSelfieModal').classList.add('show');
    };

    /* capture mirrored frame */
    function _capture(videoEl){
        const c   = document.getElementById('selfieCanvas');
        c.width   = videoEl.videoWidth  || 640;
        c.height  = videoEl.videoHeight || 480;
        const ctx = c.getContext('2d');
        ctx.save();
        ctx.scale(-1,1);
        ctx.drawImage(videoEl, -c.width, 0, c.width, c.height);
        ctx.restore();
        _rawData = ctx.getImageData(0, 0, c.width, c.height);
    }

    /* apply filter to canvas + emoji layer */
    function _applyFilter(f){
        _filter = f;
        const c   = document.getElementById('selfieCanvas');
        const ctx = c.getContext('2d');
        const cfg = FILTERS[f];

        if(_rawData) ctx.putImageData(_rawData, 0, 0);

        if(cfg.rainbow){
            const g = ctx.createLinearGradient(0,0,c.width,c.height);
            g.addColorStop(0,    'rgba(255,80,80,0.15)');
            g.addColorStop(0.33, 'rgba(80,255,80,0.15)');
            g.addColorStop(0.66, 'rgba(80,80,255,0.15)');
            g.addColorStop(1,    'rgba(255,200,50,0.15)');
            ctx.fillStyle = g;
            ctx.fillRect(0,0,c.width,c.height);
        } else if(cfg.tint){
            ctx.fillStyle = cfg.tint;
            ctx.fillRect(0,0,c.width,c.height);
        }

        /* floating emoji CSS layer */
        const layer = document.getElementById('msEmojiLayer');
        layer.innerHTML = '';
        cfg.emojis.forEach((em,i)=>{
            const s = document.createElement('span');
            s.textContent = em;
            const p = POS[i] || [Math.random(), Math.random()];
            s.style.left           = (p[0]*100)+'%';
            s.style.top            = (p[1]*100)+'%';
            s.style.animationDelay = (i*0.28)+'s';
            layer.appendChild(s);
        });
    }

    /* pill click handler */
    window.msPill = function(el){
        document.querySelectorAll('.ms-pill').forEach(p=>p.classList.remove('on'));
        el.classList.add('on');
        _applyFilter(el.dataset.f);
    };

    /* retake — re-capture from live video */
    window.msRetake = function(){
        const vid = document.getElementById('video');
        _capture(vid);
        _applyFilter(_filter);
    };

    /* bake emojis + watermark → download */
    window.msSave = function(){
        const src = document.getElementById('selfieCanvas');
        const tmp = document.createElement('canvas');
        tmp.width = src.width; tmp.height = src.height;
        const ctx = tmp.getContext('2d');

        ctx.drawImage(src, 0, 0);

        /* bake emojis */
        const emojis = FILTERS[_filter].emojis;
        if(emojis.length){
            ctx.font         = Math.round(src.width*0.085)+'px serif';
            ctx.textBaseline = 'top';
            emojis.forEach((em,i)=>{
                const p = POS[i]||[0.05+i*0.17, 0.04];
                ctx.fillText(em, src.width*p[0], src.height*p[1]);
            });
        }

        /* watermark */
        ctx.font         = Math.round(src.width*0.032)+'px Outfit,sans-serif';
        ctx.fillStyle    = 'rgba(255,255,255,0.5)';
        ctx.textAlign    = 'right';
        ctx.textBaseline = 'bottom';
        ctx.fillText('❤️ HeartBeat', src.width-10, src.height-8);

        const a    = document.createElement('a');
        a.download = 'heartbeat-happy-'+Date.now()+'.jpg';
        a.href     = tmp.toDataURL('image/jpeg', 0.93);
        a.click();
        _toast();
    };

    /* close */
    window.msClose = function(){
        document.getElementById('moodSelfieModal').classList.remove('show');
        document.getElementById('msEmojiLayer').innerHTML = '';
    };

    /* confetti burst */
    function _confetti(){
        const wrap = document.getElementById('msConfetti');
        wrap.innerHTML = '';
        const colors = ['#e63946','#fde047','#4ade80','#60a5fa','#c4b5fd','#fdba74','#f9a8d4'];
        for(let i=0;i<32;i++){
            const s  = document.createElement('span');
            const sz = 5+Math.random()*7;
            s.style.cssText = `left:${Math.random()*100}%;width:${sz}px;height:${sz}px;`
                + `background:${colors[Math.floor(Math.random()*colors.length)]};`
                + `border-radius:${Math.random()>.5?'50%':'2px'};`
                + `animation-delay:${(Math.random()*0.7).toFixed(2)}s;`
                + `animation-duration:${(1.5+Math.random()*0.9).toFixed(2)}s;`;
            wrap.appendChild(s);
        }
    }

    function _resetPills(){
        document.querySelectorAll('.ms-pill').forEach(p=>p.classList.remove('on'));
        document.querySelector('.ms-pill[data-f="none"]')?.classList.add('on');
        _filter = 'none';
    }

    function _toast(){
        const t = document.getElementById('selfieSavedToast');
        t.classList.add('show');
        setTimeout(()=>t.classList.remove('show'), 2800);
    }

})();
</script>