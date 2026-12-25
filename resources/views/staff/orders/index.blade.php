@extends('layouts.dashboard')

@section('title', 'Manage Orders - FoodExpress')
@section('page-title', 'Orders & Status Management')

@section('content')
<div class="fe-card p-3 mb-4">
    <form method="GET" action="{{ route('staff.orders.index') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm rounded-3" placeholder="Search Order #, customer name, or phone...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm rounded-3">
                <option value="">All Statuses</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-orange w-100">Filter</button>
            @if($search !== '' || $status !== '')
                <a href="{{ route('staff.orders.index') }}" class="btn btn-sm btn-light border">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="fe-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Orders Queue</h2>
        <span class="badge bg-orange-soft text-orange">{{ $orders->total() }} total orders</span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Items &amp; Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Update Status</th>
                    <th class="text-end">Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $order->order_number }}</div>
                            <div class="small text-muted">{{ $order->created_at?->diffForHumans() }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $order->delivery_name }}</div>
                            <div class="small text-muted">{{ $order->delivery_phone }}</div>
                        </td>
                        <td>
                            <div>{{ $order->items->sum('quantity') }} items</div>
                            <div class="fw-bold text-orange">${{ number_format((float) $order->total, 2) }}</div>
                        </td>
                        <td>
                            <div class="small">{{ \App\Models\Order::paymentMethods()[$order->payment_method] ?? $order->payment_method }}</div>
                            <span class="badge {{ $order->payment?->status === 'paid' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($order->payment?->status ?? 'pending') }}
                            </span>
                        </td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('staff.orders.status', $order) }}" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm rounded-3" style="min-width: 155px;">
                                    @foreach($statuses as $key => $label)
                                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-orange">Save</button>
                            </form>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('staff.orders.show', $order) }}" class="btn btn-sm btn-outline-orange">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No orders match your filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
</div>
@endsection
