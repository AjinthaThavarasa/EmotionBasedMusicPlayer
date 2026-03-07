@extends('layouts.Admin.app')

@section('title', 'User Management | HeartBeat')
@section('page_title', 'User Management Table')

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
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Address</th>
                <th>Mobile</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @forelse($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td>{{ $user->address ?? '-' }}</td>
                <td>{{ $user->mobile ?? '-' }}</td>
                <td>{{ $user->dob ?? '-' }}</td>
                <td>{{ ucfirst($user->gender) ?? '-' }}</td>

                <td>
                    @if($user->status)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Blocked</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('user.status', $user->id) }}"
                       class="btn btn-sm action-btn {{ $user->status ? 'btn-danger' : 'btn-success' }}">
                        {{ $user->status ? 'Block' : 'Activate' }}
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center text-muted">
                    No users found.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
