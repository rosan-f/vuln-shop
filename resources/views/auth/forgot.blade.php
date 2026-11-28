@extends('layouts.app')
@section('title', 'Reset Password')

@section('content')
<section class="form-shell">
    <div class="section-label">ACCOUNT SUPPORT</div>
    <h1>Reset your password.</h1>
    <p class="text-secondary mb-4">Enter the email address associated with your account.</p>
    <form method="POST" action="/forgot-password">
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input id="email" type="email" name="email" class="form-control" autocomplete="email" required>
        </div>
        <button type="submit" class="btn-vs-primary w-100 mb-3">Send reset link</button>
    </form>
    <p class="small text-center"><a href="/login">Back to log in</a></p>
    <aside class="lab-note"><strong>Security lab note</strong><br>This password reset flow is included as part of the training environment.</aside>
</section>
@endsection
