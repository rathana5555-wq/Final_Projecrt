@extends('layouts.dashboard')

@section('title', 'Manage Categories - FoodExpress')
@section('page-title', 'Category Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">Add, edit, or delete food categories</p>
    <a href="{{ route('manage.categories.create') }}" class="btn btn-orange">
        <i class="fa-solid fa-plus me-1"></i> Add Category
    </a>
</div>

<div class="fe-card p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Icon</th>
                    <th>Name</th>
                    <th>Foods Count</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>
                            <span class="bg-orange-soft text-orange rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="{{ $category->icon }}"></i>
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $category->name }}</div>
                            <div class="small text-muted">{{ $category->slug }}</div>
                        </td>
                        <td>{{ $category->foods_count }}</td>
                        <td>
                            @if($category->is_active)
                                <span class="badge bg-success-subtle text-success">Active</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('manage.categories.edit', $category) }}" class="btn btn-sm btn-outline-orange">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('manage.categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Delete this category?')">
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
                        <td colspan="5" class="text-center text-muted py-4">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $categories->links() }}</div>
</div>
@endsection
