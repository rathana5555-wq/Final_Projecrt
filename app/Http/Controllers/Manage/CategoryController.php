<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * List all food categories for Admin & Staff.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('foods')
            ->latest()
            ->paginate(12);

        return view('manage.categories.index', compact('categories'));
    }

    /**
     * Show form to create a new category.
     */
    public function create(): View
    {
        return view('manage.categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Category::query()->create([
            'name' => trim((string) $validated['name']),
            'slug' => $this->uniqueSlug((string) $validated['name']),
            'icon' => ! empty($validated['icon']) ? trim((string) $validated['icon']) : 'fa-solid fa-utensils',
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('manage.categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show form to edit an existing category.
     */
    public function edit(Category $category): View
    {
        return view('manage.categories.edit', compact('category'));
    }

    /**
     * Update an existing category.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name' => trim((string) $validated['name']),
            'slug' => $this->uniqueSlug((string) $validated['name'], $category->id),
            'icon' => ! empty($validated['icon']) ? trim((string) $validated['icon']) : 'fa-solid fa-utensils',
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('manage.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Delete a category if it has no foods assigned.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->foods()->exists()) {
            return back()->with('error', 'Cannot delete this category because it still has food items assigned.');
        }

        $category->delete();

        return redirect()
            ->route('manage.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base !== '' ? $base : 'category';
        $counter = 1;

        while (
            Category::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = ($base !== '' ? $base : 'category').'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
