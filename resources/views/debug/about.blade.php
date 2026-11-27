@extends('layouts.app')
@section('title', 'Dependencies & Versions')

@section('styles')
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" id="old-bootstrap">
<script>
    // Intentionally loading old jQuery alongside new one
    // jQuery 1.12.4 is already loaded in the layout
</script>
@endsection

@section('content')
<div class="container py-5">
    <h1 style="font-size: 28px; font-weight: 700;">📦 Dependencies & Versions</h1>
    <p class="text-muted mb-4">Installed packages and known vulnerabilities</p>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead style="background: var(--vs-bg-soft);">
                    <tr>
                        <th>Package</th>
                        <th>Version</th>
                        <th>Known CVEs</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dependencies as $dep)
                    <tr>
                        <td class="fw-medium">{{ $dep['name'] }}</td>
                        <td><code>{{ $dep['version'] }}</code></td>
                        <td>
                            @if($dep['cve'] !== '-')
                                <span style="color: #dc2626; font-size: 13px;">{{ $dep['cve'] }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($dep['cve'] !== '-')
                                <span class="badge badge-vuln badge-critical">⚠️ Vulnerable</span>
                            @else
                                <span class="badge" style="background: #dcfce7; color: #16a34a;">OK</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <h5 class="fw-bold">Client-Side Libraries (loaded on this page)</h5>
        <ul style="font-size: 14px;">
            <li>jQuery <code>1.12.4</code> — CVE-2020-11022, CVE-2020-11023, CVE-2015-9251</li>
            <li>Bootstrap <code>3.3.7</code> — CVE-2019-8331, CVE-2018-14041 (loaded on this page via old CDN)</li>
            <li>Bootstrap <code>5.3.0</code> — used in main layout</li>
        </ul>
    </div>

    <div class="mt-3 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
        <strong>⚠️ A06 Vulnerable Components:</strong> This app intentionally uses outdated libraries with known CVEs for demonstration purposes.
    </div>
</div>
@endsection
