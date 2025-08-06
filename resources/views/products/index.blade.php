<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0 md:space-x-6"> {{-- Adjusted space-x for header --}}
            {{-- Page Title and Description --}}
            <div class="flex items-center space-x-4 animate__animated animate__fadeInLeft">
                <i class="fas fa-boxes text-blue-600 text-4xl"></i>
                <div>
                    <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight animate__animated animate__fadeInDown">
                        {{ __('Produk Kami') }}
                    </h2>
                    <p class="mt-1 text-lg text-gray-600 animate__animated animate__fadeInUp">Temukan berbagai pilihan minuman berkualitas terbaik untuk kebutuhan Anda.</p>
                </div>
            </div>

            {{-- Search Bar and Filters --}}
            <form action="{{ route('products.index') }}" method="GET" class="w-full md:w-auto flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-4 animate__animated animate__fadeInRight">
                {{-- Search Input --}}
                <div class="relative w-full max-w-sm"> {{-- Added max-w for search input --}}
                    <input type="text" name="search" placeholder="Cari produk..."
                           class="w-full px-5 py-2.5 border border-gray-300 rounded-full shadow-sm focus:ring-blue-500 focus:border-blue-500 pr-12 transition duration-150 ease-in-out text-lg" {{-- Increased padding, rounded-full, text-lg --}}
                           value="{{ request('search') }}">
                    <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-600 transition duration-150 ease-in-out text-xl"> {{-- Adjusted right, text-xl --}}
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                {{-- Tombol Reset Filter --}}
                @if (request('search'))
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-5 py-2.5 bg-red-500 text-white font-semibold rounded-full shadow-md hover:bg-red-600 transition duration-150 ease-in-out text-lg"> {{-- Redesigned reset button --}}
                        <i class="fas fa-times-circle mr-2"></i> Reset
                    </a>
                @endif
            </form>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Success/Error Messages --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl relative mb-8 shadow-lg flex items-center space-x-4 animate__animated animate__fadeInDown" role="alert"> {{-- Larger padding, rounded-xl, shadow-lg --}}
                    <i class="fas fa-check-circle text-3xl"></i> {{-- Larger icon --}}
                    <span class="block sm:inline font-medium text-lg">{{ session('success') }}</span> {{-- Larger text --}}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl relative mb-8 shadow-lg flex items-center space-x-4 animate__animated animate__fadeInDown" role="alert"> {{-- Larger padding, rounded-xl, shadow-lg --}}
                    <i class="fas fa-exclamation-triangle text-3xl"></i> {{-- Larger icon --}}
                    <span class="block sm:inline font-medium text-lg">{{ session('error') }}</span> {{-- Larger text --}}
                </div>
            @endif

            @if ($products->isEmpty() && (request('search') || request('min_price') || request('max_price') || request('stock_status') || request('sort_by')))
                <div class="col-span-full text-center py-20 bg-white rounded-2xl shadow-xl border border-gray-100 animate__animated animate__fadeInUp"> {{-- Rounded-2xl, shadow-xl --}}
                    <p class="text-3xl text-gray-600 font-semibold mb-4">
                        <i class="fas fa-search-minus text-7xl mb-6 text-gray-400"></i><br> {{-- Larger icon, mb --}}
                        Produk tidak ditemukan.
                    </p>
                    <p class="text-gray-500 text-xl">Coba ubah filter atau kata kunci pencarian Anda.</p> {{-- Larger text --}}
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8"> {{-- Increased gap for more breathing room --}}
                    @forelse ($products as $product)
                        <div class="product-card bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 ease-in-out transform hover:-translate-y-2 overflow-hidden border border-gray-100 flex flex-col animate__animated animate__fadeInUp animate__delay-{{ $loop->iteration * 0.1 }}s"> {{-- Rounded-2xl, shadow-xl --}}
                            {{-- Product Image --}}
                            <div class="relative w-full h-64 bg-gray-100 flex items-center justify-center overflow-hidden rounded-t-xl"> {{-- Increased image height --}}
                                <a href="{{ route('products.show', $product->id) }}">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center transition-transform duration-300 ease-in-out hover:scale-110">
                                    @else
                                        <i class="fas fa-bottle-water text-7xl text-gray-400"></i> {{-- Larger icon --}}
                                    @endif
                                </a>
                                {{-- Stok Status Badges --}}
                                @if ($product->stock === 0)
                                    <span class="absolute top-4 left-4 bg-red-600 text-white text-sm font-bold px-4 py-1.5 rounded-full shadow-md z-10">Stok Habis</span> {{-- Larger badge --}}
                                @elseif ($product->stock < 10 && $product->stock > 0)
                                    <span class="absolute top-4 left-4 bg-yellow-500 text-white text-sm font-bold px-4 py-1.5 rounded-full shadow-md z-10">Stok Terbatas</span> {{-- Larger badge --}}
                                @endif
                                {{-- Opsional: Kategori Badge --}}
                                {{-- <span class="absolute top-4 right-4 bg-blue-500 text-white text-sm font-bold px-4 py-1.5 rounded-full shadow-md z-10">Kategori</span> --}}
                            </div>

                            {{-- Product Details --}}
                            <div class="p-6 flex-grow flex flex-col justify-between text-left"> {{-- Changed to text-left for better readability --}}
                                <div>
                                    <h3 class="text-2xl font-extrabold text-gray-900 mb-2 leading-tight line-clamp-2"> {{-- Larger text, line-clamp-2 for longer names --}}
                                        <a href="{{ route('products.show', $product->id) }}" class="hover:text-blue-700 transition-colors duration-200">{{ $product->name }}</a>
                                    </h3>
                                    <p class="text-gray-600 text-base mb-3 line-clamp-3" title="{{ $product->description }}"> {{-- Larger text, line-clamp-3 --}}
                                        {{ Str::limit($product->description, 90) }} {{-- Increased limit --}}
                                    </p>
                                    <p class="text-gray-500 text-sm mb-3"> {{-- Larger text --}}
                                        Stok:
                                        @if ($product->stock > 0)
                                            <span class="font-semibold text-green-600">{{ $product->stock }}</span>
                                        @else
                                            <span class="font-semibold text-red-600">Habis</span>
                                        @endif
                                    </p>
                                </div>
                                <p class="text-3xl font-black text-blue-700 mb-4 tracking-tight">Rp{{ number_format($product->price, 0, ',', '.') }}</p>

                                {{-- Add to Cart Form --}}
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="w-full mt-auto">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="quantity-{{ $product->id }}" class="sr-only">Jumlah</label>
                                        <input type="number" id="quantity-{{ $product->id }}" name="quantity" value="1" min="1" {{ $product->stock > 0 ? 'max="'.$product->stock.'"' : 'disabled' }}
                                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-center text-lg py-2.5 transition duration-150 ease-in-out
                                               {{ $product->stock === 0 ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                    </div>
                                    @if ($product->stock > 0)
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 px-6 rounded-lg w-full transition duration-200 ease-in-out flex items-center justify-center space-x-2 text-lg shadow-md hover:shadow-lg transform hover:scale-105"> {{-- Slightly larger padding, shadow-lg on hover --}}
                                            <i class="fas fa-cart-plus text-xl"></i>
                                            <span>Tambah ke Keranjang</span>
                                        </button>
                                    @else
                                        <button type="button" disabled class="bg-gray-300 text-gray-700 font-semibold py-3.5 px-6 rounded-lg w-full cursor-not-allowed flex items-center justify-center space-x-2 text-lg">
                                            <i class="fas fa-ban text-xl"></i>
                                            <span>Stok Habis</span>
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    @empty
                        {{-- Ini akan ditampilkan jika tidak ada produk sama sekali (tanpa filter/search) --}}
                        <div class="col-span-full text-center py-20 bg-white rounded-2xl shadow-xl border border-gray-100 animate__animated animate__fadeInUp">
                            <p class="text-3xl text-gray-600 font-semibold mb-4">
                                <i class="fas fa-boxes text-7xl mb-6 text-gray-400"></i><br>
                                Oops! Belum ada produk yang tersedia saat ini.
                            </p>
                            <p class="text-gray-500 text-xl">Mohon cek kembali nanti atau hubungi kami untuk informasi lebih lanjut.</p>
                        </div>
                    @endforelse
                </div>
            @endif

            {{-- Pagination Links --}}
            <div class="mt-16 flex justify-center animate__animated animate__fadeInUp"> {{-- Increased mt --}}
                {{ $products->links() }}
            </div>
        </div>
    </div>

    @push('styles')
        {{-- Animate.css for subtle animations --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        {{-- Font Awesome for Icons --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>
