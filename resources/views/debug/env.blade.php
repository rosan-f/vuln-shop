@extends('layouts.app')
@section('title', 'Debug - Environment')

@section('content')
<div class="container py-5">
    <h1 style="font-size: 28px; font-weight: 700;"> Debug: Environment Variables</h1>
    <span class="badge badge-vuln mb-3">SENSITIVE DATA EXPOSED</span>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4">
            <pre style="white-space: pre-wrap;">{{ $envContent }}</pre>
        </div>
    </div>

    <div class="lab-note">
        <strong>Cryptographic Failure:</strong> APP_KEY, DB_PASSWORD, API keys, and other secrets are exposed.
    </div>
</div>
@endsection
