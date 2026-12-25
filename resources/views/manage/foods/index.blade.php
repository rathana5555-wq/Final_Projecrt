@extends('layouts.dashboard')

@section('title', 'Manage Foods - FoodExpress')
@section('page-title', 'Food Management')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <form method="GET" action="{{ route('manage.foods.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm rounded-3" placeholder="Search food..." style="width: 220px;">
        <select name="category_id" class="form-select form-select-sm rounded-3" style="width: 180px;">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-outline-orange">Filter</button>
    </form>

    <a href="{{ route('manage.foods.create') }}" class="btn btn-orange">
        <i class="fa-solid fa-plus me-1"></i> Add Food
    </a>
</div>

<div class="fe-card p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Food Name</th>
                    <th>Category</th>
                    <th>Restaurant</th>
                    <th>Price</th>
                    <th>Availability</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($foods as $food)
                    <tr>
                        <td>
                            @if($food->image)
                                <img src="{{ asset('storage/'.$food->image) }}" alt="{{ $food->name }}" class="rounded-3 object-fit-cover" style="width: 56px; height: 48px;">
                            @else
                                <span class="bg-orange-soft text-orange rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 56px; height: 48px;">
                                    <i class="{{ $food->category->icon ?? 'fa-solid fa-utensils' }}"></i>
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ $food->name }}</div>
                            @if($food->is_featured)
                                <span class="badge bg-orange-soft text-orange">Featured</span>
                            @endif
                        </td>
                        <td>{{ $food->category->name }}</td>
                        <td>{{ $food->restaurant->name }}</td>
                        <td class="fw-bold text-orange">${{ number_format((float) $food->price, 2) }}</td>
                        <td>
                            <form method="POST" action="{{ route('manage.foods.toggle', $food) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $food->is_available ? 'btn-success' : 'btn-secondary' }} rounded-pill px-3">
                                    {{ $food->is_available ? 'Available' : 'Unavailable' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('manage.foods.edit', $food) }}" class="btn btn-sm btn-outline-orange">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('manage.foods.destroy', $food) }}" class="d-inline" onsubmit="return confirm('Delete this food item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No food items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $foods->links() }}</div>
</div>
@endsection
