@extends('layouts.app')
@section('title', 'Ping Tool')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 style="font-size: 28px; font-weight: 700;">🏓 Ping Tool</h1>
            <p class="text-muted mb-4">Test network connectivity to a host</p>

            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <form method="POST" action="/tools/ping">
                        <div class="input-group mb-3">
                            <input type="text" name="host" class="form-control" style="border-radius: 8px 0 0 8px; padding: 10px 14px;" placeholder="Enter hostname or IP" value="{{ $host ?? '' }}">
                            <button type="submit" class="btn btn-vs-primary" style="border-radius: 0 8px 8px 0;">Ping</button>
                        </div>
                    </form>

                    @if(isset($output) && $output)
                    <h6 class="fw-bold mt-4">Output:</h6>
                    <pre style="max-height: 400px; overflow-y: auto;">{{ $output }}</pre>
                    @endif
                </div>
            </div>

            <div class="mt-3 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
                <strong>⚠️ Command Injection:</strong> Try these payloads:
                <ul class="mb-0 mt-1">
                    <li><code>127.0.0.1; id</code></li>
                    <li><code>127.0.0.1; cat /etc/passwd</code></li>
                    <li><code>127.0.0.1 | whoami</code></li>
                    <li><code>; ls -la /</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
