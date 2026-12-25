@extends('layouts.dashboard')

@section('title', 'Order ' . $order->order_number . ' - FoodExpress')
@section('page-title', 'Order Details: ' . $order->order_number)

@section('content')
<div class="mb-3">
    <a href="{{ route('staff.orders.index') }}" class="btn btn-sm btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Orders
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="fe-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Ordered Items</h2>
                <span class="badge {{ $order->statusBadgeClass() }} fs-6">{{ $order->statusLabel() }}</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Dish</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->food_name }}</td>
                                <td>${{ number_format((float) $item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-end fw-bold">${{ number_format((float) $item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="fe-card p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Update Order Status</h2>
            <form method="POST" action="{{ route('staff.orders.status', $order) }}">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <select name="status" class="form-select rounded-3">
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-orange w-100">Update Status</button>
            </form>
        </div>

        <div class="fe-card p-4">
            <h2 class="h5 fw-bold mb-3">Customer &amp; Payment</h2>
            <div class="small">
                <div class="mb-1"><strong>Recipient:</strong> {{ $order->delivery_name }}</div>
                <div class="mb-1"><strong>Phone:</strong> {{ $order->delivery_phone }}</div>
                <div class="mb-2"><strong>Address:</strong> {{ $order->delivery_address }}</div>
                @if($order->notes)
                    <div class="mb-2 text-muted"><strong>Notes:</strong> {{ $order->notes }}</div>
                @endif
                <hr>
                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal:</span>
                    <span>${{ number_format((float) $order->subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Delivery Fee:</span>
                    <span>${{ number_format((float) $order->delivery_fee, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-6 text-orange mb-2">
                    <span>Total:</span>
                    <span>${{ number_format((float) $order->total, 2) }}</span>
                </div>
                <div>
                    <strong>Payment:</strong> {{ \App\Models\Order::paymentMethods()[$order->payment_method] ?? $order->payment_method }}
                    ({{ ucfirst($order->payment?->status ?? 'pending') }})
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
