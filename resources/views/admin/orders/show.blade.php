<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-receipt text-blue-600 text-4xl"></i> {{-- Icon for order details --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Detail Pesanan #') . $order->id }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Informasi lengkap tentang pesanan ini.</p>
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
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    {{-- Informasi Pesanan --}}
                    <div class="lg:col-span-1 p-6 bg-blue-50 rounded-lg border border-blue-200 shadow-sm animate__animated animate__fadeInLeft animate__delay-0-2s">
                        <h3 class="font-bold text-xl text-blue-800 mb-4 flex items-center">
                            <i class="fas fa-info-circle mr-3 text-blue-600"></i> Informasi Pesanan
                        </h3>
                        <p class="text-gray-700 mb-2"><span class="font-semibold">ID Pesanan:</span> #{{ $order->id }}</p>
                        <p class="text-gray-700 mb-2"><span class="font-semibold">Total Jumlah:</span> <span class="text-lg font-bold text-blue-700">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span></p>
                        <p class="text-gray-700 mb-2 flex items-center">
                            <span class="font-semibold mr-2">Status:</span>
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
                            @endphp
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $statusClass }}">
                                {{ $statusText }}
                            </span>
                        </p>
                        <p class="text-gray-700 mb-2"><span class="font-semibold">Tanggal Pesan:</span> {{ $order->created_at->format('d M Y H:i:s') }}</p>
                        <p class="text-gray-700"><span class="font-semibold">Terakhir Diperbarui:</span> {{ $order->updated_at->format('d M Y H:i:s') }}</p>
                    </div>

                    {{-- Informasi Pelanggan dan Pengiriman --}}
                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 bg-green-50 rounded-lg border border-green-200 shadow-sm animate__animated animate__fadeInRight animate__delay-0-4s">
                            <h3 class="font-bold text-xl text-green-800 mb-4 flex items-center">
                                <i class="fas fa-user-circle mr-3 text-green-600"></i> Informasi Pelanggan
                            </h3>
                            <p class="text-gray-700 mb-2"><span class="font-semibold">Nama:</span> {{ $order->customer_name ?? $order->user->name ?? 'N/A' }}</p>
                            <p class="text-gray-700 mb-2"><span class="font-semibold">Email:</span> {{ $order->user->email ?? 'N/A' }}</p>
                            <p class="text-gray-700"><span class="font-semibold">Telepon:</span> {{ $order->phone_number ?? 'N/A' }}</p>
                        </div>
                        <div class="p-6 bg-purple-50 rounded-lg border border-purple-200 shadow-sm animate__animated animate__fadeInRight animate__delay-0-6s">
                            <h3 class="font-bold text-xl text-purple-800 mb-4 flex items-center">
                                <i class="fas fa-truck mr-3 text-purple-600"></i> Alamat Pengiriman
                            </h3>
                            <p class="text-gray-700">{{ $order->shipping_address ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Update Status Pesanan --}}
                <div class="p-6 bg-white rounded-lg border border-gray-100 shadow-md mb-8 animate__animated animate__fadeInUp animate__delay-0-8s">
                    <h3 class="font-bold text-xl text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-sync-alt mr-3 text-gray-600"></i> Perbarui Status Pesanan
                    </h3>
                    {{-- Perbaikan: Menggunakan route admin.orders.updateStatus --}}
                    <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                        @csrf
                        @method('PUT') {{-- Penting: Menggunakan metode PUT --}}

                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Pilih Status</label>
                            <select id="status" name="status" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="waiting_payment_confirmation" {{ $order->status == 'waiting_payment_confirmation' ? 'selected' : '' }}>Waiting Payment Confirmation</option>
                                <option value="payment_submitted" {{ $order->status == 'payment_submitted' ? 'selected' : '' }}>Payment Submitted</option>
                                {{-- Tambahkan status lain jika ada, misal 'shipped' --}}
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white text-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i> Perbarui Status
                        </button>
                    </form>
                </div>

                {{-- Item Pesanan --}}
                <div class="p-6 bg-white rounded-lg border border-gray-100 shadow-md mb-8 animate__animated animate__fadeInUp animate__delay-1s">
                    <h3 class="font-bold text-xl text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-boxes mr-3 text-gray-600"></i> Item Pesanan
                    </h3>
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
                                @forelse ($order->orderItems as $item) {{-- Pastikan relasi di model Order adalah 'orderItems' --}}
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="py-3 px-4 border-b text-gray-800 flex items-center">
                                            <div class="flex-shrink-0">
                                                @if ($item->product && $item->product->image) {{-- Menggunakan 'photo' dan 'nama' --}}
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="h-16 w-16 object-cover rounded-md shadow-sm border border-gray-200">
                                                @else
                                                    <div class="h-16 w-16 bg-gray-200 rounded-md flex items-center justify-center text-gray-500 text-xl">
                                                        <i class="fas fa-box"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="ml-3">
                                                <p class="font-semibold text-gray-900 text-lg">{{ $item->product->name ?? 'Produk Dihapus' }}</p>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 border-b text-center text-gray-700">{{ $item->quantity }}</td>
                                        <td class="py-3 px-4 border-b text-right text-gray-700">Rp{{ number_format($item->pric) }}</td>
                                        <td class="py-3 px-4 border-b text-right text-gray-900 font-bold">Rp{{ number_format($item->quantity * $item->price) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 px-4 text-center text-gray-600">Tidak ada item di pesanan ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-50">
                                    <td colspan="3" class="py-3 px-4 text-right text-base font-semibold text-gray-800">Subtotal Belanja:</td>
                                    <td class="py-3 px-4 text-right text-gray-900 font-bold">Rp{{ number_format($order->orderItems->sum(function($item) { return $item->price * $item->quantity; })) }}</td>
                                </tr>
                                {{--<tr>
                                    <td colspan="3" class="py-3 px-4 text-right text-base font-semibold text-gray-800">Biaya Pengiriman:</td>
                                    <td class="py-3 px-4 text-right text-gray-900 font-bold">Rp{{ number_format(15000, 0, ',', '.') }}</td> {{-- Asumsi biaya pengiriman tetap 15000 
                                </tr>--}}
                                <tr class="bg-blue-50">
                                    <td colspan="3" class="py-4 px-4 text-right text-xl font-extrabold text-blue-700">Total Pembayaran:</td>
                                    <td class="py-4 px-4 text-right text-2xl font-extrabold text-blue-800">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Detail Pembayaran (termasuk bukti pembayaran jika ada) --}}
                <div class="p-6 bg-white rounded-lg border border-gray-100 shadow-md mb-8 animate__animated animate__fadeInUp animate__delay-1-2s">
                    <h3 class="font-bold text-xl text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-wallet mr-3 text-gray-600"></i> Informasi Pembayaran
                    </h3>
                    <p class="text-gray-700 mb-4"><span class="font-semibold">Metode Pembayaran:</span> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>

                    @if ($order->payment_method === 'transfer')
                        <div class="mt-4 p-4 bg-gray-50 rounded-md border border-gray-200">
                            <p class="text-base text-gray-700 mb-2">Transfer ke salah satu rekening berikut:</p>
                            <ul class="space-y-1 text-sm font-medium">
                                <li class="text-gray-800"><span class="text-gray-600">Bank BCA:</span> <span class="text-blue-700">1234567890</span> (a.n. PT Aqua Sejahtera)</li>
                                <li class="text-gray-800"><span class="text-gray-600">Bank Mandiri:</span> <span class="text-blue-700">0987654321</span> (a.n. PT Aqua Sejahtera)</li>
                            </ul>
                            <p class="mt-3 text-sm text-gray-600">*Pastikan jumlah transfer sesuai dengan total pesanan.</p>
                        </div>

                        {{-- Tampilan Bukti Pembayaran (jika sudah diunggah) --}}
                        {{--@if ($order->payment_proof_path)
                            <div class="mt-6 p-6 bg-green-50 rounded-lg border border-green-200 shadow-inner">
                                <h5 class="text-lg font-semibold text-green-800 mb-4 flex items-center"><i class="fas fa-check-circle mr-2"></i> Bukti Pembayaran Telah Diunggah</h5>
                                <p class="text-gray-700 mb-3">Bukti pembayaran telah diunggah oleh pelanggan.</p>
                                <a href="{{ Storage::url($order->payment_proof_path) }}" target="_blank" class="inline-flex items-center px-5 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                                    <i class="fas fa-image mr-2"></i> Lihat Bukti Pembayaran
                                </a>
                                @if ($order->status === 'payment_submitted')
                                    <p class="mt-3 text-sm text-green-700">Menunggu konfirmasi pembayaran dari admin.</p>
                                @endif
                            </div>
                        @else
                            <div class="mt-6 p-6 bg-yellow-50 rounded-lg border border-yellow-200 shadow-inner">
                                <h5 class="text-lg font-semibold text-yellow-800 mb-4 flex items-center"><i class="fas fa-exclamation-triangle mr-2"></i> Bukti Pembayaran Belum Diunggah</h5>
                                <p class="text-gray-700 mb-3">Pelanggan belum mengunggah bukti pembayaran untuk pesanan ini.</p>
                            </div>
                        @endif--}}
                    @else {{-- Jika metode pembayaran bukan 'transfer' (misal: COD) --}}
                        <p class="text-gray-700 mt-2">Pesanan ini menggunakan metode pembayaran <span class="font-bold">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>. Bukti pembayaran tidak diperlukan.</p>
                    @endif
                </div>

                {{-- Tombol Kembali --}}
                <div class="mt-8 text-center animate__animated animate__fadeInUp animate__delay-1-4s">
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-8 py-3
                                                    bg-gray-700 border border-transparent rounded-full
                                                    font-bold text-white text-lg
                                                    shadow-md hover:shadow-lg
                                                    focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2
                                                    transition ease-in-out duration-200
                                                    transform hover:scale-105 active:scale-95
                                                    hover:bg-gray-800">
                        <i class="fas fa-arrow-left mr-3"></i> Kembali ke Daftar Pesanan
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