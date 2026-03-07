<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --red:       #e63946;
            --red-dark:  #c1121f;
            --red-glow:  rgba(230,57,70,0.18);
            --bg:        #0a0a0f;
            --bg2:       #111118;
            --bg3:       #18181f;
            --border:    rgba(255,255,255,0.07);
            --text:      #f0f0f5;
            --muted:     #888898;
            --sidebar-w: 240px;
            --nav-h:     62px;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ========== NAVBAR ========== */
        .hb-nav {
            height: var(--nav-h);
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
        }

        .hb-nav .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hb-nav .brand-logo {
            width: 34px; height: 34px;
            background: var(--red);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
        }

        .hb-nav .brand-name {
            font-weight: 800;
            font-size: 1.1rem;
            letter-spacing: 1.5px;
            color: #fff;
        }

        .hb-nav .brand-name span {
            color: var(--red);
        }

        .hb-nav .toggle-btn {
            background: none;
            border: none;
            color: var(--muted);
            font-size: 1.3rem;
            cursor: pointer;
            padding: 6px 8px;
            border-radius: 8px;
            transition: 0.2s;
            margin-right: 6px;
        }
        .hb-nav .toggle-btn:hover { background: var(--bg3); color: #fff; }

        .hb-nav .nav-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 9px;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 5px 14px 5px 6px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }
        .user-pill:hover { border-color: var(--red); }
        .user-pill img { width: 28px; height: 28px; border-radius: 50%; }
        .user-pill .uname {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text);
        }

        .dropdown-menu-dark {
            background: var(--bg3) !important;
            border: 1px solid var(--border) !important;
            border-radius: 12px !important;
            padding: 6px !important;
            min-width: 160px;
        }
        .dropdown-menu-dark .dropdown-item {
            border-radius: 8px;
            font-size: 0.88rem;
            color: var(--text) !important;
            padding: 8px 12px;
        }
        .dropdown-menu-dark .dropdown-item:hover { background: var(--border) !important; }
        .dropdown-menu-dark .dropdown-divider { border-color: var(--border) !important; }

        /* ========== SIDEBAR ========== */
        .hb-sidebar {
            width: var(--sidebar-w);
            height: calc(100vh - var(--nav-h));
            background: var(--bg2);
            border-right: 1px solid var(--border);
            position: fixed;
            top: var(--nav-h); left: 0;
            padding: 18px 10px;
            transition: width 0.3s ease;
            overflow: hidden;
            z-index: 900;
        }

        .hb-sidebar.collapsed { width: 66px; }

        .sidebar-section {
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 1.2px;
            color: var(--muted);
            text-transform: uppercase;
            padding: 6px 10px 4px;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity 0.2s;
        }
        .hb-sidebar.collapsed .sidebar-section { opacity: 0; }

        .hb-sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: 0.2s;
            white-space: nowrap;
            margin-bottom: 2px;
            position: relative;
        }

        .hb-sidebar a i {
            font-size: 1.15rem;
            min-width: 22px;
            text-align: center;
            flex-shrink: 0;
        }

        .hb-sidebar a span {
            transition: opacity 0.2s;
        }
        .hb-sidebar.collapsed a span { opacity: 0; }

        .hb-sidebar a:hover {
            background: var(--red-glow);
            color: #fff;
        }

        .hb-sidebar a.active {
            background: var(--red);
            color: #fff;
        }
        .hb-sidebar a.active i { color: #fff; }

        .sidebar-tooltip {
            display: none;
        }
        .hb-sidebar.collapsed a:hover .sidebar-tooltip {
            display: block;
            position: absolute;
            left: 56px;
            background: var(--bg3);
            border: 1px solid var(--border);
            padding: 5px 10px;
            border-radius: 7px;
            font-size: 0.82rem;
            color: #fff;
            white-space: nowrap;
            pointer-events: none;
            z-index: 999;
        }

        /* ========== MAIN ========== */
        .hb-main {
            margin-left: var(--sidebar-w);
            margin-top: var(--nav-h);
            padding: 28px 30px;
            min-height: calc(100vh - var(--nav-h));
            transition: margin-left 0.3s ease;
        }
        .hb-main.expanded { margin-left: 66px; }

        /* ========== ALERT ========== */
        .alert-success {
            background: rgba(34,197,94,0.1) !important;
            border: 1px solid rgba(34,197,94,0.3) !important;
            color: #4ade80 !important;
            border-radius: 10px;
        }

        /* ========== RESPONSIVE ========== */
        @media(max-width: 768px) {
            .hb-sidebar { left: calc(-1 * var(--sidebar-w)); }
            .hb-sidebar.show { left: 0; }
            .hb-main { margin-left: 0; }
            .hb-main.expanded { margin-left: 0; }
        }
    </style>

    @yield('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="hb-nav">
    <div class="brand">
        <button class="toggle-btn" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <div class="brand-logo">❤️</div>
        <div class="brand-name">HEART<span>BEAT</span></div>
    </div>

    <div class="nav-right">
        <div class="dropdown">
            <a href="#" class="user-pill" data-bs-toggle="dropdown">
                <img src="https://i.pravatar.cc/40?u={{ auth()->id() }}" alt="avatar">
                <span class="uname">{{ auth()->user()->username }}</span>
                <i class="bi bi-chevron-down" style="font-size:0.7rem;color:var(--muted);margin-left:2px;"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                <li><a class="dropdown-item" href="{{ route('user.profile') }}">
                    <i class="bi bi-person me-2"></i>Profile
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger"
                       href="/logout"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>

<!-- SIDEBAR -->
<div class="hb-sidebar" id="sidebar">
    <div class="sidebar-section">Menu</div>

    <a href="{{ route('user_app') }}" class="{{ request()->routeIs('user_app') ? 'active' : '' }}">
        <i class="bi bi-activity"></i>
        <span>Emotion Detect</span>
        <span class="sidebar-tooltip">Emotion Detect</span>
    </a>

    <a href="{{ route('user.profile') }}" class="{{ request()->routeIs('user.profile') ? 'active' : '' }}">
        <i class="bi bi-person-circle"></i>
        <span>Profile</span>
        <span class="sidebar-tooltip">Profile</span>
    </a>

    <a href="{{ route('user.analytics') }}" class="{{ request()->routeIs('user.analytics') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line"></i>
        <span>Analysis Report</span>
        <span class="sidebar-tooltip">Analysis Report</span>
    </a>
</div>

<!-- MAIN -->
<div class="hb-main" id="mainContent">
    @if(session('success'))
    <div id="successAlert" class="alert alert-success text-center mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
    @endif

    @yield('content')
</div>

<script>
function toggleSidebar(){
    const s = document.getElementById("sidebar");
    const m = document.getElementById("mainContent");
    if(window.innerWidth <= 768){
        s.classList.toggle("show");
    } else {
        s.classList.toggle("collapsed");
        m.classList.toggle("expanded");
    }
}
// Auto-hide success alert
setTimeout(()=>{ const a=document.getElementById('successAlert'); if(a) a.style.display='none'; }, 4000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>