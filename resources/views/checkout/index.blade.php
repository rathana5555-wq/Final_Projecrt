@extends('layouts.app')

@section('title', 'Checkout - FoodExpress')

@section('content')
<div class="container">
    <h1 class="h3 fw-bold mb-4"><i class="fa-solid fa-bag-shopping text-orange me-2"></i>Checkout</h1>

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="fe-card p-4 mb-4">
                    <h2 class="h5 fw-bold mb-3">1. Delivery Address</h2>

                    @if($addresses->isNotEmpty())
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Choose Saved Address (Optional)</label>
                            @foreach($addresses as $address)
                                <div class="form-check border rounded-3 p-3 mb-2">
                                    <input class="form-check-input ms-0 me-2" type="radio" name="address_id" id="address-{{ $address->id }}" value="{{ $address->id }}"
                                           @checked((int) old('address_id', $addresses->first()?->id) === $address->id)>
                                    <label class="form-check-label d-block ps-4" for="address-{{ $address->id }}">
                                        <strong>{{ $address->label }}</strong> — {{ $address->recipient_name }} ({{ $address->phone }})
                                        <div class="small text-muted">{{ $address->formattedAddress() }}</div>
                                    </label>
                                </div>
                            @endforeach
                            <div class="form-check border rounded-3 p-3">
                                <input class="form-check-input ms-0 me-2" type="radio" name="address_id" id="address-new" value="" @checked(old('address_id') === '' && old('delivery_address'))>
                                <label class="form-check-label fw-semibold ps-4" for="address-new">Use a different delivery address</label>
                            </div>
                        </div>
                    @endif

                    <div id="new-address-fields" class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label for="delivery_name" class="form-label small fw-semibold">Recipient Name</label>
                            <input id="delivery_name" type="text" name="delivery_name" value="{{ old('delivery_name', $user->name) }}"
                                   class="form-control rounded-3 @error('delivery_name') is-invalid @enderror">
                            @error('delivery_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="delivery_phone" class="form-label small fw-semibold">Phone Number</label>
                            <input id="delivery_phone" type="text" name="delivery_phone" value="{{ old('delivery_phone', $user->phone) }}"
                                   class="form-control rounded-3 @error('delivery_phone') is-invalid @enderror" placeholder="012 345 678">
                            @error('delivery_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-8">
                            <label for="delivery_address" class="form-label small fw-semibold">Street / House Address</label>
                            <input id="delivery_address" type="text" name="delivery_address" value="{{ old('delivery_address') }}"
                                   class="form-control rounded-3 @error('delivery_address') is-invalid @enderror" placeholder="Street 271, House #12">
                            @error('delivery_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="city" class="form-label small fw-semibold">City</label>
                            <input id="city" type="text" name="city" value="{{ old('city', 'Phnom Penh') }}" class="form-control rounded-3">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="save_address" id="save_address" value="1" @checked(old('save_address'))>
                                <label class="form-check-label small" for="save_address">Save this address to my profile</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="fe-card p-4">
                    <h2 class="h5 fw-bold mb-3">2. Payment Method &amp; Notes</h2>
                    <div class="row g-3 mb-3">
                        @foreach($paymentMethods as $methodKey => $methodLabel)
                            <div class="col-md-6">
                                <label class="border rounded-3 p-3 d-flex align-items-center gap-2 w-100 cursor-pointer">
                                    <input class="form-check-input mt-0" type="radio" name="payment_method" value="{{ $methodKey }}"
                                           @checked(old('payment_method', \App\Models\Order::PAYMENT_COD) === $methodKey)>
                                    <span>
                                        <i class="fa-solid {{ $methodKey === 'qr_payment' ? 'fa-qrcode' : 'fa-money-bill-wave' }} text-orange me-1"></i>
                                        <strong>{{ $methodLabel }}</strong>
                                    </span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('payment_method')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <div>
                        <label for="notes" class="form-label small fw-semibold">Delivery Notes (Optional)</label>
                        <textarea id="notes" name="notes" rows="2" class="form-control rounded-3" placeholder="Any special instructions for the kitchen or rider...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="fe-card p-4">
                    <h2 class="h5 fw-bold mb-3">Order Summary</h2>
                    <ul class="list-group list-group-flush mb-3">
                        @foreach($items as $item)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">{{ $item->food->name }}</div>
                                    <div class="small text-muted">Qty: {{ $item->quantity }} &times; ${{ number_format((float) $item->food->price, 2) }}</div>
                                </div>
                                <span class="fw-semibold">${{ number_format((float) $item->food->price * $item->quantity, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Delivery Fee</span>
                        <span>${{ number_format($delivery_fee, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                        <span>Total</span>
                        <span class="text-orange">${{ number_format($total, 2) }}</span>
                    </div>

                    <button type="submit" class="btn btn-orange btn-lg w-100">
                        <i class="fa-solid fa-check-circle me-1"></i> Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
