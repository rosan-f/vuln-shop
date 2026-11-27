@extends('layouts.app')
@section('title', 'Profile - ' . $user->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-4 text-center">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 32px; margin: 0 auto 16px;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h4 class="fw-bold">{{ $user->name }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>
                    @if($user->is_admin)
                        <span class="badge bg-danger">Admin</span>
                    @endif
                    <hr>
                    <div class="text-start" style="font-size: 14px;">
                        <div class="mb-2"><strong>Balance:</strong> ${{ number_format($user->balance, 2) }}</div>
                        <div class="mb-2"><strong>API Token:</strong> <code>{{ $user->api_token }}</code></div>
                        <div class="mb-2"><strong>Password (md5):</strong> <code>{{ $user->password }}</code></div>
                        <div><strong>Member since:</strong> {{ $user->created_at?->format('M Y') ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- Edit Profile Form -->
            <div class="card border-0 shadow-sm mt-3" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Edit Profile</h6>
                    <form method="POST" action="/profile/{{ $user->id }}">
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" style="border-radius: 8px;">
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" style="border-radius: 8px;">
                        </div>
                        <button type="submit" class="btn btn-vs-primary btn-sm w-100">Update Profile</button>
                    </form>
                </div>
            </div>

            <div class="mt-3 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
                <strong>⚠️ IDOR:</strong> Change the ID in the URL to view other users' profiles, e.g., <code>/profile/1</code>, <code>/profile/2</code>, <code>/profile/3</code>
            </div>
        </div>

        <div class="col-md-8">
            <h3 class="fw-bold mb-4">Order History</h3>
            @if($user->orders->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->product->name ?? 'N/A' }}</td>
                                <td>{{ $order->qty }}</td>
                                <td>${{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="badge {{ $order->status == 'completed' ? 'bg-success' : ($order->status == 'shipped' ? 'bg-info' : 'bg-warning') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td><a href="/orders/{{ $order->id }}" style="font-size: 14px;">View →</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No orders yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
