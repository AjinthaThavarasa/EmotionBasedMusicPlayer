<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HeartBeat Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: #1a0000;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
            color: #fff;
        }

        /* Top messages */
        .top-messages {
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
            z-index: 100;
        }

        .top-messages .error-message,
        .top-messages .success-message {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }

        .top-messages .error-message {
            background: #ff4d4d;
            color: white;
        }

        .top-messages .success-message {
            background: #28a745;
            color: white;
        }

        .login-container {
            background: rgba(0, 0, 0, 0.85);
            width: 900px;
            max-width: 95%;
            display: flex;
            border-radius: 15px;
            box-shadow: 0 0 25px #ff0000;
            overflow: hidden;
            position: relative;
        }

        /* Left side - form */
        .login-left {
            flex: 1;
            padding: 40px;
            position: relative;
            z-index: 2;
        }

        .login-left h1 {
            margin-bottom: 10px;
            color: #ff2e74;
        }

        .login-left p {
            font-size: 14px;
            color: #ccc;
            margin-bottom: 30px;
        }

        .login-left input[type="text"],
        .login-left input[type="email"],
        .login-left input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: none;
            border-radius: 8px;
            background: #333;
            color: #fff;
            font-size: 14px;
        }

        .login-left input::placeholder {
            color: #aaa;
        }

        .login-left button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #ff1a1a;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-left button:hover {
            background: #ff4d4d;
        }

        .login-left .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            margin-top: 10px;
        }

        .login-left .options a {
            color: #ff6600;
            text-decoration: none;
        }

        .login-left .options a:hover {
            text-decoration: underline;
        }

        .login-left .logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .login-left .logo div {
            width: 30px;
            height: 30px;
            background: #ff3300;
            border-radius: 50%;
            margin-right: 10px;
        }

        .login-left .logo span {
            font-size: 22px;
            font-weight: bold;
            color: #ff3300;
        }

        /* Right side - blurred background image */
        .login-right {
            flex: 1;
            position: relative;
            overflow: hidden;
        }

        .login-right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxfDB8MXxyYW5kb218MHx8bXVzaWMlMjBiYWNrZ3JvdW5kfHx8fHx8MTY5MDI1MzQwNQ&ixlib=rb-4.0.3&q=80&w=1080') no-repeat center center;
            background-size: cover;
            z-index: 1;
        }

        .login-right::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2;
        }

        /* Responsive for mobile */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                width: 90%;
            }

            .login-right {
                height: 200px;
            }
        }
    </style>
</head>

<body>
    <!-- Top messages -->
    <div class="top-messages">
        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="login-container">
        <!-- Left: form -->
        <div class="login-left">
            <div class="logo">
                <div></div>
                <span>HeartBeat</span>
            </div>
            <h1>Welcome to HeartBeat</h1>
            <p>Login to your account and let music sync with your emotions.</p>

            <form action="{{route('login_submit')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Sign In</button>

                <div class="options">
                    <label>
                        <input type="checkbox" name="remember"> Remember Me
                    </label>
                    <a href="/forgot-password">Forgot Password?</a>
                </div>
            </form>
        </div>

        <!-- Right: image -->
        <div class="login-right"></div>
    </div>
</body>

</html>
