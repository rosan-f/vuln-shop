@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-5">
                    <h2 class="text-center mb-1" style="font-weight: 700;">Create account</h2>
                    <p class="text-center text-muted mb-4">Join VulnShop today</p>

                    @if($errors->any())
                        <div class="alert alert-danger" style="border-radius: 8px;">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="/register">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Name</label>
                            <input type="text" name="name" class="form-control" style="border-radius: 8px; padding: 10px 14px;" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email</label>
                            <input type="email" name="email" class="form-control" style="border-radius: 8px; padding: 10px 14px;" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Password</label>
                            <input type="password" name="password" class="form-control" style="border-radius: 8px; padding: 10px 14px;" required>
                            <small class="text-muted">Minimum 1 character (weak policy intentionally)</small>
                        </div>
                        <!-- Mass assignment: hidden is_admin field can be injected -->
                        <button type="submit" class="btn btn-vs-primary w-100 mb-3">Create Account</button>
                    </form>

                    <p class="text-center" style="font-size: 14px;">
                        Already have an account? <a href="/login" class="text-accent">Sign in</a>
                    </p>

                    <div class="mt-3 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
                        <strong>⚠️ Vuln Note:</strong> Mass assignment is enabled. Try adding <code>is_admin=1</code> to the form data to register as admin.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
