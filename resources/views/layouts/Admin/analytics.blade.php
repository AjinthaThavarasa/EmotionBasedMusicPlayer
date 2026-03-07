<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Emotion Analytics — HeartBeat Admin</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root {
    --bg:       #0a0a0f;
    --surface:  #111118;
    --card:     #16161f;
    --border:   rgba(255,255,255,0.07);
    --accent:   #7c6af7;
    --green:    #22c55e;
    --red:      #ef4444;
    --yellow:   #f59e0b;
    --text:     #e2e2f0;
    --muted:    #6b6b8a;
}
* { margin:0; padding:0; box-sizing:border-box; }
body {
    font-family:'DM Sans',sans-serif;
    background:var(--bg);
    color:var(--text);
    min-height:100vh;
    padding:32px 24px;
}

/* ── HEADER ─────────────────────────── */
.top-bar {
    display:flex; justify-content:space-between; align-items:center;
    margin-bottom:32px;
}
.top-bar h1 { font-size:1.6rem; font-weight:700; letter-spacing:-.5px; }
.top-bar h1 span { color:var(--accent); }
.btn-csv {
    display:inline-flex; align-items:center; gap:8px;
    padding:10px 22px; background:var(--accent);
    color:#fff; border-radius:10px; text-decoration:none;
    font-weight:600; font-size:14px; transition:.2s;
}
.btn-csv:hover { background:#6355e0; color:#fff; }

/* ── STAT CARDS ─────────────────────── */
.stats-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(170px,1fr));
    gap:16px; margin-bottom:28px;
}
.stat-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:14px; padding:20px 18px;
    display:flex; flex-direction:column; gap:6px;
}
.stat-card .label { font-size:12px; color:var(--muted); text-transform:uppercase; letter-spacing:.5px; }
.stat-card .value { font-size:28px; font-weight:700; font-family:'DM Mono',monospace; }
.stat-card.green .value { color:var(--green); }
.stat-card.red   .value { color:var(--red); }
.stat-card.yellow .value { color:var(--yellow); }
.stat-card.purple .value { color:var(--accent); }

/* ── GRID LAYOUT ─────────────────────── */
.grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px; }
.grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px; margin-bottom:20px; }
@media(max-width:900px) { .grid-2,.grid-3 { grid-template-columns:1fr; } }

/* ── CARD ─────────────────────────── */
.card {
    background:var(--card); border:1px solid var(--border);
    border-radius:16px; padding:22px; margin-bottom:20px;
}
.card h3 {
    font-size:15px; font-weight:600; margin-bottom:18px;
    color:var(--text); display:flex; align-items:center; gap:8px;
}
.card h3 .dot {
    width:8px; height:8px; border-radius:50%;
    background:var(--accent); display:inline-block;
}
canvas { max-height:280px; }

/* ── TABLE ─────────────────────────── */
.table-wrap { overflow-x:auto; }
table { width:100%; border-collapse:collapse; font-size:13px; }
thead th {
    background:rgba(124,106,247,0.15);
    padding:11px 14px; text-align:left;
    font-weight:600; color:var(--muted);
    text-transform:uppercase; font-size:11px;
    letter-spacing:.5px; white-space:nowrap;
}
tbody td { padding:10px 14px; border-bottom:1px solid var(--border); }
tbody tr:hover { background:rgba(255,255,255,0.03); }

/* ── BADGE ─────────────────────────── */
.badge {
    display:inline-block; padding:3px 10px;
    border-radius:20px; font-size:12px; font-weight:600;
}
.badge.positive { background:rgba(34,197,94,.15); color:var(--green); }
.badge.negative { background:rgba(239,68,68,.15);  color:var(--red); }
.badge.neutral  { background:rgba(245,158,11,.15); color:var(--yellow); }

/* ── USER TABLE ─────────────────────── */
.rank { font-family:'DM Mono',monospace; color:var(--muted); font-size:12px; }
.username { font-weight:600; }
.mini-bar-wrap { background:rgba(255,255,255,0.08); border-radius:4px; height:6px; width:100px; display:inline-block; vertical-align:middle; }
.mini-bar { height:100%; border-radius:4px; background:var(--accent); }
.mini-bar.neg { background:var(--red); }

/* ── EMOTION PILL ─────────────────────── */
.emotion-pill {
    display:inline-block; padding:2px 10px;
    border-radius:20px; font-size:12px; font-weight:500;
    text-transform:capitalize;
}
.e-angry   { background:rgba(239,68,68,.2);   color:#f87171; }
.e-sad     { background:rgba(96,165,250,.2);  color:#93c5fd; }
.e-fear    { background:rgba(167,139,250,.2); color:#c4b5fd; }
.e-disgust { background:rgba(163,230,53,.2);  color:#bef264; }
.e-happy   { background:rgba(250,204,21,.2);  color:#fde047; }
.e-neutral { background:rgba(148,163,184,.2); color:#cbd5e1; }
.e-surprise{ background:rgba(249,115,22,.2);  color:#fdba74; }
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="top-bar">
    <h1>🧠 Emotion <span>Analytics</span></h1>
    <a href="{{ route('emotion.report.csv') }}" class="btn-csv">
        ⬇ Download CSV
    </a>
</div>

<!-- ── SUMMARY STATS ── -->
<div class="stats-grid">
    <div class="stat-card purple">
        <span class="label">Total Sessions</span>
        <span class="value">{{ $totalLogs }}</span>
    </div>
    <div class="stat-card {{ $avgImprovement > 0 ? 'green' : ($avgImprovement < 0 ? 'red' : 'yellow') }}">
        <span class="label">Avg Improvement</span>
        <span class="value">{{ round($avgImprovement, 1) }}%</span>
    </div>
    <div class="stat-card green">
        <span class="label">Improved</span>
        <span class="value">{{ $improved }}</span>
    </div>
    <div class="stat-card yellow">
        <span class="label">Stable</span>
        <span class="value">{{ $stable }}</span>
    </div>
    <div class="stat-card red">
        <span class="label">Declined</span>
        <span class="value">{{ $declined }}</span>
    </div>
    <div class="stat-card purple">
        <span class="label">Total Users</span>
        <span class="value">{{ $totalUsers }}</span>
    </div>
</div>

<!-- ── ROW 1: Day-wise trend + Emotion Distribution ── -->
<div class="grid-2">

    <!-- Day-wise improvement trend -->
    <div class="card">
        <h3><span class="dot"></span> Day-wise Improvement (Last 30 Days)</h3>
        <canvas id="dayWiseChart"></canvas>
    </div>

    <!-- Old vs New emotion donut -->
    <div class="card">
        <h3><span class="dot"></span> Before → After Emotion Distribution</h3>
        <canvas id="emotionShiftChart"></canvas>
    </div>

</div>

<!-- ── ROW 2: Old emotion pie + New emotion pie ── -->
<div class="grid-2">

    <div class="card">
        <h3><span class="dot"></span> Initial Emotions (Before Healing)</h3>
        <canvas id="oldEmotionChart"></canvas>
    </div>

    <div class="card">
        <h3><span class="dot"></span> Final Emotions (After Healing)</h3>
        <canvas id="newEmotionChart"></canvas>
    </div>

</div>

<!-- ── ROW 3: Per-user improvement bar ── -->
<div class="card">
    <h3><span class="dot"></span> Per-User Average Improvement</h3>
    <canvas id="userImprovementChart"></canvas>
</div>

<!-- ── USER STATS TABLE ── -->
<div class="card">
    <h3><span class="dot"></span> User Performance Summary</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Sessions</th>
                    <th>Avg Improvement</th>
                    <th>Best</th>
                    <th>Worst</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($userStats as $i => $u)
                <tr>
                    <td class="rank">{{ $i + 1 }}</td>
                    <td class="username">{{ $u->user->username ?? 'User #'.$u->user_id }}</td>
                    <td>{{ $u->total_sessions }}</td>
                    <td>
                        @php $avg = round($u->avg_improvement, 1); @endphp
                        <span class="mini-bar-wrap">
                            <span class="mini-bar {{ $avg < 0 ? 'neg' : '' }}"
                                  style="width:{{ min(abs($avg), 100) }}%"></span>
                        </span>
                        &nbsp;<strong>{{ $avg > 0 ? '+' : '' }}{{ $avg }}%</strong>
                    </td>
                    <td style="color:var(--green)">+{{ round($u->best_improvement, 1) }}%</td>
                    <td style="color:var(--red)">{{ round($u->worst_improvement, 1) }}%</td>
                    <td>
                        @if($avg > 10)
                            <span class="badge positive">Improving</span>
                        @elseif($avg >= -10)
                            <span class="badge neutral">Stable</span>
                        @else
                            <span class="badge negative">Needs Help</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- ── TOP EMOTION TRANSITIONS ── -->
<div class="card">
    <h3><span class="dot"></span> Top Emotion Transitions</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Before</th>
                    <th>→ After</th>
                    <th>Sessions</th>
                    <th>Avg Improvement</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transitionPairs as $t)
                <tr>
                    <td>
                        <span class="emotion-pill e-{{ $t->old_emotion }}">
                            {{ ucfirst($t->old_emotion) }}
                        </span>
                    </td>
                    <td>
                        <span class="emotion-pill e-{{ $t->new_emotion }}">
                            {{ ucfirst($t->new_emotion) }}
                        </span>
                    </td>
                    <td>{{ $t->count }}</td>
                    <td>
                        @php $a = round($t->avg_improvement, 1); @endphp
                        <span class="badge {{ $a > 10 ? 'positive' : ($a < -10 ? 'negative' : 'neutral') }}">
                            {{ $a > 0 ? '+' : '' }}{{ $a }}%
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- ── FULL LOG TABLE ── -->
<div class="card">
    <h3><span class="dot"></span> All Emotion Log Records</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Before</th>
                    <th>Conf</th>
                    <th>After</th>
                    <th>Conf</th>
                    <th>Improvement</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td class="rank">{{ $log->id }}</td>
                    <td>{{ $log->user->username ?? 'User #'.$log->user_id }}</td>
                    <td><span class="emotion-pill e-{{ $log->old_emotion }}">{{ ucfirst($log->old_emotion) }}</span></td>
                    <td>{{ round($log->old_confidence * 100, 1) }}%</td>
                    <td><span class="emotion-pill e-{{ $log->new_emotion }}">{{ ucfirst($log->new_emotion) }}</span></td>
                    <td>{{ round($log->new_confidence * 100, 1) }}%</td>
                    <td>
                        @php $imp = $log->improvement; @endphp
                        <span class="badge {{ $imp > 10 ? 'positive' : ($imp < -10 ? 'negative' : 'neutral') }}">
                            {{ $imp > 0 ? '+' : '' }}{{ $imp }}%
                        </span>
                    </td>
                    <td style="color:var(--muted);font-size:12px;">
                        {{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, H:i') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- ══════════ CHARTS ══════════ -->
<script>
const emotionColors = {
    angry:    '#f87171',
    sad:      '#93c5fd',
    fear:     '#c4b5fd',
    disgust:  '#bef264',
    happy:    '#fde047',
    neutral:  '#cbd5e1',
    surprise: '#fdba74'
};
function eColor(e){ return emotionColors[e?.toLowerCase()] || '#a5b4fc'; }

Chart.defaults.color = '#6b6b8a';
Chart.defaults.font.family = "'DM Sans', sans-serif";

// ── 1. Day-wise line chart ──────────────────────────
const dayWise = @json($dayWise);
new Chart(document.getElementById('dayWiseChart'), {
    type: 'line',
    data: {
        labels: dayWise.map(d => d.day),
        datasets: [{
            label: 'Avg Improvement %',
            data:  dayWise.map(d => parseFloat(d.avg_improvement).toFixed(1)),
            borderColor: '#7c6af7',
            backgroundColor: 'rgba(124,106,247,0.15)',
            tension: 0.4, fill: true,
            pointBackgroundColor: '#7c6af7',
            pointRadius: 4
        },{
            label: 'Sessions',
            data:  dayWise.map(d => d.sessions),
            borderColor: '#22c55e',
            backgroundColor: 'rgba(34,197,94,0.1)',
            tension: 0.4, fill: false,
            pointBackgroundColor: '#22c55e',
            pointRadius: 4,
            yAxisID: 'y2'
        }]
    },
    options: {
        responsive:true,
        interaction:{ mode:'index', intersect:false },
        plugins:{ legend:{ labels:{ color:'#e2e2f0', boxWidth:12 }}},
        scales:{
            x:{ ticks:{ color:'#6b6b8a', maxTicksLimit:10 }, grid:{ color:'rgba(255,255,255,0.05)' }},
            y:{ ticks:{ color:'#6b6b8a' }, grid:{ color:'rgba(255,255,255,0.05)' }},
            y2:{ position:'right', ticks:{ color:'#22c55e' }, grid:{ drawOnChartArea:false }}
        }
    }
});

// ── 2. Emotion shift bar chart ──────────────────────
const oldDist = @json($oldEmotionDist);
const newDist = @json($newEmotionDist);

// Merge all emotion labels
const allEmotions = [...new Set([
    ...oldDist.map(d=>d.old_emotion),
    ...newDist.map(d=>d.new_emotion)
])];

const oldMap = Object.fromEntries(oldDist.map(d=>[d.old_emotion, d.total]));
const newMap = Object.fromEntries(newDist.map(d=>[d.new_emotion, d.total]));

new Chart(document.getElementById('emotionShiftChart'), {
    type: 'bar',
    data: {
        labels: allEmotions.map(e => e.charAt(0).toUpperCase()+e.slice(1)),
        datasets:[{
            label: 'Before',
            data:  allEmotions.map(e => oldMap[e] || 0),
            backgroundColor: allEmotions.map(e => eColor(e)+'99'),
            borderColor:     allEmotions.map(e => eColor(e)),
            borderWidth:1, borderRadius:6
        },{
            label: 'After',
            data:  allEmotions.map(e => newMap[e] || 0),
            backgroundColor: allEmotions.map(e => eColor(e)+'44'),
            borderColor:     allEmotions.map(e => eColor(e)),
            borderWidth:1, borderRadius:6,
            borderDash:[4,4]
        }]
    },
    options:{
        responsive:true,
        plugins:{ legend:{ labels:{ color:'#e2e2f0', boxWidth:12 }}},
        scales:{
            x:{ ticks:{ color:'#6b6b8a' }, grid:{ color:'rgba(255,255,255,0.05)' }},
            y:{ ticks:{ color:'#6b6b8a' }, grid:{ color:'rgba(255,255,255,0.05)' }}
        }
    }
});

// ── 3. Old emotion doughnut ─────────────────────────
new Chart(document.getElementById('oldEmotionChart'), {
    type: 'doughnut',
    data:{
        labels: oldDist.map(d => d.old_emotion.charAt(0).toUpperCase()+d.old_emotion.slice(1)),
        datasets:[{
            data: oldDist.map(d => d.total),
            backgroundColor: oldDist.map(d => eColor(d.old_emotion)+'cc'),
            borderColor: oldDist.map(d => eColor(d.old_emotion)),
            borderWidth:2, hoverOffset:8
        }]
    },
    options:{
        responsive:true, cutout:'65%',
        plugins:{ legend:{ position:'right', labels:{ color:'#e2e2f0', boxWidth:12, padding:12 }}}
    }
});

// ── 4. New emotion doughnut ─────────────────────────
new Chart(document.getElementById('newEmotionChart'), {
    type: 'doughnut',
    data:{
        labels: newDist.map(d => d.new_emotion.charAt(0).toUpperCase()+d.new_emotion.slice(1)),
        datasets:[{
            data: newDist.map(d => d.total),
            backgroundColor: newDist.map(d => eColor(d.new_emotion)+'cc'),
            borderColor: newDist.map(d => eColor(d.new_emotion)),
            borderWidth:2, hoverOffset:8
        }]
    },
    options:{
        responsive:true, cutout:'65%',
        plugins:{ legend:{ position:'right', labels:{ color:'#e2e2f0', boxWidth:12, padding:12 }}}
    }
});

// ── 5. Per-user bar chart ───────────────────────────
const userStats = @json($userStats);
new Chart(document.getElementById('userImprovementChart'), {
    type: 'bar',
    data:{
        labels: userStats.map(u => u.user?.username || 'User #'+u.user_id),
        datasets:[{
            label: 'Avg Improvement %',
            data:  userStats.map(u => parseFloat(u.avg_improvement).toFixed(1)),
            backgroundColor: userStats.map(u =>
                u.avg_improvement > 10  ? 'rgba(34,197,94,.7)'  :
                u.avg_improvement < -10 ? 'rgba(239,68,68,.7)'  :
                                           'rgba(245,158,11,.7)'
            ),
            borderRadius:8, borderSkipped:false
        }]
    },
    options:{
        responsive:true, indexAxis:'y',
        plugins:{ legend:{ display:false }},
        scales:{
            x:{
                ticks:{ color:'#6b6b8a' },
                grid:{ color:'rgba(255,255,255,0.05)' },
                title:{ display:true, text:'Avg Improvement %', color:'#6b6b8a' }
            },
            y:{ ticks:{ color:'#e2e2f0' }, grid:{ color:'rgba(255,255,255,0.05)' }}
        }
    }
});
</script>

</body>
</html>