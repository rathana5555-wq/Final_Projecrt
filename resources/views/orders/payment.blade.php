@extends('layouts.app')

@section('title', 'QR Payment - ' . $order->order_number)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="fe-card p-4 p-md-5 text-center">
                <span class="bg-orange-soft text-orange rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="fa-solid fa-qrcode fs-2"></i>
                </span>
                <h1 class="h3 fw-bold mb-1">QR Payment</h1>
                <p class="text-muted small mb-4">Order <strong>{{ $order->order_number }}</strong></p>

                <div class="bg-orange-soft rounded-4 p-4 mb-4">
                    <div class="small text-muted mb-1">Amount Due</div>
                    <div class="display-6 fw-bold text-orange mb-3">${{ number_format((float) $order->total, 2) }}</div>
                    <div class="bg-white rounded-4 p-3 d-inline-block border shadow-sm mb-3">
                        <img src="{{ asset('images/qr-payment.jpg') }}" alt="Scan to Pay QR Code" class="img-fluid rounded-3" style="max-width: 240px; height: auto;">
                    </div>
                    <div class="small">
                        <div><strong>Account Name:</strong> {{ $qrAccountName }}</div>
                        <div><strong>Account Number:</strong> {{ $qrAccountNumber }}</div>
                    </div>
                </div>

                @if($order->payment?->status === 'paid')
                    <div class="alert alert-success rounded-3">
                        <i class="fa-solid fa-circle-check me-1"></i>
                        Payment confirmed (Ref: <strong>{{ $order->payment->transaction_reference }}</strong>).
                    </div>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-orange w-100">View Order Tracking</a>
                @else
                    <form method="POST" action="{{ route('orders.payment.confirm', $order) }}" class="text-start">
                        @csrf
                        <div class="mb-3">
                            <label for="transaction_reference" class="form-label fw-semibold">Transaction Reference / Receipt ID</label>
                            <input id="transaction_reference" type="text" name="transaction_reference" value="{{ old('transaction_reference') }}" required
                                   class="form-control form-control-lg rounded-3 @error('transaction_reference') is-invalid @enderror"
                                   placeholder="e.g. ABA-20261216-9988">
                            @error('transaction_reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-orange btn-lg w-100 mb-2">
                            <i class="fa-solid fa-check-circle me-1"></i> Confirm Payment
                        </button>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-light border w-100">Pay Later / View Order</a>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
