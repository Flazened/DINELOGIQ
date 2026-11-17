<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductAddon;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->admin = User::where('email', 'flazened@gmail.com')->first();
        $this->category = Category::where('name', 'Main Course')->first();

        Storage::fake('food');
    }

    public function test_admin_can_view_menu_list(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.menu'));

        $response->assertStatus(200);
        $response->assertSee('Menu Management');
        $response->assertSee('Shoyu ramen');
        $response->assertSee('ADD MENU');
        $response->assertSee('Toppings');
    }

    public function test_admin_can_create_menu_with_image_upload(): void
    {
        $fakeImage = UploadedFile::fake()->image('tonkotsu.jpg', 600, 600);

        $response = $this->actingAs($this->admin)->post(route('admin.menu-controller.store'), [
            'name' => 'Tonkotsu Ramen Deluxe',
            'price' => 68000,
            'category' => $this->category->name,
            'status' => 'available',
            'description' => 'Rich pork broth with premium noodles',
            'image' => $fakeImage,
        ]);

        $response->assertRedirect(route('admin.menu'));
        $this->assertDatabaseHas('menu_items', [
            'name' => 'Tonkotsu Ramen Deluxe',
            'price' => 68000,
            'status' => 'available',
        ]);

        $createdItem = MenuItem::where('name', 'Tonkotsu Ramen Deluxe')->first();
        $this->assertNotNull($createdItem);
        $this->assertStringStartsWith('menu_', $createdItem->image);
        Storage::disk('food')->assertExists($createdItem->image);
    }

    public function test_menu_validation_rejects_negative_price(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.menu-controller.store'), [
            'name' => 'Invalid Price Menu',
            'price' => -5000,
            'category' => $this->category->name,
            'status' => 'available',
        ]);

        $response->assertSessionHasErrors('price');
        $this->assertDatabaseMissing('menu_items', ['name' => 'Invalid Price Menu']);
    }

    public function test_admin_can_update_menu_and_replace_image(): void
    {
        $item = MenuItem::where('name', 'Shoyu ramen')->first();

        $newImage = UploadedFile::fake()->image('new_shoyu.png', 500, 500);

        $response = $this->actingAs($this->admin)->put("/admin/menu-controller/{$item->id}", [
            'name' => 'Shoyu Ramen Special Edition',
            'price' => 59000,
            'category' => $this->category->name,
            'status' => 'available',
            'description' => 'Updated broth recipe',
            'image' => $newImage,
        ]);

        $response->assertRedirect(route('admin.menu'));

        $item->refresh();
        $this->assertEquals('Shoyu Ramen Special Edition', $item->name);
        $this->assertEquals(59000, $item->price);
        $this->assertEquals('Updated broth recipe', $item->description);
        $this->assertStringStartsWith('menu_', $item->image);
        Storage::disk('food')->assertExists($item->image);
    }

    public function test_admin_can_toggle_menu_availability(): void
    {
        $item = MenuItem::where('name', 'Shoyu ramen')->first();
        $this->assertEquals('available', $item->status);

        $response = $this->actingAs($this->admin)->patch(route('admin.menu.toggle.controller', $item->id));
        $this->assertEquals('unavailable', $item->fresh()->status);

        // Toggle back
        $response = $this->actingAs($this->admin)->patch(route('admin.menu.toggle.controller', $item->id));
        $this->assertEquals('available', $item->fresh()->status);
    }

    public function test_soft_delete_preserves_order_transaction_history(): void
    {
        $item = MenuItem::where('name', 'Shoyu ramen')->first();

        // Create an existing order referencing this item
        $order = Order::create([
            'order_number' => 'ORD-HISTORY-TEST',
            'customer_name' => 'Historical Customer',
            'customer_phone' => '08123456789',
            'table_number' => 5,
            'payment_method' => 'cash',
            'total_amount' => 55000,
            'status' => 'completed',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $item->id,
            'menu_item_name' => $item->name,
            'menu_item_price' => $item->price,
            'quantity' => 1,
            'subtotal' => 55000,
            'notes' => 'Historical order',
        ]);

        // Admin deletes the item
        $response = $this->actingAs($this->admin)->delete("/admin/menu-controller/{$item->id}");
        $response->assertRedirect(route('admin.menu'));

        // Normal query should not find soft-deleted item
        $this->assertNull(MenuItem::find($item->id));

        // Database row is still present with deleted_at set
        $this->assertDatabaseHas('menu_items', ['id' => $item->id]);
        $this->assertNotNull(MenuItem::withTrashed()->find($item->id)->deleted_at);

        // Order history is intact and still references the menuItem relation via withTrashed
        $this->assertNotNull($orderItem->fresh()->menuItem);
        $this->assertEquals('Shoyu ramen', $orderItem->fresh()->menuItem->name);
    }

    public function test_unavailable_product_cannot_be_ordered_by_guest(): void
    {
        $item = MenuItem::where('name', 'Shoyu ramen')->first();
        $item->status = 'unavailable';
        $item->save();

        $response = $this->post(route('cart.add'), [
            'menu_id' => $item->id,
            'quantity' => 1,
        ]);

        $response->assertSessionHas('error');
        $this->assertEmpty(session('cart', []));
    }

    public function test_guest_menu_only_displays_available_products(): void
    {
        $item = MenuItem::where('name', 'Edamame')->first();
        $item->status = 'unavailable';
        $item->save();

        $response = $this->get(route('menu'));
        $response->assertStatus(200);
        $response->assertSee('Shoyu ramen');
        $response->assertDontSee('Edamame');
    }

    public function test_admin_can_manage_product_addons(): void
    {
        // 1. Create Addon
        $response = $this->actingAs($this->admin)->post(route('admin.addon-controller.store'), [
            'name' => 'Black Garlic Oil',
            'category_id' => $this->category->id,
            'price' => 5000,
            'icon' => '🧄',
            'is_active' => 1,
        ]);
        $response->assertRedirect(route('admin.menu', ['tab' => 'addons']));
        $this->assertDatabaseHas('product_addons', ['name' => 'Black Garlic Oil', 'price' => 5000]);

        $addon = ProductAddon::where('name', 'Black Garlic Oil')->first();

        // 2. Toggle Status
        $this->actingAs($this->admin)->patch(route('admin.addon.toggle.controller', $addon->id));
        $this->assertFalse($addon->fresh()->is_active);

        // 3. Update Addon
        $this->actingAs($this->admin)->put("/admin/addon-controller/{$addon->id}", [
            'name' => 'Black Garlic Oil Super',
            'category_id' => $this->category->id,
            'price' => 6000,
            'icon' => '🧄',
            'is_active' => 1,
        ]);
        $this->assertDatabaseHas('product_addons', ['name' => 'Black Garlic Oil Super', 'price' => 6000]);

        // 4. Delete Addon
        $this->actingAs($this->admin)->delete("/admin/addon-controller/{$addon->id}");
        $this->assertNull(ProductAddon::find($addon->id));
    }

    public function test_server_calculates_item_price_with_size_and_addons_authentically(): void
    {
        $ramen = MenuItem::where('name', 'Shoyu ramen')->first(); // 55000
        $sweetcorn = ProductAddon::where('slug', 'sweetcorn')->first(); // 2000
        $egg = ProductAddon::where('slug', 'ramen_egg')->orWhere('slug', 'ramen-egg')->first(); // 6000

        // Large portion for ramen has extra +8000
        // Expected unit price: 55000 + 8000 + 2000 + 6000 = 71000
        $response = $this->post(route('cart.add'), [
            'menu_id' => $ramen->id,
            'quantity' => 2,
            'size_option' => 'L',
            'addons' => [$sweetcorn->id, $egg->id],
            'notes' => 'Portion: Large (+Rp 8.000) | Add-ons: Sweet Corn, Ramen Egg',
        ]);

        $cart = session('cart');
        $this->assertNotNull($cart[$ramen->id]);
        $this->assertEquals(71000, $cart[$ramen->id]['unit_price']);

        // Check cart page subtotal
        $cartPage = $this->get(route('cart'));
        $cartPage->assertStatus(200);
        // 71000 * 2 = 142000
        $cartPage->assertSee('142.000');
    }
}
