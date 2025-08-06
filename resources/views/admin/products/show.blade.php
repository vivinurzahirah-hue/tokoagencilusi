<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <i class="fas fa-box text-blue-600 text-4xl"></i>
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Detail Produk: ') . $product->name }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Informasi lengkap tentang produk ini.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Success/Error Messages --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-md flex items-center space-x-3" role="alert">
                    <i class="fas fa-check-circle text-2xl"></i>
                    <span class="block sm:inline font-medium">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-md flex items-center space-x-3" role="alert">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                    <span class="block sm:inline font-medium">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 border border-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    {{-- Gambar Produk --}}
                    <div class="flex justify-center items-center p-4 bg-gray-50 rounded-lg border border-gray-200 shadow-inner">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="max-w-full h-auto rounded-lg shadow-lg object-contain" style="max-height: 400px;">
                        @else
                            <div class="w-full h-80 bg-gray-200 rounded-lg flex items-center justify-center text-gray-500 text-3xl font-semibold">
                                Tidak Ada Gambar
                            </div>
                        @endif
                    </div>

                    {{-- Informasi Produk --}}
                   <div class="p-6 bg-blue-50 rounded-lg border border-blue-200 shadow-sm">
                        <h3 class="font-bold text-3xl text-blue-800 mb-4">{{ $product->name }}</h3>
                        <p class="text-gray-700 mb-2"><span class="font-semibold">ID Produk:</span> {{ $product->id }}</p>
                        <p class="text-gray-700 mb-2"><span class="font-semibold">Harga:</span> <span class="text-2xl font-bold text-green-700">Rp{{ number_format($product->price) }}</span></p>
                        <p class="text-gray-700 mb-2"><span class="font-semibold">Stok:</span> <span class="text-lg font-bold {{ $product->stock > 0 ? 'text-blue-700' : 'text-red-700' }}">{{ $product->stock }}</span></p>
                        <p class="text-gray-700 mb-2"><span class="font-semibold">Dibuat Pada:</span> {{ $product->created_at->format('d M Y H:i:s') }}</p>
                        <p class="text-gray-700 mb-2"><span class="font-semibold">Terakhir Diperbarui:</span> {{ $product->updated_at->format('d M Y H:i:s') }}</p>

                        <div class="mt-6 pt-4 border-t border-blue-200">
                            <h4 class="font-bold text-xl text-blue-800 mb-2">Deskripsi Produk:</h4>
                            <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="mt-8 flex space-x-4">
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-semibold text-white text-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                                <i class="fas fa-edit mr-2"></i> Edit Produk
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini? Aksi ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-6 py-3 bg-red-600 border border-transparent rounded-lg font-semibold text-white text-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                                    <i class="fas fa-trash-alt mr-2"></i> Hapus Produk
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Tombol Kembali --}}
                <div class="mt-8 text-center">
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-8 py-3
                                                    bg-gray-700 border border-transparent rounded-full
                                                    font-bold text-white text-lg
                                                    shadow-md hover:shadow-lg
                                                    focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2
                                                    transition ease-in-out duration-200
                                                    transform hover:scale-105 active:scale-95
                                                    hover:bg-800">
                        <i class="fas fa-arrow-left mr-3"></i> Kembali ke Daftar Produk
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>