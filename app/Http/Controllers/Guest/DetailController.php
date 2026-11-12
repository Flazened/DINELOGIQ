<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    public function index(Request $request)
    {
        $id = $request->query('id');
        $menuItem = $id 
            ? MenuItem::with('category')->find($id) 
            : MenuItem::where('name', 'like', '%Shoyu%')->first();

        if (!$menuItem) {
            $menuItem = MenuItem::first();
        }

        $customization = $this->getCustomizationOptions($menuItem);

        return view('landing.detail', compact('menuItem', 'customization'));
    }

    /**
     * Get relevant customization options and add-ons according to culinary category
     */
    public function getCustomizationOptions($menuItem)
    {
        $categoryName = strtolower($menuItem->category->name ?? '');

        // 1. Cold Drinks
        if (str_contains($categoryName, 'cold')) {
            return [
                'type' => 'beverage_cold',
                'title' => 'Cold Drink Customization',
                'description' => 'Choose your preferred sweetness level, ice option, and fresh toppings for your drink',
                'has_size' => true,
                'sizes' => [
                    ['code' => 'R', 'label' => 'Regular', 'extra_price' => 0],
                    ['code' => 'L', 'label' => 'Large (+Rp 4,000)', 'extra_price' => 4000],
                ],
                'sweetness' => ['Normal Sweet (100%)', 'Less Sweet (50%)', 'No Sugar (0%)'],
                'ice' => ['Normal Ice', 'Less Ice', 'No Ice'],
                'addons' => [
                    ['id' => 'honey', 'name' => 'Pure Honey', 'price' => 3000, 'icon' => '🍯'],
                    ['id' => 'lemon', 'name' => 'Fresh Lemon Slices', 'price' => 2000, 'icon' => '🍋'],
                    ['id' => 'grass_jelly', 'name' => 'Soft Grass Jelly', 'price' => 3000, 'icon' => '🧋'],
                    ['id' => 'chia_seed', 'name' => 'Organic Chia Seeds', 'price' => 2000, 'icon' => '🌱'],
                ],
            ];
        }

        // 2. Hot Drinks
        if (str_contains($categoryName, 'hot') || str_contains($categoryName, 'drink')) {
            return [
                'type' => 'beverage_hot',
                'title' => 'Hot Drink Customization',
                'description' => 'Customize your authentic warm Japanese tea',
                'has_size' => true,
                'sizes' => [
                    ['code' => 'R', 'label' => 'Regular Cup', 'extra_price' => 0],
                    ['code' => 'L', 'label' => 'Teapot (+Rp 5,000)', 'extra_price' => 5000],
                ],
                'sweetness' => ['No Sugar (Original)', 'Sugar on the Side', 'Less Sweet'],
                'addons' => [
                    ['id' => 'honey', 'name' => 'Pure Honey', 'price' => 3000, 'icon' => '🍯'],
                    ['id' => 'lemon', 'name' => 'Fresh Lemon Slices', 'price' => 2000, 'icon' => '🍋'],
                    ['id' => 'ginger', 'name' => 'Warm Ginger Extract', 'price' => 2000, 'icon' => '🫚'],
                ],
            ];
        }

        // 3. Dessert (Kakigori etc.)
        if (str_contains($categoryName, 'dessert')) {
            return [
                'type' => 'dessert',
                'title' => 'Popular Sweet Toppings',
                'description' => 'Add extra deliciousness to your cold dessert',
                'has_size' => false,
                'addons' => [
                    ['id' => 'condensed_milk', 'name' => 'Extra Condensed Milk', 'price' => 2000, 'icon' => '🥛'],
                    ['id' => 'red_bean', 'name' => 'Ogura Sweet Red Bean', 'price' => 4000, 'icon' => '🫘'],
                    ['id' => 'mochi', 'name' => 'Chewy Mochi Bites (3 pcs)', 'price' => 4000, 'icon' => '🍡'],
                    ['id' => 'matcha_sauce', 'name' => 'Rich Matcha Sauce', 'price' => 3000, 'icon' => '🍵'],
                ],
            ];
        }

        // 4. Appetizer (Edamame etc.)
        if (str_contains($categoryName, 'appetizer')) {
            return [
                'type' => 'appetizer',
                'title' => 'Seasoning & Dressing Options',
                'description' => 'Choose your favorite seasoning for your appetizer',
                'has_size' => true,
                'sizes' => [
                    ['code' => 'R', 'label' => 'Standard Portion', 'extra_price' => 0],
                    ['code' => 'L', 'label' => 'Sharing Portion (+Rp 7,000)', 'extra_price' => 7000],
                ],
                'seasonings' => ['Original Sea Salt', 'Spicy Chili Togarashi', 'Garlic Butter Glaze'],
                'addons' => [
                    ['id' => 'garlic_chips', 'name' => 'Crispy Fried Garlic', 'price' => 3000, 'icon' => '🧄'],
                    ['id' => 'spicy_mayo', 'name' => 'Japanese Spicy Mayo Sauce', 'price' => 3000, 'icon' => '🌶️'],
                ],
            ];
        }

        // 5. Side Dish (Miso soup etc.)
        if (str_contains($categoryName, 'side')) {
            return [
                'type' => 'side_dish',
                'title' => 'Soup Fillings & Toppings',
                'description' => 'Complement your warm soup with fresh extra fillings',
                'has_size' => false,
                'addons' => [
                    ['id' => 'silken_tofu', 'name' => 'Extra Silken Tofu', 'price' => 3000, 'icon' => '🧊'],
                    ['id' => 'wakame', 'name' => 'Wakame Seaweed', 'price' => 2000, 'icon' => '🌿'],
                    ['id' => 'green_onion', 'name' => 'Fresh Green Onion', 'price' => 2000, 'image' => 'Detail-2.png'],
                ],
            ];
        }

        // 6. Default: Main Course (Ramen & Savory Mains)
        return [
            'type' => 'ramen',
            'title' => 'Popular Ramen Toppings & Add-ons',
            'description' => 'Enrich your ramen bowl with authentic chef-selected toppings',
            'has_size' => true,
            'sizes' => [
                ['code' => 'S', 'label' => 'Small (-Rp 5,000)', 'extra_price' => -5000],
                ['code' => 'M', 'label' => 'Medium (Regular)', 'extra_price' => 0],
                ['code' => 'L', 'label' => 'Large (+Rp 8,000)', 'extra_price' => 8000],
            ],
            'spiciness' => ['Level 0 (Savory Original)', 'Level 1 (Mild Spicy)', 'Level 2 (Medium Spicy)', 'Level 3 (Extra Spicy)'],
            'addons' => [
                ['id' => 'sweetcorn', 'name' => 'Sweet Corn', 'price' => 2000, 'image' => 'Detail-1.png'],
                ['id' => 'green_onion', 'name' => 'Sliced Green Onion', 'price' => 2000, 'image' => 'Detail-2.png'],
                ['id' => 'uzumaki', 'name' => 'Naruto Maki (Fish Cake)', 'price' => 5000, 'image' => 'Detail-3.png'],
                ['id' => 'ramen_egg', 'name' => 'Ajitsuke Tamago (Ramen Egg)', 'price' => 6000, 'icon' => '🥚'],
                ['id' => 'nori_sheets', 'name' => 'Crispy Nori Seaweed', 'price' => 3000, 'icon' => '🍙'],
            ],
        ];
    }
}
