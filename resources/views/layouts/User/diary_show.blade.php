<!DOCTYPE html>
<html>
<head>
    <title>Read Diary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <a href="{{ route('diary.index') }}"
       class="btn btn-outline-light mb-3">← Back</a>

    <div class="card bg-secondary">
        <div class="card-body">
            <h4>{{ $diary->mood }}</h4>
            <p style="white-space: pre-line;">
                {{ $diary->content }}
            </p>
            <small>
                {{ $diary->created_at->format('d M Y h:i A') }}
            </small>
        </div>
    </div>
</div>

</body>
</html>
