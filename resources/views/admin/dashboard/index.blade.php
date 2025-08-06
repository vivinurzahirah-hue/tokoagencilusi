@extends('layouts.admin') {{-- Menggunakan layout admin yang baru --}}

@section('content')
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-tachometer-alt text-blue-600 text-4xl"></i>
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Dashboard Admin') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Ringkasan cepat dan statistik penting aplikasi Anda.</p>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Card Total Pengguna --}}
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 flex items-center justify-between animate__animated animate__fadeInUp animate__delay-0-5s">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Total Pengguna</h3>
                <p class="text-4xl font-extrabold text-indigo-600 mt-2">{{ $totalUsers }}</p>
            </div>
            <i class="fas fa-users text-indigo-400 text-5xl opacity-20"></i>
        </div>

        {{-- Card Total Produk --}}
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 flex items-center justify-between animate__animated animate__fadeInUp animate__delay-0-7s">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Total Produk</h3>
                <p class="text-4xl font-extrabold text-green-600 mt-2">{{ $totalProducts }}</p>
            </div>
            <i class="fas fa-box-open text-green-400 text-5xl opacity-20"></i>
        </div>

        {{-- Card Total Pesanan --}}
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 flex items-center justify-between animate__animated animate__fadeInUp animate__delay-0-9s">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Total Pesanan</h3>
                <p class="text-4xl font-extrabold text-yellow-600 mt-2">{{ $totalOrders }}</p>
            </div>
            <i class="fas fa-shopping-cart text-yellow-400 text-5xl opacity-20"></i>
        </div>

        {{-- Card Pendapatan Total --}}
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 flex items-center justify-between animate__animated animate__fadeInUp animate__delay-1-1s">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Pendapatan Total</h3>
                <p class="text-4xl font-extrabold text-purple-600 mt-2">Rp{{ number_format($totalRevenue,) }}</p>
            </div>
            <i class="fas fa-money-bill-wave text-purple-400 text-5xl opacity-20"></i>
        </div>
    </div>

    {{-- Bagian Pesanan Tertunda / Aktivitas Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 animate__animated animate__fadeInUp animate__delay-1-3s">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b">Pesanan Menunggu Verifikasi</h3>
            @if ($pendingOrders > 0)
                <p class="text-gray-700 text-lg mb-4">Ada <span class="font-bold text-red-600">{{ $pendingOrders }}</span> pesanan yang menunggu konfirmasi pembayaran atau verifikasi.</p>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="inline-flex items-center px-6 py-3 bg-red-600 border border-transparent rounded-lg font-semibold text-white text-lg hover:bg-red-700 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                    <i class="fas fa-hourglass-half mr-2"></i> Lihat Pesanan Pending
                </a>
            @else
                <p class="text-gray-700 text-lg">Tidak ada pesanan yang menunggu verifikasi saat ini. Semua beres!</p>
                <i class="fas fa-check-circle text-green-500 text-4xl mt-4"></i>
            @endif
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 animate__animated animate__fadeInUp animate__delay-1-5s">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b">Aksi Cepat</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white text-md hover:bg-blue-700 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                    <i class="fas fa-plus-circle mr-2"></i> Tambah Produk Baru
                </a>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-semibold text-white text-md hover:bg-indigo-700 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                    <i class="fas fa-list-alt mr-2"></i> Kelola Pesanan
                </a>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-purple-600 border border-transparent rounded-lg font-semibold text-white text-md hover:bg-purple-700 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                    <i class="fas fa-users-cog mr-2"></i> Kelola Pengguna
                </a>
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-teal-600 border border-transparent rounded-lg font-semibold text-white text-md hover:bg-teal-700 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                    <i class="fas fa-tags mr-2"></i> Kelola Produk
                </a>
            </div>
        </div>
    </div>
@endsection