{{-- Pastikan path ini benar --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-box-archive text-blue-600 text-4xl"></i> {{-- Icon for order history --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Riwayat Pesanan Saya') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Lihat semua pesanan yang telah Anda buat dan lacak statusnya.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Success/Error Messages --}}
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

            @if ($orders->isEmpty())
                <div class="text-center py-20 bg-white rounded-2xl shadow-xl border border-gray-100 animate__animated animate__fadeInUp">
                    <p class="text-3xl text-gray-600 font-semibold mb-4">
                        <i class="fas fa-box-open text-6xl mb-4 text-gray-400"></i><br> {{-- Changed icon for empty orders --}}
                        Anda Belum Memiliki Pesanan
                    </p>
                    <p class="text-gray-500 text-lg mb-6">Mulai belanja dan buat pesanan pertama Anda!</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white text-lg hover:bg-blue-700 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                        <i class="fas fa-store mr-2"></i>Jelajahi Produk
                    </a>
                </div>
            @else
                <div class="space-y-8">
                    @foreach ($orders as $order)
                        <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 ease-in-out transform hover:-translate-y-1 overflow-hidden border border-gray-100 p-6 sm:p-8 animate__animated animate__fadeInUp animate__delay-{{ $loop->iteration * 0.1 }}s">
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b pb-4 mb-4">
                                <div class="mb-4 md:mb-0">
                                    <h3 class="text-xl font-bold text-gray-900">
                                        Pesanan #{{ $order->id }}
                                        <span class="text-sm font-medium text-gray-500 ml-2">({{ $order->created_at->format('d M Y, H:i') }})</span>
                                    </h3>
                                    <p class="text-lg font-semibold text-blue-700 mt-1">Total: Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                </div>
                                <div class="flex flex-wrap gap-3 items-center justify-end"> {{-- Added flex-wrap and gap for better spacing --}}
                                    {{-- Status Badge --}}
                                    @php
                                        $statusClass = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                            'waiting_payment_confirmation' => 'bg-purple-100 text-purple-800',
                                        ][$order->status] ?? 'bg-gray-100 text-gray-800';

                                        $statusText = ucfirst(str_replace('_', ' ', $order->status));
                                        $statusIcon = [
                                            'pending' => 'fas fa-clock',
                                            'processing' => 'fas fa-sync-alt',
                                            'completed' => 'fas fa-check-circle',
                                            'cancelled' => 'fas fa-times-circle',
                                            'waiting_payment_confirmation' => 'fas fa-hourglass-half',
                                        ][$order->status] ?? 'fas fa-info-circle';
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $statusClass }}">
                                        <i class="{{ $statusIcon }} mr-2"></i> {{ $statusText }}
                                    </span>

                                    {{-- Tombol Unggah Bukti Pembayaran (kondisional) --}}
                                    {{--@if ($order->payment_method === 'transfer' && $order->status === 'waiting_payment_confirmation' && !$order->payment_proof_path)
                                        <a href="{{ route('user.orders.show', ['order' => $order->id, 'action' => 'upload_proof']) }}" {{-- Redirect to detail page with upload prompt 
                                           class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                                            <i class="fas fa-upload mr-2"></i> Unggah Bukti
                                        </a>
                                    @elseif ($order->payment_method === 'transfer' && $order->payment_proof_path)
                                        {{-- Tombol Lihat Bukti Pembayaran (jika sudah diunggah) 
                                        <a href="{{ Storage::url($order->payment_proof_path) }}" target="_blank"
                                           class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                                            <i class="fas fa-image mr-2"></i> Lihat Bukti
                                        </a>
                                    @endif--}}

                                    {{-- Link to view order details --}}
                                    <a href="{{ route('user.orders.show', $order) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                                        <i class="fas fa-eye mr-2"></i>Lihat Detail
                                    </a>
                                </div>
                            </div>

                            {{-- Order Items Preview (Enhanced with grid for images) --}}
                            @if ($order->orderItems->count() > 0)
                                <div class="mb-4">
                                    <p class="font-semibold text-gray-800 mb-3">Item Pesanan:</p>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                                        @foreach ($order->orderItems->take(5) as $item) {{-- Show up to 5 items with images --}}
                                            <div class="flex flex-col items-center text-center">
                                                <div class="w-16 h-16 rounded-md overflow-hidden border border-gray-200 shadow-sm mb-1">
                                                    @if ($item->product && $item->product->image) {{-- Menggunakan 'photo' --}}
                                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover"> {{-- Menggunakan 'namakue' --}}
                                                    @else
                                                        <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500 text-2xl">
                                                            <i class="fas fa-box"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <span class="text-xs text-gray-700 font-medium line-clamp-2">{{ $item->product->name ?? 'Produk Dihapus' }}</span> {{-- Menggunakan 'namakue' --}}
                                                <span class="text-xs text-gray-500">({{ $item->quantity }}x)</span>
                                            </div>
                                        @endforeach
                                        @if ($order->orderItems->count() > 5)
                                            <div class="flex items-center justify-center w-16 h-16 rounded-md bg-gray-100 text-gray-500 text-xs font-bold border border-gray-200 shadow-sm">
                                                +{{ $order->orderItems->count() - 5 }} lainnya
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            {{-- Delivery Info Summary --}}
                            <div class="mt-6 border-t pt-4 text-sm text-gray-700">
                                <p class="mb-2"><span class="font-semibold text-gray-800">Nama Penerima:</span> {{ $order->customer_name }}</p>
                                <p class="mb-2"><span class="font-semibold text-gray-800">Nomor Telepon:</span> {{ $order->phone_number }}</p>
                                <p class="mb-2"><span class="font-semibold text-gray-800">Alamat Pengiriman:</span> {{ $order->shipping_address }}</p>
                                <p><span class="font-semibold text-gray-800">Metode Pembayaran:</span> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p> {{-- Format payment method --}}
                                @if ($order->payment_method === 'transfer' && $order->reference_number)
                                    <p class="mt-1"><span class="font-semibold text-gray-800">No. Referensi Pembayaran:</span> {{ $order->reference_number }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

            @endif
        </div>
    </div>

    @push('styles')
        {{-- Animate.css for subtle animations --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        {{-- Font Awesome for Icons --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>