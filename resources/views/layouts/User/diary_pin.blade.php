<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HeartBeat – Diary PIN</title>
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

        .pin-container {
            width: 450px;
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

        input[type="password"] {
            width: 100%;
            padding: 12px;
            background: #333;
            border: none;
            border-radius: 8px;
            color: #fff;
            margin-bottom: 20px;
            font-size: 16px;
            text-align: center;
            letter-spacing: 5px;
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

        .alert-success {
            background: #28a745;
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .alert-error {
            background: #ff4d4d;
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="pin-container">

        {{-- Logo --}}
        <div class="logo">
            <div></div>
            <span>HeartBeat</span>
        </div>

        {{-- Heading --}}
        <h2>{{ $hasPin ? 'Enter Your 4-digit PIN' : 'Set Your 4-digit PIN' }}</h2>
        <p>{{ $hasPin ? 'Enter your secure PIN to access your diary.' : 'Create a 4-digit PIN for your diary.' }}</p>

        {{-- Success message --}}
        @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
        @endif

        {{-- Errors --}}
        @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        {{-- PIN Form --}}
        <form action="{{ route('diary.pin.verify') }}" method="POST">
            @csrf
            <input type="password" name="pin" maxlength="4" pattern="\d{4}" required placeholder="••••">
            <button type="submit">{{ $hasPin ? 'Verify PIN' : 'Set PIN' }}</button>
        </form>

        
    </div>

</body>

</html>
