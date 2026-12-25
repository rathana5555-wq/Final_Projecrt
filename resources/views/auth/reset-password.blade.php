@extends('layouts.app')

@section('title', 'Reset Password - FoodExpress')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="fe-card p-4 p-md-5 shadow-sm">
                <h2 class="fw-bold mb-3">Reset Password</h2>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required
                               class="form-control rounded-3 @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">New Password</label>
                        <input id="password" type="password" name="password" required
                               class="form-control rounded-3 @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                               class="form-control rounded-3">
                    </div>

                    <button type="submit" class="btn btn-orange w-100 py-2">Reset Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
