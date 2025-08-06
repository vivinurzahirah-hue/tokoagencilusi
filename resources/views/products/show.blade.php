<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-file-alt text-blue-600 text-4xl"></i> {{-- Icon for product details --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Detail Produk') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">{{ $product->name ?? 'Produk Tidak Ditemukan' }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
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

            <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 border border-gray-100 animate__animated animate__fadeInUp">
                @if ($product)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 items-start">
                        {{-- Product Image --}}
                        <div class="flex justify-center items-center rounded-lg overflow-hidden border border-gray-200 shadow-sm aspect-w-16 aspect-h-9 md:aspect-h-1 md:aspect-w-1">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto object-cover transform transition-transform duration-300 hover:scale-105">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500 text-6xl">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </div>

                        {{-- Product Details --}}
                        <div class="flex flex-col">
                            <h1 class="text-4xl font-extrabold text-gray-900 mb-2 leading-tight">{{ $product->name }}</h1>
                            <p class="text-gray-700 text-lg mb-4">{{ $product->description }}</p>

                            <div class="flex items-baseline space-x-2 mb-4">
                                <span class="text-5xl font-extrabold text-blue-700">Rp{{ number_format($product->price) }}</span>
                                {{-- <span class="text-xl text-gray-500 line-through">Rp{{ number_format($product->original_price, 0, ',', '.') }}</span> (Opsional: jika ada harga diskon) --}}
                            </div>

                            <div class="mb-6 flex items-center space-x-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    <i class="fas fa-cubes mr-2"></i> Stok: {{ $product->stock > 0 ? $product->stock : 'Habis' }}
                                </span>
                                @if ($product->no_hp)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                                        <i class="fas fa-phone mr-2"></i> {{ $product->no_hp }}
                                    </span>
                                @endif
                            </div>

                            {{-- Add to Cart Form --}}
                            <div class="mt-auto"> {{-- Push content to the bottom --}}
                                @if ($product->stock > 0)
                                    <form action="{{ route('cart.add', $product) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                                        @csrf
                                        <div class="flex items-center bg-gray-100 rounded-full border border-gray-300 shadow-sm overflow-hidden flex-shrink-0">
                                            <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="p-3 text-gray-600 hover:text-gray-800 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-l-full">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 text-center bg-transparent text-gray-800 font-semibold text-xl border-none focus:ring-0 px-0 py-2">
                                            <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="p-3 text-gray-600 hover:text-gray-800 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-r-full">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                        <button type="submit" class="inline-flex items-center justify-center flex-grow sm:flex-grow-0 px-8 py-3 bg-blue-600 border border-transparent rounded-full font-bold text-white text-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-200 transform hover:scale-105 active:scale-95 hover:bg-blue-700">
                                            <i class="fas fa-cart-plus mr-3"></i> Tambah ke Keranjang
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="inline-flex items-center justify-center px-8 py-3 bg-red-500 border border-transparent rounded-full font-bold text-white text-lg opacity-75 cursor-not-allowed" disabled>
                                        <i class="fas fa-exclamation-circle mr-3"></i> Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-10">
                        <h3 class="text-3xl font-bold text-gray-800 mb-4">Produk Tidak Ditemukan</h3>
                        <p class="text-lg text-gray-600">Maaf, produk yang Anda cari tidak tersedia atau telah dihapus.</p>
                        <a href="{{ route('products.index') }}" class="mt-6 inline-flex items-center px-6 py-3 bg-gray-200 border border-gray-300 rounded-lg font-semibold text-gray-700 text-lg hover:bg-gray-300 transition ease-in-out duration-150 shadow-md transform hover:scale-105">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Produk
                        </a>
                    </div>
                @endif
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