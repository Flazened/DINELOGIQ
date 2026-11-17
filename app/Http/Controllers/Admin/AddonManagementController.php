<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProductAddon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AddonManagementController extends Controller
{
    /**
     * Simpan addon/topping baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        ProductAddon::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'category_id' => $validated['category_id'] ?? null,
            'price' => (int) $validated['price'],
            'icon' => $validated['icon'] ?? null,
            'image' => $validated['image'] ?? null,
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : true,
        ]);

        return redirect()->route('admin.menu', ['tab' => 'addons'])->with('success', 'Topping / Add-on baru berhasil ditambahkan!');
    }

    /**
     * Update addon/topping
     */
    public function update(Request $request, $id)
    {
        $addon = ProductAddon::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $addon->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'] ?? null,
            'price' => (int) $validated['price'],
            'icon' => $validated['icon'] ?? null,
            'image' => $validated['image'] ?? null,
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : true,
        ]);

        return redirect()->route('admin.menu', ['tab' => 'addons'])->with('success', 'Topping / Add-on berhasil diperbarui!');
    }

    /**
     * Hapus addon/topping secara aman (soft delete)
     */
    public function destroy($id)
    {
        $addon = ProductAddon::findOrFail($id);
        $addon->delete();

        return redirect()->route('admin.menu', ['tab' => 'addons'])->with('success', 'Topping / Add-on berhasil dihapus!');
    }

    /**
     * Toggle status aktif topping/addon
     */
    public function toggleActive($id)
    {
        $addon = ProductAddon::findOrFail($id);
        $addon->is_active = !$addon->is_active;
        $addon->save();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $addon->is_active,
                'message' => 'Status topping berhasil diubah!',
            ]);
        }

        return redirect()->back()->with('success', 'Status topping berhasil diubah!');
    }
}
