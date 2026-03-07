@extends('layouts.User.user_dashboard')

@section('title', 'My Profile | HeartBeat')

@section('styles')
<style>
:root {
    --red:      #e63946;
    --bg2:      #111118;
    --bg3:      #18181f;
    --border:   rgba(255,255,255,0.07);
    --text:     #f0f0f5;
    --muted:    #888898;
}

.profile-wrap {
    max-width: 700px;
}

/* ===== HEADER CARD ===== */
.profile-header {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 32px;
    display: flex;
    align-items: center;
    gap: 24px;
    margin-bottom: 16px;
    position: relative;
    overflow: hidden;
}

.profile-header::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 220px; height: 220px;
    background: radial-gradient(circle, rgba(230,57,70,0.12) 0%, transparent 70%);
    pointer-events: none;
}

.avatar-circle {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--red), #ff6b6b);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 800;
    color: #fff;
    flex-shrink: 0;
    box-shadow: 0 0 0 4px rgba(230,57,70,0.2);
}

.profile-header-info h3 {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
}

.profile-header-info p {
    font-size: 0.88rem;
    color: var(--muted);
    margin: 0;
}

/* ===== INFO GRID ===== */
.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.info-box {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 18px 20px;
    transition: 0.25s;
}

.info-box:hover {
    border-color: rgba(230,57,70,0.35);
    background: #13131a;
    transform: translateY(-2px);
}

.info-box .info-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.info-box .info-value {
    font-size: 0.97rem;
    font-weight: 600;
    color: var(--text);
}

.info-box .info-value.empty {
    color: var(--muted);
    font-weight: 400;
    font-style: italic;
}

.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.82rem;
    font-weight: 600;
}

.status-pill.active {
    background: rgba(34,197,94,0.12);
    color: #4ade80;
    border: 1px solid rgba(34,197,94,0.25);
}

.status-pill.blocked {
    background: rgba(239,68,68,0.12);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.25);
}

.status-pill .dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
}

@media(max-width: 600px) {
    .info-grid { grid-template-columns: 1fr; }
    .profile-header { flex-direction: column; text-align: center; }
}
</style>
@endsection


@section('content')

<div class="profile-wrap">

    {{-- HEADER --}}
    <div class="profile-header">
        <div class="avatar-circle">
            {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
        </div>
        <div class="profile-header-info">
            <h3>{{ auth()->user()->username }}</h3>
            <p>{{ auth()->user()->email }}</p>
        </div>
    </div>

    {{-- INFO GRID --}}
    <div class="info-grid">

        <div class="info-box">
            <div class="info-label"><span>📱</span> Mobile</div>
            <div class="info-value {{ !auth()->user()->mobile ? 'empty' : '' }}">
                {{ auth()->user()->mobile ?? 'Not provided' }}
            </div>
        </div>

        <div class="info-box">
            <div class="info-label"><span>⚧</span> Gender</div>
            <div class="info-value {{ !auth()->user()->gender ? 'empty' : '' }}">
                {{ auth()->user()->gender ?? 'Not specified' }}
            </div>
        </div>

        <div class="info-box">
            <div class="info-label"><span>🎂</span> Date of Birth</div>
            <div class="info-value {{ !auth()->user()->dob ? 'empty' : '' }}">
                {{ auth()->user()->dob ?? 'Not added' }}
            </div>
        </div>

        <div class="info-box">
            <div class="info-label"><span>🔐</span> Account Status</div>
            <div class="info-value">
                @if(auth()->user()->status)
                    <span class="status-pill active"><span class="dot"></span> Active</span>
                @else
                    <span class="status-pill blocked"><span class="dot"></span> Blocked</span>
                @endif
            </div>
        </div>

    </div>

</div>

@endsection