<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Auth Facade
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar semua produk.
     */
    public function index(Request $request)
    {
        // Eager load relationships
        $query = Product::with(['owner', 'categories']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // ... (Logika filter dan sort lainnya bisa tetap ada)

        $products = $query->latest()->paginate(10)->appends($request->query());

        // Tidak perlu lagi mengambil data merchant
        $categories = Category::orderBy('name')->get();

        return view('admins.products.index', compact('products', 'categories'));
    }

    /**
     * Menampilkan form untuk membuat produk baru.
     */
    public function create()
    {
        // Hanya perlu mengambil data kategori
        $categories = Category::all();
        return view('admins.products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'link_shopee' => 'nullable|url',
            'link_tokopedia' => 'nullable|url',
            'link_fb_marketplace' => 'nullable|url',
            'link_tanihub' => 'nullable|url',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'user_id' => Auth::id(), // <-- PERUBAHAN UTAMA: Otomatis set pemilik adalah admin
            'name' => $request->name,
            'description' => $request->description,
            'price' => str_replace('.', '', $request->price),
            'image' => $imagePath,
            'link_shopee' => $request->link_shopee,
            'link_tokopedia' => $request->link_tokopedia,
            'link_fb_marketplace' => $request->link_fb_marketplace,
            'link_tanihub' => $request->link_tanihub,
        ]);

        if ($request->has('categories')) {
            $product->categories()->attach($request->categories);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit produk.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('categories');
        return view('admins.products.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui produk di database.
     */
    public function update(Request $request, Product $product)
    {
        // Pastikan admin hanya bisa mengedit produk yang ada
        // (sudah ditangani oleh Route Model Binding)

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'link_shopee' => 'nullable|url',
            'link_tokopedia' => 'nullable|url',
            'link_fb_marketplace' => 'nullable|url',
            'link_tanihub' => 'nullable|url',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => str_replace('.', '', $request->price),
            'image' => $imagePath,
            'link_shopee' => $request->link_shopee,
            'link_tokopedia' => $request->link_tokopedia,
            'link_fb_marketplace' => $request->link_fb_marketplace,
            'link_tanihub' => $request->link_tanihub,
        ]);

        $product->categories()->sync($request->categories ?? []);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Menampilkan detail satu produk.
     */
    public function show(Product $product)
    {
        return view('admins.products.show', compact('product'));
    }
}

