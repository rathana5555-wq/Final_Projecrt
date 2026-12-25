@extends('layouts.dashboard')

@section('title', 'Add Category - FoodExpress')
@section('page-title', 'Add New Category')

@section('content')
<div class="fe-card p-4" style="max-width: 640px;">
    <form method="POST" action="{{ route('manage.categories.store') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Category Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                   class="form-control rounded-3 @error('name') is-invalid @enderror" placeholder="e.g. Fast Food">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="icon" class="form-label fw-semibold">Font Awesome Icon Class</label>
            <input id="icon" type="text" name="icon" value="{{ old('icon', 'fa-solid fa-utensils') }}"
                   class="form-control rounded-3 @error('icon') is-invalid @enderror" placeholder="fa-solid fa-burger">
            @error('icon')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold">Description</label>
            <textarea id="description" name="description" rows="3" class="form-control rounded-3">{{ old('description') }}</textarea>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', true))>
            <label class="form-check-label" for="is_active">Active (visible to customers)</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-orange px-4">Save Category</button>
            <a href="{{ route('manage.categories.index') }}" class="btn btn-light border">Cancel</a>
        </div>
    </form>
</div>
@endsection
