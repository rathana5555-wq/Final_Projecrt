<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    /**
     * Seed default Admin, Staff, and Customer accounts.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@foodexpress.test'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'phone' => '012 000 001',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'staff@foodexpress.test'],
            [
                'name' => 'Kitchen Staff',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STAFF,
                'phone' => '012 000 002',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $customer = User::query()->updateOrCreate(
            ['email' => 'customer@foodexpress.test'],
            [
                'name' => 'Sokha Customer',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '012 345 678',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        Address::query()->firstOrCreate(
            [
                'user_id' => $customer->id,
                'label' => 'Home',
            ],
            [
                'recipient_name' => $customer->name,
                'phone' => '012 345 678',
                'address_line' => 'Street 271, Toul Kork',
                'city' => 'Phnom Penh',
                'notes' => 'Near the main gate',
                'is_default' => true,
            ],
        );
    }
}
