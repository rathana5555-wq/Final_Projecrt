@extends('layouts.dashboard')

@section('title', 'Admin Dashboard - FoodExpress')
@section('page-title', 'Admin Dashboard Overview')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="fe-card p-3">
            <div class="small text-muted">Total Users</div>
            <div class="fs-3 fw-bold text-orange">{{ $stats['users'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="fe-card p-3">
            <div class="small text-muted">Restaurants &amp; Foods</div>
            <div class="fs-3 fw-bold">{{ $stats['restaurants'] }} / {{ $stats['foods'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="fe-card p-3">
            <div class="small text-muted">Total / Pending Orders</div>
            <div class="fs-3 fw-bold">{{ $stats['orders'] }} <span class="fs-6 text-warning">({{ $stats['pending_orders'] }} pending)</span></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="fe-card p-3">
            <div class="small text-muted">Completed Revenue</div>
            <div class="fs-3 fw-bold text-success">${{ number_format($stats['revenue'], 2) }}</div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('manage.foods.create') }}" class="btn btn-orange btn-sm px-3">
        <i class="fa-solid fa-plus me-1"></i> Add Food
    </a>
    <a href="{{ route('manage.categories.create') }}" class="btn btn-outline-orange btn-sm px-3">
        <i class="fa-solid fa-plus me-1"></i> Add Category
    </a>
    <a href="{{ route('staff.orders.index') }}" class="btn btn-light border btn-sm px-3">
        <i class="fa-solid fa-receipt me-1"></i> Manage Orders
    </a>
</div>

<div class="fe-card p-4">
    <h2 class="h5 fw-bold mb-3">Recent Orders</h2>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Restaurant</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Placed</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_number }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->restaurant?->name ?? 'Multiple / N/A' }}</td>
                        <td class="fw-bold">${{ number_format((float) $order->total, 2) }}</td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                        <td class="small text-muted">{{ $order->created_at?->diffForHumans() }}</td>
                        <td class="text-end">
                            <a href="{{ route('staff.orders.show', $order) }}" class="btn btn-sm btn-outline-orange">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No orders placed yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
