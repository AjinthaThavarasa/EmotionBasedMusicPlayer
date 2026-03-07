@extends('layouts.Admin.app')

@section('title', 'Dashboard | HeartBeat')

@section('content')

@if(session('success'))
<div class="alert alert-success text-center">
    {{ session('success') }}
</div>
@endif

<h3 class="mb-4">Dashboard Overview</h3>

<div class="row g-4">

    <div class="col-md-3">
        <div class="card p-3 bg-danger text-white">
            <h6>Total Users</h6>
            <h2>{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-primary text-white">
            <h6>Total Songs</h6>
            <h2>{{ $totalSongs }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-warning text-dark">
            <h6>Total Videos</h6>
            <h2>{{ $totalVideos }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
            <h6>Total Stories</h6>
            <h2>{{ $totalStories }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-secondary text-white">
            <h6>Total Members</h6>
            <h2>{{ $totalMembers }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-info text-white">
            <h6>Diary Writers</h6>
            <h2>{{ $diaryWriters }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-dark text-white">
            <h6>Active Users</h6>
            <h2>{{ $activeUsers }}</h2>
        </div>
    </div>

</div>

@endsection