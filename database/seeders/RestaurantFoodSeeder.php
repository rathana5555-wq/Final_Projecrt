<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Food;
use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class RestaurantFoodSeeder extends Seeder
{
    /**
     * Seed sample restaurants, food categories, and food items.
     */
    public function run(): void
    {
        $restaurantsData = [
            [
                'name' => 'Orange Flame Kitchen',
                'slug' => 'orange-flame-kitchen',
                'description' => 'Wood-fired burgers, crispy fries, and fresh grilled platters delivered hot.',
                'phone' => '023 880 111',
                'email' => 'contact@orangeflame.test',
                'address' => '123 Monivong Blvd, Phnom Penh',
                'opening_hours' => '09:00 AM - 10:30 PM',
                'delivery_fee' => 1.50,
                'estimated_delivery_time' => '20-30 mins',
                'is_active' => true,
            ],
            [
                'name' => 'Mekong Spice House',
                'slug' => 'mekong-spice-house',
                'description' => 'Authentic Southeast Asian rice bowls, noodles, and refreshing beverages.',
                'phone' => '023 880 222',
                'email' => 'hello@mekongspice.test',
                'address' => '45 Norodom Blvd, Phnom Penh',
                'opening_hours' => '08:00 AM - 09:30 PM',
                'delivery_fee' => 2.00,
                'estimated_delivery_time' => '25-40 mins',
                'is_active' => true,
            ],
            [
                'name' => 'Napoli Crust Pizzeria',
                'slug' => 'napoli-crust-pizzeria',
                'description' => 'Hand-stretched stone-baked pizzas and creamy Italian pasta.',
                'phone' => '023 880 333',
                'email' => 'orders@napolicrust.test',
                'address' => '88 Mao Tse Toung Blvd, Phnom Penh',
                'opening_hours' => '10:00 AM - 11:00 PM',
                'delivery_fee' => 2.00,
                'estimated_delivery_time' => '30-40 mins',
                'is_active' => true,
            ],
        ];

        /** @var array<string, Restaurant> $restaurants */
        $restaurants = [];
        foreach ($restaurantsData as $data) {
            $restaurants[$data['slug']] = Restaurant::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data,
            );
        }

        $categoriesData = [
            [
                'name' => 'Burgers',
                'slug' => 'burgers',
                'icon' => 'fa-solid fa-burger',
                'description' => 'Juicy grilled beef and crispy chicken burgers.',
            ],
            [
                'name' => 'Pizza',
                'slug' => 'pizza',
                'icon' => 'fa-solid fa-pizza-slice',
                'description' => 'Freshly baked pizzas with rich mozzarella and toppings.',
            ],
            [
                'name' => 'Rice & Noodles',
                'slug' => 'rice-and-noodles',
                'icon' => 'fa-solid fa-bowl-rice',
                'description' => 'Hearty Asian rice dishes and wok-fried noodles.',
            ],
            [
                'name' => 'Drinks',
                'slug' => 'drinks',
                'icon' => 'fa-solid fa-mug-hot',
                'description' => 'Iced teas, fresh juices, and specialty coffees.',
            ],
            [
                'name' => 'Desserts',
                'slug' => 'desserts',
                'icon' => 'fa-solid fa-ice-cream',
                'description' => 'Sweet cakes, pastries, and cold desserts.',
            ],
        ];

        /** @var array<string, Category> $categories */
        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[$data['slug']] = Category::query()->updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true]),
            );
        }

        $foodsData = [
            [
                'restaurant' => 'orange-flame-kitchen',
                'category' => 'burgers',
                'name' => 'Classic Double Cheeseburger',
                'slug' => 'classic-double-cheeseburger',
                'description' => 'Two grilled beef patties, melted cheddar, pickles, and signature orange sauce.',
                'price' => 6.50,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'restaurant' => 'orange-flame-kitchen',
                'category' => 'burgers',
                'name' => 'Crispy Spicy Chicken Burger',
                'slug' => 'crispy-spicy-chicken-burger',
                'description' => 'Golden fried chicken fillet with coleslaw and spicy mayo in a brioche bun.',
                'price' => 5.75,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'restaurant' => 'napoli-crust-pizzeria',
                'category' => 'pizza',
                'name' => 'Pepperoni Supreme Pizza',
                'slug' => 'pepperoni-supreme-pizza',
                'description' => '12-inch thin crust pizza topped with pepperoni, tomato sauce, and mozzarella.',
                'price' => 11.90,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'restaurant' => 'napoli-crust-pizzeria',
                'category' => 'pizza',
                'name' => 'Margherita Basil Pizza',
                'slug' => 'margherita-basil-pizza',
                'description' => 'Classic Italian mozzarella, San Marzano tomato sauce, and fresh sweet basil.',
                'price' => 9.50,
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'restaurant' => 'mekong-spice-house',
                'category' => 'rice-and-noodles',
                'name' => 'Beef Lok Lak Rice',
                'slug' => 'beef-lok-lak-rice',
                'description' => 'Tender stir-fried marinated beef served with steamed jasmine rice and lime-pepper dip.',
                'price' => 5.50,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'restaurant' => 'mekong-spice-house',
                'category' => 'rice-and-noodles',
                'name' => 'Seafood Pad Thai',
                'slug' => 'seafood-pad-thai',
                'description' => 'Wok-tossed rice noodles with shrimp, calamari, egg, bean sprouts, and peanuts.',
                'price' => 6.25,
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'restaurant' => 'mekong-spice-house',
                'category' => 'drinks',
                'name' => 'Iced Passion Fruit Tea',
                'slug' => 'iced-passion-fruit-tea',
                'description' => 'Chilled jasmine green tea blended with fresh passion fruit pulp.',
                'price' => 2.50,
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'restaurant' => 'orange-flame-kitchen',
                'category' => 'desserts',
                'name' => 'Warm Chocolate Lava Cake',
                'slug' => 'warm-chocolate-lava-cake',
                'description' => 'Rich dark chocolate cake with a molten center served with vanilla cream.',
                'price' => 4.25,
                'is_available' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($foodsData as $food) {
            Food::query()->updateOrCreate(
                ['slug' => $food['slug']],
                [
                    'restaurant_id' => $restaurants[$food['restaurant']]->id,
                    'category_id' => $categories[$food['category']]->id,
                    'name' => $food['name'],
                    'description' => $food['description'],
                    'price' => $food['price'],
                    'is_available' => $food['is_available'],
                    'is_featured' => $food['is_featured'],
                ],
            );
        }
    }
}
