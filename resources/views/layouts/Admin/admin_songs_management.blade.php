{{-- resources/views/admin/music/index.blade.php --}}

@extends('layouts.Admin.app')

@section('title', 'Music Management | HeartBeat')
@section('page_title', 'Music Management Table')

@section('content')

{{-- Success Message --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show text-center" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Add Songs Button --}}
<div class="d-flex justify-content-end mt-3 mb-3">
    <a href="{{ route('music_create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Add Songs
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Artist</th>
                <th>Emotion</th>
                <th>File</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @forelse($songs as $index => $song)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $song->title }}</td>
                <td>{{ $song->artist ?? '-' }}</td>
                <td>{{ ucfirst($song->emotion->name ?? '-') }}</td>

                {{-- Audio Player --}}
                <td>
                    <audio controls>
                        <source src="{{ asset('storage/songs/' . basename($song->mp3_url)) }}" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                </td>

                {{-- Action Buttons --}}
                <td>
                    <!-- Edit -->
                    <a href="" class="btn btn-warning btn-sm me-1" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <!-- Delete -->
                    <form action="" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this song?')" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No songs added yet</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
