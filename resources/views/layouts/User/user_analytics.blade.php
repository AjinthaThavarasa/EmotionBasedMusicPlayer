@extends('layouts.User.user_dashboard')

@section('title', 'My Progress | HeartBeat')

@section('styles')
<style>
:root {
    --red:    #e63946;
    --bg2:    #111118;
    --bg3:    #18181f;
    --border: rgba(255,255,255,0.07);
    --text:   #f0f0f5;
    --muted:  #888898;
}

.page-header { margin-bottom: 28px; }
.page-header h2 { font-size: 1.45rem; font-weight: 700; }
.page-header p  { font-size: 0.88rem; color: var(--muted); margin-top: 4px; }

/* ===== STAT CARDS ===== */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 20px;
}
.stat-card {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 22px 20px;
    position: relative;
    overflow: hidden;
    transition: 0.25s;
}
.stat-card::after {
    content: '';
    position: absolute;
    top: -28px; right: -28px;
    width: 80px; height: 80px;
    border-radius: 50%;
    background: var(--glow, rgba(230,57,70,0.1));
    pointer-events: none;
}
.stat-card:hover { border-color: rgba(230,57,70,0.3); transform: translateY(-2px); }
.stat-card .s-label {
    font-size: 0.7rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: 1px;
    color: var(--muted); margin-bottom: 10px;
    display: flex; align-items: center; gap: 6px;
}
.stat-card .s-value {
    font-size: 2.1rem; font-weight: 800;
    color: var(--text); line-height: 1;
}
.stat-card .s-sub { font-size: 0.73rem; color: var(--muted); margin-top: 6px; }

/* ===== EMOTION ROW ===== */
.emotion-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-bottom: 20px;
}
.emotion-box {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px 22px;
    transition: 0.25s;
}
.emotion-box:hover { border-color: rgba(230,57,70,0.3); }
.emotion-box .eb-label {
    font-size: 0.7rem; text-transform: uppercase;
    letter-spacing: 1px; color: var(--muted);
    font-weight: 600; margin-bottom: 10px;
}
.emotion-box .eb-value {
    font-size: 1.35rem; font-weight: 700;
    color: var(--text); text-transform: capitalize;
    display: flex; align-items: center; gap: 8px;
}
.e-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }

/* ===== 2-COL LAYOUT ===== */
.analytics-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 20px;
}

/* ===== CHART / INFO CARD ===== */
.info-card {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 22px;
}
.info-card .card-title {
    font-size: 0.72rem; text-transform: uppercase;
    letter-spacing: 1.2px; color: var(--muted);
    font-weight: 600; margin-bottom: 18px;
}

/* ===== EMOTION BAR LIST ===== */
.emotion-bar-item { margin-bottom: 14px; }
.emotion-bar-item .eb-row {
    display: flex; justify-content: space-between;
    font-size: 0.82rem; margin-bottom: 5px;
    text-transform: capitalize;
}
.emotion-bar-item .eb-row span:last-child { color: var(--muted); font-size: 0.78rem; }
.bar-track {
    height: 7px; background: rgba(255,255,255,0.06);
    border-radius: 10px; overflow: hidden;
}
.bar-fill {
    height: 100%; border-radius: 10px;
    transition: width 1s ease;
}

/* ===== LOG TABLE ===== */
.log-table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 0.83rem; }
thead th {
    font-size: 0.68rem; text-transform: uppercase;
    letter-spacing: 0.8px; color: var(--muted);
    font-weight: 600; padding: 8px 12px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
tbody td {
    padding: 10px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    color: var(--text); vertical-align: middle;
    text-transform: capitalize;
}
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover td { background: rgba(255,255,255,0.02); }

.imp-pill {
    display: inline-block;
    padding: 3px 10px; border-radius: 50px;
    font-size: 0.75rem; font-weight: 700;
}
.imp-pill.good    { background:rgba(34,197,94,0.12);  color:#4ade80; border:1px solid rgba(34,197,94,0.25); }
.imp-pill.neutral { background:rgba(250,204,21,0.12); color:#fde047; border:1px solid rgba(250,204,21,0.25); }
.imp-pill.bad     { background:rgba(239,68,68,0.12);  color:#f87171; border:1px solid rgba(239,68,68,0.25); }

.source-tag {
    font-size: 0.72rem; padding: 2px 9px;
    border-radius: 50px; font-weight: 600;
    background: rgba(255,255,255,0.07);
    color: var(--muted); text-transform: capitalize;
}

/* ===== EMPTY ===== */
.empty-state {
    text-align: center; padding: 40px 20px; color: var(--muted);
}
.empty-state .ei { font-size: 2rem; margin-bottom: 10px; opacity: 0.3; }
.empty-state p { font-size: 0.85rem; }

@media(max-width:900px)  { .analytics-grid { grid-template-columns: 1fr; } }
@media(max-width:768px)  { .stat-grid { grid-template-columns: 1fr 1fr; } .emotion-row { grid-template-columns:1fr; } }
@media(max-width:480px)  { .stat-grid { grid-template-columns: 1fr; } }
</style>
@endsection


@section('content')

<!-- HEADER -->
<div class="page-header">
    <h2>📊 My Emotional Progress</h2>
    <p>Your personal healing journey at a glance</p>
</div>

<!-- STAT CARDS -->
<div class="stat-grid">

    <div class="stat-card" style="--glow:rgba(230,57,70,0.12);">
        <div class="s-label">🔁 Total Sessions</div>
        <div class="s-value">{{ $totalAttempts }}</div>
        <div class="s-sub">Healing attempts</div>
    </div>

    <div class="stat-card" style="--glow:rgba(34,197,94,0.1);">
        <div class="s-label">✅ Improved</div>
        <div class="s-value" style="color:#4ade80;">{{ $improvedCount }}</div>
        <div class="s-sub">Sessions with positive shift</div>
    </div>

    <div class="stat-card" style="--glow:rgba(96,165,250,0.1);">
        <div class="s-label">📈 Recovery Rate</div>
        <div class="s-value" style="color:#60a5fa;">{{ $recoveryRate }}%</div>
        <div class="s-sub">Overall improvement ratio</div>
    </div>

</div>

<!-- FIRST & LATEST EMOTION -->
<div class="emotion-row">

    <div class="emotion-box">
        <div class="eb-label">🕐 First Recorded Emotion</div>
        <div class="eb-value">
            <span class="e-dot" style="background:#f87171;"></span>
            {{ $firstEmotion ?? 'No data yet' }}
        </div>
    </div>

    <div class="emotion-box">
        <div class="eb-label">🕐 Latest Emotion</div>
        <div class="eb-value">
            <span class="e-dot" style="background:#4ade80;"></span>
            {{ $latestEmotion ?? 'No data yet' }}
        </div>
    </div>

</div>

<!-- CHART + DISTRIBUTION -->
<div class="analytics-grid">

    <!-- PIE CHART -->
    <div class="info-card">
        <div class="card-title">🎭 Emotion Distribution</div>
        @if($emotionStats->count() > 0)
            <div style="max-width:260px; margin:0 auto;">
                <canvas id="emotionChart"></canvas>
            </div>
        @else
            <div class="empty-state">
                <div class="ei">🎭</div>
                <p>No emotion data yet.<br>Start a healing session!</p>
            </div>
        @endif
    </div>

    <!-- EMOTION BAR LIST -->
    <div class="info-card">
        <div class="card-title">📊 Emotion Breakdown</div>
        @if($emotionStats->count() > 0)
            @php
                $emotionColors = [
                    'angry'   => '#f87171',
                    'sad'     => '#93c5fd',
                    'fear'    => '#c4b5fd',
                    'disgust' => '#bef264',
                    'happy'   => '#fde047',
                    'neutral' => '#cbd5e1',
                    'surprise'=> '#fdba74',
                ];
                $total = $emotionStats->sum();
            @endphp
            @foreach($emotionStats as $emotion => $count)
            <div class="emotion-bar-item">
                <div class="eb-row">
                    <span>{{ ucfirst($emotion) }}</span>
                    <span>{{ $count }} / {{ $total }}</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill"
                         style="width:{{ $total > 0 ? round(($count/$total)*100) : 0 }}%;
                                background:{{ $emotionColors[$emotion] ?? '#888' }};"></div>
                </div>
            </div>
            @endforeach
        @else
            <div class="empty-state">
                <div class="ei">📊</div>
                <p>No breakdown data yet.</p>
            </div>
        @endif
    </div>

</div>

<!-- RECENT LOGS TABLE -->
<div class="info-card">
    <div class="card-title">🗒 Recent Healing Logs</div>

    @if(isset($logs) && $logs->count() > 0)
    <div class="log-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Before</th>
                    <th>After</th>
                    <th>Improvement</th>
                    <th>Source</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $i => $log)
                <tr>
                    <td style="color:var(--muted);">{{ $i + 1 }}</td>
                    <td>
                        @php $c = $emotionColors[$log->old_emotion] ?? '#888'; @endphp
                        <span style="display:flex;align-items:center;gap:6px;">
                            <span style="width:8px;height:8px;border-radius:50%;background:{{ $c }};flex-shrink:0;"></span>
                            {{ ucfirst($log->old_emotion) }}
                        </span>
                    </td>
                    <td>
                        @php $c2 = $emotionColors[$log->new_emotion] ?? '#888'; @endphp
                        <span style="display:flex;align-items:center;gap:6px;">
                            <span style="width:8px;height:8px;border-radius:50%;background:{{ $c2 }};flex-shrink:0;"></span>
                            {{ ucfirst($log->new_emotion) }}
                        </span>
                    </td>
                    <td>
                        @php
                            $imp = $log->improvement;
                            $cls = $imp > 10 ? 'good' : ($imp >= -10 ? 'neutral' : 'bad');
                        @endphp
                        <span class="imp-pill {{ $cls }}">
                            {{ $imp > 0 ? '+' : '' }}{{ $imp }}%
                        </span>
                    </td>
                    <td><span class="source-tag">{{ $log->source ?? '—' }}</span></td>
                    <td style="color:var(--muted);font-size:0.77rem;">
                        {{ \Carbon\Carbon::parse($log->created_at)->format('d M, h:i A') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <div class="empty-state">
            <div class="ei">🗒</div>
            <p>No healing logs yet.<br>Complete a session to see your progress here.</p>
        </div>
    @endif

</div>

@endsection


@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@if($emotionStats->count() > 0)
const emotionColors = {
    angry:'#f87171', sad:'#93c5fd', fear:'#c4b5fd',
    disgust:'#bef264', happy:'#fde047', neutral:'#cbd5e1', surprise:'#fdba74'
};
const labels = {!! json_encode($emotionStats->keys()) !!};
const values = {!! json_encode($emotionStats->values()) !!};
const colors = labels.map(l => emotionColors[l.toLowerCase()] || '#888');

new Chart(document.getElementById('emotionChart'), {
    type: 'doughnut',
    data: {
        labels: labels,
        datasets: [{
            data: values,
            backgroundColor: colors,
            borderColor: '#111118',
            borderWidth: 3,
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        cutout: '62%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#888898',
                    font: { size: 11, family: 'Outfit' },
                    padding: 14,
                    boxWidth: 10,
                    usePointStyle: true
                }
            },
            tooltip: {
                backgroundColor: '#18181f',
                titleColor: '#f0f0f5',
                bodyColor: '#888898',
                borderColor: 'rgba(255,255,255,0.07)',
                borderWidth: 1
            }
        }
    }
});
@endif
</script>
@endsection