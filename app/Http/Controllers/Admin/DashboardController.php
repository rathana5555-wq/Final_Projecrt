<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin Dashboard overview.
     */
    public function index(): View
    {
        $stats = [
            'users' => User::query()->count(),
            'restaurants' => Restaurant::query()->count(),
            'categories' => Category::query()->count(),
            'foods' => Food::query()->count(),
            'orders' => Order::query()->count(),
            'pending_orders' => Order::query()->where('status', Order::STATUS_PENDING)->count(),
            'revenue' => (float) Order::query()->where('status', Order::STATUS_COMPLETED)->sum('total'),
        ];

        $recentOrders = Order::query()
            ->with(['user', 'restaurant'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
