@extends('layouts.app')

@section('title', 'FoodExpress - Order Fresh Food Online')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <section class="fe-hero p-4 p-md-5 mb-5 shadow-sm">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="badge bg-white text-orange rounded-pill px-3 py-2 mb-3 fw-semibold">
                    <i class="fa-solid fa-bolt me-1"></i> Fast Food Delivery
                </span>
                <h1 class="display-5 fw-bold mb-3">Delicious Meals From Top Local Restaurants</h1>
                <p class="lead opacity-90 mb-4">
                    Browse freshly prepared burgers, pizzas, Asian dishes, and drinks delivered straight to your door.
                </p>
                <form action="{{ route('menu.index') }}" method="GET" class="bg-white p-2 rounded-4 shadow-sm d-flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-0 shadow-none" placeholder="Search for burgers, pizza, noodles...">
                    <button type="submit" class="btn btn-orange px-4">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                    </button>
                </form>
            </div>
            <div class="col-lg-5 text-center">
                <div class="bg-white bg-opacity-10 rounded-4 p-4">
                    <i class="fa-solid fa-motorcycle display-1 mb-3"></i>
                    <div class="fw-bold fs-4">20–35 Min Delivery</div>
                    <div class="small opacity-90">Cash on Delivery &amp; QR Payment Supported</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Food Categories -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0"><i class="fa-solid fa-layer-group text-orange me-2"></i>Food Categories</h2>
            <a href="{{ route('menu.index') }}" class="btn btn-sm btn-outline-orange">View Full Menu</a>
        </div>
        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('menu.index', ['category' => $category->slug]) }}" class="fe-category-pill h-100">
                        <div class="fe-category-icon">
                            <i class="{{ $category->icon }}"></i>
                        </div>
                        <div class="fw-semibold">{{ $category->name }}</div>
                        <div class="small text-muted">{{ $category->foods_count }} items</div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Featured Foods -->
    <section id="menu" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0"><i class="fa-solid fa-fire text-orange me-2"></i>Popular Dishes</h2>
            <a href="{{ route('menu.index') }}" class="text-orange fw-semibold text-decoration-none small">See All <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            @foreach($featuredFoods as $food)
                <div class="col-sm-6 col-lg-3">
                    <div class="fe-card fe-card-hover h-100 d-flex flex-column">
                        <a href="{{ route('menu.show', $food->slug) }}" class="text-decoration-none">
                            @if($food->image)
                                <img src="{{ asset('storage/'.$food->image) }}" alt="{{ $food->name }}" class="fe-food-img">
                            @else
                                <div class="fe-food-placeholder">
                                    <i class="{{ $food->category->icon ?? 'fa-solid fa-utensils' }}"></i>
                                </div>
                            @endif
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                <span class="badge bg-orange-soft text-orange">{{ $food->category->name }}</span>
                                <span class="small text-muted text-truncate">{{ $food->restaurant->name }}</span>
                            </div>
                            <h3 class="h6 fw-bold mb-1">
                                <a href="{{ route('menu.show', $food->slug) }}" class="text-dark text-decoration-none">{{ $food->name }}</a>
                            </h3>
                            <p class="small text-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($food->description, 75) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto gap-2">
                                <span class="fw-bold fs-5 text-orange">${{ number_format((float) $food->price, 2) }}</span>
                                <form method="POST" action="{{ route('cart.add') }}" class="js-add-to-cart-form">
                                    @csrf
                                    <input type="hidden" name="food_id" value="{{ $food->id }}">
                                    <button type="submit" class="btn btn-orange btn-sm px-3">
                                        <i class="fa-solid fa-cart-plus me-1"></i> Add
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Restaurants -->
    <section id="restaurants" class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0"><i class="fa-solid fa-store text-orange me-2"></i>Partner Restaurants</h2>
        </div>
        <div class="row g-4">
            @foreach($restaurants as $restaurant)
                <div class="col-md-4">
                    <a href="{{ route('menu.index', ['restaurant' => $restaurant->slug]) }}" class="text-decoration-none text-dark d-block h-100">
                        <div class="fe-card fe-card-hover p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h3 class="h5 fw-bold mb-0">{{ $restaurant->name }}</h3>
                                <span class="badge bg-orange-soft text-orange">{{ $restaurant->estimated_delivery_time }}</span>
                            </div>
                            <p class="small text-muted mb-3">{{ $restaurant->description }}</p>
                            <div class="small text-muted">
                                <div><i class="fa-solid fa-location-dot text-orange me-2"></i>{{ $restaurant->address }}</div>
                                <div class="mt-1"><i class="fa-solid fa-truck text-orange me-2"></i>Delivery Fee: ${{ number_format((float) $restaurant->delivery_fee, 2) }} ({{ $restaurant->foods_count }} foods)</div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
