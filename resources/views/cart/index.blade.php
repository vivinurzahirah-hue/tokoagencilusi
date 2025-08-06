<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-shopping-cart text-blue-600 text-4xl"></i> {{-- Icon for cart --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Keranjang Belanja Anda') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Periksa kembali pesanan Anda sebelum melanjutkan ke pembayaran.</p>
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

            {{-- Check if cart has items --}}
            @if (session('cart') && count(session('cart')) > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate__animated animate__fadeInUp">
                    {{-- Cart Items List (2/3 width on large screens) --}}
                    <div class="lg:col-span-2 bg-white rounded-2xl shadow-xl p-6 sm:p-8 border border-gray-100">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Isi Keranjang Anda</h3>

                        @php $total = 0 @endphp
                        @foreach (session('cart') as $id => $details)
                            @php $total += $details['price'] * $details['quantity'] @endphp
                            <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6 py-4 border-b last:border-b-0 border-gray-100 animate__animated animate__fadeInRight animate__delay-{{ $loop->iteration * 0.1 }}s">
                                {{-- Product Image --}}
                                <div class="w-28 h-28 flex-shrink-0 rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                                    @if (isset($details['image']) && $details['image']) {{-- Menggunakan 'photo' --}}
                                        <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] ?? 'Produk' }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500">
                                            <i class="fas fa-box text-4xl"></i> {{-- Ikon umum untuk produk --}}
                                        </div>
                                    @endif
                                </div>

                                {{-- Product Info --}}
                                <div class="flex-grow text-center sm:text-left">
                                    <h4 class="text-xl font-semibold text-gray-900 mb-1">{{ $details['name'] ?? 'Nama Produk Tidak Tersedia' }}</h4> {{-- Menggunakan 'namakue' --}}
                                    <p class="text-gray-600 text-base">Harga Satuan: Rp{{ number_format($details['price'], 0, ',', '.') }}</p>
                                    <p class="text-gray-800 font-bold text-lg mt-1">Subtotal: Rp{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
                                </div>

                                {{-- Quantity Control & Remove --}}
                                <div class="flex items-center space-x-4 mt-4 sm:mt-0">
                                    <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center">
                                        @csrf
                                        @method('PUT') {{-- Menggunakan PUT method untuk update --}}
                                        <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" max="{{ $details['stock'] ?? 99 }}" {{-- Asumsi 'stock' tersedia --}}
                                            class="w-24 text-center border-gray-300 rounded-lg shadow-sm text-lg py-2 focus:border-blue-500 focus:ring-blue-500 transition duration-150 ease-in-out"
                                            onchange="this.form.submit()"> {{-- Auto-submit on change --}}
                                    </form>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-3 text-red-600 hover:text-red-800 rounded-full hover:bg-red-50 transition duration-150 ease-in-out shadow-md" title="Hapus dari Keranjang">
                                            <i class="fas fa-trash-alt text-xl"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-8 flex justify-end animate__animated animate__fadeInUp animate__delay-0-5s">
                            <form action="{{ route('cart.clear') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-6 py-3 bg-red-600 border border-transparent rounded-lg font-semibold text-white text-base uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg transform hover:scale-105" onclick="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">
                                    <i class="fas fa-trash-alt mr-2"></i>Kosongkan Keranjang
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Order Summary (1/3 width on large screens) --}}
                    <div class="lg:col-span-1 bg-white rounded-2xl shadow-xl p-6 sm:p-8 border border-gray-100 sticky top-8 self-start animate__animated animate__fadeInRight animate__delay-0-2s"> {{-- Sticky for better UX --}}
                        <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Ringkasan Pesanan</h3>

                        <div class="space-y-4 text-lg">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700">Total Item:</span>
                                <span class="font-semibold">{{ array_sum(array_column(session('cart'), 'quantity')) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-2xl font-bold text-gray-800 border-t pt-4">
                                <span>Total:</span>
                                <span class="text-blue-700">
                                    Rp{{ number_format($total) }} {{-- Menggunakan variabel $total yang sudah dihitung --}}
                                </span>
                            </div>
                        </div>

                        {{-- Tombol Lanjut Pembayaran (Perbaikan: Menggunakan GET) --}}
                        <div class="mt-8">
                            <a href="{{ route('checkout.index') }}" class="inline-flex items-center justify-center w-full px-8 py-4
                                        bg-blue-600 border border-transparent rounded-full
                                        font-bold text-white text-xl
                                        shadow-lg hover:shadow-xl
                                        focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-offset-2
                                        transition ease-in-out duration-300
                                        transform hover:scale-105 active:scale-95
                                        hover:bg-blue-700">
                                <i class="fas fa-credit-card mr-3"></i> Lanjut Pembayaran
                            </a>
                        </div>

                        <a href="{{ route('products.index') }}" class="mt-4 block text-blue-600 hover:text-blue-800 font-medium text-center transition duration-150 ease-in-out">
                            <i class="fas fa-arrow-left mr-2"></i>Lanjut Belanja
                        </a>
                    </div>
                </div>
            @else
                {{-- Empty Cart Message --}}
                <div class="text-center py-20 bg-white rounded-2xl shadow-xl border border-gray-100 animate__animated animate__fadeInUp">
                    <p class="text-3xl text-gray-600 font-semibold mb-4">
                        <i class="fas fa-shopping-basket text-6xl mb-4 text-gray-400"></i><br>
                        Keranjang Anda Kosong
                    </p>
                    <p class="text-gray-500 text-lg mb-6">Mulai isi keranjang Anda dengan produk-produk favorit kami!</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white text-lg hover:bg-blue-700 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                        <i class="fas fa-store mr-2"></i>Mulai Belanja Sekarang
                    </a>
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