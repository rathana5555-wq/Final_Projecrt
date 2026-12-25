@extends('layouts.app')

@section('title', 'Shopping Cart - FoodExpress')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-cart-shopping text-orange me-2"></i>Your Shopping Cart</h1>
            <p class="text-muted small mb-0">Review your selected meals before checkout</p>
        </div>
        <a href="{{ route('menu.index') }}" class="btn btn-outline-orange btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Continue Browsing
        </a>
    </div>

    @if($items->isEmpty())
        <div class="fe-card p-5 text-center">
            <i class="fa-solid fa-basket-shopping display-4 text-orange mb-3"></i>
            <h2 class="h4 fw-bold mb-2">Your cart is empty</h2>
            <p class="text-muted mb-4">Browse our menu and add some delicious food to get started.</p>
            <a href="{{ route('menu.index') }}" class="btn btn-orange px-4">Explore Menu</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="fe-card p-3 p-md-4">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Dish</th>
                                    <th>Price</th>
                                    <th style="width: 170px;">Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $item->food->name }}</div>
                                            <div class="small text-muted">{{ $item->food->restaurant->name ?? '' }}</div>
                                        </td>
                                        <td>${{ number_format((float) $item->food->price, 2) }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99" class="form-control form-control-sm">
                                                <button type="submit" class="btn btn-sm btn-outline-orange" title="Update">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="fw-bold text-orange">${{ number_format((float) $item->food->price * $item->quantity, 2) }}</td>
                                        <td class="text-end">
                                            <form method="POST" action="{{ route('cart.remove', $item) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 text-end">
                        <form method="POST" action="{{ route('cart.clear') }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none">
                                <i class="fa-solid fa-broom me-1"></i> Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="fe-card p-4">
                    <h2 class="h5 fw-bold mb-3">Order Summary</h2>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Items ({{ $item_count }})</span>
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

                    @auth
                        <a href="{{ route('checkout.index') }}" class="btn btn-orange btn-lg w-100">
                            Proceed to Checkout <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-orange btn-lg w-100">
                            Login to Checkout <i class="fa-solid fa-right-to-bracket ms-1"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
