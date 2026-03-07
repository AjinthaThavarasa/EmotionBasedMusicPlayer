{{-- resources/views/admin/video/index.blade.php --}}

@extends('layouts.Admin.app')

@section('title', 'Video Management | HeartBeat')
@section('page_title', 'Video Management Table')

@section('content')

{{-- Success Message --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show text-center" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Add Video Button --}}
<div class="d-flex justify-content-end mt-3 mb-3">
    <a href="/createForm" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Add Video
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Emotion</th>
                <th>Video</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @forelse($videos as $index => $video)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>{{ $video->title }}</td>

                <td>
                    {{ Str::limit($video->description, 40, '...') ?? '-' }}
                </td>

                <td>
                    {{ ucfirst($video->emotion->name ?? '-') }}
                </td>

                {{-- Video Preview --}}
                <td style="width: 260px;">
                    <video width="240" height="140" controls>
                        <source src="{{ asset('storage/videos/' . $video->file_path) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </td>

                {{-- Action Buttons --}}
                <td>
                    

                    <!-- Delete -->
                    <form action="{{ route('video_delete', $video->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this video?')"
                                title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">
                    No videos added yet
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
