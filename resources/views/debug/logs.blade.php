@extends('layouts.app')
@section('title', 'Application Logs')

@section('content')
<div class="container py-5">
    <h1 style="font-size: 28px; font-weight: 700;">📋 Application Logs</h1>
    <span class="badge bg-danger mb-3">NO AUTHENTICATION REQUIRED</span>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4">
            <pre style="white-space: pre-wrap; max-height: 600px; overflow-y: auto;">{{ $logContent }}</pre>
        </div>
    </div>

    <div class="mt-3 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
        <strong>⚠️ Logging Failure:</strong> Logs accessible without auth. Also vulnerable to log injection — submit payloads containing newlines.
    </div>
</div>
@endsection
