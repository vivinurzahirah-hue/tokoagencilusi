<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $quantity = $request->input('quantity', 1);

        // Logika untuk menambahkan ke keranjang (sesuai implementasi Anda)
        // Misalnya, menyimpan ke session atau database 'cart_items'
        // Contoh sederhana dengan session:
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => $quantity,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', $product->name . ' berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, Product $product)
    {
        $quantity = $request->input('quantity');
        $cart = session()->get('cart');

        if ($quantity && $quantity > 0 && isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $quantity;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Keranjang berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Gagal memperbarui keranjang.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart');
        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang!');
        }
        return redirect()->back()->with('error', 'Produk tidak ditemukan di keranjang.');
    }

    public function clear()
{
    session()->forget('cart');
    return redirect()->back()->with('success', 'Keranjang berhasil dikosongkan!');
}

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($cart as $id => $details) {
                $totalAmount += $details['price'] * $details['quantity'];

                // Check stock availability
                $product = Product::find($id);
                if (!$product || $product->stock < $details['quantity']) {
                    DB::rollBack();
                    return redirect()->route('cart.index')->with('error', 'Stok ' . $details['name'] . ' tidak mencukupi.');
                }
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                ]);

                // Update product stock
                $product = Product::find($id);
                $product->decrement('stock', $details['quantity']);
            }

            DB::commit();
            session()->forget('cart'); // Clear cart after checkout
            return redirect()->route('user.orders.index')->with('success', 'Pesanan Anda berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat checkout: ' . $e->getMessage());
        }
    }
}