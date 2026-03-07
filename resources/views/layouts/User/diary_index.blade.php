<!DOCTYPE html>
<html>
<head>
    <title>My Diaries</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
            color:#fff;
        }

        .date-title{
            margin-top:40px;
            margin-bottom:20px;
            font-weight:600;
            border-left:4px solid #ff4d4d;
            padding-left:12px;
        }

        .glass-card{
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
            border-radius:14px;
            padding:20px;
            border:1px solid rgba(255,255,255,0.15);
            transition:0.3s;
        }

        .glass-card:hover{
            transform:translateY(-4px);
            box-shadow:0 8px 20px rgba(0,0,0,.4);
        }

        .mood-badge{
            padding:5px 14px;
            border-radius:20px;
            font-size:0.8rem;
        }

        .happy{ background:#22c55e; }
        .sad{ background:#3b82f6; }
        .angry{ background:#ef4444; }
        .neutral{ background:#6b7280; }
        .surprise{ background:#f59e0b; }
        .fear{ background:#8b5cf6; }
        .disgust{ background:#10b981; }

        .write-btn{
            background:#ff4d4d;
            border:none;
            border-radius:25px;
        }

        .write-btn:hover{
            background:#ff1a1a;
        }

        .action-buttons button,
        .action-buttons a{
            font-size: 0.8rem;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center">
        <h3>📖 My Diaries</h3>

        <a href="{{ route('diary.create') }}" class="btn write-btn text-white">
            ✍️ Write New
        </a>
    </div>

    <!-- GROUP BY DATE (Sri Lanka Time) -->
    @php
        $grouped = $diaries->groupBy(function($item){
            return $item->created_at
                        ->setTimezone('Asia/Colombo')
                        ->format('d M Y');
        });
    @endphp

    @forelse($grouped as $date => $entries)

        <!-- DATE HEADING -->
        <h5 class="date-title">{{ $date }}</h5>

        <div class="row g-4">

            @foreach($entries as $diary)

                @php
                    $moodClass = strtolower($diary->mood);
                @endphp

                <div class="col-md-6">
                    <div class="glass-card">

                        <!-- Mood + Time -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="mood-badge {{ $moodClass }}">
                                🧠 {{ ucfirst($diary->mood) }}
                            </span>

                            <small>
                                {{ $diary->created_at->setTimezone('Asia/Colombo')->format('h:i A') }}
                            </small>
                        </div>

                        <!-- Content -->
                        <p style="opacity:.85;">
                            {{ \Illuminate\Support\Str::limit($diary->content, 150) }}
                        </p>

                        <!-- Read More -->
                        <a href="{{ route('diary.show', $diary->id) }}"
                           class="btn btn-outline-light btn-sm mt-2">
                            Read More →
                        </a>

                        <!-- Edit & Delete -->
                        <div class="mt-3 d-flex justify-content-between action-buttons">

                            <!-- Edit -->
                            <a href="{{ route('diary.edit', $diary->id) }}"
                               class="btn btn-sm btn-outline-warning">
                               ✏ Edit
                            </a>

                            <!-- Delete -->
                            <form action="{{ route('diary.destroy', $diary->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this diary?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger">
                                    🗑 Delete
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            @endforeach

        </div>

    @empty

        <div class="text-center mt-5">
            <h5 style="opacity:.7;">No diary entries yet 📝</h5>
        </div>

    @endforelse

</div>

</body>
</html>
