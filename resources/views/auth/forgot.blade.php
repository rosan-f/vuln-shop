@extends('layouts.app')
@section('title', 'Forgot Password')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-5">
                    <h2 class="text-center mb-1" style="font-weight: 700;">Reset Password</h2>
                    <p class="text-center text-muted mb-4">Enter your email to receive a reset link</p>

                    <form method="POST" action="/forgot-password">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email</label>
                            <input type="email" name="email" class="form-control" style="border-radius: 8px; padding: 10px 14px;" required>
                        </div>
                        <button type="submit" class="btn btn-vs-primary w-100 mb-3">Send Reset Link</button>
                    </form>

                    <p class="text-center" style="font-size: 14px;">
                        <a href="/login">Back to login</a>
                    </p>

                    <div class="mt-3 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
                        <strong>⚠️ Vuln Note:</strong> Reset token is <code>md5(email)</code> — predictable! Also vulnerable to Host header injection.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
