<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use App\Models\Restaurant;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Display the FoodExpress customer home page.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['foods' => fn ($query) => $query->where('is_available', true)])
            ->orderBy('name')
            ->get();

        $restaurants = Restaurant::query()
            ->where('is_active', true)
            ->withCount(['foods' => fn ($query) => $query->where('is_available', true)])
            ->orderBy('name')
            ->take(6)
            ->get();

        $featuredFoods = Food::query()
            ->with(['restaurant', 'category'])
            ->where('is_available', true)
            ->orderByDesc('is_featured')
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('categories', 'restaurants', 'featuredFoods'));
    }
}
