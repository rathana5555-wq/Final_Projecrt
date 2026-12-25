@extends('layouts.app')

@section('title', 'Food Menu - FoodExpress')

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Explore Food Menu</h1>
            <p class="text-muted small mb-0">Search and filter dishes across our partner restaurants</p>
        </div>
        <a href="{{ route('cart.index') }}" class="btn btn-outline-orange">
            <i class="fa-solid fa-cart-shopping me-1"></i> View Cart
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div class="fe-card p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('menu.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label small fw-semibold">Search Dish</label>
                <input id="q" type="text" name="q" value="{{ $search }}" class="form-control rounded-3" placeholder="e.g. Burger, Pizza, Lok Lak...">
            </div>
            <div class="col-md-3">
                <label for="category" class="form-label small fw-semibold">Category</label>
                <select id="category" name="category" class="form-select rounded-3">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="restaurant" class="form-label small fw-semibold">Restaurant</label>
                <select id="restaurant" name="restaurant" class="form-select rounded-3">
                    <option value="">All Restaurants</option>
                    @foreach($restaurants as $restaurant)
                        <option value="{{ $restaurant->slug }}" @selected($restaurantSlug === $restaurant->slug)>
                            {{ $restaurant->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-orange w-100">Filter</button>
                @if($search !== '' || $categorySlug !== '' || $restaurantSlug !== '')
                    <a href="{{ route('menu.index') }}" class="btn btn-light border" title="Reset filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Food Grid -->
    <div class="row g-4">
        @forelse($foods as $food)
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
                        <h2 class="h6 fw-bold mb-1">
                            <a href="{{ route('menu.show', $food->slug) }}" class="text-dark text-decoration-none">{{ $food->name }}</a>
                        </h2>
                        <p class="small text-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($food->description, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto gap-2">
                            <span class="fw-bold fs-5 text-orange">${{ number_format((float) $food->price, 2) }}</span>
                            @if($food->is_available)
                                <form method="POST" action="{{ route('cart.add') }}" class="js-add-to-cart-form">
                                    @csrf
                                    <input type="hidden" name="food_id" value="{{ $food->id }}">
                                    <button type="submit" class="btn btn-orange btn-sm px-3">
                                        <i class="fa-solid fa-cart-plus me-1"></i> Add
                                    </button>
                                </form>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Unavailable</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="fe-card p-5 text-center">
                    <i class="fa-solid fa-utensils fs-1 text-orange mb-3"></i>
                    <h3 class="h5 fw-bold">No matching dishes found</h3>
                    <p class="text-muted small mb-3">Try adjusting your search keywords or filters.</p>
                    <a href="{{ route('menu.index') }}" class="btn btn-orange btn-sm px-4">Reset Filters</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $foods->links() }}
    </div>
</div>
@endsection
