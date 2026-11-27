@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-5">
                    <h2 class="text-center mb-1" style="font-weight: 700;">Welcome back</h2>
                    <p class="text-center text-muted mb-4">Sign in to your account</p>

                    <form method="POST" action="/login">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email</label>
                            <input type="email" name="email" class="form-control" style="border-radius: 8px; padding: 10px 14px;" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Password</label>
                            <input type="password" name="password" class="form-control" style="border-radius: 8px; padding: 10px 14px;" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-vs-primary w-100 mb-3">Sign In</button>
                    </form>

                    <div class="text-center">
                        <a href="/forgot-password" class="text-muted" style="font-size: 14px;">Forgot password?</a>
                        <hr>
                        <p style="font-size: 14px;">Don't have an account? <a href="/register" class="text-accent">Register</a></p>
                    </div>

                    <div class="mt-4 p-3" style="background: #fefce8; border-radius: 8px; font-size: 13px;">
                        <strong>🔑 Lab Credentials:</strong><br>
                        admin@vulnshop.test / admin123<br>
                        alice@vulnshop.test / password<br>
                        bob@vulnshop.test / 123456
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
