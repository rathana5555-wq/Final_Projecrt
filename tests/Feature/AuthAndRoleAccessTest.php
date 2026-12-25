<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('customer home page renders seeded restaurants, categories, and featured foods', function (): void {
    $this->seed(DatabaseSeeder::class);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Food')
        ->assertSee('Orange Flame Kitchen')
        ->assertSee('Classic Double Cheeseburger');
});

test('login and register screens render bootstrap blade views', function (): void {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Welcome Back');

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Create Account');
});

test('new registrations receive customer role and phone number', function (): void {
    $response = $this->post(route('register.store'), [
        'name' => 'Dara Customer',
        'email' => 'dara@example.com',
        'phone' => '012 999 888',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $user = User::query()->where('email', 'dara@example.com')->firstOrFail();
    expect($user->role)->toBe(User::ROLE_CUSTOMER)
        ->and($user->phone)->toBe('012 999 888')
        ->and($user->is_active)->toBeTrue();
});

test('inactive user cannot authenticate', function (): void {
    $user = User::factory()->create([
        'is_active' => false,
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();
});

test('role middleware enforces admin, staff, and customer access boundaries', function (): void {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $customer = User::factory()->create();

    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->get(route('staff.orders.index'))->assertRedirect(route('login'));

    $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($customer)->get(route('staff.orders.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('dashboard'))->assertRedirect(route('home'));

    $this->actingAs($staff)->get(route('staff.orders.index'))->assertOk();
    $this->actingAs($staff)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($staff)->get(route('dashboard'))->assertRedirect(route('staff.orders.index'));

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    $this->actingAs($admin)->get(route('staff.orders.index'))->assertOk();
    $this->actingAs($admin)->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
});
