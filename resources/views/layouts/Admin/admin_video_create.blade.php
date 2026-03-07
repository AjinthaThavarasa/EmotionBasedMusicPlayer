<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Video | HeartBeat</title>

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
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        input, textarea, select, button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #333;
            color: #fff;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea {
            resize: none;
            height: 90px;
        }

        input::placeholder,
        textarea::placeholder {
            color: #aaa;
        }

        select option {
            background: #111;
        }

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

        @media (max-width: 600px) {
            form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('video_store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" placeholder="Video Title" required>

        <textarea name="description" placeholder="Video Description" class="full"></textarea>

        <select name="emotion_id" required>
            <option value="">Select Emotion</option>
            @foreach($emotions as $emotion)
                <option value="{{ $emotion->id }}">{{ $emotion->name }}</option>
            @endforeach
        </select>

        <input type="file" name="file_path" accept="video/mp4,video/webm,video/ogg" required>

        <button type="submit" class="full">Upload Video</button>

        <div class="back full">
            <a href="{{ route('Video_management') }}">← Back to Video List</a>
        </div>
    </form>

</div>

</body>
</html>
