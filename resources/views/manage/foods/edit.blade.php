@extends('layouts.dashboard')

@section('title', 'Edit Food - FoodExpress')
@section('page-title', 'Edit Food Item')

@section('content')
<div class="fe-card p-4" style="max-width: 760px;">
    <form method="POST" action="{{ route('manage.foods.update', $food) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label for="restaurant_id" class="form-label fw-semibold">Restaurant</label>
                <select id="restaurant_id" name="restaurant_id" required class="form-select rounded-3 @error('restaurant_id') is-invalid @enderror">
                    @foreach($restaurants as $restaurant)
                        <option value="{{ $restaurant->id }}" @selected((int) old('restaurant_id', $food->restaurant_id) === $restaurant->id)>
                            {{ $restaurant->name }}
                        </option>
                    @endforeach
                </select>
                @error('restaurant_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="category_id" class="form-label fw-semibold">Category</label>
                <select id="category_id" name="category_id" required class="form-select rounded-3 @error('category_id') is-invalid @enderror">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $food->category_id) === $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label for="name" class="form-label fw-semibold">Food Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $food->name) }}" required
                       class="form-control rounded-3 @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="price" class="form-label fw-semibold">Price ($)</label>
                <input id="price" type="number" step="0.01" min="0.01" name="price" value="{{ old('price', $food->price) }}" required
                       class="form-control rounded-3 @error('price') is-invalid @enderror">
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea id="description" name="description" rows="3" class="form-control rounded-3 @error('description') is-invalid @enderror">{{ old('description', $food->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="image" class="form-label fw-semibold">Replace Image (Optional)</label>
                @if($food->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$food->image) }}" alt="{{ $food->name }}" class="rounded-3 object-fit-cover" style="height: 88px;">
                    </div>
                @endif
                <input id="image" type="file" name="image" accept="image/*" class="form-control rounded-3 @error('image') is-invalid @enderror">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_available" id="is_available" value="1" @checked(old('is_available', $food->is_available))>
                    <label class="form-check-label" for="is_available">Available for ordering</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" @checked(old('is_featured', $food->is_featured))>
                    <label class="form-check-label" for="is_featured">Show as Featured on Home Page</label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-orange px-4">Update Food Item</button>
            <a href="{{ route('manage.foods.index') }}" class="btn btn-light border">Cancel</a>
        </div>
    </form>
</div>
@endsection
