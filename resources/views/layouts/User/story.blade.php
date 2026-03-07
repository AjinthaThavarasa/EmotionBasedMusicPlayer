<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ ucfirst($emotion) }} Mood Stories - HeartBeat</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body { margin:0; font-family:'Poppins',sans-serif; background:#1a0000; color:#fff; padding:20px; }
.container { max-width:1200px; margin:auto; }
h3 { font-size:28px; margin-bottom:20px; color:#ff4d4d; text-align:center; }
.search-bar { display:flex; justify-content:center; margin-bottom:20px; }
.search-bar input { width:100%; max-width:500px; padding:10px 15px; border-radius:12px; border:none; font-size:16px; outline:none; }
.story-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:20px; }
.story-card { background:rgba(255,0,0,0.2); border-radius:15px; overflow:hidden; cursor:pointer; transition:transform 0.3s,box-shadow 0.3s; display:flex; flex-direction:column; align-items:center; padding:15px; }
.story-card:hover { transform:scale(1.05); box-shadow:0 10px 20px rgba(255,0,0,0.5); }
.story-card img { width:100px; height:140px; object-fit:contain; margin-bottom:10px; }
.story-card h4 { text-align:center; font-size:16px; margin:0; color:#fff; }
.modal { display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; backdrop-filter:blur(12px); background:rgba(0,0,0,0.8); justify-content:center; align-items:center; padding:20px; }
.modal-content { background:#330000; border-radius:15px; padding:20px; width:90%; max-width:800px; text-align:center; position:relative; }
.modal-content iframe { width:100%; height:500px; border:none; border-radius:10px; }
.close-btn { position:absolute; top:15px; right:20px; font-size:24px; color:#ff4d4d; cursor:pointer; }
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
.ms-btn { flex:1; padding:11px; border-radius:12px; border:none; font-family:'Poppins',sans-serif; font-size:0.86rem; font-weight:600; cursor:pointer; transition:0.2s; display:flex; align-items:center; justify-content:center; gap:6px; }
.ms-btn.retake { background:#18181f; color:#888898; border:1px solid rgba(255,255,255,0.08); }
.ms-btn.retake:hover { color:#fff; }
.ms-btn.save { background:#e63946; color:#fff; }
.ms-btn.save:hover { background:#c1121f; transform:translateY(-1px); box-shadow:0 6px 18px rgba(230,57,70,0.4); }
.ms-skip { background:none; border:none; color:#555; font-size:0.76rem; cursor:pointer; text-decoration:underline; padding:0 4px; white-space:nowrap; }
#selfieSavedToast { position:fixed; bottom:28px; left:50%; transform:translateX(-50%) translateY(16px); background:#18181f; border:1px solid rgba(34,197,94,0.35); color:#4ade80; padding:9px 22px; border-radius:50px; font-size:0.84rem; font-weight:600; opacity:0; transition:opacity 0.3s,transform 0.3s; z-index:10020; pointer-events:none; }
#selfieSavedToast.show { opacity:1; transform:translateX(-50%) translateY(0); }
</style>
</head>
<body>

<div class="container">
    <div style="display:flex;justify-content:flex-end;margin-bottom:10px;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="padding:8px 18px;background:#ef4444;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:14px;font-weight:600;">🚪 Logout</button>
        </form>
    </div>
    <h3>{{ ucfirst($emotion) }} Mood Stories</h3>
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search stories...">
    </div>
    <div class="story-grid" id="storyGrid"></div>
</div>

<!-- STORY PDF MODAL -->
<div class="modal" id="storyModal">
    <div class="modal-content">
        <span class="close-btn" id="closeModal">&times;</span>
        <h4 id="modalTitle"></h4>
        <iframe id="modalPDF" src=""></iframe>
    </div>
</div>

<!-- MOOD SELFIE MODAL -->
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

@php
$storyArray = [];
foreach($stories as $story){
    $storyArray[] = [
        'title' => $story->title,
        'file'  => asset('storage/' . $story->file),
        'image' => $story->image
            ? asset('storage/' . $story->image)
            : asset('images/default-thumbnail.png')
    ];
}
@endphp

<!-- =================== GLOBALS =================== -->
<script>
const stories        = @json($storyArray);
const EMOTION        = "{{ strtolower($emotion ?? '') }}";
const CSRF           = document.querySelector('meta[name="csrf-token"]').content;
const NEG_EMOTIONS   = ['sad','angry','fear','disgust'];
const HAPPY_EMOTIONS = ['happy','surprise'];

const storyGrid   = document.getElementById('storyGrid');
const searchInput = document.getElementById('searchInput');
const modal       = document.getElementById('storyModal');
const modalTitle  = document.getElementById('modalTitle');
const modalPDF    = document.getElementById('modalPDF');
const closeModal  = document.getElementById('closeModal');
</script>

<!-- =================== STORY GRID =================== -->
<script>
function renderStories(list){
    storyGrid.innerHTML='';
    list.forEach((story,index)=>{
        const card=document.createElement('div');
        card.className='story-card';
        card.innerHTML=`<img src="${story.image}" alt="${story.title}"><h4>${story.title}</h4>`;
        card.addEventListener('click',()=> openStoryModal(index));
        storyGrid.appendChild(card);
    });
}

function openStoryModal(index){
    modalTitle.textContent=stories[index].title;
    modalPDF.src=stories[index].file;
    modal.style.display='flex';
}

function closeModalFunc(){ modal.style.display='none'; modalPDF.src=''; }

searchInput.addEventListener('input',()=>{
    const q=searchInput.value.toLowerCase();
    renderStories(stories.filter(s=>s.title.toLowerCase().includes(q)));
});

closeModal.addEventListener('click', closeModalFunc);
window.addEventListener('click', e=>{ if(e.target===modal) closeModalFunc(); });
renderStories(stories);
</script>

<!-- =================== PAGE INIT =================== -->
<script>
document.addEventListener('DOMContentLoaded', function(){
    /* negative — start healing + 3 min timer */
    if(NEG_EMOTIONS.includes(EMOTION)){
        fetch('/start-healing',{
            method:'POST',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
            body:JSON.stringify({emotion:EMOTION})
        });
        window.negTimer = setTimeout(()=>{
            if(!window.healingShown){
                window.healingShown=true;
                showHealingPopup();
            }
        }, 180000); // 3 min for stories
    }
    /* happy/surprise — 3 min → satisfaction popup */
    if(HAPPY_EMOTIONS.includes(EMOTION)){
        window.happyTimer = setTimeout(()=>{
            showHappySatisfactionPopup();
        }, 180000);
    }
});
</script>

<!-- =================== NEGATIVE — HEALING POPUP =================== -->
<script>
function showHealingPopup(){
    if(document.getElementById('healingModal')) return;
    const popup=document.createElement('div'); popup.id='healingModal';
    popup.innerHTML=`
        <div style="position:fixed;inset:0;background:rgba(0,0,0,.75);display:flex;justify-content:center;align-items:center;z-index:9999;">
            <div style="background:#111827;padding:30px;border-radius:20px;text-align:center;width:360px;color:white;">
                <h4 style="margin-bottom:15px;">Are you feeling better now? ❤️</h4>
                <div style="margin-top:20px;display:flex;justify-content:space-around;">
                    <button onclick="sendResponse(true)"  style="padding:10px 20px;border:none;border-radius:10px;background:#22c55e;color:white;cursor:pointer;">Yes 👍</button>
                    <button onclick="sendResponse(false)" style="padding:10px 20px;border:none;border-radius:10px;background:#ef4444;color:white;cursor:pointer;">Not Yet 👎</button>
                </div>
            </div>
        </div>`;
    document.body.appendChild(popup);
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

<!-- =================== HAPPY — SATISFACTION POPUP =================== -->
<script>
function showHappySatisfactionPopup(){
    if(document.getElementById('happySatModal')) return;
    const el=document.createElement('div'); el.id='happySatModal';
    el.innerHTML=`
    <div style="position:fixed;inset:0;background:rgba(0,0,0,.75);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:32px 28px;border-radius:22px;text-align:center;width:360px;color:#fff;">
            <div style="font-size:2.2rem;margin-bottom:10px;">📖</div>
            <h4 style="font-size:1.1rem;margin-bottom:8px;">Are you satisfied?</h4>
            <p style="font-size:13px;opacity:.6;margin-bottom:24px;">You've been reading for a while. How do you feel?</p>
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

<!-- =================== CAMERA CAPTURE → MOOD SELFIE =================== -->
<script>
let _msRaw=null, _msFilter='none';

async function captureForSelfie(){
    const spin=document.createElement('div'); spin.id='captureSpin';
    spin.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.65);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:10001;color:#fff;">
        <div style="width:52px;height:52px;border:4px solid #ff4d4d;border-top-color:transparent;border-radius:50%;animation:cspn .8s linear infinite;margin-bottom:14px;"></div>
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
                <button onclick="this.closest('div').parentElement.remove();"
                    style="padding:9px 22px;border:none;border-radius:8px;background:#ff4d4d;color:#fff;cursor:pointer;">OK</button>
            </div></div>`;
        document.body.appendChild(errEl);
    }
}
</script>

<!-- =================== MOOD SELFIE FILTERS =================== -->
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
    ctx.font=Math.round(src.width*.032)+'px Poppins,sans-serif'; ctx.fillStyle='rgba(255,255,255,.5)'; ctx.textAlign='right'; ctx.textBaseline='bottom'; ctx.fillText('❤️ HeartBeat',src.width-10,src.height-8);
    const a=document.createElement('a'); a.download='heartbeat-happy-'+Date.now()+'.jpg'; a.href=tmp.toDataURL('image/jpeg',.93); a.click();
    const t=document.getElementById('selfieSavedToast'); t.classList.add('show'); setTimeout(()=>t.classList.remove('show'),2800);
}
function msClose(){ document.getElementById('moodSelfieModal').classList.remove('show'); document.getElementById('msEmojiLayer').innerHTML=''; }
function resetMsPills(){ document.querySelectorAll('.ms-pill').forEach(p=>p.classList.remove('on')); document.querySelector('.ms-pill[data-f="none"]')?.classList.add('on'); _msFilter='none'; }
function msConfettiBurst(){
    const w=document.getElementById('msConfetti'); w.innerHTML='';
    const cols=['#e63946','#fde047','#4ade80','#60a5fa','#c4b5fd','#fdba74'];
    for(let i=0;i<30;i++){ const s=document.createElement('span'); const sz=5+Math.random()*7; s.style.cssText=`left:${Math.random()*100}%;width:${sz}px;height:${sz}px;background:${cols[Math.floor(Math.random()*cols.length)]};border-radius:${Math.random()>.5?'50%':'2px'};animation-delay:${(Math.random()*.7).toFixed(2)}s;animation-duration:${(1.5+Math.random()*.9).toFixed(2)}s;`; w.appendChild(s); }
}
</script>

<!-- =================== NEGATIVE — CAMERA RECHECK =================== -->
<script>
function requestCameraAccess(){
    if(document.getElementById('cameraConsentModal')) return;
    const m=document.createElement('div'); m.id='cameraConsentModal';
    m.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.8);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:30px;border-radius:20px;text-align:center;width:380px;color:white;">
            <h4 style="margin-bottom:15px;">Emotion Re-Check 📷</h4>
            <p style="font-size:14px;opacity:.8;margin-bottom:20px;">We'll scan your face again to measure improvement.</p>
            <div style="display:flex;justify-content:space-around;">
                <button onclick="approveCamera()" style="padding:10px 20px;border:none;border-radius:10px;background:#22c55e;color:white;cursor:pointer;">Allow</button>
                <button onclick="denyCamera()"    style="padding:10px 20px;border:none;border-radius:10px;background:#ef4444;color:white;cursor:pointer;">Cancel</button>
            </div>
        </div></div>`;
    document.body.appendChild(m);
}
function approveCamera(){ document.getElementById('cameraConsentModal').remove(); startEmotionRecheck(); }
function denyCamera()   { document.getElementById('cameraConsentModal').remove(); }

async function startEmotionRecheck(){
    try{
        const stream=await navigator.mediaDevices.getUserMedia({video:true});
        const vid=document.createElement('video'); vid.srcObject=stream; await vid.play();
        const spin=document.createElement('div'); spin.id='recheckSpin';
        spin.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.6);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:9999;color:white;">
            <div style="border:4px solid #ff4d4d;border-top-color:transparent;border-radius:50%;width:50px;height:50px;animation:spin .8s linear infinite;margin-bottom:15px;"></div>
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
    }catch(e){ alert('Camera permission denied.'); }
}

function showRecheckError(msg){
    const el=document.createElement('div');
    el.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.7);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;padding:25px;border-radius:15px;width:340px;text-align:center;color:white;">
            <p style="color:#ef4444;font-size:15px;margin-bottom:15px;">⚠ ${msg}</p>
            <button onclick="this.closest('div').parentElement.remove();requestCameraAccess();" style="padding:8px 20px;border:none;border-radius:8px;background:#e74c3c;color:white;cursor:pointer;">Try Again</button>
            <button onclick="this.closest('div').parentElement.remove();" style="margin-left:10px;padding:8px 20px;border:none;border-radius:8px;background:#555;color:white;cursor:pointer;">Skip</button>
        </div></div>`;
    document.body.appendChild(el);
}
</script>

<!-- =================== COMPARE (DB-BASED) =================== -->
<script>
async function compareEmotionFromDB(newEmotion,newConfidence){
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
        body:JSON.stringify({old_emotion:oldEmotion,old_confidence:oldConfidence,new_emotion:newEmotion,new_confidence:newConfidence,improvement,source:'stories'})});
    showResultModal(oldEmotion,newEmotion,oldConfidence,newConfidence,improvement);
}
</script>

<!-- =================== RESULT MODAL =================== -->
<script>
function showResultModal(oldE,newE,oldC,newC,imp){
    let msg,color,barClass;
    if(imp>10)        {msg='✅ Great improvement! Stories are helping you 📖';color='#22c55e';barClass='';}
    else if(imp>=-10) {msg='⚖ Your emotional state is stable.';               color='#facc15';barClass='neutral';}
    else              {msg='⚠ Emotional state needs more attention.';          color='#ef4444';barClass='negative';}
    const m=document.createElement('div'); m.id='resultModal';
    m.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.75);display:flex;justify-content:center;align-items:center;z-index:9999;">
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
            <button id="continueBtn" style="margin-top:18px;padding:10px 30px;border:none;border-radius:10px;background:#22c55e;color:white;font-weight:600;cursor:pointer;">Continue Reading 📖</button>
        </div></div>`;
    document.body.appendChild(m);
    setTimeout(()=>{ const b=document.getElementById('iBar'); if(b) b.style.width=Math.abs(imp)+'%'; },200);
    document.getElementById('continueBtn').addEventListener('click',()=>{ document.getElementById('resultModal').remove(); });
}
</script>

<!-- =================== NEGATIVE — AI CONSULT =================== -->
<script>
function openAIConsult(){
    if(document.getElementById('aiConsultModal')) return;
    const m=document.createElement('div'); m.id='aiConsultModal';
    m.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.85);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;width:420px;border-radius:20px;padding:25px;color:white;display:flex;flex-direction:column;">
            <h3 style="text-align:center;margin-bottom:15px;">🤖 AI Emotional Support</h3>
            <div id="aiChatBox" style="height:250px;overflow-y:auto;background:#1f2937;padding:12px;border-radius:12px;margin-bottom:12px;"></div>
            <input type="text" id="aiMessageInput" placeholder="Type your message..." style="padding:10px;border-radius:10px;border:none;margin-bottom:10px;" onkeydown="if(event.key==='Enter')sendAIMessage()">
            <button onclick="sendAIMessage()" style="padding:10px;border:none;border-radius:10px;background:#22c55e;color:white;margin-bottom:8px;cursor:pointer;">Send</button>
            <button onclick="closeAIConsult()" style="padding:8px;border:none;border-radius:10px;background:#ef4444;color:white;cursor:pointer;">Close &amp; Re-Check Emotion</button>
        </div></div>`;
    document.body.appendChild(m);
}
function closeAIConsult(){ document.getElementById('aiConsultModal')?.remove(); setTimeout(()=>requestCameraAccess(),1000); }
function sendAIMessage(){
    const inp=document.getElementById('aiMessageInput'); const msg=inp.value.trim(); if(!msg) return;
    const box=document.getElementById('aiChatBox');
    box.innerHTML+=`<div style="margin-bottom:10px;"><strong style="color:#60a5fa;">You:</strong> ${msg}</div>`; inp.value='';
    fetch('/ai-chat',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({message:msg})})
    .then(r=>r.json()).then(d=>{ box.innerHTML+=`<div style="margin-bottom:10px;"><strong style="color:#22c55e;">AI:</strong> ${d.reply}</div>`; box.scrollTop=box.scrollHeight; });
}
</script>

<!-- =================== HAPPY — AI CONSULT =================== -->
<script>
function openAIConsultHappy(){
    if(document.getElementById('aiConsultHappyModal')) return;
    const m=document.createElement('div'); m.id='aiConsultHappyModal';
    m.innerHTML=`<div style="position:fixed;inset:0;background:rgba(0,0,0,.85);display:flex;justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#111827;width:420px;border-radius:20px;padding:25px;color:white;display:flex;flex-direction:column;">
            <h3 style="text-align:center;margin-bottom:15px;">🤖 AI Emotional Support</h3>
            <div id="aiChatBoxH" style="height:250px;overflow-y:auto;background:#1f2937;padding:12px;border-radius:12px;margin-bottom:12px;font-size:13px;"></div>
            <input type="text" id="aiMessageInputH" placeholder="Type your message..." style="padding:10px;border-radius:10px;border:none;margin-bottom:10px;" onkeydown="if(event.key==='Enter')sendAIMessageHappy()">
            <button onclick="sendAIMessageHappy()" style="padding:10px;border:none;border-radius:10px;background:#22c55e;color:white;margin-bottom:8px;cursor:pointer;font-weight:600;">Send</button>
            <button onclick="closeAIConsultHappy()" style="padding:8px;border:none;border-radius:10px;background:#ef4444;color:white;cursor:pointer;font-weight:600;">Close</button>
        </div></div>`;
    document.body.appendChild(m);
}
function closeAIConsultHappy(){ document.getElementById('aiConsultHappyModal')?.remove(); window.location.href='/user/dashboard'; }
function sendAIMessageHappy(){
    const inp=document.getElementById('aiMessageInputH'); const msg=inp.value.trim(); if(!msg) return;
    const box=document.getElementById('aiChatBoxH');
    box.innerHTML+=`<div style="margin-bottom:10px;"><strong style="color:#60a5fa;">You:</strong> ${msg}</div>`; inp.value='';
    fetch('/ai-chat',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({message:msg})})
    .then(r=>r.json()).then(d=>{ box.innerHTML+=`<div style="margin-bottom:10px;"><strong style="color:#22c55e;">AI:</strong> ${d.reply}</div>`; box.scrollTop=box.scrollHeight; });
}
</script>

</body>
</html>