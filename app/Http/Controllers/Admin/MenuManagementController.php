<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\ProductAddon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuManagementController extends Controller
{
    /**
     * Daftar gambar bawaan/seeder yang tidak boleh dihapus dari disk
     */
    protected array $protectedImages = [
        'ShoyuRamen.png', 'HokkaidoRamen.png', 'Edamame.png', 'HotOcha.png',
        'MisoSoup.png', 'KakiGori.png', 'Genmaicha.png', 'ShoyuRamen-Detail.png',
        'Home-1.png', 'Home-2.png', 'HomeCombo1.png', 'HomeCombo2.png',
        'HomeCombo3.png', 'HomeCombo4.png', 'Detail-1.png', 'Detail-2.png',
        'Detail-3.png', 'Menu-1.png', 'Menu-2.png', 'Menu-3.png',
        'Menu-4.png', 'Menu-5.png', 'Menu-6.png',
    ];

    /**
     * Tampilkan seluruh menu dan topping
     */
    public function index()
    {
        $menus = MenuItem::with('category')->latest()->get();
        $categories = Category::orderBy('sort_order')->get();
        $addons = ProductAddon::with('category')->latest()->get();

        return view('admin.menu', compact('menus', 'categories', 'addons'));
    }

    /**
     * Form tambah menu
     */
    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.menu', compact('categories'));
    }

    /**
     * Simpan menu baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'status' => 'required|in:available,unavailable',
            'description' => 'nullable|string',
            'image' => 'nullable',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
        ]);

        // Cari atau buat kategori jika diinput nama string
        $category = Category::where('name', $validated['category'])
            ->orWhere('id', $validated['category'])
            ->first();

        if (!$category) {
            $category = Category::create([
                'name' => $validated['category'],
                'slug' => Str::slug($validated['category']),
                'sort_order' => (Category::max('sort_order') ?? 0) + 1,
            ]);
        }

        // Kelola penyimpanan gambar produk dengan aman
        $imageFilename = 'ShoyuRamen.png';

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $request->validate(['image' => 'image|mimes:jpeg,png,jpg,webp,gif|max:2048']);
            $imageFilename = 'menu_' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            Storage::disk('food')->putFileAs('', $file, $imageFilename);
        } elseif ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $file = $request->file('image_file');
            $imageFilename = 'menu_' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            Storage::disk('food')->putFileAs('', $file, $imageFilename);
        } elseif (!empty($validated['image']) && is_string($validated['image'])) {
            $imageFilename = basename($validated['image']);
        }

        // Generate unique slug
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (MenuItem::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . (++$counter);
        }

        MenuItem::create([
            'category_id' => $category->id,
            'name' => $validated['name'],
            'slug' => $slug,
            'price' => (int) $validated['price'],
            'description' => $validated['description'] ?? null,
            'image' => $imageFilename,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.menu')->with('success', 'Menu baru berhasil ditambahkan!');
    }

    /**
     * Dapatkan data menu untuk modal edit JSON
     */
    public function edit($id)
    {
        $menu = MenuItem::with('category')->findOrFail($id);
        $categories = Category::orderBy('sort_order')->get();

        return response()->json([
            'menu' => $menu,
            'categories' => $categories,
        ]);
    }

    /**
     * Perbarui data menu
     */
    public function update(Request $request, $id)
    {
        $menu = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'status' => 'required|in:available,unavailable',
            'description' => 'nullable|string',
            'image' => 'nullable',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
        ]);

        $category = Category::where('name', $validated['category'])
            ->orWhere('id', $validated['category'])
            ->first();

        if ($category) {
            $menu->category_id = $category->id;
        }

        $menu->name = $validated['name'];
        $menu->price = (int) $validated['price'];
        $menu->status = $validated['status'];

        if (array_key_exists('description', $validated)) {
            $menu->description = $validated['description'];
        }

        // Periksa apakah ada file gambar baru yang diunggah
        $uploadedFile = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $request->validate(['image' => 'image|mimes:jpeg,png,jpg,webp,gif|max:2048']);
            $uploadedFile = $request->file('image');
        } elseif ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $uploadedFile = $request->file('image_file');
        }

        if ($uploadedFile) {
            $oldImage = $menu->image;
            $newImageFilename = 'menu_' . Str::uuid() . '.' . $uploadedFile->getClientOriginalExtension();
            Storage::disk('food')->putFileAs('', $uploadedFile, $newImageFilename);
            $menu->image = $newImageFilename;

            // Hapus gambar lama jika file khusus dan bukan file bawaan proyek
            if ($oldImage && !in_array($oldImage, $this->protectedImages) && Storage::disk('food')->exists($oldImage)) {
                Storage::disk('food')->delete($oldImage);
            }
        } elseif (!empty($validated['image']) && is_string($validated['image'])) {
            $menu->image = basename($validated['image']);
        }

        $menu->save();

        return redirect()->route('admin.menu')->with('success', 'Menu berhasil diperbarui!');
    }

    /**
     * Hapus menu secara aman (soft delete) untuk melindungi riwayat transaksi
     */
    public function destroy($id)
    {
        $menu = MenuItem::findOrFail($id);
        $menu->delete();

        return redirect()->route('admin.menu')->with('success', 'Menu berhasil dihapus!');
    }

    /**
     * Toggle status ketersediaan menu
     */
    public function toggleActive($id)
    {
        $menu = MenuItem::findOrFail($id);
        $menu->status = $menu->status === 'available' ? 'unavailable' : 'available';
        $menu->save();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'status' => $menu->status,
                'message' => 'Status menu berhasil diubah!',
            ]);
        }

        return redirect()->back()->with('success', 'Status menu berhasil diubah!');
    }
}
