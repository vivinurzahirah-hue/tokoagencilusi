<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\User\OrderController as UserOrderController; // Alias untuk OrderController di namespace User

// Admin Controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController; // <-- Alias untuk ProductController Admin
use App\Http\Controllers\Admin\OrderController as AdminOrderController;     // <-- Alias untuk OrderController Admin
use App\Http\Controllers\Admin\UserController as AdminUserController;     // <-- Alias untuk UserController Admin


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route utama yang mungkin diakses oleh semua (termasuk non-admin)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [HomeController::class, 'index'])->name('products.index'); // Beri nama 'home' jika ini adalah halaman beranda Anda

// Rute untuk Halaman Statis Baru
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');


Route::get('/dashboard', function () {
    // Jika admin login, arahkan ke admin dashboard
    if (Auth::check() && Auth::user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard'); // Dashboard default untuk user biasa
})->middleware(['auth', 'verified'])->name('dashboard');


// Grup Rute yang hanya bisa diakses oleh PENGGUNA BIASA (bukan admin)
// Admin akan dialihkan jika mencoba mengakses rute ini
Route::middleware(['auth', 'not.admin'])->group(function () {
    // Rute Produk
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

    // Rute Keranjang
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Rute Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'processCheckout'])->name('checkout.process');

    // Rute Pesanan Saya (User Orders)
    Route::get('/my-orders', [UserOrderController::class, 'index'])->name('user.orders.index');
    Route::get('/my-orders/{order}', [UserOrderController::class, 'show'])->name('user.orders.show');
    Route::post('/my-orders/{order}/upload-proof', [UserOrderController::class, 'uploadPaymentProof'])->name('user.orders.uploadPaymentProof');
});


// Rute untuk Profile (bisa diakses oleh admin dan user)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Rute untuk Admin Dashboard (hanya bisa diakses oleh admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Manajemen Produk Admin
    // Menggunakan alias AdminProductController
    Route::resource('products', AdminProductController::class);

    // Manajemen Pesanan Admin
    // Menggunakan alias AdminOrderController
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    // Tambahkan rute untuk membatalkan pesanan
    // Gunakan PUT karena ini adalah aksi yang mengubah status
    Route::put('orders/{order}/cancel', [AdminOrderController::class, 'cancelOrder'])->name('orders.cancel');

    // Rute untuk menghapus pesanan (dibahas di bagian berikutnya)
    Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    // Manajemen Pengguna Admin
    // Menggunakan alias AdminUserController
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
});


// Rute autentikasi Laravel Breeze/Jetstream
require __DIR__.'/auth.php';