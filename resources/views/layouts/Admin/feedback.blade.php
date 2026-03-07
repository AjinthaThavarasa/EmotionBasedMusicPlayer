@extends('layouts.Admin.app')

@section('title', 'Contact Submissions | HeartBeat')
@section('page_title', 'Contact Submissions Table')

@section('content')

{{-- Success Message --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show text-center" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="table-responsive">
    <table class="table table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Submitted At</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @forelse($contacts as $index => $contact)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->subject }}</td>
                <td class="text-start">{{ Str::limit($contact->message, 50) }}</td>
                <td>{{ $contact->created_at->format('d M Y, H:i') }}</td>
                <td>
                    <a href="/feedback/reply/{{ $contact->id }}" 
                       class="btn btn-sm btn-primary" 
                       title="Reply">
                        <i class="bi bi-reply-fill"></i>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted">
                    No contact messages found.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
