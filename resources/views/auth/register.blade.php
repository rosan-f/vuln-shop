@extends('layouts.app')
@section('title', 'Create Account')

@section('content')
<section class="form-shell">
    <div class="section-label">GET STARTED</div>
    <h1>Create an account.</h1>
    <p class="text-secondary mb-4">Join VulnShop.</p>
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <form method="POST" action="/register">
        <div class="mb-3">
            <label class="form-label" for="name">Name</label>
            <input id="name" type="text" name="name" class="form-control" autocomplete="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input id="email" type="email" name="email" class="form-control" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" autocomplete="new-password" required>
            <small class="text-secondary">Minimum 1 character in this training environment.</small>
        </div>
        <button type="submit" class="btn-vs-primary w-100 mb-3">Create account</button>
    </form>
    <p class="small text-center">Already have an account? <a class="text-accent" href="/login">Log in</a></p>
    <aside class="lab-note"><strong>Mass assignment lab note</strong><br>This form is part of the mass assignment training exercise.</aside>
</section>
@endsection
