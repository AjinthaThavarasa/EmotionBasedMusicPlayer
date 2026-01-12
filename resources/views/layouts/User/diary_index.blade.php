<!DOCTYPE html>
<html>
<head>
    <title>My Diaries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container mt-5">
    <h3>📖 My Diaries</h3>

    <a href="{{ route('diary.create') }}" class="btn btn-danger mb-3">
        ✍️ Write New Diary
    </a>

    @forelse($diaries as $diary)
        <div class="card bg-secondary mb-3">
            <div class="card-body">
                <h5>🧠 {{ $diary->mood }}</h5>

                <p>
                    {{ \Illuminate\Support\Str::limit($diary->content, 100) }}
                </p>

                <small class="text-muted">
                    {{ $diary->created_at->format('d M Y') }}
                </small>
                <br>

                <a href="{{ route('diary.show', $diary->id) }}"
                   class="btn btn-sm btn-outline-light mt-2">
                   Read More
                </a>
            </div>
        </div>
    @empty
        <p class="text-muted">No diary entries yet.</p>
    @endforelse

</div>

</body>
</html>
