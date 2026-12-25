<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('database seeder populates roles, restaurants, categories, foods, and settings idempotently', function (): void {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'admin@foodexpress.test')->firstOrFail();
    $staff = User::query()->where('email', 'staff@foodexpress.test')->firstOrFail();
    $customer = User::query()->where('email', 'customer@foodexpress.test')->firstOrFail();

    expect($admin->isAdmin())->toBeTrue()
        ->and($staff->isStaff())->toBeTrue()
        ->and($customer->isCustomer())->toBeTrue()
        ->and(Restaurant::query()->count())->toBe(3)
        ->and(Category::query()->count())->toBe(5)
        ->and(Food::query()->count())->toBe(8)
        ->and($customer->addresses()->count())->toBe(1)
        ->and(Setting::getValue('site_name'))->toBe('FoodExpress');
});

test('eloquent relationships connect users, restaurants, categories, foods, carts, orders, payments, and reviews', function (): void {
    $this->seed(DatabaseSeeder::class);

    $customer = User::query()->where('email', 'customer@foodexpress.test')->firstOrFail();
    $food = Food::query()->with(['restaurant', 'category'])->firstOrFail();
    $address = $customer->addresses()->firstOrFail();

    $cart = Cart::query()->create([
        'user_id' => $customer->id,
    ]);

    $cartItem = CartItem::query()->create([
        'cart_id' => $cart->id,
        'food_id' => $food->id,
        'quantity' => 2,
    ]);

    $subtotal = (float) $food->price * $cartItem->quantity;
    $deliveryFee = (float) $food->restaurant->delivery_fee;

    $order = Order::query()->create([
        'order_number' => 'ORD-20261216-0001',
        'user_id' => $customer->id,
        'restaurant_id' => $food->restaurant_id,
        'address_id' => $address->id,
        'delivery_name' => $address->recipient_name,
        'delivery_phone' => $address->phone,
        'delivery_address' => $address->formattedAddress(),
        'subtotal' => $subtotal,
        'delivery_fee' => $deliveryFee,
        'total' => $subtotal + $deliveryFee,
        'status' => Order::STATUS_PENDING,
        'payment_method' => Order::PAYMENT_COD,
    ]);

    $orderItem = OrderItem::query()->create([
        'order_id' => $order->id,
        'food_id' => $food->id,
        'food_name' => $food->name,
        'quantity' => 2,
        'price' => $food->price,
        'subtotal' => $subtotal,
    ]);

    $payment = Payment::query()->create([
        'order_id' => $order->id,
        'user_id' => $customer->id,
        'payment_method' => Order::PAYMENT_COD,
        'amount' => $order->total,
        'status' => Payment::STATUS_PENDING,
    ]);

    $review = Review::query()->create([
        'user_id' => $customer->id,
        'food_id' => $food->id,
        'restaurant_id' => $food->restaurant_id,
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Hot and delicious!',
        'is_approved' => true,
    ]);

    expect($cart->items)->toHaveCount(1)
        ->and($cart->items->first()?->food->is($food))->toBeTrue()
        ->and($order->user->is($customer))->toBeTrue()
        ->and($order->restaurant->is($food->restaurant))->toBeTrue()
        ->and($order->address->is($address))->toBeTrue()
        ->and($order->items->first()?->is($orderItem))->toBeTrue()
        ->and($order->payment->is($payment))->toBeTrue()
        ->and($order->statusLabel())->toBe('Pending')
        ->and($food->reviews->first()?->is($review))->toBeTrue();
});
