<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-credit-card text-blue-600 text-4xl"></i> {{-- Icon for payment --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Lanjutkan Pembayaran') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Lengkapi detail pengiriman dan pilih metode pembayaran untuk pesanan Anda.</p>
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
                <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Detail Pengiriman & Pembayaran</h3>

                {{-- Penting: Tambahkan enctype="multipart/form-data" untuk upload file --}}
                <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Section: Alamat Pengiriman --}}
                    <div class="mb-8 p-6 bg-blue-50 rounded-lg border border-blue-200 animate__animated animate__fadeInUp animate__delay-1s">
                        <h4 class="text-xl font-semibold text-blue-800 mb-4 flex items-center">
                            <i class="fas fa-map-marker-alt mr-3 text-blue-600"></i> Alamat Pengiriman
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', Auth::user()->name ?? '') }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nama_lengkap') border-red-500 @enderror" required>
                                @error('nama_lengkap') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="nomor_telepon" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                                <input type="tel" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', Auth::user()->phone ?? '') }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nomor_telepon') border-red-500 @enderror" required>
                                @error('nomor_telepon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div class="mt-4">
                            <label for="alamat_lengkap" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('alamat_lengkap') border-red-500 @enderror" required>{{ old('alamat_lengkap', Auth::user()->address ?? '') }}</textarea>
                            @error('alamat_lengkap') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label for="kota" class="block text-sm font-medium text-gray-700 mb-1">Kota</label>
                                <input type="text" id="kota" name="kota" value="{{ old('kota', Auth::user()->city ?? '') }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kota') border-red-500 @enderror" required>
                                @error('kota') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="kode_pos" class="block text-sm font-medium text-gray-700 mb-1">Kode Pos</label>
                                <input type="text" id="kode_pos" name="kode_pos" value="{{ old('kode_pos', Auth::user()->postal_code ?? '') }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kode_pos') border-red-500 @enderror" required>
                                @error('kode_pos') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Section: Metode Pembayaran --}}
                    <div class="mb-8 p-6 bg-green-50 rounded-lg border border-green-200 animate__animated animate__fadeInUp animate__delay-1-2s">
                        <h4 class="text-xl font-semibold text-green-800 mb-4 flex items-center">
                            <i class="fas fa-wallet mr-3 text-green-600"></i> Pilih Metode Pembayaran
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <input type="radio" id="payment_cod" name="payment_method" value="cod" class="form-radio text-blue-600 focus:ring-blue-500 h-5 w-5" checked onchange="togglePaymentDetails()">
                                <label for="payment_cod" class="ml-3 text-lg font-medium text-gray-800 cursor-pointer">
                                    Cash On Delivery (COD) <span class="text-gray-500 text-sm">(Bayar di tempat saat barang tiba)</span>
                                </label>
                            </div>
                            <div>
                                <input type="radio" id="payment_transfer" name="payment_method" value="transfer" class="form-radio text-blue-600 focus:ring-blue-500 h-5 w-5" onchange="togglePaymentDetails()">
                                <label for="payment_transfer" class="ml-3 text-lg font-medium text-gray-800 cursor-pointer">
                                    Transfer Bank <span class="text-gray-500 text-sm">(Pembayaran melalui transfer bank)</span>
                                </label>
                            </div>
                        </div>

                        {{-- Transfer Bank Details (hidden by default) --}}
                        <div id="transfer_details" class="mt-6 p-4 bg-gray-50 rounded-md border border-gray-200 hidden animate__animated animate__fadeInUp">
                            <p class="text-base text-gray-700 mb-3">Silakan transfer total pembayaran ke salah satu rekening berikut:</p>
                            <ul class="space-y-2 font-medium">
                                <li class="text-gray-800 flex flex-wrap items-center">
                                    <span class="text-gray-600">Bank BCA:</span>
                                    <span class="block lg:inline-block ml-0 lg:ml-2 text-blue-700 text-lg font-bold">1234567890</span>
                                    <span class="block lg:inline-block ml-0 lg:ml-2 text-gray-600 text-sm">(a.n. PT Aqua Sejahtera)</span>
                                    <button type="button" onclick="copyToClipboard('1234567890')" class="ml-auto lg:ml-2 px-3 py-1 bg-gray-200 rounded-md text-gray-700 text-xs hover:bg-gray-300 transition duration-150 transform hover:scale-105">Copy</button>
                                </li>
                                <li class="text-gray-800 flex flex-wrap items-center">
                                    <span class="text-gray-600">Bank Mandiri:</span>
                                    <span class="block lg:inline-block ml-0 lg:ml-2 text-blue-700 text-lg font-bold">0987654321</span>
                                    <span class="block lg:inline-block ml-0 lg:ml-2 text-gray-600 text-sm">(a.n. PT Aqua Sejahtera)</span>
                                    <button type="button" onclick="copyToClipboard('0987654321')" class="ml-auto lg:ml-2 px-3 py-1 bg-gray-200 rounded-md text-gray-700 text-xs hover:bg-gray-300 transition duration-150 transform hover:scale-105">Copy</button>
                                </li>
                                {{-- Tambahkan rekening bank lain jika ada --}}
                            </ul>
                            <p class="mt-4 text-sm text-gray-600">
                                <i class="fas fa-info-circle mr-1"></i> Pastikan jumlah transfer sesuai dengan total pesanan Anda untuk mempercepat verifikasi.
                            </p>
                        </div>

                        {{-- Section: Bukti Pembayaran (Ditampilkan hanya jika Transfer Bank dipilih) --}}
                        <div id="transfer_details" class="mt-6 p-4 bg-gray-50 rounded-md border border-gray-200 hidden animate__animated animate__fadeInUp">
                            {{-- Konten detail transfer bank di sini --}}
                        </div>
                            <p class="text-sm text-gray-600">
                                Informasi bukti pembayaran tidak diperlukan untuk metode pembayaran ini.
                                Anda akan menerima instruksi lebih lanjut setelah menyelesaikan pesanan.
                            </p>
                        </div>
                    </div>

                    {{-- Order Summary --}}
                    <div class="mt-8 p-6 bg-white rounded-2xl shadow-lg border border-gray-100 animate__animated animate__fadeInUp animate__delay-1-4s">
                        <h4 class="text-xl font-bold text-gray-800 mb-4 border-b pb-3 flex items-center">
                            <i class="fas fa-shopping-cart mr-2 text-blue-500"></i> Ringkasan Pesanan Anda
                        </h4>
                        <div class="space-y-3 text-lg">
                            {{-- Assuming you pass $cart_total from your controller --}}
                            <div class="flex justify-between items-center text-gray-700">
                                <span>Total Belanja:</span>
                                <span class="font-semibold">Rp{{ number_format(array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, session('cart') ?? [])), 0, ',', '.') }}</span>
                            </div>
                            {{--<div class="flex justify-between items-center text-gray-700">
                                <span>Biaya Pengiriman:</span>
                                <span class="font-semibold">Rp{{ number_format(5000, 0, ',', '.') }}</span> {{-- Contoh biaya pengiriman. Gunakan nilai dinamis jika ada 
                            </div>--}}
                            <div class="flex justify-between items-center text-2xl font-black text-blue-700 border-t pt-4 mt-4">
                                <span>Total Pembayaran:</span>
                                <span>Rp{{ number_format(array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, session('cart') ?? []))) }}</span> {{-- Total + Ongkir --}}
                            </div>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="mt-8 text-center animate__animated animate__fadeInUp animate__delay-1-6s">
                        <button type="submit" class="inline-flex items-center px-8 py-4 bg-blue-600 border border-transparent rounded-lg font-bold text-white text-xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-check-circle mr-3"></i> Selesaikan Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JavaScript for dynamic payment details --}}
    @push('scripts')
        <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Panggil saat halaman dimuat untuk mengatur status awal
        // Ini akan memeriksa radio button yang sedang checked
        togglePaymentDetails();
    });

    function togglePaymentDetails() {
        const transferRadio = document.getElementById('payment_transfer');
        const transferDetails = document.getElementById('transfer_details');

        // Pastikan elemen ditemukan sebelum mencoba mengaksesnya
        if (!transferRadio || !transferDetails) {
            console.error("Elemen radio button atau detail transfer tidak ditemukan.");
            return;
        }

        // Jika radio button 'Transfer Bank' DICENTANG
        if (transferRadio.checked) {
            transferDetails.classList.remove('hidden'); // Hapus kelas 'hidden' untuk menampilkan
            transferDetails.classList.add('animate__fadeInUp'); // Tambahkan animasi masuk
        } else {
            // Jika radio button 'COD' DICENTANG (atau yang lainnya)
            transferDetails.classList.add('hidden'); // Tambahkan kelas 'hidden' untuk menyembunyikan
            transferDetails.classList.remove('animate__fadeInUp'); // Hapus animasi jika disembunyikan
        }
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Nomor rekening ' + text + ' berhasil disalin!');
        }).catch(err => {
            console.error('Gagal menyalin: ', err);
            alert('Gagal menyalin nomor rekening. Silakan salin manual.');
        });
    }
</script>
    @endpush

    @push('styles')
        {{-- Animate.css for subtle animations --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        {{-- Font Awesome for Icons --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>