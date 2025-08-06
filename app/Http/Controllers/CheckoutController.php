<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product; // Pastikan model Product diimpor
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Untuk transaksi database
use Illuminate\Support\Facades\Session; // Untuk mengelola sesi keranjang

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout dengan detail pengiriman dan ringkasan pesanan.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        // Pastikan keranjang tidak kosong sebelum melanjutkan ke checkout
        if (!Session::has('cart') || count(Session::get('cart')) === 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong. Silakan tambahkan produk terlebih dahulu.');
        }

        // Anda bisa mengambil data default user untuk form di sini
        $user = Auth::user();

        return view('checkout.index', compact('user'));
    }

    /**
     * Memproses pesanan dari halaman checkout.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processCheckout(Request $request)
    {
        // 1. Validasi data input dari formulir
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:20',
            'alamat_lengkap' => 'required|string|max:500',
            'kota' => 'required|string|max:100',
            'kode_pos' => 'required|string|max:10',
            'payment_method' => 'required|in:cod,transfer',
        ]);

        // Pastikan keranjang tidak kosong
        $cart = Session::get('cart');
        if (!$cart || count($cart) === 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Hitung total harga dari keranjang
        $subtotal = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

       // $shipping_cost = 15000; // Biaya pengiriman tetap
        $total_amount = $subtotal ;

        // Mulai transaksi database
        DB::beginTransaction();

        try {
            // 2. Buat entri Order baru di tabel 'orders'
            $order = Order::create([
                'user_id' => Auth::id(), // ID pengguna yang sedang login
                'customer_name' => $request->nama_lengkap,
                'phone_number' => $request->nomor_telepon,
                'total_amount' => $total_amount,
                'shipping_address' => $request->alamat_lengkap . ', ' . $request->kota . ', ' . $request->kode_pos,
                'payment_method' => $request->payment_method,
                'status' => ($request->payment_method === 'transfer') ? 'waiting_payment_confirmation' : 'pending', // Status awal
                //'invoice_no' => 'INV-' . time() . '-' . Auth::id(), Contoh nomor invoice
                // 'buktipembayaran' dan 'tanggalpembelian' akan diisi nanti jika transfer
            ]);

            // 3. Tambahkan item-item dari keranjang ke tabel 'order_items'
            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id, // ID produk
                    'quantity' => $details['quantity'],
                    'price' => $details['price'], // Harga saat item ditambahkan ke pesanan
                ]);

                // Opsional: Kurangi stok produk
                $product = Product::find($id);
                if ($product) {
                    $product->stock -= $details['quantity'];
                    $product->save();
                }
            }

            // 4. Kosongkan keranjang belanja setelah pesanan dibuat
            Session::forget('cart');

            DB::commit(); // Komit transaksi

            // 5. Redirect ke halaman konfirmasi pesanan atau riwayat pesanan
            return redirect()->route('user.orders.show', $order->id)->with('success', 'Pesanan Anda berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaksi jika terjadi error
            \Log::error('Error processing checkout: ' . $e->getMessage()); // Catat error untuk debugging
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pesanan Anda. Silakan coba lagi. ' . $e->getMessage())->withInput();
        }
    }
}