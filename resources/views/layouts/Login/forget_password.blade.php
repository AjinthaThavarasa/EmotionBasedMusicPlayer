<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HeartBeat – Forgot Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: #1a0000;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .forgot-container {
            width: 550px;
            background: rgba(0, 0, 0, 0.85);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px #ff0000;
            text-align: center;
        }

        .logo {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }

        .logo div {
            width: 35px;
            height: 35px;
            background: #ff3300;
            border-radius: 50%;
            margin-right: 10px;
        }

        .logo span {
            color: #ff3300;
            font-size: 24px;
            font-weight: bold;
        }

        h2 {
            color: #ff2e74;
            margin-bottom: 10px;
        }

        p {
            font-size: 14px;
            color: #ccc;
            margin-bottom: 25px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            background: #333;
            border: none;
            border-radius: 8px;
            color: #fff;
            margin-bottom: 20px;
        }

        input::placeholder {
            color: #aaa;
        }

        button {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            background: #ff1a1a;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #ff4d4d;
        }

        .back-link {
            margin-top: 20px;
            display: block;
            color: #ff6600;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
   

    <div class="forgot-container">
         {{-- Success --}}
    @if(session('success'))
    <div style="
    background:#28a745;
    color:white;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
">
        {{ session('success') }}
    </div>
    @endif

    {{-- Errors --}}
    @if ($errors->any())
    <div style="
    background:#ff4d4d;
    color:white;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
">
        @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif
        <div class="logo">
            <div></div>
            <span>HeartBeat</span>
        </div>

        <h2>Reset Your Password</h2>
        <p>Enter your email and create a new password.</p>

        <form action="{{ route('password.reset.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="email" name="email" placeholder="Enter your Email Address" required required class="form-control">
            <input type="password" name="password" placeholder="Enter New Password" required class="form-control">
            <input type="password" name="password_confirmation" placeholder="Confirm New Password" required class="form-control">
            <button type="submit" class="btn btn-primary">Update Password</button>
        </form>

        <a href="{{ route('login') }}" class="back-link">Back to Login</a>
    </div>

</body>

</html>