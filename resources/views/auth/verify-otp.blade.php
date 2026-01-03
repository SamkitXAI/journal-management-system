@extends('layouts.base')

@section('content')
<div class="container">
    <h3>Register - Step 2: Verify OTP & Set Password</h3>
    <form method="POST" action="/verify-otp">
        @csrf
        <div class="mb-3">
            <label>OTP</label>
            <input type="text" name="otp" class="form-control" required>
            @error('otp') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-success">Register</button>
    </form>
</div>
@endsection
