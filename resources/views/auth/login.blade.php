@extends('layouts.app')
@section('title', 'Log In')

@section('content')
<section class="form-shell">
    <div class="section-label">YOUR VULNSHOP ACCOUNT</div>
    <h1>Welcome back.</h1>
    <p class="text-secondary mb-4">Log in to continue.</p>
    <form method="POST" action="/login">
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn-vs-primary w-100 mb-3">Log in</button>
    </form>
    <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
        <a class="section-more" href="/forgot-password">Forgot password?</a>
        <a class="section-more" href="/register">Create an account</a>
    </div>
    <aside class="lab-note">
        <strong>Sample lab accounts</strong><br>
        admin@vulnshop.test / admin123<br>
        alice@vulnshop.test / password<br>
        bob@vulnshop.test / 123456
    </aside>
</section>
@endsection
