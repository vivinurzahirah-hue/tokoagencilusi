<x-app-layout>
    <div class="bg-white antialiased"> {{-- Menambahkan antialiased untuk rendering font yang lebih halus --}}

        {{-- Hero Section: Sangat Minimalis dan Terpusat --}}
        <section class="relative bg-gradient-to-r from-blue-700 to-indigo-800 text-white py-20 md:py-28 px-4 sm:px-6 lg:px-8 overflow-hidden flex items-center justify-center min-h-[400px]"> {{-- Kurangi padding vertikal dan min-h --}}
            <div class="relative z-10 max-w-3xl mx-auto text-center"> {{-- Mengurangi max-width lagi untuk fokus lebih tajam --}}
                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4 animate__animated animate__fadeInDown"> {{-- Kurangi ukuran teks h1 dan mb --}}
                    <span class="block">Segarkan Harimu</span>
                    <span class="block text-yellow-300 mt-1">Dapatkan Minuman Terbaik di Sini!</span> {{-- Kurangi mt --}}
                </h1>
                <p class="text-lg md:text-xl mb-8 opacity-90 leading-relaxed max-w-xl mx-auto animate__animated animate__fadeInUp animate__delay-0-5s"> {{-- Kurangi ukuran teks p, mb, dan max-w --}}
                    Agen terpercaya untuk berbagai minuman berkualitas tinggi, harga kompetitif, dan pengiriman cepat.
                </p>
                <div class="space-y-3 sm:space-y-0 sm:space-x-4 flex flex-col sm:flex-row justify-center animate__animated animate__zoomIn animate__delay-1s"> {{-- Kurangi space-x dan space-y --}}
                    <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-md font-bold rounded-full shadow-lg text-blue-800 bg-yellow-400 hover:bg-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-300 transition duration-300 transform hover:scale-105"> {{-- Kurangi padding dan ukuran teks tombol --}}
                        <i class="fas fa-shopping-cart mr-2"></i> Belanja Sekarang
                    </a>
                    <a href="#featured-products" class="inline-flex items-center justify-center px-8 py-4 border-2 border-white text-md font-bold rounded-full text-white hover:bg-white hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-white transition duration-300 transform hover:scale-105"> {{-- Kurangi padding dan ukuran teks tombol --}}
                        <i class="fas fa-arrow-down mr-2"></i> Jelajahi Produk
                    </a>
                </div>
            </div>
        </section>

        {{-- Section: Kenapa Memilih Kami? (Lebih Minimalis) --}}
        <section class="py-16 px-4 sm:px-6 lg:px-8 bg-gray-50"> {{-- Kurangi py dari 20 menjadi 16 --}}
            <div class="max-w-7xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-10 animate__animated animate__fadeInUp"> {{-- Kurangi mb dari 12 menjadi 10 --}}
                    Kenapa Memilih Kami?
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8"> {{-- Kurangi gap dari 10 menjadi 8 --}}
                    <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-md border border-gray-100 transition-transform duration-300 hover:scale-105 animate__animated animate__fadeInUp animate__delay-0-3s"> {{-- Kurangi p dari 8 menjadi 6, rounded-lg, shadow-md --}}
                        <div class="p-4 rounded-full bg-blue-100 text-blue-600 mb-4"> {{-- Kurangi p dari 5 menjadi 4, mb dari 6 menjadi 4 --}}
                            <i class="fas fa-award text-3xl"></i> {{-- Kurangi ukuran ikon dari 4xl menjadi 3xl --}}
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Kualitas Terjamin</h3> {{-- Kurangi ukuran teks h3 dari 2xl menjadi xl, mb dari 3 menjadi 2 --}}
                        <p class="text-gray-600 text-center text-base">Kami hanya menyediakan minuman dari merek-merek terkemuka dengan kualitas terbaik.</p> {{-- Kurangi ukuran teks p dari lg menjadi base --}}
                    </div>
                    <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-md border border-gray-100 transition-transform duration-300 hover:scale-105 animate__animated animate__fadeInUp animate__delay-0-6s">
                        <div class="p-4 rounded-full bg-green-100 text-green-600 mb-4">
                            <i class="fas fa-tags text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Harga Kompetitif</h3>
                        <p class="text-gray-600 text-center text-base">Dapatkan harga agen terbaik yang bersaing di pasar.</p>
                    </div>
                    <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-md border border-gray-100 transition-transform duration-300 hover:scale-105 animate__animated animate__fadeInUp animate__delay-0-9s">
                        <div class="p-4 rounded-full bg-purple-100 text-purple-600 mb-4">
                            <i class="fas fa-truck-fast text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Pengiriman Cepat</h3>
                        <p class="text-gray-600 text-center text-base">Proses pengiriman yang efisien memastikan pesanan Anda tiba tepat waktu.</p>
                    </div>
                </div>
            </div>
        </section>

            {{-- Section: Produk Unggulan Kami (Ultra Minimalis & Modern) --}}
            <section id="featured-products" class="py-12 px-4 sm:px-6 lg:px-8 bg-gray-50"> {{-- Kurangi py dari 16 menjadi 12 --}}
                <div class="max-w-7xl mx-auto">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-gray-800 text-center mb-6 animate__animated animate__fadeInUp"> {{-- Kurangi ukuran teks h2, mb dari 8 menjadi 6 --}}
                        Produk Unggulan Kami
                    </h2>
                    @if($featuredProducts->isEmpty())
                        <div class="text-center py-6"> {{-- Kurangi py dari 8 menjadi 6 --}}
                            <p class="text-base text-gray-600">Belum ada produk unggulan yang tersedia saat ini. Silakan cek nanti!</p> {{-- Kurangi ukuran teks --}}
                        </div>
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4"> {{-- Ubah dari md:grid-cols-3 menjadi lebih banyak kolom, kurangi gap dari 6 menjadi 4 --}}
                            @foreach ($featuredProducts as $product)
                                <div class="product-card bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col justify-between animate__animated animate__fadeInUp animate__delay-{{ $loop->iteration * 0.08 }}s"> {{-- Kurangi shadow, percepat delay --}}
                                    <a href="{{ route('products.show', $product->id) }}">
                                        <div class="relative h-48 overflow-hidden rounded-t-lg"> {{-- Kurangi tinggi gambar dari h-56 menjadi h-48 --}}
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center transition-transform duration-300 hover:scale-110">
                                            @else
                                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400 text-4xl"> {{-- Kurangi ukuran ikon placeholder --}}
                                                    <i class="fas fa-bottle-water"></i>
                                                </div>
                                            @endif
                                            @if ($product->stock === 0)
                                                <span class="absolute top-1.5 left-1.5 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full shadow-sm z-10">Habis</span> {{-- Teks lebih singkat, padding & shadow lebih kecil --}}
                                            @elseif ($product->stock < 10 && $product->stock > 0)
                                                <span class="absolute top-1.5 left-1.5 bg-yellow-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full shadow-sm z-10">Terbatas</span> {{-- Teks lebih singkat, padding & shadow lebih kecil --}}
                                            @endif
                                        </div>
                                    </a>
                                    <div class="p-3 flex-grow flex flex-col justify-between"> {{-- Kurangi padding dari p-4 menjadi p-3 --}}
                                        <div>
                                            <h3 class="text-base font-bold text-gray-900 mb-1 line-clamp-1"> {{-- Kurangi ukuran teks h3, tambah line-clamp-1 --}}
                                                <a href="{{ route('products.show', $product->id) }}" class="hover:text-blue-700 transition-colors duration-200">{{ $product->name }}</a>
                                            </h3>
                                            <p class="text-gray-600 text-xs line-clamp-2">{{ Str::limit($product->description, 40) }}</p> {{-- Kurangi limit deskripsi --}}
                                        </div>
                                        <div class="flex justify-between items-center mt-2"> {{-- Kurangi mt dari 3 menjadi 2 --}}
                                            <p class="text-lg font-black text-blue-700">Rp{{ number_format($product->price) }}</p> {{-- Kurangi ukuran teks harga --}}
                                            @if ($product->stock > 0)
                                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white w-8 h-8 rounded-full shadow-md transition duration-200 flex items-center justify-center text-sm"> {{-- Tombol lebih kecil, hanya ikon --}}
                                                        <i class="fas fa-plus"></i> {{-- Hanya ikon plus, tanpa mr-1 --}}
                                                    </button>
                                                </form>
                                            @else
                                                <span class="bg-gray-300 text-gray-700 px-2 py-1 rounded-full text-xs">Habis</span> {{-- Ukuran badge stok habis lebih kecil --}}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-10"> {{-- Kurangi mt dari 12 menjadi 10 --}}
                            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-bold rounded-full shadow-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 transition duration-300 transform hover:scale-105"> {{-- Ukuran tombol lebih kecil --}}
                                <i class="fas fa-boxes mr-2"></i> Lihat Semua Produk
                            </a>
                        </div>
                    @endif
                </div>
            </section>


        {{-- Section: Diskon Spesial! (Call to Action - Lebih Minimalis) --}}
        <section class="bg-blue-600 text-white py-16 px-4 sm:px-6 lg:px-8"> {{-- Kurangi py dari 20 menjadi 16 --}}
            <div class="max-w-4xl mx-auto text-center"> {{-- Kurangi max-width dari 5xl menjadi 4xl --}}
                <h2 class="text-3xl md:text-5xl font-extrabold mb-6 animate__animated animate__fadeInUp"> {{-- Kurangi ukuran teks h2 dari 6xl menjadi 5xl, mb dari 8 menjadi 6 --}}
                    Diskon Spesial!
                </h2>
                <p class="text-lg md:text-xl mb-8 opacity-90 leading-relaxed max-w-xl mx-auto animate__animated animate__fadeInUp animate__delay-0-5s"> {{-- Kurangi ukuran teks p dari 2xl menjadi xl, mb dari 10 menjadi 8, max-w dari 2xl menjadi xl --}}
                    Dapatkan potongan harga menarik untuk pembelian grosir. Hubungi kami sekarang melalui WhatsApp!
                </p>
                <a href="https://wa.me/6285946737548" target="_blank" class="inline-flex items-center px-10 py-5
                                                bg-yellow-400 hover:bg-yellow-500 text-blue-800 font-bold text-lg
                                                rounded-full shadow-xl transition duration-300 ease-in-out
                                                transform hover:scale-110 animate__animated animate__zoomIn animate__delay-1s"> {{-- Kurangi padding dan ukuran teks tombol --}}
                    Hubungi Kami Sekarang! <i class="fab fa-whatsapp ml-3 text-xl"></i> {{-- Kurangi margin dan ukuran ikon --}}
                </a>
            </div>
        </section>
    </div>

    @push('styles')
        {{-- Animate.css for subtle animations --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        {{-- Font Awesome for Icons --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>
