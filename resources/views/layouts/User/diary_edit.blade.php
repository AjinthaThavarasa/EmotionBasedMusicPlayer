<!DOCTYPE html>
<html>
<head>
    <title>Edit Diary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container mt-5">

    <h3>✏️ Edit Diary</h3>

    <form method="POST" action="{{ route('diary.update', $diary->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Mood</label>
            <input type="text" class="form-control" value="{{ $diary->mood }}" disabled>
        </div>

        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="6" required>{{ $diary->content }}</textarea>
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('diary.index') }}" class="btn btn-outline-light">Cancel</a>
    </form>

</div>

</body>
</html>
