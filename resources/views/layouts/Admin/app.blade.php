<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #1a0000;
            /* login page background */
            color: #fff;
            overflow-x: hidden;
            font-family: 'Roboto', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
    height: 100vh;
    background: linear-gradient(180deg, #2b0000, #1a0000);
    position: fixed;
    transition: 0.3s;
    overflow-y: auto;     /* ✅ Allow vertical scroll */
    overflow-x: hidden;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar h4 {
            text-align: center;
            padding: 20px;
            font-weight: bold;
            color: #ff6666;
            /* softer red */
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: #fff;
            text-decoration: none;
            gap: 12px;
        }

        .sidebar a:hover {
            background: rgba(255, 102, 102, 0.2);
            border-radius: 8px;
        }

        .sidebar.collapsed a span {
            display: none;
        }

        /* Content */
        .content {
            margin-left: 250px;
            padding: 20px;
            transition: 0.3s;
        }

        .content.collapsed {
            margin-left: 80px;
        }

        /* Topbar */
        .topbar {
            background: #2b0000;
            border-radius: 12px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* Dropdown text white */
        .dropdown-menu {
            background: #330000;
            color: #fff;
        }

        .dropdown-menu .dropdown-item {
            color: #fff !important;
        }

        .dropdown-menu .dropdown-item:hover {
            background-color: rgba(255, 102, 102, 0.2);
            color: #fff !important;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 16px;
            padding: 25px;
            color: #fff;
        }

        .red {
            background: #4d0000;
        }

        /* soft muted red */
        .blue {
            background: #663366;
        }

        /* muted purple */
        .orange {
            background: #994d00;
        }

        /* soft orange */
        .green {
            background: #336633;
        }

        /* dark muted green */
        .stat-card.purple {
            background: #6f42c1;
        }

        .stat-card.yellow {
            background: #ffc107;
            color: #000;
        }

        .stat-card.teal {
            background: #20c997;
        }

        /* Welcome message */
        .welcome {
            padding: 20px;
            background: #2b0000;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 1.2rem;
            color: #ff9999;
        }

        .action-btn {
            width: 110px;
            /* SAME WIDTH */
            display: inline-flex;
            /* FIX BOOTSTRAP ISSUE */
            justify-content: center;
            /* CENTER TEXT */
            align-items: center;
        }
        .sidebar::-webkit-scrollbar {
    width: 5px;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #ff6666;
    border-radius: 10px;
}
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h4>HB</h4>
        <a href="{{route('admin.dashboard')}}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
        <a href="{{route('user.index')}}"><i class="bi bi-people-fill"></i><span>User Management</span></a>
        <a href="{{route('Song_management')}}"><i class="bi bi-music-note-list"></i><span>Song Management</span></a>
        <a href="{{route('Video_management')}}"><i class="bi bi-play-circle-fill"></i><span> Video Management</span></a>
        <a href="{{route('stories.index')}}"><i class="bi bi-journal-bookmark-fill"></i><span>Story Management</span></a>
        <a href="{{route('emotion.report')}}"><i class="bi bi-bar-chart-line-fill"></i><span>Report & Analytics</span></a>
                <!-- <a href="{{route('admin.recovery')}}"><i class="bi bi-heart-pulse-fill"></i><span>Recovery Analytics Report</span></a> -->
        <a href="{{route('feedbacktabel')}}"><i class="bi bi-chat-left-text-fill"></i><span>Feedback & Monitoring</span></a>
    </div>

    <!-- Content -->
    <div class="content" id="content">

        <!-- Topbar -->
        <div class="topbar mb-4">
            <div>
                <button class="btn btn-outline-light" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <span class="ms-3 fw-bold">@yield('page_title')</span>
            </div>

            <div class="dropdown">
                <a class="text-white text-decoration-none dropdown-toggle" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-2"></i>{{ auth()->user()->username }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="{{ Auth::user()->username }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="/settings"><i class="bi bi-gear me-2"></i>Settings</a></li>
                    <li><a class="dropdown-item" href=""><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- Main content -->
        @yield('content')

    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('collapsed');
            document.getElementById('content').classList.toggle('collapsed');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>