<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order; // Pastikan ini mengimpor model Order Anda
use App\Models\OrderItem; // Diperlukan untuk relasi orderItems
use App\Models\User; // Diperlukan untuk relasi user
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Berguna jika ada operasi file seperti menghapus bukti pembayaran

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan untuk admin.
     * Pesanan dimuat dengan relasi pengguna dan diurutkan berdasarkan tanggal terbaru.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil semua pesanan dari database.
        // Eager load relasi 'user' untuk menghindari N+1 query problem.
        // Urutkan berdasarkan tanggal pembuatan terbaru dan lakukan paginasi.
        $orders = Order::with('user')->latest()->paginate(10); // Sesuaikan jumlah paginasi sesuai kebutuhan

        // Mengirim data pesanan ke view 'admin.orders.index'
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan tertentu untuk admin.
     * Pesanan dimuat dengan relasi pengguna dan item-item pesanan beserta produknya.
     *
     * @param  \App\Models\Order  $order  Objek Order yang di-resolve oleh Route Model Binding.
     * @return \Illuminate\View\View
     */
    public function show(Order $order)
    {
        // Eager load relasi 'user' dan 'orderItems.product'.
        // 'orderItems.product' akan memuat item pesanan dan juga produk terkait untuk setiap item.
        $order->load('user', 'orderItems.product');

        // Mengirim data pesanan ke view 'admin.orders.show'
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Memperbarui status pesanan yang ditentukan.
     * Metode ini menerima permintaan POST/PUT dari formulir di halaman detail pesanan admin.
     *
     * @param  \Illuminate\Http\Request  $request  Objek Request yang berisi data input.
     * @param  \App\Models\Order  $order  Objek Order yang di-resolve oleh Route Model Binding.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Order $order)
    {
        // Validasi input status.
        // Pastikan 'status' adalah wajib diisi dan merupakan salah satu nilai yang diizinkan.
        $request->validate([
            'status' => [
                'required',
                'string',
                'in:pending,processing,completed,cancelled,shipped,waiting_payment_confirmation,payment_submitted'
            ],
        ]);

        // Perbarui kolom 'status' pada objek Order.
        $order->status = $request->status;
        $order->save(); // Simpan perubahan ke database.

        // Opsional: Tambahkan logika tambahan berdasarkan perubahan status.
        // Contoh: Jika status menjadi 'completed', Anda mungkin ingin mengirim notifikasi ke pengguna.
        // if ($order->status === 'completed') {
        //     // Logika untuk mengirim notifikasi ke pengguna
        //     // Misalnya: Mail::to($order->user->email)->send(new OrderCompleted($order));
        // }

        // Mengalihkan kembali ke halaman sebelumnya (detail pesanan admin) dengan pesan sukses.
        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui menjadi ' . ucfirst(str_replace('_', ' ', $order->status)) . '.');
    }

    public function cancelOrder(Order $order)
    {
        // Pastikan pesanan belum selesai atau sudah dibatalkan sebelumnya
        if ($order->status === 'completed' || $order->status === 'cancelled') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan karena statusnya sudah ' . ucfirst($order->status) . '.');
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()->back()->with('success', 'Pesanan #' . $order->id . ' berhasil dibatalkan.');
    }

    /**
     * Metode ini dapat digunakan untuk memperbarui detail pesanan secara umum (selain status).
     * Jika Anda memiliki formulir terpisah untuk mengedit informasi pesanan lainnya.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    // public function update(Request $request, Order $order)
    // {
    //     // Contoh validasi untuk pembaruan umum
    //     $request->validate([
    //         'customer_name' => 'required|string|max:255',
    //         'phone_number' => 'required|string|max:20',
    //         'shipping_address' => 'required|string|max:500',
    //         // ... tambahkan validasi untuk kolom lain yang ingin diupdate ...
    //     ]);

    //     // Perbarui data pesanan
    //     $order->update($request->all()); // Atau $order->update($request->only(['customer_name', 'phone_number', 'shipping_address']));

    //     return redirect()->back()->with('success', 'Detail pesanan berhasil diperbarui.');
    // }

    /**
     * Menghapus pesanan tertentu dari database.
     *
     * @param  \App\Models\Order  $order  Objek Order yang di-resolve oleh Route Model Binding.
     * @return \Illuminate\Http\RedirectResponse
     */
     public function destroy(Order $order)
    {
        // Opsional: Hapus juga bukti pembayaran terkait jika ada sebelum menghapus order
        if ($order->payment_proof_path) {
            Storage::delete($order->payment_proof_path);
        }

        // Hapus semua item pesanan terkait (jika belum diatur cascade on delete di migrasi)
        $order->orderItems()->delete();

        // Hapus pesanan dari database
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan #' . $order->id . ' berhasil dihapus.');
    }
}
