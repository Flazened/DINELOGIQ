<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ProductAddon;
use Illuminate\Database\Seeder;

class ProductAddonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all()->keyBy('name');

        $mainCourseId = $categories['Main Course']->id ?? null;
        $appetizerId = $categories['Appetizer']->id ?? null;
        $sideDishId = $categories['Side Dish']->id ?? null;
        $dessertId = $categories['Dessert']->id ?? null;
        $hotDrinksId = $categories['Hot drinks']->id ?? null;
        $coldDrinksId = $categories['Cold Drinks']->id ?? null;

        $addons = [
            // Cold Drinks
            [
                'category_id' => $coldDrinksId,
                'name' => 'Pure Honey',
                'slug' => 'honey-cold',
                'price' => 3000,
                'icon' => '🍯',
                'image' => null,
            ],
            [
                'category_id' => $coldDrinksId,
                'name' => 'Fresh Lemon Slices',
                'slug' => 'lemon-cold',
                'price' => 2000,
                'icon' => '🍋',
                'image' => null,
            ],
            [
                'category_id' => $coldDrinksId,
                'name' => 'Soft Grass Jelly',
                'slug' => 'grass-jelly',
                'price' => 3000,
                'icon' => '🧋',
                'image' => null,
            ],
            [
                'category_id' => $coldDrinksId,
                'name' => 'Organic Chia Seeds',
                'slug' => 'chia-seed',
                'price' => 2000,
                'icon' => '🌱',
                'image' => null,
            ],

            // Hot Drinks
            [
                'category_id' => $hotDrinksId,
                'name' => 'Pure Honey',
                'slug' => 'honey-hot',
                'price' => 3000,
                'icon' => '🍯',
                'image' => null,
            ],
            [
                'category_id' => $hotDrinksId,
                'name' => 'Fresh Lemon Slices',
                'slug' => 'lemon-hot',
                'price' => 2000,
                'icon' => '🍋',
                'image' => null,
            ],
            [
                'category_id' => $hotDrinksId,
                'name' => 'Warm Ginger Extract',
                'slug' => 'ginger',
                'price' => 2000,
                'icon' => '🫚',
                'image' => null,
            ],

            // Dessert
            [
                'category_id' => $dessertId,
                'name' => 'Extra Condensed Milk',
                'slug' => 'condensed-milk',
                'price' => 2000,
                'icon' => '🥛',
                'image' => null,
            ],
            [
                'category_id' => $dessertId,
                'name' => 'Ogura Sweet Red Bean',
                'slug' => 'red-bean',
                'price' => 4000,
                'icon' => '🫘',
                'image' => null,
            ],
            [
                'category_id' => $dessertId,
                'name' => 'Chewy Mochi Bites (3 pcs)',
                'slug' => 'mochi-bites',
                'price' => 4000,
                'icon' => '🍡',
                'image' => null,
            ],
            [
                'category_id' => $dessertId,
                'name' => 'Rich Matcha Sauce',
                'slug' => 'matcha-sauce',
                'price' => 3000,
                'icon' => '🍵',
                'image' => null,
            ],

            // Appetizer
            [
                'category_id' => $appetizerId,
                'name' => 'Crispy Fried Garlic',
                'slug' => 'garlic-chips',
                'price' => 3000,
                'icon' => '🧄',
                'image' => null,
            ],
            [
                'category_id' => $appetizerId,
                'name' => 'Japanese Spicy Mayo Sauce',
                'slug' => 'spicy-mayo',
                'price' => 3000,
                'icon' => '🌶️',
                'image' => null,
            ],

            // Side Dish
            [
                'category_id' => $sideDishId,
                'name' => 'Extra Silken Tofu',
                'slug' => 'silken-tofu',
                'price' => 3000,
                'icon' => '🧊',
                'image' => null,
            ],
            [
                'category_id' => $sideDishId,
                'name' => 'Wakame Seaweed',
                'slug' => 'wakame-seaweed',
                'price' => 2000,
                'icon' => '🌿',
                'image' => null,
            ],
            [
                'category_id' => $sideDishId,
                'name' => 'Fresh Green Onion',
                'slug' => 'green-onion-side',
                'price' => 2000,
                'icon' => null,
                'image' => 'Detail-2.png',
            ],

            // Main Course
            [
                'category_id' => $mainCourseId,
                'name' => 'Sweet Corn',
                'slug' => 'sweetcorn',
                'price' => 2000,
                'icon' => null,
                'image' => 'Detail-1.png',
            ],
            [
                'category_id' => $mainCourseId,
                'name' => 'Sliced Green Onion',
                'slug' => 'green-onion-main',
                'price' => 2000,
                'icon' => null,
                'image' => 'Detail-2.png',
            ],
            [
                'category_id' => $mainCourseId,
                'name' => 'Naruto Maki (Fish Cake)',
                'slug' => 'naruto-maki',
                'price' => 5000,
                'icon' => null,
                'image' => 'Detail-3.png',
            ],
            [
                'category_id' => $mainCourseId,
                'name' => 'Ajitsuke Tamago (Ramen Egg)',
                'slug' => 'ramen-egg',
                'price' => 6000,
                'icon' => '🥚',
                'image' => null,
            ],
            [
                'category_id' => $mainCourseId,
                'name' => 'Crispy Nori Seaweed',
                'slug' => 'nori-sheets',
                'price' => 3000,
                'icon' => '🍙',
                'image' => null,
            ],
        ];

        foreach ($addons as $addonData) {
            ProductAddon::firstOrCreate(
                [
                    'category_id' => $addonData['category_id'],
                    'name' => $addonData['name'],
                ],
                [
                    'slug' => $addonData['slug'],
                    'price' => $addonData['price'],
                    'icon' => $addonData['icon'],
                    'image' => $addonData['image'],
                    'is_active' => true,
                ]
            );
        }
    }
}
