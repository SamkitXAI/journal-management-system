@extends('layouts.publication_home')

@section('content')

<style>
    body,
        html {
            background-color: #f4f7f6;
            font-family: 'Inter', sans-serif;
            padding-top: 30px;
        }
</style>
<div class="container py-5">
    <div class="alert alert-info">
        <h4 class="mb-2">Email Verification Required</h4>
        <p class="mb-3">
            We sent a verification link to 
            <strong>{{ auth('journal_user')->user()->email ?? 'your email' }}</strong>.
        </p>

        @if (session('message'))
            <div class="alert alert-success mt-3">{{ session('message') }}</div>
        @endif

        <div class="d-flex flex-wrap gap-2 align-items-center">

            {{-- Resend only if logged in --}}
            @if (auth('journal_user')->check())
                <form method="POST" action="{{ route('user.verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Resend Verification Email</button>
                </form>
            @endif

            {{-- Always show Login button (clears session → takes to login/register page) --}}
            <a href="{{ route('user.switch') }}"
               class="btn btn-outline-secondary">
               Login
            </a>

        </div>
    </div>
</div>
@endsection
