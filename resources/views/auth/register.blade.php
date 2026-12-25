@extends('layouts.app')

@section('title', 'Register - FoodExpress')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="fe-card p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <span class="bg-orange-soft text-orange rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                        <i class="fa-solid fa-user-plus fs-4"></i>
                    </span>
                    <h2 class="fw-bold mb-1">Create Account</h2>
                    <p class="text-muted small mb-0">Join FoodExpress and enjoy fast delivery</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                               class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror"
                               placeholder="Sokha Chan">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                               class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                               placeholder="you@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Phone Number</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                               class="form-control form-control-lg rounded-3 @error('phone') is-invalid @enderror"
                               placeholder="012 345 678">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                               class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror"
                               placeholder="Minimum 8 characters">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                               class="form-control form-control-lg rounded-3"
                               placeholder="Re-enter password">
                    </div>

                    <button type="submit" class="btn btn-orange btn-lg w-100 mb-3">
                        <i class="fa-solid fa-user-check me-2"></i>Create Account
                    </button>

                    <p class="text-center small text-muted mb-0">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-orange fw-semibold text-decoration-none">Login here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
