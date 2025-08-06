<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product; // Impor model Product
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Untuk menghapus gambar

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all(); // Ambil semua produk
        return view('admin.products.index', compact('products'));
    }

    public function show(Product $product)
    {
        // Data produk sudah otomatis dimuat oleh Route Model Binding.
        // Jika ada relasi lain yang ingin ditampilkan (misal: kategori), bisa di-load di sini:
        // $product->load('category');

        return view('admin.products.show', compact('product'));
    }

    public function create()
    {
        return view('admin.products.create'); // Anda perlu membuat view ini
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validasi gambar
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('product_images', 'public'); // Simpan di storage/app/public/product_images
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product')); // Anda perlu membuat view ini
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('product_images', 'public');
        } elseif ($request->input('remove_image')) { // Cek jika pengguna ingin menghapus gambar
            if ($product->image) {
            Storage::disk('public')->delete($product->image);
            $imagePath = null; // Set gambar menjadi null di database
            }
        }


        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }


    public function destroy(Product $product)
    {
        // Hapus gambar terkait jika ada
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}