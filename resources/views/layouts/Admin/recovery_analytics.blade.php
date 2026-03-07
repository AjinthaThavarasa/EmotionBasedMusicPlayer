@extends('layouts.Admin.app')

@section('content')

<h3>Emotional Recovery Analytics 📊</h3>

<a href="{{ route('admin.recovery.csv') }}" class="btn btn-success mb-3">
    Download CSV
</a>

<table class="table table-dark table-bordered">
    <thead>
        <tr>
            <th>User</th>
            <th>Emotion Flow</th>
            <th>Total Sessions</th>
            <th>Improved</th>
            <th>Satisfied</th>
            <th>Recovery Rate (%)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($analytics as $data)
        <tr>
            <td>{{ $data['username'] }}</td>
            <td>
    @foreach($data['emotionFlow'] as $flow)
        <span class="badge bg-info text-dark">
            {{ $flow }}
        </span><br>
    @endforeach
</td>
            <td>{{ $data['total'] }}</td>
            <td>{{ $data['improved'] }}</td>
            <td>{{ $data['satisfied'] }}</td>
            <td>{{ $data['percentage'] }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection