<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Song | HeartBeat</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: #1a0000;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .container {
            background: rgba(0, 0, 0, 0.85);
            width: 550px;
            max-width: 95%;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px #ff0000;
        }

        h1 {
            text-align: center;
            color: #ff2e74;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            font-size: 13px;
            color: #ccc;
            margin-bottom: 30px;
        }

        form {
            display: grid;
            grid-template-columns: 1fr 1fr; /* two columns */
            gap: 20px; /* uniform horizontal & vertical spacing */
        }

        input, select, button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #333;
            color: #fff;
            font-size: 14px;
            box-sizing: border-box;
        }

        input::placeholder {
            color: #aaa;
        }

        select option {
            background: #111;
        }

        /* Force full-width for fields that span both columns */
        .full {
            grid-column: 1 / 3;
        }

        button {
            background: #ff1a1a;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #ff4d4d;
        }

        .back {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .back a {
            color: #ff6600;
            text-decoration: none;
        }

        .back a:hover {
            text-decoration: underline;
        }

        .logo {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            grid-column: 1 / 3;
        }

        .logo div {
            width: 30px;
            height: 30px;
            background: #ff3300;
            border-radius: 50%;
            margin-right: 10px;
        }

        .logo span {
            font-size: 22px;
            font-weight: bold;
            color: #ff3300;
        }

        @media (max-width: 600px) {
            form {
                grid-template-columns: 1fr; /* stack on mobile */
            }
        }
    </style>
</head>

<body>

<div class="container">
    @if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form action="{{route('Store_music')}}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="title" placeholder="Song Title" required>
    <input type="text" name="artist" placeholder="Artist Name">

    <select name="emotion_id" required>
        <option value="">Select Emotion</option>
        @foreach($emotions as $emotion)
            <option value="{{ $emotion->id }}">{{ $emotion->name }}</option>
        @endforeach
    </select>

    <input type="file" name="mp3_url" accept=".mp3,.wav" required>
    <input type="file" name="image_url" accept=".jpg,.png" required>

    <button type="submit">Upload Song</button>
    <div class="back full">
            <a href="{{ route('Song_management') }}">← Back to Music List</a>
        </div>
</form>

        
    

</div>

</body>
</html>
