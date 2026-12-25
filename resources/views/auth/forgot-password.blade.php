@extends('layouts.app')

@section('title', 'Forgot Password - FoodExpress')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="fe-card p-4 p-md-5 shadow-sm">
                <h2 class="fw-bold mb-2">Forgot Password</h2>
                <p class="text-muted small mb-4">Enter your email address and we will send you a password reset link.</p>

                @if(session('status'))
                    <div class="alert alert-success small rounded-3">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-orange w-100 py-2">Send Reset Link</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
