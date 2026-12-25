<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Manage\CategoryController as ManageCategoryController;
use App\Http\Controllers\Manage\FoodController as ManageFoodController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Staff\OrderController as StaffOrderController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/foods/{food:slug}', [MenuController::class, 'show'])->name('menu.show');

Route::prefix('cart')->name('cart.')->group(function (): void {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/items/{cartItem}', [CartController::class, 'update'])->name('update');
    Route::delete('/items/{cartItem}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
});

Route::middleware(['auth'])->group(function (): void {
    Route::get('/dashboard', function (Request $request): RedirectResponse {
        $user = $request->user();

        if ($user !== null && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user !== null && $user->isStaff()) {
            return redirect()->route('staff.orders.index');
        }

        return redirect()->route('home');
    })->name('dashboard');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::prefix('orders')->name('orders.')->group(function (): void {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::get('/{order}/payment', [OrderController::class, 'payment'])->name('payment');
        Route::post('/{order}/payment', [OrderController::class, 'confirmPayment'])->name('payment.confirm');
    });
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    });

Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'role:staff,admin'])
    ->group(function (): void {
        Route::get('/orders', [StaffOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [StaffOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [StaffOrderController::class, 'updateStatus'])->name('orders.status');
    });

Route::prefix('manage')
    ->name('manage.')
    ->middleware(['auth', 'role:staff,admin'])
    ->group(function (): void {
        Route::resource('categories', ManageCategoryController::class)->except(['show']);
        Route::resource('foods', ManageFoodController::class)->except(['show']);
        Route::patch('foods/{food}/toggle', [ManageFoodController::class, 'toggleAvailability'])->name('foods.toggle');
    });

require __DIR__.'/settings.php';
