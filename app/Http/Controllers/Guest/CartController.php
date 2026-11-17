<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\ProductAddon;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display shopping cart page
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $items = [];
        $subtotal = 0;

        if (!empty($cart)) {
            $menuIds = array_keys($cart);
            $menuItems = MenuItem::whereIn('id', $menuIds)->get()->keyBy('id');

            foreach ($cart as $id => $details) {
                if (isset($menuItems[$id])) {
                    $menu = $menuItems[$id];

                    // Abaikan produk yang statusnya unavailable
                    if ($menu->status !== 'available') {
                        continue;
                    }

                    $qty = is_array($details) ? ($details['quantity'] ?? 1) : (int) $details;
                    $notes = is_array($details) ? ($details['notes'] ?? '') : '';
                    $unitPrice = is_array($details) && isset($details['unit_price']) ? (int) $details['unit_price'] : (int) $menu->price;
                    $itemSubtotal = $unitPrice * $qty;

                    $items[] = [
                        'id' => $menu->id,
                        'name' => $menu->name,
                        'price' => $unitPrice,
                        'image' => $menu->image ?? 'HokkaidoRamen.png',
                        'quantity' => $qty,
                        'subtotal' => $itemSubtotal,
                        'notes' => $notes,
                    ];

                    $subtotal += $itemSubtotal;
                }
            }
        }

        // Delivery fee and tax
        $deliveryFee = 0;
        $taxFee = 0;
        $total = $subtotal + $deliveryFee + $taxFee;

        // Retrieve current session order history to display in cart
        $sessionId = session()->getId();
        $recentOrders = Order::with('items.menuItem')
            ->where('session_id', $sessionId)
            ->latest()
            ->take(5)
            ->get();

        return view('landing.cart', compact('items', 'subtotal', 'deliveryFee', 'taxFee', 'total', 'recentOrders'));
    }

    /**
     * Add item to cart with server-side authoritative price verification
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
            'size_option' => 'nullable|string|max:20',
            'addons' => 'nullable|array',
        ]);

        $menuId = (int) $validated['menu_id'];
        $quantity = (int) $validated['quantity'];
        $notes = $validated['notes'] ?? '';

        $menu = MenuItem::with('category')->findOrFail($menuId);

        // Validasi ketersediaan produk (produk unavailable tidak dapat dipesan)
        if ($menu->status !== 'available') {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mohon maaf, produk ini sedang tidak tersedia.',
                ], 422);
            }
            return redirect()->back()->with('error', 'Mohon maaf, produk ini sedang tidak tersedia.');
        }

        // 1. Hitung harga tambahan porsi/ukuran dari server
        $sizeExtra = 0;
        $sizeOption = $request->input('size_option');
        if ($sizeOption) {
            $detailController = new DetailController();
            $customization = $detailController->getCustomizationOptions($menu);
            if (!empty($customization['sizes'])) {
                foreach ($customization['sizes'] as $sizeDef) {
                    if ($sizeDef['code'] === $sizeOption) {
                        $sizeExtra = (int) $sizeDef['extra_price'];
                        break;
                    }
                }
            }
        }

        // 2. Hitung harga add-ons langsung dari database (tidak percaya input browser)
        $addonsExtra = 0;
        $addonsInput = $request->input('addons', []);
        if (!empty($addonsInput) && is_array($addonsInput)) {
            $addonsExtra = (int) ProductAddon::active()
                ->where(function ($q) use ($addonsInput) {
                    $q->whereIn('id', $addonsInput)
                      ->orWhereIn('slug', $addonsInput)
                      ->orWhereIn('name', $addonsInput);
                })
                ->sum('price');
        }

        $authoritativeUnitPrice = max(0, (int) $menu->price + $sizeExtra + $addonsExtra);

        $cart = session()->get('cart', []);

        if (isset($cart[$menuId])) {
            $currentQty = is_array($cart[$menuId]) ? $cart[$menuId]['quantity'] : (int) $cart[$menuId];
            $cart[$menuId] = [
                'quantity' => $currentQty + $quantity,
                'notes' => $notes ?: (is_array($cart[$menuId]) ? ($cart[$menuId]['notes'] ?? '') : ''),
                'unit_price' => $authoritativeUnitPrice,
            ];
        } else {
            $cart[$menuId] = [
                'quantity' => $quantity,
                'notes' => $notes,
                'unit_price' => $authoritativeUnitPrice,
            ];
        }

        session()->put('cart', $cart);

        if ($request->expectsJson() || $request->wantsJson()) {
            $totalCount = array_sum(array_column($cart, 'quantity'));
            return response()->json([
                'success' => true,
                'message' => 'Item successfully added to cart!',
                'cartCount' => $totalCount,
            ]);
        }

        return redirect()->route('cart')->with('success', 'Item successfully added to cart!');
    }

    /**
     * Update item quantity in cart
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:0',
        ]);

        $menuId = (int) $validated['menu_id'];
        $quantity = (int) $validated['quantity'];

        $cart = session()->get('cart', []);

        if ($quantity <= 0) {
            unset($cart[$menuId]);
        } else {
            $currentNotes = isset($cart[$menuId]) && is_array($cart[$menuId]) ? ($cart[$menuId]['notes'] ?? '') : '';
            $currentUnitPrice = isset($cart[$menuId]) && is_array($cart[$menuId]) && isset($cart[$menuId]['unit_price'])
                ? $cart[$menuId]['unit_price']
                : null;

            $cart[$menuId] = [
                'quantity' => $quantity,
                'notes' => $currentNotes,
                'unit_price' => $currentUnitPrice,
            ];
        }

        session()->put('cart', $cart);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Cart updated!']);
        }

        return redirect()->route('cart')->with('success', 'Cart successfully updated!');
    }

    /**
     * Remove item from cart
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart')->with('success', 'Item successfully removed from cart!');
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart')->with('success', 'Cart successfully cleared!');
    }
}
