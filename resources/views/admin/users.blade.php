@extends('layouts.app')
@section('title', 'Admin - Users')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 style="font-size: 28px; font-weight: 700;">User Management</h1>
            <p class="text-muted mb-0">All registered users (passwords visible!)</p>
        </div>
        <a href="/admin" class="btn btn-vs-outline">← Back to Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead style="background: var(--vs-bg-soft);">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Password (MD5)</th>
                        <th>Admin</th>
                        <th>Balance</th>
                        <th>API Token</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td><a href="/profile/{{ $user->id }}">{{ $user->name }}</a></td>
                        <td>{{ $user->email }}</td>
                        <td><code style="font-size: 11px;">{{ $user->password }}</code></td>
                        <td>{!! $user->is_admin ? '<span class="badge bg-danger">Yes</span>' : 'No' !!}</td>
                        <td>${{ number_format($user->balance, 2) }}</td>
                        <td><code style="font-size: 11px;">{{ $user->api_token }}</code></td>
                        <td>
                            <form method="POST" action="/admin/users/{{ $user->id }}/delete" style="display:inline;">
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
        <strong>⚠️ Broken Access Control:</strong> This admin panel requires NO authentication. Anyone can view user passwords and delete accounts.
    </div>
</div>
@endsection
