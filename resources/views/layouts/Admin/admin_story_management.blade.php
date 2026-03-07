@extends('layouts.Admin.app')

@section('title', 'Story Management | HeartBeat')
@section('page_title', 'Story Management Table')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show text-center" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex justify-content-end mt-3 mb-3">
    <a href="{{ route('stories.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Add Story
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Emotion</th>
                <th>File</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stories as $index => $story)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $story->title }}</td>
                <td>{{ ucfirst($story->emotion->name ?? '-') }}</td>
                <td>
                    <a href="{{ asset('storage/' . $story->file) }}" target="_blank">View File</a>
                </td>
                <td>
                    @if($story->image)
                        <img src="{{ asset('storage/' . $story->image) }}" alt="Story Image" width="60">
                    @else
                        -
                    @endif
                </td>
                <td>
                    
                    <form action="{{ route('stories.destroy', $story->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this story?')" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No stories added yet</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
