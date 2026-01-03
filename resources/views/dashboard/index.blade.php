@extends('layouts.base')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Welcome, {{ $user->name }}</h2>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

    <p>Your email: {{ $user->email }}</p>

    {{-- Customize below based on role --}}
    @if($user->journalRoles->count())
        <h4>Journal Roles:</h4>
        <ul>
            @foreach($user->journalRoles as $role)
                <li>{{ $role->role }} at {{ $role->journal->name }}</li>
            @endforeach
        </ul>
    @else
        <p>You have not been assigned to any journals yet.</p>
    @endif
</div>
@endsection
