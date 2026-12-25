<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Food;
use App\Models\Restaurant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FoodController extends Controller
{
    /**
     * List all foods for Admin & Staff management.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');

        $foods = Food::query()
            ->with(['restaurant', 'category'])
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when($categoryId !== null && $categoryId !== '', fn ($query) => $query->where('category_id', (int) $categoryId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('manage.foods.index', compact('foods', 'categories', 'search', 'categoryId'));
    }

    /**
     * Show form to create a new food item.
     */
    public function create(): View
    {
        $restaurants = Restaurant::query()->where('is_active', true)->orderBy('name')->get();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        return view('manage.foods.create', compact('restaurants', 'categories'));
    }

    /**
     * Store a new food item with optional image upload.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'restaurant_id' => ['required', 'integer', 'exists:restaurants,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')?->store('foods', 'public');
        }

        Food::query()->create([
            'restaurant_id' => (int) $validated['restaurant_id'],
            'category_id' => (int) $validated['category_id'],
            'name' => trim((string) $validated['name']),
            'slug' => $this->uniqueSlug((string) $validated['name']),
            'price' => round((float) $validated['price'], 2),
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'is_available' => $request->boolean('is_available', true),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()
            ->route('manage.foods.index')
            ->with('success', 'Food item added successfully.');
    }

    /**
     * Show form to edit an existing food item.
     */
    public function edit(Food $food): View
    {
        $restaurants = Restaurant::query()->orderBy('name')->get();
        $categories = Category::query()->orderBy('name')->get();

        return view('manage.foods.edit', compact('food', 'restaurants', 'categories'));
    }

    /**
     * Update an existing food item and replace image if uploaded.
     */
    public function update(Request $request, Food $food): RedirectResponse
    {
        $validated = $request->validate([
            'restaurant_id' => ['required', 'integer', 'exists:restaurants,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $imagePath = $food->image;
        if ($request->hasFile('image')) {
            if ($food->image !== null && $food->image !== '') {
                Storage::disk('public')->delete($food->image);
            }
            $imagePath = $request->file('image')?->store('foods', 'public');
        }

        $food->update([
            'restaurant_id' => (int) $validated['restaurant_id'],
            'category_id' => (int) $validated['category_id'],
            'name' => trim((string) $validated['name']),
            'slug' => $this->uniqueSlug((string) $validated['name'], $food->id),
            'price' => round((float) $validated['price'], 2),
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'is_available' => $request->boolean('is_available'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()
            ->route('manage.foods.index')
            ->with('success', 'Food item updated successfully.');
    }

    /**
     * Toggle food availability quickly.
     */
    public function toggleAvailability(Food $food): RedirectResponse
    {
        $food->update([
            'is_available' => ! $food->is_available,
        ]);

        return back()->with('success', "{$food->name} availability updated.");
    }

    /**
     * Delete a food item and its uploaded image.
     */
    public function destroy(Food $food): RedirectResponse
    {
        if ($food->image !== null && $food->image !== '') {
            Storage::disk('public')->delete($food->image);
        }

        $food->delete();

        return redirect()
            ->route('manage.foods.index')
            ->with('success', 'Food item deleted successfully.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base !== '' ? $base : 'food';
        $counter = 1;

        while (
            Food::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = ($base !== '' ? $base : 'food').'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
