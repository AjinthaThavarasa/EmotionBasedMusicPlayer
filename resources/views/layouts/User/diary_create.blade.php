<!DOCTYPE html>
<html>
<head>
    <title>Write Diary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h3>✍️ Write Your Diary</h3>

    @php
        $emotion = request('emotion', 'Neutral');
    @endphp

    <form method="POST" action="{{ route('diary.store') }}">
        @csrf

        <!-- AUTO DETECTED MOOD (HIDDEN) -->
        <input type="hidden" name="mood" value="{{ $emotion }}">

        <!-- SHOW EMOTION TO USER -->
        <div class="mb-3">
            <label class="form-label">Detected Mood</label>
            <input type="text"
                   class="form-control"
                   value="😊 {{ $emotion }}"
                   disabled>
        </div>

        <div class="mb-3">
            <label>Diary Content</label>
            <textarea name="content"
                      class="form-control"
                      rows="6"
                      placeholder="Write your thoughts..."
                      required></textarea>
        </div>

        <button class="btn btn-danger">Save Diary</button>
        <a href="{{ route('diary.index') }}" class="btn btn-outline-light">Back</a>
    </form>
</div>

</body>
</html>
