<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HeartBeat - Home</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #1a0000; /* Updated */
            font-family: 'Poppins', sans-serif;
            color: white;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(0,0,0,0.85); /* Updated */
            border-bottom: 2px solid #ff1a1a; /* Added red line */
        }

        .navbar-brand span {
            color: #ff3300; /* Updated to HeartBeat style */
            font-weight: 700;
            font-size: 26px;
        }

        .nav-link {
            color: #ccc !important; /* Updated */
            font-weight: 500;
            margin-right: 18px;
        }

        .nav-link:hover {
            color: #ff2e74 !important; /* Updated */
        }

        /* Hero Section */
        .hero {
            padding: 120px 0;
        }

        .hero h1 {
            font-size: 58px;
            font-weight: 700;
            color: white;
        }

        .hero h1 span {
            color: #ff2e74; /* Updated */
        }

        .hero p {
            font-size: 18px;
            margin-top: 15px;
            color: #ccc; /* Updated */
        }

        .btn-download {
            background-color: #ff1a1a; /* Updated */
            padding: 12px 28px;
            color: white;
            border-radius: 30px;
            font-weight: 600;
            box-shadow: 0 0 10px #ff1a1a; /* Glow */
        }

        .btn-download:hover {
            background-color: #ff4d4d; /* Updated */
        }

        .btn-trial {
            background-color: #333; /* Updated */
            padding: 12px 28px;
            color: white;
            border-radius: 30px;
            font-weight: 600;
            margin-left: 12px;
        }

        .btn-trial:hover {
            background-color: #444; /* Updated */
        }

        .hero img {
            width: 100%;
            max-width: 500px;
            animation: floatImg 3s ease-in-out infinite;
            border-radius: 10px; 
            box-shadow: 0 0 25px rgba(255,0,0,0.4); /* Red glow */
        }

        /* Floating Animation */
        @keyframes floatImg {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark px-4 py-3">
        <a class="navbar-brand" href="#"><span>Heart</span>Beat</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li><a class="nav-link" href="{{route('AboutUs')}}">About</a></li>
                <li><a class="nav-link" href="{{route('ContactUs')}}">Contact</a></li>
                <li><a class="nav-link" href="{{route('Help')}}">Help</a></li>
                <li><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                <li><a class="nav-link text-danger" href="{{ route('register.show') }}">Create Account</a></li>
            </ul>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero container">
        <div class="row align-items-center">

            <!-- Text -->
            <div class="col-md-6">
                <h1>
                    <span>HeartBeat</span>: Your Mood, Your Choice.
                </h1>
                <p>
                    HeartBeat is detects your current mood 
using face recognition and provides suitable music, videos, stories, or diary 
writing options to enhance your emotional well-being.
                </p>

                <!-- <div class="mt-4">
                    <a href="#" class="btn-download">DOWNLOAD NOW</a>
                    <a href="#" class="btn-trial">START FREE TRIAL</a>
                </div> -->
            </div>

            <!-- Image -->
            <div class="col-md-6 text-center mt-4 mt-md-0">
                <img src="https://neurosciencenews.com/files/2023/06/ai-music-hits-neurosciencenews.jpg" alt="Music & Mind Illustration">
            </div>

        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
