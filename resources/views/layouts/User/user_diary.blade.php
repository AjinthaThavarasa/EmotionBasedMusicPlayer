<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Write Diary | HeartBeat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body.dark { background: #0e0e0e; color: #fff; }
        body.light { background: #f4f6f9; color: #000; }

        .navbar { background: #111; }
        body.light .navbar { background: #ffffff; }

        .diary-card {
            background: #1c1c1c;
            border-radius: 16px;
            padding: 25px;
        }

        body.light .diary-card {
            background: #ffffff;
        }

        textarea {
            background: transparent;
            color: inherit;
            resize: none;
        }

        textarea:focus {
            box-shadow: none;
            border-color: #ff1a1a;
        }

        .save-btn {
            background: #ff1a1a;
            color: #fff;
            border: none;
        }

        .save-btn:hover {
            background: #e60000;
        }
    </style>
</head>

<body class="dark">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand text-danger fw-bold" href="{{ route('user.dashboard') }}">
            HeartBeat
        </a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item me-3">
                <button class="btn btn-sm btn-outline-light" onclick="toggleTheme()">
                    <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                </button>
            </li>

            <li class="nav-item">
                <a href="{{ route('user.dashboard') }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="diary-card">
                <h3 class="text-center mb-3">✍️ Write Your Diary</h3>
                <p class="text-center text-muted">
                    Express your feelings freely. This is your safe space 💖
                </p>

                <!-- Diary Form -->
                <form method="POST" action="{{ route('diary.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Today's Mood</label>
                        <select class="form-select">
                            <option>😊 Happy</option>
                            <option>😢 Sad</option>
                            <option>😌 Calm</option>
                            <option>😠 Angry</option>
                            <option>😐 Neutral</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Your Thoughts</label>
                        <textarea class="form-control" rows="7"
                                  placeholder="Write whatever is on your mind..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            {{ date('d M Y') }}
                        </small>

                        <button type="submit" class="btn save-btn px-4">
                            <i class="bi bi-save me-1"></i> Save Diary
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function toggleTheme() {
        document.body.classList.toggle('dark');
        document.body.classList.toggle('light');

        const icon = document.getElementById('themeIcon');
        icon.classList.toggle('bi-moon-stars-fill');
        icon.classList.toggle('bi-sun-fill');
    }
</script>

</body>
</html>
