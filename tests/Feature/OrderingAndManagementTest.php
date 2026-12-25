<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('customers can browse, search, filter, and view food details', function (): void {
    $this->seed(DatabaseSeeder::class);

    $this->get(route('menu.index', ['q' => 'Cheeseburger']))
        ->assertOk()
        ->assertSee('Classic Double Cheeseburger')
        ->assertDontSee('Pepperoni Supreme Pizza');

    $this->get(route('menu.index', ['category' => 'pizza']))
        ->assertOk()
        ->assertSee('Pepperoni Supreme Pizza')
        ->assertDontSee('Classic Double Cheeseburger');

    $food = Food::query()->where('slug', 'classic-double-cheeseburger')->firstOrFail();

    $this->get(route('menu.show', $food->slug))
        ->assertOk()
        ->assertSee($food->name)
        ->assertSee('$6.50');
});

test('customers can add, update, and remove cart items and cannot modify another users cart', function (): void {
    $this->seed(DatabaseSeeder::class);

    $customer = User::query()->where('email', 'customer@foodexpress.test')->firstOrFail();
    $otherUser = User::factory()->create();
    $food = Food::query()->firstOrFail();
    $unavailable = Food::query()->create([
        'restaurant_id' => $food->restaurant_id,
        'category_id' => $food->category_id,
        'name' => 'Sold Out Dish',
        'slug' => 'sold-out-dish',
        'price' => 4.00,
        'is_available' => false,
    ]);

    $this->actingAs($customer)
        ->postJson(route('cart.add'), [
            'food_id' => $unavailable->id,
            'quantity' => 1,
        ])
        ->assertStatus(422);

    $this->actingAs($customer)
        ->postJson(route('cart.add'), [
            'food_id' => $food->id,
            'quantity' => 2,
        ])
        ->assertOk()
        ->assertJsonPath('item_count', 2);

    $cartItem = CartItem::query()->firstOrFail();

    $this->actingAs($otherUser)
        ->patch(route('cart.update', $cartItem), ['quantity' => 5])
        ->assertForbidden();

    $this->actingAs($customer)
        ->patch(route('cart.update', $cartItem), ['quantity' => 3])
        ->assertRedirect(route('cart.index'));

    expect($cartItem->fresh()?->quantity)->toBe(3);

    $this->actingAs($customer)
        ->delete(route('cart.remove', $cartItem))
        ->assertRedirect(route('cart.index'));

    expect(CartItem::query()->count())->toBe(0);
});

test('customer can checkout with cash on delivery and qr payment and view own order history', function (): void {
    $this->seed(DatabaseSeeder::class);

    $customer = User::query()->where('email', 'customer@foodexpress.test')->firstOrFail();
    $otherCustomer = User::factory()->create();
    $food = Food::query()->where('slug', 'classic-double-cheeseburger')->firstOrFail();

    // Cash on Delivery Checkout
    $this->actingAs($customer)->post(route('cart.add'), [
        'food_id' => $food->id,
        'quantity' => 2,
    ]);

    $codResponse = $this->actingAs($customer)->post(route('checkout.store'), [
        'delivery_name' => 'Sokha Customer',
        'delivery_phone' => '012 345 678',
        'delivery_address' => 'Street 271, House 99',
        'city' => 'Phnom Penh',
        'payment_method' => Order::PAYMENT_COD,
    ]);

    $codOrder = Order::query()->latest('id')->firstOrFail();
    $codResponse->assertRedirect(route('orders.show', $codOrder));

    $expectedSubtotal = round((float) $food->price * 2, 2);
    $expectedFee = (float) $food->restaurant->delivery_fee;

    expect((float) $codOrder->subtotal)->toBe($expectedSubtotal)
        ->and((float) $codOrder->delivery_fee)->toBe($expectedFee)
        ->and((float) $codOrder->total)->toBe(round($expectedSubtotal + $expectedFee, 2))
        ->and($codOrder->payment?->status)->toBe(Payment::STATUS_PENDING)
        ->and(Cart::query()->where('user_id', $customer->id)->first()?->items()->count())->toBe(0);

    // Other customer cannot view order
    $this->actingAs($otherCustomer)->get(route('orders.show', $codOrder))->assertForbidden();

    // QR Payment Checkout
    $this->actingAs($customer)->post(route('cart.add'), [
        'food_id' => $food->id,
        'quantity' => 1,
    ]);

    $qrResponse = $this->actingAs($customer)->post(route('checkout.store'), [
        'delivery_name' => 'Sokha Customer',
        'delivery_phone' => '012 345 678',
        'delivery_address' => 'Street 271, House 99',
        'payment_method' => Order::PAYMENT_QR,
    ]);

    $qrOrder = Order::query()->latest('id')->firstOrFail();
    $qrResponse->assertRedirect(route('orders.payment', $qrOrder));

    $this->actingAs($customer)
        ->get(route('orders.payment', $qrOrder))
        ->assertOk()
        ->assertSee('images/qr-payment.jpg');

    $this->actingAs($customer)->post(route('orders.payment.confirm', $qrOrder), [
        'transaction_reference' => 'ABA-20261216-7777',
    ])->assertRedirect(route('orders.show', $qrOrder));

    expect($qrOrder->fresh()?->status)->toBe(Order::STATUS_CONFIRMED)
        ->and($qrOrder->payment?->fresh()?->status)->toBe(Payment::STATUS_PAID);

    $this->actingAs($customer)
        ->get(route('orders.index'))
        ->assertOk()
        ->assertSee($codOrder->order_number)
        ->assertSee($qrOrder->order_number);
});

test('admin and staff can manage categories, foods with image upload, and order statuses while customers are blocked', function (): void {
    $this->seed(DatabaseSeeder::class);
    Storage::fake('public');

    $admin = User::query()->where('email', 'admin@foodexpress.test')->firstOrFail();
    $staff = User::query()->where('email', 'staff@foodexpress.test')->firstOrFail();
    $customer = User::query()->where('email', 'customer@foodexpress.test')->firstOrFail();
    $restaurant = Restaurant::query()->firstOrFail();

    // Customer blocked from management routes
    $this->actingAs($customer)->get(route('manage.foods.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('manage.categories.index'))->assertForbidden();

    // Staff can create category and food with image upload
    $this->actingAs($staff)->post(route('manage.categories.store'), [
        'name' => 'Seafood Specials',
        'icon' => 'fa-solid fa-fish',
        'is_active' => '1',
    ])->assertRedirect(route('manage.categories.index'));

    $category = Category::query()->where('name', 'Seafood Specials')->firstOrFail();

    $image = UploadedFile::fake()->image('salmon.jpg', 400, 300);

    $this->actingAs($staff)->post(route('manage.foods.store'), [
        'restaurant_id' => $restaurant->id,
        'category_id' => $category->id,
        'name' => 'Grilled Salmon Bowl',
        'price' => '12.50',
        'description' => 'Fresh grilled salmon over rice.',
        'image' => $image,
        'is_available' => '1',
    ])->assertRedirect(route('manage.foods.index'));

    $food = Food::query()->where('name', 'Grilled Salmon Bowl')->firstOrFail();
    expect($food->image)->not->toBeNull();
    Storage::disk('public')->assertExists((string) $food->image);

    // Admin can edit food & toggle availability
    $this->actingAs($admin)->put(route('manage.foods.update', $food), [
        'restaurant_id' => $restaurant->id,
        'category_id' => $category->id,
        'name' => 'Grilled Salmon Bowl Deluxe',
        'price' => '14.00',
        'description' => 'Updated description.',
        'is_available' => '1',
    ])->assertRedirect(route('manage.foods.index'));

    expect((float) $food->fresh()?->price)->toBe(14.00);

    // Category cannot be deleted while food exists
    $this->actingAs($admin)->delete(route('manage.categories.destroy', $category))
        ->assertSessionHas('error');

    // Delete food removes stored image, then category can be deleted
    $storedPath = (string) $food->image;
    $this->actingAs($staff)->delete(route('manage.foods.destroy', $food))
        ->assertRedirect(route('manage.foods.index'));

    Storage::disk('public')->assertMissing($storedPath);

    $this->actingAs($admin)->delete(route('manage.categories.destroy', $category))
        ->assertRedirect(route('manage.categories.index'));

    // Staff & Admin can change order status and mark COD paid when completed
    $sampleFood = Food::query()->firstOrFail();
    $order = Order::query()->create([
        'order_number' => 'ORD-20261216-TEST01',
        'user_id' => $customer->id,
        'restaurant_id' => $sampleFood->restaurant_id,
        'delivery_name' => $customer->name,
        'delivery_phone' => '012 345 678',
        'delivery_address' => 'Phnom Penh',
        'subtotal' => 6.50,
        'delivery_fee' => 1.50,
        'total' => 8.00,
        'status' => Order::STATUS_PENDING,
        'payment_method' => Order::PAYMENT_COD,
    ]);

    $payment = Payment::query()->create([
        'order_id' => $order->id,
        'user_id' => $customer->id,
        'payment_method' => Order::PAYMENT_COD,
        'amount' => 8.00,
        'status' => Payment::STATUS_PENDING,
    ]);

    $this->actingAs($customer)
        ->patch(route('staff.orders.status', $order), ['status' => Order::STATUS_PREPARING])
        ->assertForbidden();

    $this->actingAs($staff)
        ->patch(route('staff.orders.status', $order), ['status' => Order::STATUS_COMPLETED])
        ->assertRedirect();

    expect($order->fresh()?->status)->toBe(Order::STATUS_COMPLETED)
        ->and($payment->fresh()?->status)->toBe(Payment::STATUS_PAID);
});
