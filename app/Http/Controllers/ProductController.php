<?php

namespace App\Http\Controllers;

use App\Models\Product; // Pastikan mengimpor model Product Anda
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar semua produk.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Inisialisasi query produk
        $products = Product::query();

        // 1. Filter Pencarian (Search)
        $search = $request->input('search');
        if ($search) {
            $products->where('name', 'like', '%' . $search . '%')
                     ->orWhere('description', 'like', '%' . $search . '%');
        }
        // Ambil produk dengan pagination
        $products = $products->paginate(8)->appends($request->query()); // appends() untuk mempertahankan filter di pagination

        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan detail produk tertentu. (Method ini tetap sama)
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);

        $relatedProducts = Product::where('id', '!=', $product->id)
                                ->inRandomOrder()
                                ->limit(4)
                                ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}