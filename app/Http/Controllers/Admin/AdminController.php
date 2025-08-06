<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product; // Pastikan mengimpor model
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Jika ingin menampilkan nama user

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        
        // Menggunakan kolom 'status' (bukan 'status_pembayaran')
        $pendingOrders = Order::where('status', 'pending')->count(); 
        
        // Menggunakan kolom 'status' dan 'total_amount' (bukan 'totalharga')
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount'); 

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'totalRevenue'
        ));
    }

    public function show(Order $order)
    {
    $order->load('items.product', 'user'); // Pastikan 'items.product' dan 'user' di-load
    return view('admin.orders.show', compact('order'));
    }
}