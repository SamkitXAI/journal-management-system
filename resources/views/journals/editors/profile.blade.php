@extends('layouts.dashboard')

@section('title', 'Editor Profile')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">My Profile</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Name:</div>
                <div class="col-md-9">{{ $user->name }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Email:</div>
                <div class="col-md-9">{{ $user->email }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Role:</div>
                <div class="col-md-9 text-capitalize">{{ $user->role }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Journal:</div>
                <div class="col-md-9">{{ $journal->name }}</div>
            </div>
            @if($user->contact_number)
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Contact:</div>
                <div class="col-md-9">{{ $user->contact_number }}</div>
            </div>
            @endif
            @if($user->address)
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Address:</div>
                <div class="col-md-9">{{ $user->address }}</div>
            </div>
            @endif
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('editor.dashboard', ['journalSlug' => $journal->slug]) }}" class="btn btn-secondary">
            Back to Dashboard
        </a>
    </div>
</div>
@endsection
