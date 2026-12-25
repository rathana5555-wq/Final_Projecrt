@extends('layouts.app')

@section('title', 'My Order History - FoodExpress')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-clock-rotate-left text-orange me-2"></i>My Order History</h1>
            <p class="text-muted small mb-0">Track active orders and review past deliveries</p>
        </div>
        <a href="{{ route('menu.index') }}" class="btn btn-orange btn-sm px-3">Order More Food</a>
    </div>

    <div class="fe-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Items</th>
                        <th>Payment</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Placed</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-bold">{{ $order->order_number }}</td>
                            <td>{{ $order->items->sum('quantity') }} items</td>
                            <td>
                                <div class="small fw-semibold">{{ \App\Models\Order::paymentMethods()[$order->payment_method] ?? $order->payment_method }}</div>
                                <span class="badge {{ $order->payment?->status === 'paid' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($order->payment?->status ?? 'pending') }}
                                </span>
                            </td>
                            <td class="fw-bold text-orange">${{ number_format((float) $order->total, 2) }}</td>
                            <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                            <td class="small text-muted">{{ $order->created_at?->format('M d, Y h:i A') }}</td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-orange">
                                    Track Order
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                You haven't placed any orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
