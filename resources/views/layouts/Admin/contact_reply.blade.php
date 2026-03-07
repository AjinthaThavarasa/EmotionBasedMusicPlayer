@extends('layouts.Admin.app')

@section('content')

<div class="container mt-4">

<h3>Reply to {{ $contact->name }}</h3>

<div class="mb-3">
    <label>Email</label>
    <input type="text" class="form-control" value="{{ $contact->email }}" readonly>
</div>

<div class="mb-3">
    <label>Customer Message</label>
    <textarea class="form-control" rows="4" readonly>{{ $contact->message }}</textarea>
</div>

<form action="{{ route('contact.sendReply', $contact->id) }}" method="POST">
@csrf

<div class="mb-3">
    <label>Reply Message</label>
    <textarea class="form-control" name="reply_message" rows="5" required></textarea>
</div>

<button type="submit" class="btn btn-success">
Send Reply
</button>

</form>

</div>

@endsection