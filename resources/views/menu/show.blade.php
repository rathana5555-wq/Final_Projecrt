@extends('layouts.app')

@section('title', $food->name . ' - FoodExpress')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-orange text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.index') }}" class="text-orange text-decoration-none">Menu</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $food->name }}</li>
        </ol>
    </nav>

    <div class="fe-card p-4 mb-5">
        <div class="row g-4 align-items-center">
            <div class="col-md-5">
                @if($food->image)
                    <img src="{{ asset('storage/'.$food->image) }}" alt="{{ $food->name }}" class="w-100 rounded-4 object-fit-cover" style="max-height: 360px;">
                @else
                    <div class="fe-food-placeholder rounded-4" style="height: 320px;">
                        <i class="{{ $food->category->icon ?? 'fa-solid fa-utensils' }} display-2"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-7">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-orange-soft text-orange px-3 py-2">{{ $food->category->name }}</span>
                    <span class="badge bg-light text-dark border px-3 py-2">
                        <i class="fa-solid fa-store text-orange me-1"></i>{{ $food->restaurant->name }}
                    </span>
                    @if($food->is_available)
                        <span class="badge bg-success-subtle text-success px-3 py-2">Available</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger px-3 py-2">Currently Unavailable</span>
                    @endif
                </div>

                <h1 class="h2 fw-bold mb-2">{{ $food->name }}</h1>

                @if($averageRating !== null)
                    <div class="small text-warning mb-3">
                        <i class="fa-solid fa-star"></i>
                        <strong class="text-dark">{{ number_format((float) $averageRating, 1) }}</strong>
                        <span class="text-muted">({{ $food->reviews->count() }} reviews)</span>
                    </div>
                @endif

                <p class="text-muted mb-4">{{ $food->description ?: 'Freshly prepared with quality ingredients.' }}</p>

                <div class="fs-2 fw-bold text-orange mb-4">${{ number_format((float) $food->price, 2) }}</div>

                @if($food->is_available)
                    <form method="POST" action="{{ route('cart.add') }}" class="js-add-to-cart-form row g-2 align-items-center">
                        @csrf
                        <input type="hidden" name="food_id" value="{{ $food->id }}">
                        <div class="col-auto">
                            <label for="quantity" class="visually-hidden">Quantity</label>
                            <input id="quantity" type="number" name="quantity" value="1" min="1" max="50" class="form-control form-control-lg rounded-3" style="width: 90px;">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-orange btn-lg px-4">
                                <i class="fa-solid fa-cart-plus me-2"></i>Add to Cart
                            </button>
                        </div>
                    </form>
                @endif

                <hr class="my-4">
                <div class="small text-muted">
                    <div><i class="fa-solid fa-location-dot text-orange me-2"></i>{{ $food->restaurant->address }}</div>
                    <div class="mt-1"><i class="fa-solid fa-clock text-orange me-2"></i>Estimated delivery: {{ $food->restaurant->estimated_delivery_time }} (Fee: ${{ number_format((float) $food->restaurant->delivery_fee, 2) }})</div>
                </div>
            </div>
        </div>
    </div>

    @if($relatedFoods->isNotEmpty())
        <section class="mb-4">
            <h2 class="h4 fw-bold mb-3">More From {{ $food->category->name }}</h2>
            <div class="row g-4">
                @foreach($relatedFoods as $related)
                    <div class="col-sm-6 col-lg-3">
                        <div class="fe-card fe-card-hover p-3 h-100 d-flex flex-column">
                            <h3 class="h6 fw-bold mb-1">
                                <a href="{{ route('menu.show', $related->slug) }}" class="text-dark text-decoration-none">{{ $related->name }}</a>
                            </h3>
                            <p class="small text-muted mb-3">{{ $related->restaurant->name }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold text-orange">${{ number_format((float) $related->price, 2) }}</span>
                                <a href="{{ route('menu.show', $related->slug) }}" class="btn btn-outline-orange btn-sm">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
