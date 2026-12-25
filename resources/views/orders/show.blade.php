@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' - FoodExpress')

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="{{ route('orders.index') }}" class="small text-orange text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Order History
            </a>
            <h1 class="h3 fw-bold mt-1 mb-0">Order {{ $order->order_number }}</h1>
        </div>
        <span class="badge fs-6 px-3 py-2 {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
    </div>

    <!-- Order Status Tracker -->
    <div class="fe-card p-4 mb-4">
        <h2 class="h6 fw-bold text-uppercase text-muted mb-3">Order Status Progress</h2>
        @if($order->status === \App\Models\Order::STATUS_CANCELLED)
            <div class="alert alert-danger mb-0 rounded-3">
                <i class="fa-solid fa-ban me-2"></i> This order has been <strong>Cancelled</strong>.
            </div>
        @else
            @php
                $stepKeys = array_keys($trackingSteps);
                $currentIndex = array_search($order->status, $stepKeys, true);
                $currentIndex = $currentIndex === false ? 0 : $currentIndex;
            @endphp
            <div class="row g-2 text-center">
                @foreach($trackingSteps as $key => $label)
                    @php
                        $stepIdx = array_search($key, $stepKeys, true);
                        $completed = $stepIdx !== false && $stepIdx <= $currentIndex;
                    @endphp
                    <div class="col-4 col-md-2">
                        <div class="p-2 rounded-3 border {{ $completed ? 'bg-orange text-white border-0' : 'bg-light text-muted' }}">
                            <div class="small fw-semibold">{{ $label }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="fe-card p-4">
                <h2 class="h5 fw-bold mb-3">Ordered Items</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Food</th>
                                <th>Unit Price</th>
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
                                    <td class="text-end fw-semibold">${{ number_format((float) $item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="fe-card p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Summary &amp; Payment</h2>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span>${{ number_format((float) $order->subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Delivery Fee</span>
                    <span>${{ number_format((float) $order->delivery_fee, 2) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                    <span>Total</span>
                    <span class="text-orange">${{ number_format((float) $order->total, 2) }}</span>
                </div>

                <div class="small mb-2">
                    <strong>Method:</strong> {{ \App\Models\Order::paymentMethods()[$order->payment_method] ?? $order->payment_method }}
                </div>
                <div class="small mb-3">
                    <strong>Payment Status:</strong>
                    <span class="badge {{ $order->payment?->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ ucfirst($order->payment?->status ?? 'pending') }}
                    </span>
                </div>

                @if($order->payment_method === \App\Models\Order::PAYMENT_QR && $order->payment?->status !== 'paid')
                    <a href="{{ route('orders.payment', $order) }}" class="btn btn-orange w-100">
                        <i class="fa-solid fa-qrcode me-1"></i> Complete QR Payment
                    </a>
                @endif
            </div>

            <div class="fe-card p-4">
                <h2 class="h5 fw-bold mb-3">Delivery Details</h2>
                <div class="small">
                    <div class="mb-1"><strong>Name:</strong> {{ $order->delivery_name }}</div>
                    <div class="mb-1"><strong>Phone:</strong> {{ $order->delivery_phone }}</div>
                    <div class="mb-1"><strong>Address:</strong> {{ $order->delivery_address }}</div>
                    @if($order->notes)
                        <div class="mt-2 text-muted"><strong>Notes:</strong> {{ $order->notes }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
