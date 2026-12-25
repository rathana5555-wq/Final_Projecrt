@extends('layouts.app')

@section('title', 'Login - FoodExpress')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="fe-card p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <span class="bg-orange-soft text-orange rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                        <i class="fa-solid fa-right-to-bracket fs-4"></i>
                    </span>
                    <h2 class="fw-bold mb-1">Welcome Back</h2>
                    <p class="text-muted small mb-0">Sign in to order food or manage your dashboard</p>
                </div>

                @if(session('status'))
                    <div class="alert alert-success small rounded-3">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                               class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                               placeholder="you@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label fw-semibold mb-1">Password</label>
                            @if($canResetPassword ?? false)
                                <a href="{{ route('password.request') }}" class="small text-orange text-decoration-none">Forgot password?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror"
                               placeholder="Enter your password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">
                            Remember me
                        </label>
                    </div>

                    <button type="submit" class="btn btn-orange btn-lg w-100 mb-3">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>Login
                    </button>

                    <p class="text-center small text-muted mb-0">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-orange fw-semibold text-decoration-none">Register here</a>
                    </p>
                </form>

                <hr class="my-4">
                <div class="bg-orange-soft rounded-3 p-3 small">
                    <div class="fw-bold text-orange mb-1"><i class="fa-solid fa-key me-1"></i> Seeded Demo Accounts (password: <code>password</code>)</div>
                    <div><strong>Admin:</strong> admin@foodexpress.test</div>
                    <div><strong>Staff:</strong> staff@foodexpress.test</div>
                    <div><strong>Customer:</strong> customer@foodexpress.test</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
