<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil 8 produk terbaru sebagai produk unggulan.
        $featuredProducts = Product::latest()->take(6)->get();

        // Mengirim data produk unggulan ke view 'welcome'
        return view('home', compact('featuredProducts'));
    }

    public function showProduct(Product $product)
    {
        return view('product-detail', compact('product'));
    }
}