<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use App\Models\Restaurant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display the searchable and filterable food menu.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $restaurantSlug = trim((string) $request->query('restaurant', ''));

        $foodsQuery = Food::query()
            ->with(['restaurant', 'category'])
            ->whereHas('restaurant', fn ($query) => $query->where('is_active', true))
            ->whereHas('category', fn ($query) => $query->where('is_active', true));

        if ($search !== '') {
            $foodsQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categorySlug !== '') {
            $foodsQuery->whereHas('category', fn ($query) => $query->where('slug', $categorySlug));
        }

        if ($restaurantSlug !== '') {
            $foodsQuery->whereHas('restaurant', fn ($query) => $query->where('slug', $restaurantSlug));
        }

        $foods = $foodsQuery
            ->orderByDesc('is_available')
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $restaurants = Restaurant::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('menu.index', compact(
            'foods',
            'categories',
            'restaurants',
            'search',
            'categorySlug',
            'restaurantSlug',
        ));
    }

    /**
     * Display a single food item with details and approved reviews.
     */
    public function show(Food $food): View
    {
        $food->load([
            'restaurant',
            'category',
            'reviews' => fn ($query) => $query->where('is_approved', true)->with('user')->latest(),
        ]);

        $relatedFoods = Food::query()
            ->with(['restaurant', 'category'])
            ->where('category_id', $food->category_id)
            ->where('id', '!=', $food->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        $averageRating = $food->reviews->avg('rating');

        return view('menu.show', compact('food', 'relatedFoods', 'averageRating'));
    }
}
