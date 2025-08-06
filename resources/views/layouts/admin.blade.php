<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- Sesuaikan dengan setup Vite/Mix Anda --}}
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col md:flex-row gap-6">
                <aside class="w-full md:w-64 bg-white rounded-2xl shadow-xl p-6 border border-gray-100 animate__animated animate__fadeInLeft">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Menu Admin</h3>
                    <nav class="space-y-2">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-blue-500 hover:text-white transition ease-in-out duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-md' : '' }}">
                            <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-blue-500 hover:text-white transition ease-in-out duration-150 {{ request()->routeIs('admin.products.*') ? 'bg-blue-600 text-white shadow-md' : '' }}">
                            <i class="fas fa-box-open mr-3"></i> Produk
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-blue-500 hover:text-white transition ease-in-out duration-150 {{ request()->routeIs('admin.orders.*') ? 'bg-blue-600 text-white shadow-md' : '' }}">
                            <i class="fas fa-shopping-cart mr-3"></i> Pesanan
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-blue-500 hover:text-white transition ease-in-out duration-150 {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white shadow-md' : '' }}">
                            <i class="fas fa-users mr-3"></i> Pengguna
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-red-500 hover:text-white transition ease-in-out duration-150">
                                <i class="fas fa-sign-out-alt mr-3"></i> Logout
                            </button>
                        </form>
                    </nav>
                </aside>

                <main class="flex-1 bg-white rounded-2xl shadow-xl p-6 sm:p-8 border border-gray-100 animate__animated animate__fadeInRight">
                    {{-- Pesan Sukses/Error --}}
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-md flex items-center space-x-3 animate__animated animate__fadeInDown" role="alert">
                            <i class="fas fa-check-circle text-2xl"></i>
                            <span class="block sm:inline font-medium">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-md flex items-center space-x-3 animate__animated animate__fadeInDown" role="alert">
                            <i class="fas fa-exclamation-triangle text-2xl"></i>
                            <span class="block sm:inline font-medium">{{ session('error') }}</span>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-md animate__animated animate__fadeInDown" role="alert">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content') {{-- Konten spesifik dari setiap halaman admin akan dirender di sini --}}
                </main>
            </div>
        </div>
    </div>
</body>
</html>