{{-- Pastikan path ini benar --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-receipt text-blue-600 text-4xl"></i> {{-- Icon for order details --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Detail Pesanan #')}}{{ $order->id ?? 'N/A' }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Informasi lengkap tentang pesanan Anda.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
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
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-md animate__animated animate__fadeInDown" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 border border-gray-100 animate__animated animate__fadeInUp">
                {{-- Header Detail Pesanan --}}
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b pb-4 mb-6">
                    <div class="mb-4 sm:mb-0">
                        <h3 class="text-2xl font-bold text-gray-900">Pesanan #{{ $order->id }}</h3>
                        <p class="text-gray-600 mt-1">Dibuat pada: {{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    @php
                        $statusClass = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'processing' => 'bg-blue-100 text-blue-800',
                            'completed' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            'waiting_payment_confirmation' => 'bg-purple-100 text-purple-800',
                            'payment_submitted' => 'bg-orange-100 text-orange-800',
                        ][$order->status] ?? 'bg-gray-100 text-gray-800';
                        $statusText = ucfirst(str_replace('_', ' ', $order->status));
                        $statusIcon = [
                            'pending' => 'fas fa-clock',
                            'processing' => 'fas fa-sync-alt',
                            'completed' => 'fas fa-check-circle',
                            'cancelled' => 'fas fa-times-circle',
                            'waiting_payment_confirmation' => 'fas fa-hourglass-half',
                            'payment_submitted' => 'fas fa-hourglass-start', // Icon for payment proof submitted
                        ][$order->status] ?? 'fas fa-info-circle';
                    @endphp
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-base font-semibold {{ $statusClass }}">
                        <i class="{{ $statusIcon }} mr-2"></i> {{ $statusText }}
                    </span>
                </div>

                {{-- Detail Pembeli dan Pengiriman --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 border-b pb-6">
                    <div>
                        <h4 class="text-xl font-semibold text-gray-800 mb-3 flex items-center"><i class="fas fa-user-circle mr-2 text-blue-500"></i> Informasi Pembeli</h4>
                        <p class="text-gray-700 mb-1"><span class="font-medium">Nama:</span> {{ $order->customer_name }}</p>
                        <p class="text-gray-700 mb-1"><span class="font-medium">Telepon:</span> {{ $order->phone_number }}</p>
                        <p class="text-gray-700"><span class="font-medium">Email:</span> {{ $order->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <h4 class="text-xl font-semibold text-gray-800 mb-3 flex items-center"><i class="fas fa-truck mr-2 text-blue-500"></i> Alamat Pengiriman</h4>
                        <p class="text-gray-700">{{ $order->shipping_address }}</p>
                    </div>
                </div>

                {{-- Detail Item Pesanan --}}
                <div class="mb-8 border-b pb-6">
                    <h4 class="text-xl font-semibold text-gray-800 mb-4 flex items-center"><i class="fas fa-boxes-stacked mr-2 text-blue-500"></i> Item Pesanan</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                            <thead>
                                <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <th class="py-3 px-4 border-b">Produk</th>
                                    <th class="py-3 px-4 border-b text-center">Qty</th>
                                    <th class="py-3 px-4 border-b text-right">Harga Satuan</th>
                                    <th class="py-3 px-4 border-b text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($order->orderItems as $item)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="py-3 px-4 border-b text-gray-800 flex items-center">
                                            {{-- Menambahkan gambar produk jika tersedia --}}
                                            @if ($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-12 h-12 rounded-md object-cover mr-3 border border-gray-200 shadow-sm">
                                            @else
                                                <div class="w-12 h-12 rounded-md bg-gray-200 flex items-center justify-center text-gray-500 text-xl mr-3 border border-gray-200 shadow-sm">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            @endif
                                            {{ $item->product->name ?? 'Produk Dihapus' }} {{-- Menggunakan namakue sesuai skema produk --}}
                                        </td>
                                        <td class="py-3 px-4 border-b text-center text-gray-700">{{ $item->quantity }}</td>
                                        <td class="py-3 px-4 border-b text-right text-gray-700">Rp{{ number_format($item->price) }}</td>
                                        <td class="py-3 px-4 border-b text-right text-gray-800 font-medium">Rp{{ number_format($item->price * $item->quantity) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 px-4 text-center text-gray-600">Tidak ada item pesanan ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-50">
                                    <td colspan="3" class="py-3 px-4 text-right text-base font-semibold text-gray-800">Subtotal Pesanan:</td>
                                    {{-- Mengambil subtotal dari order items secara langsung --}}
                                    <td class="py-3 px-4 text-right text-base font-bold text-gray-900">Rp{{ number_format($order->orderItems->sum(function($item) { return $item->price * $item->quantity; })) }}</td>
                                </tr>
                                {{--<tr>
                                    <td colspan="3" class="py-3 px-4 text-right text-base font-semibold text-gray-800">Biaya Pengiriman:</td>
                                    <td class="py-3 px-4 text-right text-base font-bold text-gray-900">Rp{{ number_format(15000, 0, ',', '.') }}</td> {{-- Asumsi biaya pengiriman tetap 15000 
                                </tr>--}}
                                <tr class="bg-blue-50">
                                    <td colspan="3" class="py-4 px-4 text-right text-xl font-bold text-blue-800">Total Pembayaran:</td>
                                    <td class="py-4 px-4 text-right text-2xl font-extrabold text-blue-800">Rp{{ number_format($order->total_amount) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Detail Pembayaran dan Unggah Bukti --}}
                <div class="mb-8">
                    <h4 class="text-xl font-semibold text-gray-800 mb-3 flex items-center"><i class="fas fa-money-check-dollar mr-2 text-blue-500"></i> Informasi Pembayaran</h4>
                    <p class="text-gray-700 mb-2"><span class="font-medium">Metode Pembayaran:</span> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                    @if ($order->reference_number) {{-- Menampilkan reference_number jika ada --}}
                        <p class="text-gray-700 mb-2"><span class="font-medium">No. Referensi Pembayaran:</span> {{ $order->reference_number }}</p>
                    @endif

                    @if ($order->payment_method === 'transfer')
                        <div class="mt-4 p-4 bg-gray-50 rounded-md border border-gray-200">
                            <p class="text-base text-gray-700 mb-2 font-semibold">Instruksi Pembayaran:</p>
                            <ul class="space-y-1 text-sm font-medium">
                                <li class="text-gray-800"><span class="text-gray-600">Bank BCA:</span> <span class="text-blue-700 font-bold">1234567890</span> (a.n. PT Aqua Sejahtera)</li>
                                <li class="text-gray-800"><span class="text-gray-600">Bank Mandiri:</span> <span class="text-blue-700 font-bold">0987654321</span> (a.n. PT Aqua Sejahtera)</li>
                            </ul>
                            <p class="mt-3 text-sm text-gray-600"><i class="fas fa-info-circle mr-1"></i> Pastikan jumlah transfer sesuai dengan <span class="font-bold">Total Pembayaran</span> Anda.</p>
                        </div>

                        {{-- Form Unggah Bukti Pembayaran --}}
                        @if ($order->status === 'waiting_payment_confirmation' && !$order->payment_proof_path)
                            {{--<div class="mt-6 p-6 bg-blue-50 rounded-lg border border-blue-200 shadow-inner animate__animated animate__fadeInUp">
                                <h5 class="text-lg font-semibold text-blue-800 mb-4 flex items-center"><i class="fas fa-upload mr-2"></i> Unggah Bukti Pembayaran</h5>
                                {{-- Ganti action URL jika route Anda berbeda 
                                <form action="{{ route('user.orders.uploadPaymentProof', $order) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="payment_proof" class="block text-sm font-medium text-gray-700 mb-2">Pilih File Bukti Pembayaran:</label>
                                        <input type="file" name="payment_proof" id="payment_proof" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                                        @error('payment_proof')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit" class="inline-flex items-center px-5 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                                        <i class="fas fa-paper-plane mr-2"></i> Kirim Bukti Pembayaran
                                    </button>
                                </form>
                            </div>
                        @elseif ($order->payment_proof_path)
                            {{-- Tampilan setelah bukti pembayaran diunggah 
                            <div class="mt-6 p-6 bg-green-50 rounded-lg border border-green-200 shadow-inner animate__animated animate__fadeInUp">
                                <h5 class="text-lg font-semibold text-green-800 mb-4 flex items-center"><i class="fas fa-check-circle mr-2"></i> Bukti Pembayaran Sudah Diunggah</h5>
                                <p class="text-gray-700 mb-3">Bukti pembayaran Anda telah berhasil diunggah.</p>
                                <a href="{{ Storage::url($order->payment_proof_path) }}" target="_blank" class="inline-flex items-center px-5 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                                    <i class="fas fa-image mr-2"></i> Lihat Bukti Pembayaran
                                </a>--}}
                                @if ($order->status === 'payment_submitted')
                                    <p class="mt-3 text-sm text-green-700">Menunggu konfirmasi pembayaran dari admin.</p>
                                @endif
                            </div>
                        @endif
                    @else
                        <p class="text-gray-700 mt-2">Pesanan ini menggunakan metode pembayaran <span class="font-bold">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>.</p>
                    @endif
                </div>

                {{-- Tombol Kembali --}}
                <div class="mt-8 text-center">
                    <a href="{{ route('user.orders.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-200 border border-gray-300 rounded-lg font-semibold text-gray-700 text-lg hover:bg-gray-300 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Riwayat Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        {{-- Animate.css for subtle animations --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        {{-- Font Awesome for Icons --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>