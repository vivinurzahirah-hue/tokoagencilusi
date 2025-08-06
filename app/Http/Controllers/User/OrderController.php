<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order; // Impor model Order
use App\Models\OrderItem; // Impor model OrderItem (jika diperlukan secara langsung)
use App\Models\Product; // Impor model Product (jika diperlukan secara langsung)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Impor facade Auth
use Illuminate\Support\Facades\Storage; // Impor facade Storage untuk penanganan file
use Illuminate\Support\Facades\DB; // Impor facade DB untuk transaksi
use Illuminate\Support\Facades\Log; // Impor facade Log untuk logging error

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan untuk pengguna yang sedang login.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil semua pesanan milik user yang sedang login
        // Eager load relasi orderItems dan product di dalamnya untuk efisiensi di view
        // Urutkan berdasarkan tanggal pembuatan terbaru
        $orders = Auth::user()->orders()->with('orderItems.product')->latest()->get();

        // Mengirim data pesanan ke view 'user.orders.index'
        return view('user.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan tertentu.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(Order $order)
    {
        // Penting: Pastikan hanya pemilik pesanan yang bisa melihat detailnya
        // Jika user_id pesanan tidak cocok dengan ID user yang sedang login, kembalikan error 403 (Forbidden)
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat detail pesanan ini.');
        }

        // Eager load relasi orderItems dan product di dalamnya untuk efisiensi di view
        $order->load('orderItems.product');

        // Mengirim data pesanan ke view 'user.orders.show'
        return view('user.orders.show', compact('order'));
    }

    /**
     * Menangani unggah bukti pembayaran untuk pesanan transfer.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function uploadPaymentProof(Request $request, Order $order)
    {
        // Debugging: Cek apakah request sampai ke sini dan objek order valid
        // dd('Memasuki uploadPaymentProof', $order->id, $request->all());

        // Pastikan hanya pemilik pesanan yang bisa mengunggah bukti
        if ($order->user_id !== Auth::id()) {
            // dd('User tidak memiliki akses');
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // Pastikan pesanan memenuhi syarat untuk mengunggah bukti pembayaran:
        // 1. Metode pembayaran harus 'transfer'
        // 2. Status pesanan harus 'waiting_payment_confirmation'
        // 3. Belum ada bukti pembayaran yang diunggah sebelumnya
        if ($order->payment_method !== 'transfer' || $order->status !== 'waiting_payment_confirmation' || $order->payment_proof_path) {
            // dd('Pesanan tidak memenuhi syarat untuk upload bukti', $order->payment_method, $order->status, $order->payment_proof_path);
            return redirect()->back()->with('error', 'Pesanan ini tidak memenuhi syarat untuk mengunggah bukti pembayaran.');
        }

        // Validasi input dari form
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Wajib, format gambar, max 2MB
            'reference_number' => 'nullable|string|max:255', // Nomor referensi bersifat opsional
        ]);

        $paymentProofPath = null; // Inisialisasi path bukti pembayaran

        DB::beginTransaction(); // Mulai transaksi database
        try {
            // Jika ada file bukti pembayaran yang diunggah
            if ($request->hasFile('payment_proof')) {
                // Debugging: Cek apakah file terdeteksi oleh Laravel
                // dd('File terdeteksi:', $request->file('payment_proof')->getClientOriginalName());

                // Hapus bukti lama jika ada (jika user mengunggah ulang, meskipun kondisi di atas mencegah ini)
                if ($order->payment_proof_path) {
                    Storage::disk('public')->delete($order->payment_proof_path);
                }
                // Simpan file ke direktori 'payment_proofs' di dalam 'storage/app/public'
                $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
                // Debugging: Cek path yang dihasilkan setelah penyimpanan
                // dd('Path yang disimpan:', $paymentProofPath);
            }

            // Perbarui data pesanan di database
            $order->update([
                'payment_proof_path' => $paymentProofPath, // Simpan path bukti pembayaran
                'reference_number' => $request->reference_number, // Simpan nomor referensi
                // Opsional: Anda bisa mengubah status pesanan di sini setelah bukti diunggah,
                // misalnya menjadi 'payment_submitted' atau tetap 'waiting_payment_confirmation'
                // dan biarkan admin yang mengubahnya secara manual setelah verifikasi.
                // 'status' => 'payment_submitted', // Contoh: Ubah status menjadi 'bukti_terkirim'
            ]);

            // Debugging: Cek nilai path di objek $order setelah update tapi sebelum commit
            // dd('Order setelah update (sebelum commit):', $order->payment_proof_path);

            DB::commit(); // Commit transaksi jika semua berhasil

            // Debugging: Konfirmasi transaksi berhasil
            // dd('Transaksi berhasil di-commit.');

            // Redirect kembali dengan pesan sukses
            return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah. Pesanan Anda akan segera diverifikasi.');

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaksi jika terjadi error
            // Jika file sudah terlanjur diupload sebelum error, hapus file tersebut
            if ($paymentProofPath) {
                Storage::disk('public')->delete($paymentProofPath);
            }
            // Log error untuk debugging lebih lanjut
            Log::error('Gagal mengunggah bukti pembayaran untuk pesanan ID ' . $order->id . ': ' . $e->getMessage());
            // Debugging: Tangkap error transaksi
            // dd('Error saat transaksi atau penyimpanan ke DB:', $e->getMessage());
            // Redirect kembali dengan pesan error
            return redirect()->back()->with('error', 'Gagal mengunggah bukti pembayaran. Silakan coba lagi. Error: ' . $e->getMessage());
        }
    }
}