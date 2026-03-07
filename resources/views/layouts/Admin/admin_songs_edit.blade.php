<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Song | HeartBeat</title>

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
            gap: 20px;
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

        /* Full-width fields */
        .full {
            grid-column: 1 / 3;
        }

        button {
            background: #ff1a1a;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            color: #fff;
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

    <form action="{{ route('music.update', $song->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="logo">
            <div></div>
            <span>HeartBeat</span>
        </div>

        <h1 class="full">Edit Song</h1>
        <p class="full">Update the song details or replace the file</p>

        <!-- Song Title -->
        <input type="text" name="title" placeholder="Song Title" value="{{ $song->title }}" required>

        <!-- Artist -->
        <input type="text" name="artist" placeholder="Artist Name" value="{{ $song->artist }}">

        <!-- Emotion (FER2013) -->
        <select name="emotion" required class="full">
            <option value="" disabled>Select Emotion</option>
            <option value="angry" {{ $song->emotion == 'angry' ? 'selected' : '' }}>Angry</option>
            <option value="disgust" {{ $song->emotion == 'disgust' ? 'selected' : '' }}>Disgust</option>
            <option value="fear" {{ $song->emotion == 'fear' ? 'selected' : '' }}>Fear</option>
            <option value="happy" {{ $song->emotion == 'happy' ? 'selected' : '' }}>Happy</option>
            <option value="sad" {{ $song->emotion == 'sad' ? 'selected' : '' }}>Sad</option>
            <option value="surprise" {{ $song->emotion == 'surprise' ? 'selected' : '' }}>Surprise</option>
            <option value="neutral" {{ $song->emotion == 'neutral' ? 'selected' : '' }}>Neutral</option>
        </select>

        <!-- Current File Preview -->
        <div class="full">
            <label>Current File:</label><br>
            <audio controls>
                <source src="{{ asset('storage/'.$song->file) }}" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
        </div>

        <!-- Upload New File -->
        <input type="file" name="file" class="full" accept=".mp3,.wav">

        <!-- Submit Button -->
        <button type="submit" class="full">Update Song</button>

        <div class="back full">
            <a href="{{ route('music.index') }}">← Back to Music List</a>
        </div>
    </form>

</div>

</body>
</html>
