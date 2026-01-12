@extends('layouts.Admin.app')

@section('title', 'Dashboard | HeartBeat')
@section('page_title', 'Dashboard Overview')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" style="text-align:center;">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
<!-- <div class="welcome">
    Welcome to HeartBeat Admin Dashboard
</div> -->

<!-- Stat Cards -->
<div class="row g-4">
    <div class="col-md-3">
        <div class="stat-card red">
            <h6>Clicks</h6>
            <h2>8900</h2>
            <small>3% than last week</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card blue">
            <h6>Orders</h6>
            <h2>3800</h2>
            <small>8% than last week</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card orange">
            <h6>Income</h6>
            <h2>9600</h2>
            <small>6% than last week</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card green">
            <h6>Reviews</h6>
            <h2>6800</h2>
            <small>9% than last week</small>
        </div>
    </div>
</div>

<!-- Visitors section -->
<div class="mt-4 p-4 rounded visitors-section">
    <h5>Visitors</h5>
    <div style="height:200px;"></div>
</div>

@endsection
